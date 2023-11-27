<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Products.php");
        include_once("./Models/PotRequests.php");
        include_once("./Views/PotRequests.php");
        include_once("./Models/PotDeliveries.php");
        include_once("./Views/PotDeliveries.php");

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
                
                case 'page':
                    $_SESSION[$appname][$path]['page'] = $paths[3];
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
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {

                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['department'] = array(2,3,4,5);

                        $zone_id = explode('%', $paths[4])[0];
                        $delivery = PotDeliveriesModel::get_delivery(array($paths[3], $zone_id))[0];
                        $workers = WorkersModel::get_workers($filter);
                        $zones = PotRequestsModel::get_zones(null);

                        PotDeliveriesViews::open_container($home, $path, $group, $title);
                        PotDeliveriesViews::form_edit_delivery($path,$delivery, $zones, $workers);
                        PotDeliveriesViews::close_container();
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
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';

            $deliveries = PotDeliveriesModel::get_deliveries($filter);
            
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $deliveries);
            $paged_deliveries = $paginator['slice'];

            PotDeliveriesViews::open_container($home, $path, $group, $title);
            PotDeliveriesViews::form_filter($path, $filter);
            PotDeliveriesViews::list_deliveries($path, $paged_deliveries, $actions);
            PotDeliveriesViews::form_pagination($path, $paginator);
            PotDeliveriesViews::close_container();
        }

        return PotDeliveriesViews::output(true);
    }
}
?>