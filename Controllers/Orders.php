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
                            $_SESSION[$appname][$path]['filter']['date_ini'] = $_POST['date_ini'];
                            $_SESSION[$appname][$path]['filter']['date_end'] = $_POST['date_end'];

                            if ($_POST['keyword']!='') { $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword']; }
                            if ($_POST['status']!='-') { $_SESSION[$appname][$path]['filter']['status'] = $_POST['status']; }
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
                                $_SESSION[$appname][$path]['order']['observations'] = $_POST['observations'];
                                $_SESSION[$appname][$path]['order']['items'][$_POST['item_id']]['item_id'] = $_POST['item_id'];
                                $_SESSION[$appname][$path]['order']['items'][$_POST['item_id']]['details'] = $_POST['details'];
                                $_SESSION[$appname][$path]['order']['items'][$_POST['item_id']]['quantity'] = $_POST['quantity'];
                            }
                            echo "<script>window.history.go(-1);</script>";
                        }
                        if ($_POST['action']=='CLEAR') {
                            unset($_SESSION[$appname][$path]['order']);
                            echo "<script>window.history.go(-1);</script>";
                        }
                        if ($_POST['action']=='SAVE') {
                            echo "<script>window.location.href = '$path';</script>";
                        }

                        /*if ($_POST['caller_id']!='') {
                            $status = OrdersModel::add_order(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['order_date'],
                                $_POST['department_id'],
                                $_POST['observations'],
                                $_SESSION[$appname][$path]['order']['products']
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
                        }*/
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['lines'] = ['22'];

                        $departments = WorkersModel::get_departments();
                        $products = ProductsModel::get_products($filter, $mode='FIRSTCOLUMNASKEY');
                        $order = (isset($_SESSION[$appname][$path]['order']) ? $_SESSION[$appname][$path]['order'] : null);
                        $items = (isset($_SESSION[$appname][$path]['order']) ? $_SESSION[$appname][$path]['order']['items'] : []);

                        OrdersViews::open_container($home, $path, $group, $title);
                        OrdersViews::form_add_order($path, $order, $departments, $products, $items);
                        OrdersViews::close_container();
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

            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';

            //$orders = OrdersModel::get_orders($filter);

            //$page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            //$paginator = Utilities::get_pagination($page, $pages, $orders);
            //$orders = $paginator['slice'];

            OrdersViews::open_container($home, $path, $group, $title);
            OrdersViews::form_actions($path, $actions);
            OrdersViews::form_filter($path, $filter);
            //OrdersViews::list_orders($path, $orders, $actions);
            //OrdersViews::form_pagination($path, $paginator);
            OrdersViews::close_container();
        }

        return OrdersViews::output(true);
    }
}
?>