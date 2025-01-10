<?php
class Controller {

    public function __construct() {
    }

    public function start(string $home, array $module, array $paths, string $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/Products.php');
        include_once('./Models/SalesGoals.php');
        include_once('./Views/SalesGoals.php');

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

                    $current_page = isset($_SESSION[$appname][$path]['sales_goals']['add_pages']['current_page']) ? $_SESSION[$appname][$path]['sales_goals']['add_pages']['current_page'] : 1;

                    if (isset($_POST['action'])) {

                        if ($_POST['action'] == "NEXT") {
                            $_SESSION[$appname][$path]['sales_goals']['add_pages']['current_page'] = $current_page + 1;
                            self::modify_sales_goals("ADD", $appname, $path);

                            $_SESSION[$appname][$path]['sales_goals']['resume']['salesman_id'] = $_POST['salesman_id'];
                            $_SESSION[$appname][$path]['sales_goals']['resume']['warehouse_id'] = $_POST['warehouse_id'];
                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if ($_POST['action'] == "BACK") {
                            self::modify_sales_goals("ADD", $appname, $path);
                            $_SESSION[$appname][$path]['sales_goals']['add_pages']['current_page'] = $current_page - 1;

                            $_SESSION[$appname][$path]['sales_goals']['resume']['salesman_id'] = $_POST['salesman_id'];
                            $_SESSION[$appname][$path]['sales_goals']['resume']['warehouse_id'] = $_POST['warehouse_id'];
                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if ($_POST['action'] == "SEARCH") {
                            self::modify_sales_goals("ADD", $appname, $path);
                            $_SESSION[$appname][$path]['sales_goals']['add_pages']['current_page'] = 1;

                            $_SESSION[$appname][$path]['sales_goals']['resume']['salesman_id'] = $_POST['salesman_id'];
                            $_SESSION[$appname][$path]['sales_goals']['resume']['warehouse_id'] = $_POST['warehouse_id'];

                            $_SESSION[$appname][$path]['filter_add']['keyword'] = $_POST['keyword'];
                            $_SESSION[$appname][$path]['filter_add']['lines'] = $_POST['lines'];
                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if ($_POST['action'] == "CLEAR") {
                            self::modify_sales_goals("ADD", $appname, $path);
                            $_SESSION[$appname][$path]['sales_goals']['add_pages']['current_page'] = 1;
                            unset($_SESSION[$appname][$path]['filter_add']);
                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if ($_POST['action'] == "SAVE") {
                            self::modify_sales_goals("ADD", $appname, $path);
                            $sales_goals = $_SESSION[$appname][$path]['sales_goals']['resume_sale_goals'];

                            if ($_POST['salesman_id'] != "Seleccione un vendedor" && $_POST['warehouse_id'] != "Seleccione una bodega") {

                                SalesGoalsModel::add_sales_goals(
                                    $_POST['salesman_id'],
                                    $_POST['warehouse_id'],
                                    $_SESSION[$appname]['profile']['id'],
                                    $sales_goals
                                );
                            }

                            $_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page'] = 1;
                            unset($_SESSION[$appname][$path]['sales_goals']['resume_sale_goals']);
                            unset($_SESSION[$appname][$path]['sales_goals']['resume']);
                            unset($_SESSION[$appname][$path]['filter_add']);
                            //echo "<script>window.location.href = '$path';</script>";
                        }

                    }
                    else {
                        $filter['lines'] = isset($_SESSION[$appname][$path]['filter_add']['lines'])   ? $_SESSION[$appname][$path]['filter_add']['lines'] : ["'02'", "'20'", "'27'", "'29'", "'33'", "'40'"];
                        $filter['status'] = [2];
                        $filter['keyword'] = isset($_SESSION[$appname][$path]['filter_add']['keyword']) ? $_SESSION[$appname][$path]['filter_add']['keyword'] : '';

                        $filter['line_options'] = ProductsModel::get_lines();

                        $products = ProductsModel::get_products($filter);
                        $products = is_array($products) ? $products : array();
                        $salesmen = SalesGoalsModel::get_salesmen($filter);
                        $warehouses = ProductsModel::get_warehouses($filter);

                        $_SESSION[$appname][$path]['sales_goals']['add_pages']['total'] = ceil(count($products)/100);
                        $_SESSION[$appname][$path]['sales_goals']['resume_sale_goals'] = isset($_SESSION[$appname][$path]['sales_goals']['resume_sale_goals']) ? $_SESSION[$appname][$path]['sales_goals']['resume_sale_goals'] : self::init_sales_goals($products);

                        $total_pages = isset($_SESSION[$appname][$path]['sales_goals']['add_pages']['total']) ? $_SESSION[$appname][$path]['sales_goals']['add_pages']['total'] : 0;
                        $sales_goals = $_SESSION[$appname][$path]['sales_goals']['resume_sale_goals'];
                        $resume = isset($_SESSION[$appname][$path]['sales_goals']['resume']) ? $_SESSION[$appname][$path]['sales_goals']['resume']: null;

                        $index_slice = ($current_page - 1) * 100;
                        $products = array_slice($products, $index_slice, 100);

                        SalesGoalsViews::open_container($home, $path, $group, $title);
                        SalesGoalsViews::form_add_sale_goal($path, $products, $salesmen, $warehouses, $resume, $sales_goals, $current_page, $total_pages, $filter);
                        SalesGoalsViews::close_container();
                    }
                    break;

                case 'list':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['salesmen'] = isset($session[$path]['filter']['salesmen']) ? $session[$path]['filter']['salesmen'] : array();
                    $filter['warehouses'] = isset($session[$path]['filter']['warehouses']) ? $session[$path]['filter']['warehouses'] : array();
                    $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [1, 2];

                    $filter['salesmen_options'] = SalesGoalsModel::get_salesmen();
                    $filter['warehouses_options'] = ProductsModel::get_warehouses($filter);
                    $filter['status_options'] = Utilities::get_status_descriptions('all');

                    $sales_goals = SalesGoalsModel::get_sales_goals($filter);

                    SalesGoalsViews::open_container($home, $path, $group, $title);
                    SalesGoalsViews::form_list_goals($path, $sales_goals, $actions);
                    SalesGoalsViews::close_container();
                    break;

                case 'order':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            SalesGoalsModel::add_stock_order(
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
                                    $filter['group'] = "products.product_id, sales_goals.sales_goals_id";
                                    $products = SalesGoalsModel::get_sales_goals_products($filter);
                                    $used_warehouses = SalesGoalsModel::get_warehouses_used($filter);
                                    $stocks = SalesGoalsModel::pg_get_stocks($used_warehouses, $filter);

                                    SalesGoalsViews::open_container($home, $path, $group, $title);
                                    SalesGoalsViews::render(
                                        './sales_goals',
                                        'form_add_stock_order.html',
                                        ['path'=>$path, 'resume'=>$resume, 'warehouses'=>$warehouses, 'catalogs'=>$catalogs, 'products'=>$products, 'stocks'=>$stocks]
                                    );
                                    SalesGoalsViews::close_container();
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
                                    $filter['group'] = "products.product_id, sales_goals.sales_goals_id";
                                    $used_warehouses = SalesGoalsModel::get_warehouses_used($filter);
                                    $products = SalesGoalsModel::get_sales_goals_products($filter) ?? [];
                                    $stocks = SalesGoalsModel::pg_get_stocks($used_warehouses, $filter) ?? [];

                                    $products = SalesGoalsModel::merge_order_stocks($products, $stocks, $filter);

                                    SalesGoalsViews::open_container($home, $path, $group, $title);
                                    SalesGoalsViews::render(
                                        './sales_goals',
                                        'form_simulate_stock_order.html',
                                        ['path'=>$path, 'resume'=>$resume, 'warehouses'=>$warehouses, 'catalogs'=>$catalogs, 'products'=>$products, 'stocks'=>$stocks]
                                    );
                                    SalesGoalsViews::close_container();
                                    break;

                                default:
                                    $orders = SalesGoalsModel::get_stock_orders($filter);

                                    ProductsModel::sync_pg_products($_SESSION[$appname]['profile']['id']);
                                    $order = SalesGoalsModel::get_stock_order($paths[3])[0] ?? [];
                                    ProductsModel::update_prices($order['catalog_id']);
                                    $products = SalesGoalsModel::get_stock_products($paths[3]);

                                    SalesGoalsViews::open_container($home, $path, $group, $title);
                                    SalesGoalsViews::render(
                                        './sales_goals',
                                        'form_stock_orders.html',
                                        ['path'=>$path, 'role'=>$filter['user_role'], 'orders'=>$orders, 'order'=>$order, 'products'=>$products]
                                    );
                                    SalesGoalsViews::close_container();

                                    if (isset($paths[4])) {
                                        if ($paths[4]=='print') {
                                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                                        }
                                        if ($paths[4]=='xls') {
                                            $_SESSION['export'] = SalesGoalsModel::get_mng_template($order['order_id'], $products);
                                            header("Location: $home/export/index.php?type=export");
                                        }
                                    }
                            }
                        }
                        else {
                            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                            $orders = SalesGoalsModel::get_stock_orders($filter);

                            SalesGoalsViews::open_container($home, $path, $group, $title);
                            SalesGoalsViews::render(
                                './sales_goals',
                                'form_stock_orders.html',
                                ['path'=>$path, 'role'=>$filter['user_role'], 'orders'=>$orders]
                            );
                            SalesGoalsViews::close_container();
                        }
                    }
                    break;

                case 'edit':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $current_page = isset($_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page']) ? $_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page'] : 1;

                    if (isset($_POST['ACCEPT'])) {

                        if ($_POST['sales_goals_products'][$_POST['ACCEPT']]['suggested_goal'] != 0) {
                            $_POST['sales_goals_products'][$_POST['ACCEPT']]['goal'] = $_POST['sales_goals_products'][$_POST['ACCEPT']]['suggested_goal'];
                            $_POST['sales_goals_products'][$_POST['ACCEPT']]['suggested_goal'] = 0;
                        }
                        self::modify_sales_goals("UPDATE", $appname, $path);
                        SalesGoalsModel::edit_goal_product(
                            $paths[3],
                            $_POST['sales_goals_products'][$_POST['ACCEPT']]
                        );

                        echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == "NEXT") {
                            $_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page'] = $current_page + 1;
                            self::modify_sales_goals("UPDATE", $appname, $path);
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if ($_POST['action'] == "BACK") {
                            $_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page'] = $current_page - 1;
                            self::modify_sales_goals("UPDATE", $appname, $path);
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if ($_POST['action'] == "SEARCH") {
                            self::modify_sales_goals("UPDATE", $appname, $path);
                            $_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page'] = 1;
                            $_SESSION[$appname][$path]['filter_update']['keyword'] = $_POST['keyword'];
                            $_SESSION[$appname][$path]['filter_update']['lines'] = $_POST['lines'];
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if ($_POST['action'] == "CLEAR") {
                            self::modify_sales_goals("UPDATE", $appname, $path);
                            $_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page'] = 1;
                            unset($_SESSION[$appname][$path]['filter_update']);
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if ($_POST['action'] == "UPDATE") {
                            self::modify_sales_goals("UPDATE", $appname, $path);
                            $sales_goals_products = $_SESSION[$appname][$path]['sales_goals']['sales_goals_products'];

                            $status = SalesGoalsModel::edit_sales_goals_products($paths[3],$sales_goals_products);
                            if ($status) {
                                SalesGoalsModel::update_stamps(
                                    $paths[3],
                                    $_SESSION[$appname]['profile']['id']
                                );
                            }

                            $_SESSION[$appname][$path]['sales_goals']['update_pages']['current_page'] = 1;
                            unset($_SESSION[$appname][$path]['sales_goals']['sales_goals_products']);
                            unset($_SESSION[$appname][$path]['filter_update']);
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                    }
                    else {
                        $filter['keyword'] = isset($_SESSION[$appname][$path]['filter_update']['keyword']) ? $_SESSION[$appname][$path]['filter_update']['keyword'] : '';
                        $filter['lines'] = isset($_SESSION[$appname][$path]['filter_update']['lines'])   ? $_SESSION[$appname][$path]['filter_update']['lines'] : ["'02'", "'20'", "'27'", "'29'", "'33'", "'40'"];
                        $filter['catalog'] = isset($_SESSION[$appname][$path]['filter']['catalog']) ? $_SESSION[$appname][$path]['filter']['catalog'] : '017';
                        $filter['roles'] = ['devel','AD01', 'AX01'];
                        $filter['status_product'] = [2];

                        $filter['line_options'] = ProductsModel::get_lines();
                        $filter['sales_goals_id'] = $paths[3];
                        $products = SalesGoalsModel::get_sales_goals_products($filter) ?? [];

                        $_SESSION[$appname][$path]['sales_goals']['sales_goals_products'] = isset($_SESSION[$appname][$path]['sales_goals']['sales_goals_products']) ? $_SESSION[$appname][$path]['sales_goals']['sales_goals_products'] : self::init_sales_goals_products($products);

                        $_SESSION[$appname][$path]['sales_goals']['update_pages']['total'] = ceil(count($products)/100);

                        $sales_goals = SalesGoalsModel::get_sales_goals_by_id($paths[3])[0];
                        $total_pages = isset($_SESSION[$appname][$path]['sales_goals']['update_pages']['total']) ? $_SESSION[$appname][$path]['sales_goals']['update_pages']['total'] : 0;
                        $sales_goals_products = $_SESSION[$appname][$path]['sales_goals']['sales_goals_products'];

                        $index_slice = ($current_page - 1) * 100;
                        $products = array_slice($products, $index_slice, 100);

                        SalesGoalsViews::open_container($home, $path, $group, $title);
                        SalesGoalsViews::form_edit_sales_goals($path,$paths[3], $products, $sales_goals, $sales_goals_products, $current_page, $total_pages, $filter);
                        SalesGoalsViews::close_container();
                    }
                    break;


                case 'view':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['product_id'] = $paths[3];
                    $filter['group'] = "products.product_id, sales_goals.sales_goals_id";

                    $products = SalesGoalsModel::get_sales_goals_products($filter) ?? [];

                    SalesGoalsViews::open_container($home, $path, $group, $title);
                    SalesGoalsViews::form_view_sale_goal($path, $filter, $products);
                    SalesGoalsViews::close_container();
                    break;

                case 'delete':
                    /*SalesGoalsModel::update_delete_stamps(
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

            unset($_SESSION[$appname][$path]['sales_goals']['sales_goals_products']);
            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['salesman']     = isset($session[$path]['filter']['salesman'])      ? $session[$path]['filter']['salesman']     : '';
            $filter['product']      = isset($session[$path]['filter']['product'])       ? $session[$path]['filter']['product']      : '';
            $filter['lines']        = isset($session[$path]['filter']['lines'])         ? $session[$path]['filter']['lines']        : ["'02'", "'20'", "'27'", "'29'", "'33'", "'40'"];
            $filter['warehouses']   = isset($session[$path]['filter']['warehouses'])    ? $session[$path]['filter']['warehouses']   : [];
            $filter['catalog']      = isset($session[$path]['filter']['catalog'])       ? $session[$path]['filter']['catalog']      : '017';
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [1, 2];
            $filter['group']        = isset($session[$path]['filter']['group'])         ? $session[$path]['filter']['group']        : 'products.product_id';

            $filter['line_options'] = ProductsModel::get_lines();
            $filter['warehouses_options'] = ProductsModel::get_warehouses();
            $filter['status_options'] = Utilities::get_status_descriptions('all');
            $filter['groups'] = SalesGoalsModel::get_group_filter();

            if (in_array($filter['user_role'], ['CL01'])) {
                $filter['order'] = 'sales_goals_products.min_stock DESC';
            }

            $goals = SalesGoalsModel::get_sales_goals_products($filter) ?? [];
            $warehouses = SalesGoalsModel::get_warehouses_used($filter);
            $stocks = SalesGoalsModel::pg_get_stocks($warehouses, $filter) ?? [];

            $goals = SalesGoalsModel::merge_order_stocks($goals, $stocks, $filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $goals);
            $goals = $paginator['slice'];

            SalesGoalsViews::open_container($home, $path, $group, $title);
            SalesGoalsViews::form_actions($path, $actions);
            SalesGoalsViews::render(
                '/sales_goals',
                'form_filter.html',
                ['path'=>$path, 'filter'=>$filter]
            );
            SalesGoalsViews::render(
                '/sales_goals',
                'list_sales_goals.html',
                ['path'=>$path, 'group'=>$filter['group'], 'goals'=>$goals, 'stocks'=>$stocks, 'actions'=>$actions]
            );
            SalesGoalsViews::form_pagination($path, $paginator);
            SalesGoalsViews::close_container();
        }

        return SalesGoalsViews::output(true);
    }

    private function init_sales_goals($products) {
        $sales_goals = array(
            'min_stock' => [],
            'max_stock' => [],
            'goals' =>  [],
        );

        foreach($products as $product) {
            $sales_goals['min_stock'][trim($product['product_id'])] = 0;
            $sales_goals['max_stock'][trim($product['product_id'])] = 0;
            $sales_goals['goals'][trim($product['product_id'])] = 0;
        }

        return $sales_goals;
    }

    private function init_sales_goals_products($products) {
        $sales_goals_products = array();
        foreach($products as $product) {
            $sales_goals_products[trim($product['product_id'])] = $product;
        }
        return $sales_goals_products;
    }

    private function modify_sales_goals($type, $appname, $path) {
        if ($type == "ADD") {

            if (isset($_POST['min_stock']) && isset($_POST['max_stock']) && isset($_POST['goals'])){
                $_SESSION[$appname][$path]['sales_goals']['resume_sale_goals'] = self::modify_array(
                    $_SESSION[$appname][$path]['sales_goals']['resume_sale_goals'],
                    array(
                        "min_stock" => $_POST['min_stock'],
                        "max_stock" => $_POST['max_stock'],
                        "goals" => $_POST['goals']
                    )
                );
            }
        } else if ($type == "UPDATE") {

            if (isset($_POST['sales_goals_products'])) {
                $_SESSION[$appname][$path]['sales_goals']['sales_goals_products'] = self::modify_array(
                    $_SESSION[$appname][$path]['sales_goals']['sales_goals_products'] ,
                    $_POST['sales_goals_products']
                );
            }
        }
    }

    private function modify_array($original_array , $modified_array) {
        return array_replace_recursive($original_array, $modified_array);
    }
}