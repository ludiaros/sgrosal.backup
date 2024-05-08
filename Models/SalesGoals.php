<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class SalesGoalsModel {

    public static function add_sales_goals($salesman_id, $warehouse_id, $created_by, $sales_goals) {

        $status = DB::insert(
            "
                INSERT INTO sales_goals(
                    salesman_id,
                    warehouse_id,
                    created_by,
                    creation_date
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

                $max_stock = $sales_goals['max_stock'][$product_id];
                $goal = $sales_goals['goals'][$product_id];
                $suggested_goal = $sales_goals['suggested_goal'][$product_id];

                if($min_stock != 0 || $max_stock != 0 || $goal != 0 || $suggested_goal != 0) {
                    $inserts[] = "
                        (
                            ". $request[0]['sales_goals_id'].",
                            '" . $product_id . "',
                            $min_stock,
                            $max_stock,
                            $goal,
                            $suggested_goal
                        )
                        ";
                }
            }

            if (count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO sales_goals_products (
                            sales_goals_id,
                            product_id,
                            min_stock,
                            max_stock,
                            goal,
                            suggested_goal
                        )
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
    }

    public static function add_sales_goals_product($sales_goals_id, $product_id, $min_stock, $max_stock, $goal, $suggested_goal) {
        DB::insert(
            "
                INSERT INTO sales_goals_products (
                    sales_goals_id,
                    product_id,
                    min_stock,
                    max_stock,
                    goal,
                    suggested_goal
                )
                VALUES (
                    $sales_goals_id,
                    '" . $product_id . "',
                    $min_stock,
                    $max_stock,
                    $goal,
                    $suggested_goal
                )
            "
        );
    }

    public static function edit_sales_goals_products($sales_goals_id, $sales_goals_products) {

        $status = false;
        $inserts = [];
        $updates = [];

        foreach($sales_goals_products as $product) {
            if (isset($product['sales_goals_product_id']) && $product['sales_goals_product_id'] != "") {
                $updates[] =
                "
                    UPDATE sales_goals_products
                    SET
                        min_stock = " . $product['min_stock'] . ",
                        max_stock = " . $product['max_stock'] . ",
                        goal = " . $product['goal'] . ",
                        suggested_goal = " . $product['suggested_goal'] ."
                    WHERE sales_goals_product_id = " . $product['sales_goals_product_id'] . "
                ";
            }
            else {
                if($product['min_stock'] != 0 || $product['max_stock']  != 0 || $product['goal'] != 0 || $product['suggested_goal']) {
                    $inserts[] = "
                        (
                            $sales_goals_id,
                            '" . $product['product_id'] . "',
                            '" . $product['min_stock'] . "',
                            '" . $product['max_stock'] . "',
                            '" . $product['goal'] . "',
                            '" . $product['suggested_goal'] . "'
                        )
                        ";
                }
            }
        }

        if (count($updates) > 0) {
            $status = DB::update(implode(';', $updates), $multi=true);
        }

        if (count($inserts)>0) {
            $status = DB::insert(
                "
                    INSERT INTO sales_goals_products (
                        sales_goals_id,
                        product_id,
                        min_stock,
                        max_stock,
                        goal,
                        suggested_goal
                    )
                    VALUES ".implode(',', $inserts)."
                "
            );
        }
        return $status;
    }

    public static function edit_goal_product($sales_goals_id , $sales_goals_product) {
        $sales_goals_product_id = $sales_goals_product['sales_goals_product_id'];
        if ($sales_goals_product_id != "") {
            DB::update(
                "
                    UPDATE sales_goals_products
                    SET
                        goal = " . $sales_goals_product['suggested_goal'] . ",
                        suggested_goal = 0
                    WHERE sales_goals_product_id = $sales_goals_product_id
                "
            );
        } else {
            if ($sales_goals_product['suggested_goal'] != 0) {
                self::add_sales_goals_product(
                    $sales_goals_id,
                    $sales_goals_product['product_id'],
                    $sales_goals_product['min_stock'],
                    $sales_goals_product['max_stock'],
                    $sales_goals_product['goal'],
                    0
                );
            }
        }
    }

    public static function update_stamps($sales_goals_id, $updated_by) {

        DB::update(
            "
                UPDATE sales_goals
                SET
                    updated_by = $updated_by,
                    update_date = NOW()
                WHERE sales_goals_id = $sales_goals_id
            "
        );
    }

    public static function update_delete_stamps($sales_goals_id, $deleted_by) {

        DB::update(
            "
                UPDATE sales_goals
                SET
                    deleted_by = $deleted_by,
                    delete_date = NOW(),
                    status = 1
                WHERE sales_goals_id = $sales_goals_id
            "
        );
    }

    public static function sync_manager_goals($sales_goal) {

        $goal_id = $sales_goal['sales_goals_id'];
        $warehouse_reference = $sales_goal['warehouse_reference'];

        $goals = PG::query(
            "
                SELECT
                    pbdproduct AS product_id,
                    pbdbodega AS warehouse_reference,
                    pbdstokmin AS min_stock,
                    pbdstokmax AS max_stock,
                    pbdrsvdo_e AS suggested_goal,
                    pbdrsvdo_s AS goal
                FROM manager_rosal.probodega
                WHERE pbdbodega='$warehouse_reference'
            "
        );

        $inserts = [];
        foreach ($goals as $goal) {
            $inserts[] = "
                ($goal_id, '".trim($goal['product_id'])."', ".$goal['min_stock'].", ".$goal['max_stock'].", ".$goal['goal'].", ".$goal['suggested_goal'].")
            ";
        }
        if (count($inserts)>0) {
            DB::insert(
                "
                    INSERT INTO sales_goals_products (
                        sales_goals_id,
                        product_id,
                        min_stock,
                        max_stock,
                        goal,
                        suggested_goal
                    )
                    VALUES ".implode(',', $inserts)."
                "
            );
        }

        return $goals;
    }

    public static function get_salesmen() {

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
                    warehouses.warehouse_name, sales_goals.warehouse_id, sales_goals.creation_date, sales_goals.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM sales_goals
                LEFT JOIN warehouses ON warehouses.warehouse_id = sales_goals.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id = sales_goals.salesman_id
                LEFT JOIN status_descriptions ON status_descriptions.status = sales_goals.status
                WHERE $where
            "
        );
    }

    public static function get_sales_products($filter=null) {

        $where = self::get_filter_query($filter);
        $order = $filter['order'] ?? "sales_goals_products.suggested_goal DESC";

        return DB::select(
            "
                SELECT
                   sales_goals_products.sales_goals_product_id,
                   products.product_id, products.product_description,
                   IFNULL(sales_goals_products.min_stock, 0) AS min_stock,
                   IFNULL(sales_goals_products.max_stock, 0) AS max_stock,
                   IFNULL(sales_goals_products.goal, 0) AS goal,
                   IFNULL(sales_goals_products.suggested_goal, 0) AS suggested_goal
                FROM products
                LEFT JOIN sales_goals_products ON TRIM(sales_goals_products.product_id)=TRIM(products.product_id)
                LEFT JOIN sales_goals ON sales_goals.sales_goals_id=sales_goals_products.sales_goals_id
                LEFT JOIN warehouses ON warehouses.warehouse_id=sales_goals.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id=sales_goals.salesman_id
                WHERE $where
                GROUP BY products.product_id
                ORDER BY $order
            "
        );
    }

    public static function get_sales_goals_by_id($sales_goals_id) {

        return DB::select(
            "
                SELECT
                    sales_goals.sales_goals_id, sales_goals.salesman_id, salesmen.salesman_name,
                    warehouses.warehouse_id, warehouses.warehouse_reference, warehouses.warehouse_name, sales_goals.created_by,
                    sales_goals.creation_date, sales_goals.update_date
                FROM sales_goals
                LEFT JOIN warehouses ON warehouses.warehouse_id = sales_goals.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id = sales_goals.salesman_id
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

            if (isset($filter['sales_goals_id']) && $filter['sales_goals_id']!='') {
                $where .= " AND (sales_goals_products.sales_goals_id=".$filter['sales_goals_id']." OR sales_goals_products.sales_goals_id IS NULL)";
            }

            /*if (isset($filter['salesmen']) && count($filter['salesmen']) > 0) {
                $where .= " AND salesmen.salesman_id IN ('".implode("','", $filter['salesmen'])."')";
            }*/

            if (isset($filter['warehouses']) && count($filter['warehouses']) > 0) {
                $where .= " AND warehouses.warehouse_id IN (".implode(',', $filter['warehouses']).")";
            }

            if (isset($filter['lines']) && count($filter['lines'])>0) {
                $where .= " AND products.line_id IN (".implode(',', $filter['lines']).")";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND sales_goals.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['status_product']) && $filter['status_product']!=null) {
                $where .= " AND products.status IN (".implode(',', $filter['status_product']).")";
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