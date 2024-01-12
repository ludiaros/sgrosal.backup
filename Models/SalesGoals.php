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
}


?>