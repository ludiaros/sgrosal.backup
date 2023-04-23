<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ProductsModel {

    public static function update_prices($root) {

        require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');

        $referrals = array();

        $files = scandir("$root");

        foreach ($files as $file) {

            if (!is_dir("$root/$file") && pathinfo($file, PATHINFO_EXTENSION)=='xls') {

                $spreadsheet = $reader->load("$root/$file");
                $worksheet = $spreadsheet->getActiveSheet();

                $highestRow = $worksheet->getHighestRow();

                for ($row=2; $row<=$highestRow; ++$row) {

                    $referral_id = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();
                    $referrals[$referral_id]['referral_id'] = $referral_id;
                    $referrals[$referral_id]['referral_date'] = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                    $referrals[$referral_id]['client_id'] = $worksheet->getCellByColumnAndRow(5, $row)->getFormattedValue();
                    $referrals[$referral_id]['client_name'] = $worksheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                    $referrals[$referral_id]['zone_id'] = $worksheet->getCellByColumnAndRow(15, $row)->getFormattedValue();
                    $referrals[$referral_id]['file'] = "$zone/$file";

                    $product_id = $worksheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
                    $referrals[$referral_id]['products'][$product_id]['product_id'] = $product_id;
                    $referrals[$referral_id]['products'][$product_id]['product_description'] = $worksheet->getCellByColumnAndRow(10, $row)->getFormattedValue();
                    $referrals[$referral_id]['products'][$product_id]['quantity'] = $worksheet->getCellByColumnAndRow(11, $row)->getFormattedValue();
                    $referrals[$referral_id]['products'][$product_id]['total_value'] = $worksheet->getCellByColumnAndRow(14, $row)->getFormattedValue();
                    $referrals[$referral_id]['products'][$product_id]['section'] = $worksheet->getCellByColumnAndRow(20, $row)->getFormattedValue();
                    $referrals[$referral_id]['products'][$product_id]['details'] = $worksheet->getCellByColumnAndRow(21, $row)->getFormattedValue();
                }
            }
        }

        $new_products = array();
        $products = array();

        foreach ($referrals as $referral) {

            foreach ($referral['products'] as $product) {

                $new_products[$product['product_id']] = "
                    (
                        '".$product['product_id']."',
                        '".$product['product_description']."',
                        ".(intval($product['total_value'])/intval($product['quantity'])).",
                        '".$product['section']."',
                        2
                    )
                ";

                $products[$product['product_id']] = "
                    UPDATE
                        products
                    SET
                        product_description='".$product['product_description']."',
                        price=".($product['total_value']/$product['quantity']).",
                        section='".$product['section']."'
                    WHERE
                        product_id='".$product['product_id']."'
                ";
            }
        }

        DB::insert(
            "
                INSERT IGNORE INTO products (product_id, product_description, price, section, status)
                VALUES ".implode(', ', $new_products)."
            "
        );
        echo DB::last_query();

        DB::update(
            "
                ".implode(';', $products)."
            ",
            $multi=true
        );
        echo DB::last_query();
    }

    public static function update_section($product_id, $section) {

        DB::update(
            "
                UPDATE products
                SET section='$section'
                WHERE product_id='$product_id';
            "
        );
    }

    public static function update_category($product_id, $category_id) {

        DB::update(
            "
                UPDATE products
                SET category_id=$category_id
                WHERE product_id='$product_id';
            "
        );
    }

    public static function update_packing($product_id, $packing) {

        DB::update(
            "
                UPDATE products
                SET packing='$packing'
                WHERE product_id='$product_id';
            "
        );
    }

    public static function enable_product($product_id) {

        DB::update(
            "
                UPDATE products
                SET status=2
                WHERE product_id='$product_id';
            "
        );
    }

    public static function disable_product($product_id) {

        DB::update(
            "
                UPDATE products
                SET status=1
                WHERE product_id='$product_id';
            "
        );
    }

    public static function get_full_sections($filter=null) {

        $where = "1";
        $order_by = "products.section ASC";

        if ($filter!=null) {
        }

        return DB::select(
            "
                SELECT DISTINCT(products.section) AS section
                FROM products
                WHERE $where
                ORDER BY $order_by
            "
        );
    }

    public static function get_sections($filter=null) {

        $where = "1";
        $having = "";

        if ($filter!=null) {

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referrals.referral_date<='".$filter['referral_date_end']."'";
            }
            if (isset($filter['no_pending']) && $filter['no_pending']!==false) {
                $having = "HAVING (SUM(referral_items.quantity)-SUM(referral_items.extracting))>0";
            }
        }

        return DB::select(
            "
                SELECT 'DDM' AS section
                UNION
                SELECT 'JDT' AS section
                UNION
                SELECT 'LDM' AS section
                UNION
                SELECT DISTINCT(products.section) AS section
                FROM referral_items
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id
                LEFT JOIN products ON products.product_id=referral_items.product_id
                WHERE $where
                GROUP BY referral_items.product_id, referral_items.details
                $having
                ORDER BY section
            ",
            $mode='COLUMNASKEY'
        );
    }

    public static function get_categories() {

        return DB::select(
            "
                SELECT product_categories.category_id, product_categories.category_name
                FROM product_categories
                WHERE status=2
            "
        );
    }

    public static function get_product_categories($product_id) {

        return DB::select(
            "
                SELECT tags.tag_id, tags.tag_name
                FROM product_categories
                LEFT JOIN tags ON tags.tag_id=product_categories.tag_id
                WHERE product_id='$product_id' AND status=2
            "
        );
    }

    public static function get_product($id) {

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.price, products.section, products.packing,
                    GROUP_CONCAT(CONCAT(plants.plant_id, ',', plants.common_name) SEPARATOR '|') as plants
                FROM products
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                WHERE products.product_id=$id
            "
        );
    }

    public static function get_products($filter=null, $mode=null) {

        $where = self::get_filter_query($filter);
        $order = "products.product_id ASC";

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.price, products.section, products.quantity, products.packing,
                    GROUP_CONCAT(CONCAT(plants.plant_id, ',', plants.common_name) SEPARATOR '|') as plants,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM products
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                LEFT JOIN status_descriptions ON status_descriptions.status=products.status
                WHERE $where
                GROUP BY products.product_id
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'product':
                    $where .= "
                        AND product_accounts.product_data_id=".$filter['product_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        products.product_id LIKE '%".strtoupper($filter['keyword'])."%'
                        OR
                        LOWER(products.product_description) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['id'])) {
                $where .= " AND products.product_id IN (".implode(',', $filter['id']).")";
            }

            if (isset($filter['section']) && is_array($filter['section']) && count($filter['section'])>0) {
                $where .= " AND products.section IN (".implode(',', $filter['section']).")";
            }

            if (isset($filter['section']) && is_string($filter['section']) && $filter['section']!='') {
                $where .= " AND LOWER(products.section) LIKE '%".strtolower($filter['section'])."%'";
            }

            if (isset($filter['packing']) && count($filter['packing'])>0) {
                $where .= " AND products.packing IN (".implode(',', $filter['packing']).")";
            }

            if (isset($filter['category']) && $filter['category']!=null) {
                $where .= " AND product_categories.category_name LIKE '%".$filter['category']."%'";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND products.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }
}
?>
