<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class StocksModel {

    public static function get_mng_template($order_id, $products): array {

        return [
            'filename' => 'PEDIDO_'.$order_id,
            'data' => $products,
            'settings' => [
                'title' => "A1:Y1",
                'number' => "R:X",
                'columns'=> [
                    ['id'=>'A', 'title'=>'DOCRESPAL2.N15', 'type'=>'n', 'default'=>'0'],
                    ['id'=>'B', 'title'=>'VINCULADO.C15', 'type'=>'s', 'field'=>'client'],
                    ['id'=>'C', 'title'=>'SUCVIN.C3', 'type'=>'s', 'default'=>'.'],
                    ['id'=>'D', 'title'=>'FORMAPAGO.C10', 'type'=>'s', 'default'=>'0101'],
                    ['id'=>'E', 'title'=>'PLAZO.N10', 'type'=>'n', 'default'=>'0'],
                    ['id'=>'F', 'title'=>'FECHAENT.C10', 'type'=>'s', 'field'=>'order_date'],
                    ['id'=>'G', 'title'=>'VENDEDOR.C5', 'type'=>'s', 'default'=>'.'],
                    ['id'=>'H', 'title'=>'CCOSTO.C10', 'type'=>'s', 'default'=>'RO'],
                    ['id'=>'I', 'title'=>'SUCURS.C5', 'type'=>'s', 'default'=>'.'],
                    ['id'=>'J', 'title'=>'DESTINO.C10', 'type'=>'s', 'default'=>'.'],
                    ['id'=>'K', 'title'=>'COBRADOR.C5', 'type'=>'s', 'default'=>'.'],
                    ['id'=>'L', 'title'=>'ZONA.C5', 'type'=>'s', 'default'=>'999  '],
                    ['id'=>'M', 'title'=>'CATALOGO.C5', 'type'=>'s', 'field'=>'catalog_id'],
                    ['id'=>'N', 'title'=>'BODEGA.C5', 'type'=>'s', 'default'=>'RO03'],
                    ['id'=>'O', 'title'=>'PRODUCTO.C15', 'type'=>'s', 'field'=>'product_id'],
                    ['id'=>'P', 'title'=>'LOTEPRO.C12', 'type'=>'s', 'default'=>'.'],
                    ['id'=>'Q', 'title'=>'UNIMED.C4', 'type'=>'s', 'field'=>'unit'],
                    ['id'=>'R', 'title'=>'CANTIDAD.N15', 'type'=>'n', 'field'=>'requested'],
                    ['id'=>'S', 'title'=>'CANTI2.N16', 'type'=>'n', 'default'=>'0'],
                    ['id'=>'T', 'title'=>'PRECIOBASE.N15', 'type'=>'n', 'field'=>'price'],
                    ['id'=>'U', 'title'=>'DCTO1.N7', 'type'=>'n', 'default'=>'0'],
                    ['id'=>'V', 'title'=>'DCTO2.N7', 'type'=>'n', 'default'=>'0'],
                    ['id'=>'W', 'title'=>'DCTO4.N15', 'type'=>'n', 'default'=>'0'],
                    ['id'=>'X', 'title'=>'PRECIOVTA.N15', 'type'=>'n', 'field'=>'price'],
                    ['id'=>'Y', 'title'=>'DETALLE.C100', 'type'=>'s', 'default'=>'.']
                ],
            ]
        ];
    }
    public static function add_stocks($salesman_id, $warehouse_id, $created_by, $stocks) {

        $status = DB::insert(
            "
                INSERT INTO stocks(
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

            $request = DB::select("SELECT MAX(stocks_id) as stocks_id from stocks");
            $inserts = [];

            foreach($stocks['min_stock'] as $product_id => $min_stock) {

                $max_stock = $stocks['max_stock'][$product_id];
                $goal = $stocks['goals'][$product_id];

                if($min_stock != 0 || $max_stock != 0 || $goal != 0) {
                    $inserts[] = "
                        (
                            ". $request[0]['stocks_id'].",
                            '" . $product_id . "',
                            $min_stock,
                            $max_stock,
                            $goal,
                            0
                        )
                        ";
                }
            }

            if (count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO stock_products (
                            stocks_id,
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

    public static function add_stocks_product($stocks_id, $product_id, $min_stock, $max_stock, $goal, $suggested_goal) {
        DB::insert(
            "
                INSERT INTO stock_products (
                    stocks_id,
                    product_id,
                    min_stock,
                    max_stock,
                    goal,
                    suggested_goal
                )
                VALUES (
                    $stocks_id,
                    '" . $product_id . "',
                    $min_stock,
                    $max_stock,
                    $goal,
                    $suggested_goal
                )
            "
        );
    }

    public static function add_stock_order($created_by, $warehouse_id, $catalog_id, $order_date, $details, $requested) {

        $creation_date = date('Y-m-d H:i:s');

        DB::insert(
            "
                INSERT INTO stock_orders (
                    warehouse_id,
                    catalog_id,
                    order_date,
                    details,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $warehouse_id,
                    '$catalog_id',
                    '$order_date',
                    '".htmlentities($details)."',
                    $created_by,
                    '$creation_date',
                    3
                )
            "
        );

        $order_id = DB::select("SELECT MAX(order_id) AS order_id FROM stock_orders WHERE creation_date='$creation_date'")[0]['order_id'] ?? null;

        if ($order_id!=null) {
            $inserts = [];
            foreach ($requested as $product_id=>$quantity) {
                if ($quantity>0) {
                    $inserts[] = "
                        ($order_id, '".trim($product_id)."', $quantity, 2)
                    ";
                }
            }
            if (count($inserts)>0) {
                DB::insert(
                    "
                        INSERT IGNORE INTO stock_order_products (
                            order_id,
                            product_id,
                            requested,
                            status
                        )
                        VALUES ".implode(',', $inserts)."
                    ",
                    $multi=true
                );
            }
        }
    }

    public static function edit_stock_products($stocks_id, $stock_products) {

        $status = false;
        $inserts = [];
        $updates = [];

        foreach($stock_products as $product) {
            if (isset($product['stocks_product_id']) && $product['stocks_product_id'] != "") {
                $updates[] =
                "
                    UPDATE IGNORE stock_products
                    SET
                        min_stock = ".intval($product['min_stock']).",
                        max_stock = ".intval($product['max_stock']).",
                        goal = ".intval($product['goal']).",
                        suggested_goal = ".intval($product['suggested_goal'])."
                    WHERE stocks_product_id = " . $product['stocks_product_id'] . "
                ";
            }
            else {
                if($product['min_stock'] != 0 || $product['max_stock']  != 0 || $product['goal'] != 0 || $product['suggested_goal']) {
                    $inserts[] = "
                        (
                            $stocks_id,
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
                    INSERT INTO stock_products (
                        stocks_id,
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

    public static function edit_goal_product($stocks_id , $stocks_product) {
        $stocks_product_id = $stocks_product['stocks_product_id'];
        if ($stocks_product_id != "") {
            DB::update(
                "
                    UPDATE stock_products
                    SET
                        goal = " . $stocks_product['suggested_goal'] . ",
                        suggested_goal = 0
                    WHERE stocks_product_id = $stocks_product_id
                "
            );
        } else {
            if ($stocks_product['suggested_goal'] != 0) {
                self::add_stocks_product(
                    $stocks_id,
                    $stocks_product['product_id'],
                    $stocks_product['min_stock'],
                    $stocks_product['max_stock'],
                    $stocks_product['goal'],
                    0
                );
            }
        }
    }

    public static function update_stamps($stocks_id, $updated_by) {

        DB::update(
            "
                UPDATE stocks
                SET
                    updated_by = $updated_by,
                    update_date = NOW()
                WHERE stocks_id = $stocks_id
            "
        );
    }

    public static function update_delete_stamps($stocks_id, $deleted_by) {

        return DB::update(
            "
                UPDATE stocks
                SET
                    deleted_by = $deleted_by,
                    delete_date = NOW(),
                    status = 1
                WHERE stocks_id = $stocks_id
            "
        );
    }

    public static function sync_manager_goals($sales_goal) {

        $goal_id = $sales_goal['stocks_id'];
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
                    INSERT INTO stock_products (
                        stocks_id,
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

    public static function get_salesmen($filter=null) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                    break;

                case 'PR01':
                    $where .= "
                    ";
                    break;

                case 'AX02':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND (
                            salesmen.account_id=".$filter['user_id']." OR
                            salesmen.salesman_id='.'
                        )
                    ";
                    break;
            }
        }

        return DB::select(
            "
                SELECT salesmen.salesman_id, salesmen.salesman_name
                FROM salesmen
                WHERE $where
            "
        );
    }

    public static function get_group_filter() {

        return [
            ['id'=>'products.product_id', 'name'=>'Agrupar por producto'],
            ['id'=>'products.product_id, stocks.stock_id', 'name'=>'Agrupar por objetivos']
        ];
    }

    public static function merge_order_stocks(array $products, array $stocks, $filter=null): array|null {

        foreach ($products as $i=>$product) {
            if ($filter['group']=='products.product_id') {
                $saldo = $stocks["'".$product['product_id']."'"]['saldo'] ?? 0;
                $products[$i]['stock'] = (is_array($saldo) ? array_sum($saldo) : $saldo) ?? 0;
                $products[$i]['required'] = $products[$i]['stock'] < $product['min_stock'] ? ($product['max_stock'] - $products[$i]['stock']) : 0;
            }
            else {
                $products[$i]['stock'] = $stocks["'".$product['product_id']."'"]["'".$product['warehouse_reference']."'"]['saldo'] ?? 0;
                $products[$i]['required'] = $products[$i]['stock'] < $product['min_stock'] ? ($product['max_stock'] - $products[$i]['stock']) : 0;
            }
        }
        uasort($products, function ($a, $b) {
            if ($a['required'] == $b['required']) { return 0; }
            return ($a['required'] > $b['required']) ? -1 : 1;
        });
        return $products;
    }

    public static function pg_get_stocks($warehouses, $filter=null) {

        $products = [];
        if ($warehouses!=null) {
            foreach ($warehouses as $warehouse) {
                if ($filter['group']=='products.product_id') {
                    $products = array_merge_recursive(
                        $products,
                        PG::query(
                            "
                                SELECT TRIM(pbdproduct) AS id, SUM(pbdexiste)::INTEGER AS saldo
                                FROM ".$warehouse['m_schema'].".probodega
                                WHERE pbdbodega='".$warehouse['warehouse_reference']."'
                                GROUP BY 1
                            ",
                            $warehouse['server'],
                            'INDEXED'
                        )
                    );
                }
                else {
                    $products = array_merge_recursive(
                        $products,
                        PG::query(
                            "
                                SELECT TRIM(pbdproduct) AS id1, TRIM(pbdbodega) AS id2, SUM(pbdexiste)::INTEGER AS saldo
                                FROM ".$warehouse['m_schema'].".probodega
                                WHERE pbdbodega='".$warehouse['warehouse_reference']."'
                                GROUP BY 1, 2
                            ",
                            $warehouse['server'],
                            'DUALINDEXED'
                        )
                    );
                }
            }
        }
        /*if (isset($filter['stocks_id']) && $filter['stocks_id']!='') {
            $where .= " AND (stock_products.stocks_id=".$filter['stocks_id']." OR stock_products.stocks_id IS NULL)";
        }*/

        return $products;
    }

    public static function get_warehouses_used($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    DISTINCT(warehouses.warehouse_reference), warehouses.warehouse_name, server, m_schema, m_empresa
                FROM products
                LEFT JOIN stock_products ON stock_products.product_id=products.product_id
                LEFT JOIN stocks ON stocks.stock_id=stock_products.stock_id
                LEFT JOIN product_lines ON product_lines.line_id=products.line_id
                LEFT JOIN warehouses ON warehouses.warehouse_id=stocks.warehouse_id
                LEFT JOIN product_prices ON product_prices.product_id=products.product_id
                LEFT JOIN salesmen ON salesmen.salesman_id=stocks.salesman_id
                LEFT JOIN user_accounts AS created ON created.user_data_id=stocks.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_data_id=stocks.updated_by
                WHERE $where
            "
        );
    }

    public static function get_stock_order($order_id) {

        $where = "stock_orders.order_id=$order_id";

        return DB::select(
            "
                SELECT
                    stock_orders.order_id,
                    stock_orders.order_date, stock_orders.catalog_id, stock_orders.details,
                    warehouses.warehouse_id, warehouses.warehouse_reference, warehouses.warehouse_name,
                    user_accounts.username AS created_by, stock_orders.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM stock_orders
                LEFT JOIN warehouses ON warehouses.warehouse_id=stock_orders.warehouse_id
                LEFT JOIN user_accounts ON user_accounts.user_id=stock_orders.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=stock_orders.status
                WHERE $where
            "
        );
    }

    public static function get_stock_orders($filter=null) {

        $where = "stock_orders.status=3";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                    break;

                case 'PR01':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND warehouses.manager=".$filter['user_id']."
                    ";
                    break;
            }
        }

        return DB::select(
            "
                SELECT
                    stock_orders.order_id,
                    stock_orders.order_date,
                    warehouses.warehouse_id, warehouses.warehouse_reference, warehouses.warehouse_name,
                    user_accounts.username AS created_by, stock_orders.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM stock_orders
                LEFT JOIN warehouses ON warehouses.warehouse_id=stock_orders.warehouse_id
                LEFT JOIN user_accounts ON user_accounts.user_id=stock_orders.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=stock_orders.status
                WHERE $where
            "
        );
    }

    public static function get_order_products($order_id) {

        $where = "stock_order_products.order_id=$order_id";

        return DB::select(
            "
                SELECT
                    stock_order_products.order_id,
                    stock_orders.order_date, stock_orders.catalog_id, '900485012' AS client,
                    products.product_id, products.product_description,
                    products.section,
                    product_lines.line_id, product_lines.line_name,
                    CONCAT(product_lines.line_id, ' - ', product_lines.line_name) AS line,
                    IFNULL(product_prices.unit, 'UND') AS unit, IFNULL(product_prices.price, 0) AS price,
                    stock_order_products.requested,
                    stock_order_products.status
                FROM stock_order_products
                LEFT JOIN stock_orders ON stock_orders.order_id=stock_order_products.order_id
                LEFT JOIN products ON products.product_id=stock_order_products.product_id
                LEFT JOIN product_lines ON product_lines.line_id=products.line_id
                LEFT JOIN product_prices ON (product_prices.catalog_id, product_prices.product_id)=(stock_orders.catalog_id, stock_order_products.product_id)
                WHERE $where
            "
        );
    }

    public static function get_stocks($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    stocks.stocks_id, stocks.salesman_id, salesmen.salesman_name,
                    warehouses.warehouse_name, stocks.warehouse_id, stocks.creation_date, stocks.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM stocks
                LEFT JOIN warehouses ON warehouses.warehouse_id = stocks.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id = stocks.salesman_id
                LEFT JOIN status_descriptions ON status_descriptions.status = stocks.status
                WHERE $where
            "
        );
    }

    public static function get_stock_products($filter=null) {

        $where = self::get_filter_query($filter);

        $order = $filter['order'] ?? "products.product_description";
        $group = $filter['group'] ?? "products.product_id, warehouses.warehouse_id";

        return DB::select(
            "
                SELECT
                   stock_products.product_id,
                   products.product_id, products.product_description,
                   products.section,
                   product_lines.line_id, product_lines.line_name,
                   stocks.stock_id, stocks.salesman_id,
                   salesmen.salesman_name,
                   warehouses.warehouse_id, warehouses.warehouse_reference, warehouses.warehouse_name,
                   product_prices.price, product_prices.unit,
                   created.username AS created_by, stocks.creation_date,
                   updated.username AS updated_by, stocks.update_date,
                   IFNULL(SUM(stock_products.min_stock), 0) AS min_stock,
                   IFNULL(SUM(stock_products.max_stock), 0) AS max_stock,
                   2 AS status
                FROM products
                LEFT JOIN product_lines ON product_lines.line_id=products.line_id
                LEFT JOIN stock_products ON stock_products.product_id=products.product_id
                LEFT JOIN stocks ON stocks.stock_id=stock_products.stock_id
                LEFT JOIN warehouses ON warehouses.warehouse_id=stocks.warehouse_id
                LEFT JOIN product_prices ON product_prices.product_id=products.product_id
                LEFT JOIN salesmen ON salesmen.salesman_id=stocks.salesman_id
                LEFT JOIN user_accounts AS created ON created.user_id=stocks.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=stocks.updated_by
                WHERE $where
                GROUP BY $group
                ORDER BY $order
            "
        );
    }

    public static function get_stocks_by_id($stocks_id) {

        return DB::select(
            "
                SELECT
                    stocks.stocks_id, stocks.salesman_id, salesmen.salesman_name,
                    warehouses.warehouse_id, warehouses.warehouse_reference, warehouses.warehouse_name, stocks.created_by,
                    stocks.creation_date, stocks.update_date
                FROM stocks
                LEFT JOIN warehouses ON warehouses.warehouse_id = stocks.warehouse_id
                LEFT JOIN salesmen ON salesmen.salesman_id = stocks.salesman_id
                WHERE stocks_id = $stocks_id
            "
        );
    }

    public static function get_filter_query($filter): string {

        $where = "1";

        if ($filter!=null) {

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

                case 'AX02':
                    $where .= "
                    ";
                    break;

                case 'MK01':
                    $where .= "
                    ";
                    break;

                case 'PR01':
                    $where .= "
                    ";
                    break;

                case 'CL01':
                    $where .= "
                        AND warehouses.manager=".$filter['user_id']."
                    ";
                    break;
                case 'VD03':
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

            if (isset($filter['stocks_id']) && $filter['stocks_id']!='') {
                $where .= " AND (stock_products.stocks_id=".$filter['stocks_id']." OR stock_products.stocks_id IS NULL)";
            }

            /*if (isset($filter['salesmen']) && count($filter['salesmen']) > 0) {
                $where .= " AND salesmen.salesman_id IN ('".implode("','", $filter['salesmen'])."')";
            }*/

            if (isset($filter['warehouses']) && count($filter['warehouses']) > 0) {
                $where .= " AND warehouses.warehouse_id IN (".implode(',', $filter['warehouses']).")";
            }

            if (isset($filter['catalog']) && $filter['catalog']!=null) {
                $where .= " AND product_prices.catalog_id='".$filter['catalog']."'";
            }

            if (isset($filter['lines']) && count($filter['lines'])>0) {
                $where .= " AND products.line_id IN (".implode(',', $filter['lines']).")";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND stocks.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['status_product']) && $filter['status_product']!=null) {
                $where .= " AND products.status IN (".implode(',', $filter['status_product']).")";
            }

            if (isset($filter['product_id']) && $filter['product_id']!='') {
                $where .= " AND products.product_id='".$filter['product_id']."'";
            }

            if (isset($filter['product']) && $filter['product'] != "") {
                $where .= "
                    AND (
                        products.product_id LIKE '%".strtoupper($filter['product'])."%'
                        OR
                        LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'
                    )
                ";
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

    public static function get_default_filter($path, $filter, $session) {

        $filter['salesman']     = isset($session[$path]['filter']['salesman'])      ? $session[$path]['filter']['salesman']     : '';
        $filter['product']      = isset($session[$path]['filter']['product'])       ? $session[$path]['filter']['product']      : '';
        $filter['lines']        = isset($session[$path]['filter']['lines'])         ? $session[$path]['filter']['lines']        : ["'02'", "'20'", "'27'", "'29'", "'33'", "'40'"];
        $filter['warehouses']   = isset($session[$path]['filter']['warehouses'])    ? $session[$path]['filter']['warehouses']   : [];
        $filter['catalog']      = isset($session[$path]['filter']['catalog'])       ? $session[$path]['filter']['catalog']      : '017';
        $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [1, 2];
        $filter['group']        = isset($session[$path]['filter']['group'])         ? $session[$path]['filter']['group']        : 'products.product_id';

        if (in_array($filter['user_role'], ['CL01'])) {
            $filter['order'] = 'stock_products.max_stock DESC';
        }

        return $filter;
    }
}
?>