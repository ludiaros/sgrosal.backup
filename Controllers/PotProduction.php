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
        include_once("./Models/PotProduction.php");
        include_once("./Views/PotProduction.php");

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
                    /* ES IMPORTANTE (?) lo comento por el momento.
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
                    */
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

                case 'add':
                    if(isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['pot_production']['items'][$_POST['delete']]);
                    }

                    if (isset($_POST['action'])) {

                        if ($_POST['action'] == 'CREATE') {
                            $items = isset($_SESSION[$appname][$path]['pot_production']['items']) ? $_SESSION[$appname][$path]['pot_production']['items'] : null;
                            foreach($items as $item) {
                                PotProductionModel::add_production_order(
                                    $_SESSION[$appname]['profile']['id'],
                                    $item['cast_id'],
                                    $item['product_id'],
                                    $item['worker_id'],
                                    $item['request_id'],
                                    $item['quantity']
                                );
                            }
                            unset($_SESSION[$appname][$path]['pot_production']['items']);
                            echo "<script>window.location.href = '$path';</script>";
                        }

                        if ($_POST['action'] == 'ADD') {

                            if (isset($_POST['cast_id']) && $_POST['cast_id'] != '' && isset($_POST['product_id']) && $_POST['product_id'] != '' && isset($_POST['worker_id']) && $_POST['worker_id'] != '') {

                                $worker = WorkersModel::get_worker($_POST['worker_id'])[0];
                                $product = ProductsModel::get_product($_POST['product_id'])[0];
                                $_SESSION[$appname][$path]['pot_production']['items'][$_POST['cast_id']] = $_POST;
                                $_SESSION[$appname][$path]['pot_production']['items'][$_POST['cast_id']]['worker_name'] = $worker['name'];
                                $_SESSION[$appname][$path]['pot_production']['items'][$_POST['cast_id']]['product'] = $product['product_description'];
                            }

                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    } 
                    else {
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['section'] = array("'CEM'");
                        
                        $casts = PotProductionModel::get_casts($filter, $mode='FIRSTCOLUMNASKEY');
                        $products = PotProductionModel::get_products_by_cast($filter);
                        $requests = PotProductionModel::get_requests_by_cast($filter);
                        
                        $ds_products = null;
                        $ds_requests = null;

                        if (isset($_POST['cast_id']) && $_POST['cast_id'] != '') {
                            $ds_products[$_POST['cast_id']] = (isset($products[$_POST['cast_id']])) ? $products[$_POST['cast_id']] : null; 
                            $ds_requests = (isset($requests[$_POST['cast_id']])) ? $requests[$_POST['cast_id']] : null;
                            if ($ds_requests != null) {
                                $ds_requests = explode("!", $ds_requests[1]);
                            }

                            $session[$path]['pot_production']['resume']['cast_id'] = $_POST['cast_id'];
                        }

                        $workers = WorkersModel::get_workers();
                        $items = isset($session[$path]['pot_production']['items']) ? $session[$path]['pot_production']['items'] : null;
                        $resume = isset($session[$path]['pot_production']['resume']) ? $session[$path]['pot_production']['resume'] : null;

                        PotProductionViews::open_container($home, $path, $group, $title);
                        PotProductionViews::form_add_production_order($path, $casts, $products, $requests, $workers, $ds_products, $ds_requests, $items, $resume);
                        PotProductionViews::close_container();
                    }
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

            $filter['order_date_ini'] = isset($session[$path]['filter']['order_date_ini']) ? $session[$path]['filter']['order_date_ini'] : date('Y-m-d', strtotime("-2 days"));
            $filter['order_date_end'] = isset($session[$path]['filter']['order_date_end']) ? $session[$path]['filter']['order_date_end'] : date('Y-m-d');
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [2, 3];

            $status_options = Utilities::get_status_descriptions('all');
            $filter['status_options'] = array_slice($status_options, 2, 2);
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';

            $orders = PotProductionModel::get_production_orders($filter);
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $orders);
            $paged_orders = $paginator['slice'];

            PotProductionViews::open_container($home, $path, $group, $title);
            PotProductionViews::form_actions($path, $actions);
            PotProductionViews::form_filter($path, $filter);
            PotProductionViews::list_production_orders($path, $filter, $paged_orders , $actions);
            PotProductionViews::form_pagination($path, $paginator);
            PotProductionViews::close_container();
        }

        return PotProductionViews::output(true);
    }
}
?>