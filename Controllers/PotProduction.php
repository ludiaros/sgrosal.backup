<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Products.php");
        include_once("./Models/PotProduction.php");
        include_once("./Views/PotProduction.php");

        $path = $module['path'];
        $title = $module['name'];
        $actions = $module['actions'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    if (isset($_POST['checkall'])) {
                        foreach (explode(',', $_POST['checkall']) as $section) {
                            $_SESSION[$appname][$path]['filter']['sections'][$section] = $section;
                            $_SESSION[$appname][$path]['filter']['checkall'] = true;
                        }
                    }
                    if (isset($_POST['uncheckall'])) {
                        foreach (explode(',', $_POST['uncheckall']) as $section) {
                            unset($_SESSION[$appname][$path]['filter']['sections'][$section]);
                            unset($_SESSION[$appname][$path]['filter']['checkall']);
                        }
                    }
                    if (isset($_POST['check'])) {
                        $_SESSION[$appname][$path]['filter']['sections'][$_POST['check']] = $_POST['check'];
                    }
                    if (isset($_POST['uncheck'])) {
                        unset($_SESSION[$appname][$path]['filter']['sections'][$_POST['uncheck']]);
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
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'add':
                    if (isset($_POST['action'])) {
                        PotProductionModel::add_production_order(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['casts']
                        );
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'finalize':
                    if (isset($paths[3])) {
                        PotProductionModel::finalize_production_order($paths[3]);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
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

            $filter['sections'] = isset($session[$path]['filter']['sections']) ? $session[$path]['filter']['sections'] : array();
            $filter['checkall'] = isset($session[$path]['filter']['checkall']) ? $session[$path]['filter']['checkall'] : false;
            $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-2 days"));
            $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

            //$products = PotProductionModel::get_product_queue($filter);
            //$casts = PotProductionModel::get_available_casts();

            $categories = PotProductionModel::get_categories($filter);
            $casts = PotProductionModel::get_casts($filter);
            $workers = PotProductionModel::get_workers();
            $products = PotProductionModel::get_products_by_cast($filter);
            $requests = PotProductionModel::get_requests_by_cast($filter);// MOVE TO PotsRequests
            $orders = PotProductionModel::get_production_orders($filter);

            PotProductionViews::open_container($title);
            //PotProductionViews::menu_steps($path, $actions, $paths[1]);
            PotProductionViews::form_filter($path, $filter);
            PotProductionViews::list_production_orders($path, $filter, $categories, $casts, $workers, $products, $requests, $orders, $actions);
            PotProductionViews::close_container();
        }

        return PotProductionViews::output(true);
    }
}
?>