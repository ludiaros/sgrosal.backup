<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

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

        DB::update(
            "
                ".implode(';', $products)."
            ",
            $multi=true
        );
    }

    public static function add_inventory_control($created_by, $control_date, $warehouse_id, $observations, $items) {

        $status = DB::insert(
            "
                INSERT IGNORE INTO inventory_controls (
                    control_date,
                    control_observations,
                    warehouse_id,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$control_date',
                    '".htmlentities($observations)."',
                    $warehouse_id,
                    $created_by,
                    NOW(),
                    2
                )
            "
        );

        if ($status===true) {
            $control = DB::select("SELECT control_id FROM inventory_controls WHERE control_date='$control_date' AND warehouse_id=$warehouse_id");

            $inserts = [];
            foreach ($items as $item) {
                if (strlen($item)>3) {
                    $inserts[] = "(".$control[0]['control_id'].", $item, 0, 0, 151)";
                }
            }

            if (count($inserts)>0) {
                DB::insert(
                    "
                        INSERT INTO inventory_control_items (control_id, product_id, expected, reported, status)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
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
    public static function update_inventory_control_item($reviewed_by, $control_id, $product_id, $reported, $details) {

        $warehouse = DB::select(
            "
                SELECT warehouse_reference, m_schema
                FROM warehouse
                WHERE warehouse_id=(SELECT warehouse_id FROM inventory_controls WHERE control_id=$control_id)
            "
        );
        $warehouse_reference = $warehouse[0]['warehouse_reference'];
        $m_schema = $warehouse[0]['m_schema'];

        $item = PG::query(
            "
                SELECT pbdproduct, pbdexiste
                FROM $m_schema.probodega
                WHERE bodcodigo='$warehouse_reference' AND pbdproduct='$product_id'
            "
        );
        $expected = $item[0]['pbdexiste'];

        DB::update(
            "
                UPDATE inventory_control_items
                SET
                    expected=$expected,
                    reported=$reported,
                    details='".htmlentities($details)."',
                    reviewed_by=$reviewed_by,
                    review_date=NOW(),
                    status=153
                WHERE control_id=$control_id AND product_id='$product_id'
            "
        );

        DB::update(
            "
                UPDATE inventory_controls
                SET
                    updated_by=$reviewed_by,
                    update_date=NOW()
                WHERE control_id=$control_id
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

    public static function get_inventory_controls($filter=null) {

        $where = "1";
        $order = (isset($filter['order']) ? $filter['order'] : "inventory_controls.status ASC");

        if ($filter!=null) {
        }

        return DB::select(
            "
                SELECT
                    inventory_controls.control_id, inventory_controls.control_date, inventory_controls.control_observations,
                    warehouses.warehouse_id, warehouses.warehouse_name,
                    SUM(ABS(inventory_control_items.expected-inventory_control_items.reported)) AS difference,
                    SUM(IF(inventory_control_items.expected-inventory_control_items.reported!=0 AND inventory_control_items.status!=151, 1, 0)) AS errors,
                    SUM(inventory_control_items.reported) AS reported, SUM(inventory_control_items.expected) AS expected,
                    created.username AS created_by, inventory_controls.creation_date,
                    updated.username AS updated_by, inventory_controls.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM inventory_controls
                LEFT JOIN warehouses ON warehouses.warehouse_id=inventory_controls.warehouse_id
                LEFT JOIN inventory_control_items ON inventory_control_items.control_id=inventory_controls.control_id
                LEFT JOIN user_accounts AS created ON created.user_id=inventory_controls.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=inventory_controls.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=inventory_controls.status
                WHERE $where
                GROUP BY inventory_controls.control_id
            "
        );
    }
    public static function get_inventory_control_items($filter=null) {

        $where = "1";
        $order = (isset($filter['order']) ? $filter['order'] : "inventory_control_items.control_id, inventory_control_items.status, products.product_description");

        if ($filter!=null) {

            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                break;

                case 'CL01':
                    $where .= "
                        AND warehouses.manager=".$filter['user_id']."
                    ";
                break;

                case 'PV01':
                    $where .= "
                        AND warehouses.manager=".$filter['user_id']."
                    ";
                break;

                default:
                    $where .= "
                        AND warehouses.manager=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['control_id'])) {
                $where .= " AND inventory_control_items.control_id=".$filter['control_id']."";
            }
        }

        return DB::select(
            "
                SELECT
                    inventory_control_items.control_id, inventory_control_items.expected, inventory_control_items.reported, inventory_control_items.details,
                    inventory_controls.control_date, inventory_controls.control_observations, warehouses.warehouse_name,
                    products.product_id, products.product_description,
                    created.username AS created_by, inventory_controls.creation_date,
                    reviewed.username AS reviewed_by, inventory_control_items.review_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM inventory_control_items
                LEFT JOIN inventory_controls ON inventory_controls.control_id=inventory_control_items.control_id
                LEFT JOIN warehouses ON warehouses.warehouse_id=inventory_controls.warehouse_id
                LEFT JOIN products ON products.product_id=inventory_control_items.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=inventory_controls.created_by
                LEFT JOIN user_accounts AS reviewed ON reviewed.user_id=inventory_control_items.reviewed_by
                LEFT JOIN status_descriptions ON status_descriptions.status=inventory_control_items.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_warehouses() {

        return DB::select(
            "
                SELECT warehouse_id, warehouse_reference, warehouse_name
                FROM warehouses
                WHERE status=2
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
        $order = (isset($filter['order']) ? $filter['order'] : "products.product_id ASC");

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

    public static function get_pg_products($filter=null) {

        //$where = self::get_filter_query($filter);
        //$order = (isset($filter['order']) ? $filter['order'] : "products.product_id ASC");

        return PG::query(
            "
                SELECT
                manager_rosal.producto.procodigo,
                manager_rosal.producto.pronombre,
                manager_rosal.probodega.pbdexiste,
                manager_rosal.empresa.empcodigo,
                manager_rosal.empresa.empnombre,
                manager_rosal.bodega.bodcodigo,
                manager_rosal.bodega.bodnombre
            FROM manager_rosal.producto
            LEFT JOIN manager_rosal.probodega ON manager_rosal.probodega.pbdproduct=manager_rosal.producto.procodigo
            LEFT JOIN manager_rosal.empresa ON manager_rosal.empresa.empcodigo=manager_rosal.probodega.pbdempresa
            LEFT JOIN manager_rosal.bodega ON manager_rosal.bodega.bodcodigo=manager_rosal.probodega.pbdbodega
            WHERE manager_rosal.probodega.pbdexiste>0 AND bodcodigo IN ('RO01', 'RO05', 'FER6')
            UNION
            SELECT
                mng_agricola.producto.procodigo,
                mng_agricola.producto.pronombre,
                mng_agricola.probodega.pbdexiste,
                mng_agricola.empresa.empcodigo,
                mng_agricola.empresa.empnombre,
                mng_agricola.bodega.bodcodigo,
                mng_agricola.bodega.bodnombre
            FROM mng_agricola.producto
            LEFT JOIN mng_agricola.probodega ON mng_agricola.probodega.pbdproduct=mng_agricola.producto.procodigo
            LEFT JOIN mng_agricola.empresa ON mng_agricola.empresa.empcodigo=mng_agricola.probodega.pbdempresa
            LEFT JOIN mng_agricola.bodega ON mng_agricola.bodega.bodcodigo=mng_agricola.probodega.pbdbodega
            WHERE mng_agricola.probodega.pbdexiste>0 AND bodcodigo IN ('VB05')
            UNION
            SELECT
                manager_sanjoaquin.producto.procodigo,
                manager_sanjoaquin.producto.pronombre,
                manager_sanjoaquin.probodega.pbdexiste,
                manager_sanjoaquin.empresa.empcodigo,
                manager_sanjoaquin.empresa.empnombre,
                manager_sanjoaquin.bodega.bodcodigo,
                manager_sanjoaquin.bodega.bodnombre
            FROM manager_sanjoaquin.producto
            LEFT JOIN manager_sanjoaquin.probodega ON manager_sanjoaquin.probodega.pbdproduct=manager_sanjoaquin.producto.procodigo
            LEFT JOIN manager_sanjoaquin.empresa ON manager_sanjoaquin.empresa.empcodigo=manager_sanjoaquin.probodega.pbdempresa
            LEFT JOIN manager_sanjoaquin.bodega ON manager_sanjoaquin.bodega.bodcodigo=manager_sanjoaquin.probodega.pbdbodega
            WHERE manager_sanjoaquin.probodega.pbdexiste>0 AND bodcodigo IN ('SJ01', 'SJ03')
            "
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
