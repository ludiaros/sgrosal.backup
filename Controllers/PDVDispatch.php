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
                        if ($_POST['route_name']!="" && count($_POST['referrals'])>0) {
                            PDVDispatchModel::add_route(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['dispatch_date'],
                                $_POST['route_name'],
                                $_POST['referrals'],
                                $_POST['zones'],
                                $_POST['positions']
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

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'));
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['dispatch_date'] = isset($session[$path]['filter']['dispatch_date']) ? $session[$path]['filter']['dispatch_date'] : date('Y-m-d');
            $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d');
            $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['not_routed'] = isset($session[$path]['filter']['not_routed']) ? $session[$path]['filter']['not_routed'] : true;
            $filter['position'] = isset($session[$path]['filter']['position']) ? $session[$path]['filter']['position'] : array('CONDUCTOR', 'TRACTORISTA');
            $filter['order_by'] = isset($session[$path]['filter']['order_by']) ? $session[$path]['filter']['order_by'] : "clients.zone_id ASC, clients.route_order ASC";

            $referrals = ReferralsModel::get_referrals($filter);
            $routes = PDVDispatchModel::get_routes($filter);
            $vehicles = PDVDispatchModel::get_vehicles();
            $workers = WorkersModel::get_workers($filter);

            PDVDispatchViews::open_container($home, $path, $group, $title);
            PDVDispatchViews::form_actions($path, $actions);
            PDVDispatchViews::form_filter($path, $filter);
            PDVDispatchViews::list_referrals_and_routes($path, $filter, $referrals, $routes, $vehicles, $workers, $actions);
            PDVDispatchViews::close_container();
        }

        return PDVDispatchViews::output(true);
    }
}
?>
