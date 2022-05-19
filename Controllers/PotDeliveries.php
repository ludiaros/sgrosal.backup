<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Products.php");
        include_once("./Models/PotRequests.php");
        include_once("./Views/PotRequests.php");
        include_once("./Models/PotDeliveries.php");
        include_once("./Views/PotDeliveries.php");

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

                case 'deliver':
                    if (isset($_POST['action'])) {
                        PotDeliveriesModel::add_delivery(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['product_id'],
                            $_POST['zone_id'],
                            $_POST['destination_zone'],
                            $_POST['worker_id'],
                            $_POST['delivered'],
                            $_POST['observations']
                        );
                    }
                    else {
                        $_SESSION[$appname][$path]['filter']['delivery'] = array($paths[3], urldecode($paths[4]));
                    echo "<script>window.location.href = '$path';</script>";
                    }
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

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-1 months"));
            $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

            $filter['department'] = array(2,3,4,5);
            $workers = WorkersModel::get_workers($filter);

            $zones = PotRequestsModel::get_zones(null);

            $filter['status'] = array();
            $deliveries = PotDeliveriesModel::get_deliveries($filter);

            $filter['delivery'] = isset($session[$path]['filter']['delivery']) ? $session[$path]['filter']['delivery'] : null;
            $delivery = ($filter['delivery']!=null ? PotDeliveriesModel::get_delivery($filter['delivery'])[0] : null);

            PotDeliveriesViews::open_container($title);
            //PotDeliveriesViews::menu_steps($path, $code);
            PotDeliveriesViews::form_filter($path, $filter);
            PotDeliveriesViews::list_deliveries($path, $workers, $zones, $deliveries, $delivery, $actions);
            PotDeliveriesViews::close_container();

            unset($_SESSION[$appname][$path]['filter']['delivery']);
        }

        return PotDeliveriesViews::output(true);
    }
}
?>