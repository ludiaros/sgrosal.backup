<?php
class Controller {

    public function __construct() {
    }

    public function start(string $home, array $module, array $paths, string $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/Products.php');
        include_once('./Models/Stocks.php');
        include_once('./Views/Stocks.php');

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];


        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'page':
                    $_SESSION[$appname][$path]['page'] = $paths[3];
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'add':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    break;

                case 'order':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            StocksModel::add_stock_order(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['warehouse_id'],
                                $_POST['catalog_id'],
                                $_POST['order_date'],
                                $_POST['details'],
                                $_POST['requested']
                            );
                            unset($_SESSION[$appname][$path]['resume']);
                            echo "<script>window.location.href = '$path/order';</script>";
                        }
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['resume']['warehouse_id'] = $_POST['warehouse_id'];
                            $_SESSION[$appname][$path]['resume']['catalog_id'] = $_POST['catalog_id'];
                            $_SESSION[$appname][$path]['resume']['order_date'] = $_POST['order_date'] ?? date('Y-m-d');
                            $_SESSION[$appname][$path]['resume']['details'] = $_POST['details'] ?? '';
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        if (isset($paths[3])) {
                            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                            switch ($paths[3]) {
                                case 'add':
                                    $resume = $_SESSION[$appname][$path]['resume'] ?? [];
                                    $warehouses = ProductsModel::get_warehouses($filter);
                                    $catalogs = ProductsModel::get_price_catalogs();
                                    $resume['warehouse_id'] = $resume['warehouse_id'] ?? $warehouses[0]['warehouse_id'];
                                    $resume['catalog_id'] = $resume['catalog_id'] ?? $catalogs[19]['catalog_id'];

                                    ProductsModel::update_prices($resume['catalog_id']);
                                    ProductsModel::sync_pg_products($_SESSION[$appname]['profile']['id']);

                                    $filter['warehouses'] = [$resume['warehouse_id']];
                                    $filter['catalog'] = $resume['catalog_id'];
                                    $filter['group'] = "products.product_id, stocks.stocks_id";
                                    $products = StocksModel::get_stock_products($filter);
                                    $used_warehouses = StocksModel::get_warehouses_used($filter);
                                    $stocks = StocksModel::pg_get_stocks($used_warehouses, $filter);

                                    StocksViews::open_container($home, $path, $group, $title);
                                    StocksViews::render(
                                        './stocks',
                                        'form_add_stock_order.html',
                                        ['path'=>$path, 'resume'=>$resume, 'warehouses'=>$warehouses, 'catalogs'=>$catalogs, 'products'=>$products, 'stocks'=>$stocks]
                                    );
                                    StocksViews::close_container();
                                    break;

                                case 'simulate':
                                    $resume = $_SESSION[$appname][$path]['resume'] ?? [];
                                    $warehouses = ProductsModel::get_warehouses($filter);
                                    $catalogs = ProductsModel::get_price_catalogs();
                                    $resume['warehouse_id'] = $resume['warehouse_id'] ?? $warehouses[0]['warehouse_id'];
                                    $resume['catalog_id'] = $resume['catalog_id'] ?? $catalogs[0]['catalog_id'];

                                    ProductsModel::update_prices($resume['catalog_id']);
                                    ProductsModel::sync_pg_products($_SESSION[$appname]['profile']['id']);

                                    $filter['warehouses'] = [$resume['warehouse_id']];
                                    $filter['catalog'] = $resume['catalog_id'];
                                    $filter['group'] = "products.product_id, stocks.stock_id";
                                    $used_warehouses = StocksModel::get_warehouses_used($filter);
                                    $products = StocksModel::get_stock_products($filter) ?? [];
                                    $stocks = StocksModel::pg_get_stocks($used_warehouses, $filter) ?? [];

                                    $products = StocksModel::merge_order_stocks($products, $stocks, $filter);

                                    StocksViews::open_container($home, $path, $group, $title);
                                    StocksViews::render(
                                        './stocks',
                                        'form_simulate_stock_order.html',
                                        ['path'=>$path, 'resume'=>$resume, 'warehouses'=>$warehouses, 'catalogs'=>$catalogs, 'products'=>$products, 'stocks'=>$stocks]
                                    );
                                    StocksViews::close_container();
                                    break;

                                default:
                                    $orders = StocksModel::get_stock_orders($filter);

                                    ProductsModel::sync_pg_products($_SESSION[$appname]['profile']['id']);
                                    $order = StocksModel::get_stock_order($paths[3])[0] ?? [];
                                    ProductsModel::update_prices($order['catalog_id']);
                                    $products = StocksModel::get_order_products($paths[3]);

                                    StocksViews::open_container($home, $path, $group, $title);
                                    StocksViews::render(
                                        './stocks',
                                        'form_stock_orders.html',
                                        ['path'=>$path, 'role'=>$filter['user_role'], 'orders'=>$orders, 'order'=>$order, 'products'=>$products]
                                    );
                                    StocksViews::close_container();

                                    if (isset($paths[4])) {
                                        if ($paths[4]=='print') {
                                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                                        }
                                        if ($paths[4]=='xls') {
                                            $_SESSION['export'] = StocksModel::get_mng_template($order['order_id'], $products);
                                            header("Location: $home/export/index.php?type=export");
                                        }
                                    }
                            }
                        }
                        else {
                            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                            $orders = StocksModel::get_stock_orders($filter);

                            StocksViews::open_container($home, $path, $group, $title);
                            StocksViews::render(
                                './stocks',
                                'form_stock_orders.html',
                                ['path'=>$path, 'role'=>$filter['user_role'], 'orders'=>$orders]
                            );
                            StocksViews::close_container();
                        }
                    }
                    break;

                case 'view':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['product_id'] = $paths[3];
                    $filter['group'] = "products.product_id, stocks.stocks_id";

                    $products = StocksModel::get_stock_products($filter) ?? [];

                    StocksViews::open_container($home, $path, $group, $title);
                    StocksViews::form_view_stock($path, $filter, $products);
                    StocksViews::close_container();
                    break;

                case 'delete':
                    /*StocksModel::update_delete_stamps(
                        $paths[3],
                        $_SESSION[$appname]['profile']['id']
                    );*/
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            unset($_SESSION[$appname][$path]['stocks']['stocks_products']);
            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter = StocksModel::get_default_filter($path, $filter, $session);

            $filter['line_options'] = ProductsModel::get_lines();
            $filter['warehouses_options'] = ProductsModel::get_warehouses();
            $filter['status_options'] = Utilities::get_status_descriptions('all');
            $filter['groups'] = StocksModel::get_group_filter();

            $products = StocksModel::get_stock_products($filter) ?? [];
            $warehouses = StocksModel::get_warehouses_used($filter);
            $stocks = StocksModel::pg_get_stocks($warehouses, $filter) ?? [];

            $products = StocksModel::merge_order_stocks($products, $stocks, $filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $products);
            $products = $paginator['slice'];

            StocksViews::open_container($home, $path, $group, $title);
            StocksViews::form_actions($path, $actions);
            StocksViews::form_filter($path, $filter);
            StocksViews::list_stocks($path, $filter['group'], $products, $actions);
            StocksViews::form_pagination($path, $paginator);
            StocksViews::close_container();
        }

        return StocksViews::output(true);
    }
}