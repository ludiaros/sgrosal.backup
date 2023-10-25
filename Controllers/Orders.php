<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Orders.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Utilities.php");
        include_once("./Views/Orders.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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

                case 'add':
                    if (isset($_POST['delete']) && $_POST['delete']!='') {
                        unset($_SESSION[$appname][$path]['order']['items'][$_POST['delete']]);
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if (isset($_POST['item_id']) && $_POST['item_id']!='') {
                                $_SESSION[$appname][$path]['order']['order_date'] = $_POST['order_date'];
                                $_SESSION[$appname][$path]['order']['department_id'] = $_POST['department_id'];
                                $_SESSION[$appname][$path]['order']['provider_id'] = $_POST['provider_id'];
                                $_SESSION[$appname][$path]['order']['provider_name'] = $_POST['provider_name'];
                                $_SESSION[$appname][$path]['order']['observations'] = $_POST['observations'];
                                $_SESSION[$appname][$path]['order']['items'][$_POST['item_id']]['item_id'] = $_POST['item_id'];
                                $_SESSION[$appname][$path]['order']['items'][$_POST['item_id']]['details'] = $_POST['details'];
                                $_SESSION[$appname][$path]['order']['items'][$_POST['item_id']]['quantity'] = $_POST['quantity'];
                            }
                            echo "<script>window.history.go(-1);</script>";
                        }
                        if ($_POST['action']=='CLEAR') {
                            unset($_SESSION[$appname][$path]['order']);
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                        if ($_POST['action']=='SAVE') {
                            if (count($_SESSION[$appname][$path]['order']['items'])>0) {
                                $status = OrdersModel::add_order(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['order_date'],
                                    $_POST['department_id'],
                                    $_POST['provider_id'],
                                    $_POST['observations'],
                                    $_SESSION[$appname][$path]['order']['items']
                                );
                                if ($status===true) {
                                    unset($_SESSION[$appname][$path]['order']);
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                                else {
                                    //ERROR MESSAGE
                                    echo "<script>window.history.go(-1);</script>";
                                }
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $requested = WorkersModel::get_worker($filter['user_id'])[0];

                        $departments = WorkersModel::get_departments();

                        //$filter['lines'] = ['25'];
                        $filter['status'] = ['2'];
                        $products = ProductsModel::get_products($filter, $mode='FIRSTCOLUMNASKEY');

                        $filter['provider'] = true;
                        $providers = WorkersModel::get_workers($filter);

                        $order = (isset($_SESSION[$appname][$path]['order']) ? $_SESSION[$appname][$path]['order'] : null);
                        $items = (isset($_SESSION[$appname][$path]['order']) ? $_SESSION[$appname][$path]['order']['items'] : []);

                        OrdersViews::open_container($home, $path, $group, $title);
                        OrdersViews::form_add_order($path, $order, $requested, $departments, $providers, $products, $items);
                        OrdersViews::close_container();
                    }
                    break;

                case 'review':
                    if (isset($_POST['action'])) {
                    }
                    else {
                        $order = OrdersModel::get_order($paths[3])[0];
                        $items = OrdersModel::get_order_items($paths[3]);

                        OrdersViews::open_container($home, $path, $group, $title);
                        OrdersViews::form_review_order($path, $order, $items);
                        OrdersViews::close_container();
                    }
                    break;

                case 'approve':
                    if (isset($_POST['approved']) && $_POST['approved']!=='' && $_POST['approved']>=0) {
                        $status = OrdersModel::approve_item(
                            $_POST['order_id'],
                            $_POST['product_id'],
                            $_POST['details'],
                            $_POST['approved']
                        );
                        if ($status===true) {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    //ERROR MESSAGE
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'quote':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            if ($_POST['price']) {
                                OrdersModel::add_product_quote(
                                    $_POST['order_id'],
                                    $_POST['product_id'],
                                    $_POST['details'],
                                    $_POST['provider'],
                                    $_POST['price'],
                                    $_POST['observations']
                                );
                            }
                        }
                        if ($_POST['action']=='ADD') {
                            OrdersViews::open_container($home, $path, $group, $title);
                            OrdersViews::post();
                            OrdersViews::close_container();
                        }
                    }
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'export':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='EXPORT') {
                            $order = OrdersModel::get_order($_POST['order_id'])[0];
                            $items = OrdersModel::get_order_items($_POST['order_id']);

                            /*OrdersViews::open_container($home, $path, $group, $title);
                            OrdersViews::pre($order);
                            OrdersViews::pre($items);
                            OrdersViews::close_container();*/
                            $filepath = OrdersModel::export_quote_format($order, $items);
                            echo "
                                <script>
                                    window.location.href = '$path/../../$filepath';
                                    setTimeout(function() { window.history.go(-1); }, 1000);
                                </script>
                            ";
                        }
                        if ($_POST['action']=='IMPORT') {
                            header('Access-Control-Allow-Origin: *');
                            $file = Utilities::save_file($_FILES['file']);
                            $items = OrdersModel::import_quote_format($file);
                            OrdersViews::open_container($home, $path, $group, $title);
                            OrdersViews::pre($items);
                            OrdersViews::close_container();
                        }
                    }
                    else {
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    break;

                case 'view':
                    /*if (isset($paths[3])) {
                        $payroll = OrdersModel::get_payroll($paths[3]);
                        $payroll_resume = OrdersModel::get_payroll_resume($paths[3]);

                        OrdersViews::open_container($home, $path, $group, $title);
                        OrdersViews::view_payroll($path, $payroll[0], $payroll_resume, $actions);
                        OrdersViews::close_container();
                    }*/
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime(date('Y-m-d').' -15 DAYS'));
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';
            $filter['department'] = isset($session[$path]['filter']['department'])  ? $session[$path]['filter']['department'] : null;
            $filter['status'] = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status'] : [190];

            $filter['status_options'] = Utilities::get_status_descriptions('orders');
            $filter['departments'] = WorkersModel::get_departments();

            $orders = OrdersModel::get_orders($filter);

            OrdersViews::open_container($home, $path, $group, $title);
            OrdersViews::form_actions($path, $actions);
            OrdersViews::form_filter($path, $filter);
            OrdersViews::list_orders($path, $orders, $actions);
            OrdersViews::close_container();
        }

        return OrdersViews::output(true);
    }
}
?>