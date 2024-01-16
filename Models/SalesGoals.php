<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");


class SalesGoalsModel {

    public static function get_selasmen() {
        return DB::select(
            "
                SELECT 
                    salesmen.salesman_id, salesmen.salesman_name
                FROM salesmen
            "
        );
    }

    public static function add_sale_goal($product_id, $salesman_id, $min_stock, $max_stock) {
        $status = DB::insert(
            "
                INSERT INTO sale_goals(
                    product_id,
                    salesman_id,
                    min_stock,
                    max_stock
                )
                VALUES(
                    $product_id,
                    $salesman_id,
                    $min_stock,
                    $max_stock
                )
            "
        );

        return $status;
    }

    public static function edit_sale_goal($sale_goal_id, $min_stock, $max_stock) {
        DB::update(
            "
                UPDATE sale_goals
                SET
                    min_stock = $min_stock,
                    max_stock = $max_stock
                WHERE sale_goal_id = $sale_goal_id
            "
        );
    }

    public static function delete_sale_goal($sale_goal_id) {
        DB::delete(
            "
                DELETE FROM sale_goals
                WHERE sale_goal_id = $sale_goal_id
            "
        );
    }

    public static function get_sale_goals($filter = null) {
        $where = self::get_filter_query($filter);
        return DB::select(
            "
                SELECT
                    sale_goals.sale_goal_id, sale_goals.product_id, products.product_description,
                    sale_goals.salesman_id, salesmen.salesman_name, sale_goals.min_stock, sale_goals.max_stock
                FROM sale_goals
                LEFT JOIN products ON products.product_id = sale_goals.product_id
                LEFT JOIN salesmen ON salesmen.salesman_id = sale_goals.salesman_id
                WHERE $where
            "
        );
    }

    public static function get_sale_goal($sale_goal_id) {
        return DB::select(
            "
                SELECT
                    sale_goals.sale_goal_id, sale_goals.product_id, products.product_description,
                    sale_goals.salesman_id, salesmen.salesman_name, sale_goals.min_stock, sale_goals.max_stock
                FROM sale_goals
                LEFT JOIN products ON products.product_id = sale_goals.product_id
                LEFT JOIN salesmen ON salesmen.salesman_id = sale_goals.salesman_id
                WHERE sale_goals.sale_goal_id = $sale_goal_id
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";
        if (isset($filter['keyword']) && $filter['keyword'] != '') {
            $where .= "
                AND (
                    LOWER(products.product_description) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                    OR
                    LOWER(salesmen.salesman_name) LIKE '%".strtolower($filter['keyword'])."%'
                )
            ";
        }

        return $where;
    }
}


?>