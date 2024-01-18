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

    public static function get_sales_goals() {
        return DB::select(
            "
                SELECT
                    sales_goals.sales_goals_id, sales_goals.salesman_id, salesmen.salesman_name, 
                    warehouses.warehouse_name, sales_goals.warehouse_id, sales_goals.created_at
                FROM sales_goals
                LEFT JOIN warehouses ON warehouses.warehouse_id = sales_goals.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id = sales_goals.salesman_id
            "
        );
    }

    public static function get_sales_products($sales_goals_id) {
        return DB::select(
            "
                SELECT 
                   sales_goals_products.sales_goals_product_id, products.product_id, products.product_description,
                   sales_goals_products.min_stock,
                   sales_goals_products.max_stock,
                   sales_goals_products.goal
                FROM sales_goals_products
                LEFT JOIN products ON products.product_id = sales_goals_products.product_id
                WHERE sales_goals_products.sales_goals_id = $sales_goals_id
            "
        );
    }

    public static function gel_sales_goals_by_id($sales_goals_id) {
        return DB::select(
            "
                SELECT
                    sales_goals.sales_goals_id, sales_goals.salesman_id, salesmen.salesman_name,
                    warehouses.warehouse_id, warehouses.warehouse_name,  sales_goals.created_by, 
                    sales_goals.created_at, sales_goals.updated_at
                FROM sales_goals
                LEFT JOIN warehouses ON warehouses.warehouse_id = sales_goals.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id = sales_goals.salesman_id
                WHERE sales_goals_id = $sales_goals_id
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
                $min_stock = $min_stock == "" ? "NULL" : $min_stock;
                $max_stock = $sales_goals['max_stock'][$product_id] == "" ? "NULL": $sales_goals['max_stock'][$product_id];
                $goal = $sales_goals['goals'][$product_id] == "" ? "NULL" : $sales_goals['goals'][$product_id];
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

    public static function update_sales_goals_products($sales_goals_products) {
        
        $updates = [];

        foreach($sales_goals_products as $product) {

            $min_stock = $product['min_stock'] == "" ? "NULL" : $product['min_stock'];
            $max_stock = $product['max_stock'] == "" ? "NULL" : $product['max_stock'];
            $goal = $product['goal'] == "" ? "NULL" : $product['goal'];

            $updates[] = 
                "
                    UPDATE sales_goals_products
                    SET
                        min_stock = $min_stock,
                        max_stock = $max_stock,
                        goal = $goal
                    WHERE sales_goals_product_id = " . $product['sales_goals_product_id'] . "
                ";
        }

        if (count($updates) > 0) {
            DB::update(implode(';', $updates), $multi=true);
        }
    }

    public static function remove_sales_goals($sales_goals_id) {
        DB::delete(
            "
                DELETE FROM sales_goals
                WHERE sales_goals_id = $sales_goals_id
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