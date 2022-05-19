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
        include_once("./Models/PotInventory.php");
        include_once("./Views/PotInventory.php");

        $path = $module['path'];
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

                case 'deliver':
                    if (isset($_POST['action'])) {
                        PotInventoryModel::add_delivery(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['product_id'],
                            $_POST['zone_id'],
                            $_POST['worker_id'],
                            $_POST['delivered'],
                            $_POST['observations']
                        );
                    }
                    else {
                        $_SESSION[$appname][$path]['filter']['delivery'] = array($paths[3], $paths[4]);
                    }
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

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-1 months"));
            $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

            $filter['department'] = array(2,3,4,5);
            $workers = WorkersModel::get_workers($filter);

            $filter['status'] = array();
            $inventory = PotInventoryModel::get_inventory($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $inventory);
            $paged_inventory = $paginator['slice'];

            PotInventoryViews::open_container($title);
            //PotInventoryViews::menu_steps($path, $code);
            PotInventoryViews::form_filter($path, $filter);
            PotInventoryViews::list_inventory($path, $paged_inventory, $actions);
            PotInventoryViews::form_pagination($path, $paginator);
            PotInventoryViews::close_container();
        }

        return PotInventoryViews::output(true);
    }
}
?>