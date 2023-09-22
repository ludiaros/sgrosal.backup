<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Clients.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/PDVDispatch.php");
        include_once("./Models/Workers.php");
        include_once("./Views/PDVDispatch.php");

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
                    if (isset($_POST['action'])) {
                        if (count($_POST['products'])>0) {
                            PDVDispatchModel::add_referral_partial(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['dispatch_date'],
                                $_POST['selected'],
                                $_POST['products'],
                                $_POST['details'],
                                $_POST['quantities']
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    break;

                case 'driver':
                    PDVDispatchModel::add_driver($_POST['route_id'], $_POST['plate'], $_POST['driver']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'delete':
                    PDVDispatchModel::delete_route($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['referral_date_ini']    = isset($session[$path]['filter']['referral_date_ini']) ?   $session[$path]['filter']['referral_date_ini']  : date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'));
            $filter['referral_date_end']    = isset($session[$path]['filter']['referral_date_end']) ?   $session[$path]['filter']['referral_date_end']  : date('Y-m-d');
            $filter['referral_type']        = isset($session[$path]['filter']['referral_type'])     ?   $session[$path]['filter']['referral_type']      : ['PR1'];
            $filter['referral_id']          = isset($session[$path]['filter']['referral_id'])       ?   $session[$path]['filter']['referral_id']        : '';

            $products = PDVDispatchModel::get_referral_items($filter);
            $routes = null;//PDVDispatchModel::get_routes($filter);
            $vehicles = null;//PDVDispatchModel::get_vehicles();
            $workers = null;//WorkersModel::get_workers($filter);

            PDVDispatchViews::open_container($home, $path, $group, $title);
            PDVDispatchViews::form_actions($path, $actions);
            PDVDispatchViews::form_filter($path, $filter);
            PDVDispatchViews::list_products_and_referrals($path, $filter, $products, $routes, $vehicles, $workers, $actions);
            PDVDispatchViews::close_container();
        }

        return PDVDispatchViews::output(true);
    }
}
?>
