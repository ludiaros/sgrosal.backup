<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");


class SalesGoalsModel {

    public static function sync_stocks($sales_goal) {

        $data = PG::query(
            "
                SELECT pbdbodega, pbdproduct, pbdstokmin, pbdstokmax
                FROM manager_rosal.probodega
                WHERE pbdbodega LIKE '%".$sales_goal['observations']."%' AND pbdactivo>0 AND (pbdstokmin>0 OR pbdstokmax>0)
                ORDER BY pbdbodega, pbdproduct
            "
        );

        $updates = [];

        foreach ($data as $item) {
            $updates[] = "
                UPDATE sales_goals_products
                SET min_stock=".$item['pbdstokmin'].", max_stock=".$item['pbdstokmax']."
                WHERE product_id='".trim($item['pbdproduct'])."' AND sales_goals_id=".$sales_goal['sales_goals_id']."
            ";
        }

        if (count($updates)>0) {

            DB::update(implode(';', $updates), $multi=true);
        }
        return $data;
    }

    public static function get_selasmen() {

        return DB::select(
            "
                SELECT
                    salesmen.salesman_id, salesmen.salesman_name
                FROM salesmen
            "
        );
    }

    public static function get_sales_goals($filter = null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    sales_goals.sales_goals_id, sales_goals.salesman_id, salesmen.salesman_name,
                    warehouses.warehouse_name, sales_goals.warehouse_id, sales_goals.created_at, sales_goals.updated_at,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM sales_goals
                LEFT JOIN warehouses ON warehouses.warehouse_id = sales_goals.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id = sales_goals.salesman_id
                LEFT JOIN status_descriptions ON status_descriptions.status = sales_goals.status
                WHERE $where
            "
        );
    }

    public static function get_sales_products($sales_goals_id, $filter = null) {

        $where = self::get_filter_query($filter);
        $order = "sales_goals_products.max_stock DESC";

        return DB::select(
            "
                SELECT
                   sales_goals_products.sales_goals_product_id, products.product_id, products.product_description,
                   sales_goals_products.min_stock, sales_goals_products.max_stock, sales_goals_products.goal
                FROM sales_goals_products
                LEFT JOIN products ON products.product_id=sales_goals_products.product_id
                LEFT JOIN sales_goals ON sales_goals.sales_goals_id=sales_goals_products.sales_goals_id
                LEFT JOIN warehouses ON warehouses.warehouse_id=sales_goals.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id=sales_goals.salesman_id
                WHERE sales_goals_products.sales_goals_id=$sales_goals_id AND $where
                ORDER BY $order
            "
        );
    }

    public static function gel_sales_goals_by_id($sales_goals_id) {
        return DB::select(
            "
                SELECT
                    sales_goals.sales_goals_id, sales_goals.salesman_id, salesmen.salesman_name,
                    warehouses.warehouse_id, warehouses.warehouse_name,
                    sales_goals.observations,
                    sales_goals.created_by, sales_goals.created_at, sales_goals.updated_at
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
                    '$salesman_id',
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

        $status = false;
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
           $status = DB::update(implode(';', $updates), $multi=true);
        }
        return $status;
    }

    public static function edit_sales_goals_update_stamps($sales_goals_id, $updated_by) {
        DB::update(
            "
                UPDATE sales_goals
                SET
                    updated_by = $updated_by,
                    updated_at = NOW()
                WHERE sales_goals_id = $sales_goals_id
            "
        );
    }

    public static function edit_sales_goals_delete_stamps($sales_goals_id, $deleted_by) {
        DB::update(
            "
                UPDATE sales_goals
                SET
                    deleted_by = $deleted_by,
                    deleted_at = NOW(),
                    status = 1
                WHERE sales_goals_id = $sales_goals_id
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";
        if ($filter != null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'AD01':
                    $where .= "
                    ";
                break;

                case 'AX01':
                    $where .= "
                    ";
                break;

                default:
                    $where .= "
                        AND warehouses.manager=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['salesmen']) && count($filter['salesmen']) > 0) {
                $where .= " AND salesmen.salesman_id IN ('".implode("','", $filter['salesmen'])."')";
            }

            if (isset($filter['warehouses']) && count($filter['warehouses']) > 0) {
                $where .= " AND warehouses.warehouse_id IN (".implode(',', $filter['warehouses']).")";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND sales_goals.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['keyword']) && $filter['keyword'] != "") {
                $where .= "
                    AND (
                        products.product_id LIKE '%".strtoupper($filter['keyword'])."%'
                        OR
                        LOWER(products.product_description) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
        }
        return $where;
    }
}
?>