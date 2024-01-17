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

    public static function add_sales_goals($salesman_id, $warehouse_id, $created_by, $sales_goals) {
        $status = DB::insert(
            "
                INSERT INTO sales_goals(
                    salesman_id,
                    warehouse_id,
                    created_by,
                    created_at
                )
                VALUES(
                    $salesman_id,
                    $warehouse_id,
                    $created_by,
                    NOW()
                )
            "
        );
        if ($status == true) {
            $request = DB::select("SELECT MAX(sales_goals_id) as sales_goals_id from sales_goals");
            $inserts = [];

            foreach($sales_goals['min_stock'] as $product_id => $min_stock) {
                $max_stock = $sales_goals['max_stock'][$product_id];
                $goal = $sales_goals['goals'][$product_id];
                $inserts[] = "
                (
                    ". $request[0]['sales_goals_id'].",
                    '" . $product_id . "',
                    $min_stock,
                    $max_stock,
                    $goal
                )
                ";
            }

            if (count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO sales_goals_products (
                            sales_goals_id,
                            product_id,
                            min_stock,
                            max_stock,
                            goal
                        )
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
    }

    public static function edit_sales_goals($sale_goal_id, $min_stock, $max_stock) {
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