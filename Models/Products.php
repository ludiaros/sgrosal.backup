<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ProductsModel {

    /*public static function add_product($created_by, $category, $common_name, $scientific_name, $comments, $photo) {

        DB::insert(
            "
                INSERT INTO products (category, common_name, scientific_name, comments, photo, created_by, creation_date, status)
                VALUES ('$category', '$common_name', '$scientific_name', '$comments', '$photo', $created_by, NOW(), 2)
            "
        );
    }*/

    public static function enable_product($product_id) {

        DB::update(
            "
                UPDATE products
                SET status=2
                WHERE product_id=$product_id;
            "
        );
    }

    public static function disable_product($product_id) {

        DB::update(
            "
                UPDATE products
                SET status=1
                WHERE product_id=$product_id;
            "
        );
    }

    public static function get_sections($filter=null, $where="1") {

        if ($filter!=null) {
            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referrals.referral_date='".$filter['referral_date']."'";
            }
        }

        return DB::select(
            "
                SELECT DISTINCT(referral_items.section) AS section
                FROM referral_items
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id
                WHERE $where
                ORDER BY referral_items.section
            ",
            $mode='COLUMNASKEY'
        );
    }

    public static function get_product($id) {

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.packing
                FROM products
                WHERE products.product_id=$id
            "
        );
    }

    public static function get_products($filter=null, $where="1", $order_by='products.product_id ASC', $mode=null) {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'product':
                    $where .= "
                        AND product_accounts.product_data_id=".$filter['product_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                /*$where .= "
                    AND (
                        LOWER(products.scientific_name) LIKE '%".$filter['keyword']."%'
                        OR
                        LOWER(products.common_name) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";*/
            }
            if (isset($filter['status']) && $filter['status'] != null) {
                //$where .= " AND products.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.packing,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM products
                LEFT JOIN status_descriptions ON status_descriptions.status=products.status
                WHERE $where
                ORDER BY $order_by
            ",
            $mode
        );
    }
}
?>