<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Orders.php");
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

                case 'export':
                    /*if (isset($paths[3])) {
                        $payroll = OrdersModel::get_payroll($paths[3]);
                        OrdersModel::export_liquidation($payroll[0]);
                        echo "<script>
                            window.location.href = '$path/../../".$payroll[0]['export_file']."';
                            setTimeout(function() { window.location.href = '$path'; }, 1000);
                        </script>";
                    }
                    echo "<script>window.location.href = '$path';</script>";*/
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

            $orders = OrdersModel::get_orders($filter);

            //$page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            //$paginator = Utilities::get_pagination($page, $pages, $orders);
            //$orders = $paginator['slice'];

            OrdersViews::open_container($home, $path, $group, $title);
            OrdersViews::form_actions($path, $actions);
            OrdersViews::form_filter($path, $filter);
            OrdersViews::list_orders($path, $orders, $actions);
            //OrdersViews::form_pagination($path, $paginator);
            OrdersViews::close_container();
        }

        return OrdersViews::output(true);
    }
}
?>