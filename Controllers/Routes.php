<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Clients.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Routes.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Routes.php");

        $path = $module['path'];
        $title = $module['name'];
        $actions = $module['actions'];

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
                            RoutesModel::add_route(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['dispatch_date'],
                                $_POST['route_name'],
                                $_POST['referrals'],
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
                    RoutesModel::add_driver($_POST['route_id'], $_POST['plate'], $_POST['driver']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'delete':
                    RoutesModel::delete_route($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'enable':
                    RoutesModel::enable_account($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'disable':
                    RoutesModel::disable_account($paths[3]);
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

            //$filter['status_options'] = Utilities::get_status_descriptions('dispatch');

            $referrals = ReferralsModel::get_referrals($filter);
            $routes = RoutesModel::get_routes($filter);
            $vehicles = RoutesModel::get_vehicles();
            $workers = WorkersModel::get_workers($filter);

            RoutesViews::open_container($title);
            RoutesViews::form_actions($path, $actions);
            RoutesViews::form_filter($path, $filter);
            RoutesViews::list_referrals_and_routes($path, $filter, $referrals, $routes, $vehicles, $workers, $actions);
            //RoutesViews::form_pagination($path);
            RoutesViews::close_container();
        }

        return RoutesViews::output(true);
    }
}
?>
