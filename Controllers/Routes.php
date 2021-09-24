<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Clients.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Routes.php");
        include_once("./Views/Routes.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
                case 'filter':
                    if (isset($_POST['section'])) {
                        $_SESSION[$appname][$path]['filter']['section'] = $_POST['section'];
                    }
                    if (isset($_POST['worker_id'])) {
                        if (!isset($_SESSION[$appname][$path]['filter']['workers']) || !in_array($_POST['worker_id'], $_SESSION[$appname][$path]['filter']['workers'])) {
                            if ($_POST['worker_id']!="") {
                                $_SESSION[$appname][$path]['filter']['workers'][$_POST['worker_id']] = $_POST['worker_id'];
                            }
                        }
                    }
                    if (isset($_POST['delete'])) {
                        if (isset($_SESSION[$appname][$path]['filter']['workers']) || in_array($_POST['delete'], $_SESSION[$appname][$path]['filter']['workers'])) {
                            unset($_SESSION[$appname][$path]['filter']['workers'][$_POST['delete']]);
                        }
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']['workers']);
                        }
                        if ($_POST['action']=="SEARCH TASKS") {
                            $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword'];
                        }
                        if ($_POST['action']=="CLEAR TASKS") {
                            unset($_SESSION[$appname][$path]['filter']['keyword']);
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

                case 'delete':
                    RoutesModel::delete_route($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'enable':
                    RoutesModel::enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    RoutesModel::disable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $modules[$paths[0]]['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['referral_date'] = isset($session[$path]['filter']['referral_date']) ? $session[$path]['filter']['referral_date'] : date('Y-m-d');
            $filter['dispatch_date'] = isset($session[$path]['filter']['dispatch_date']) ? $session[$path]['filter']['dispatch_date'] : date('Y-m-d');
            $filter['not_routed'] = isset($session[$path]['filter']['not_routed']) ? $session[$path]['filter']['not_routed'] : true;
            $filter['order_by'] = isset($session[$path]['filter']['order_by']) ? $session[$path]['filter']['order_by'] : "clients.zone_id ASC, clients.route_order ASC";

            //$filter['status_options'] = Utilities::get_status_descriptions('dispatch');

            $referrals = ReferralsModel::get_referrals($filter);
            $routes = RoutesModel::get_routes($filter);

            RoutesViews::open_container($title);
            RoutesViews::form_actions($path, $actions);
            //RoutesViews::form_filter($path, $filter);
            RoutesViews::list_referrals_and_routes($path, $filter, $referrals, $routes, $actions);
            //RoutesViews::form_pagination($path);
            RoutesViews::close_container();
        }

        return RoutesViews::output(true);
    }
}
?>