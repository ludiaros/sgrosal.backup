<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Products.php");
        include_once("./Models/Pots.php");
        include_once("./Views/Pots.php");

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
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'requests':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-2 days"));
                    $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

                    $filter['section'] = array("'CEM'");
                    $products = ProductsModel::get_products($filter);

                    $filter['status'] = array();
                    $requests = PotsModel::get_pots_requests($filter);

                    $request = null;

                    if (isset($paths[3])) {
                        switch ($paths[3]) {
                            case 'addrequest':
                                if (isset($_POST['action'])) {
                                    PotsModel::add_pot_request(
                                        $_SESSION[$appname]['profile']['id'],
                                        $_POST['product_id'],
                                        $_POST['observations'],
                                        $_POST['quantity']
                                    );
                                    echo "<script>window.location.href = '$path/".$paths[2]."';</script>";
                                }
                                break;

                            case 'editrequest':
                                if (isset($_POST['action'])) {
                                    PotsModel::update_pot_request(
                                        $_SESSION[$appname]['profile']['id'],
                                        $_POST['request_id'],
                                        $_POST['observations'],
                                        $_POST['quantity']
                                    );
                                    echo "<script>window.location.href = '$path/".$paths[2]."';</script>";
                                }
                                $request = PotsModel::get_pot_request($paths[4])[0];
                                break;
                        }
                    }

                    PotsViews::open_container($title);
                    PotsViews::menu_steps($path, $actions, $paths[2]);
                    PotsViews::form_filter($path, $filter);
                    PotsViews::list_requests($path, $products, $requests, $request, $actions);
                    PotsViews::close_container();
                    break;

                case 'supplies':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-2 days"));
                    $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

                    $filter['section'] = array("'CEM'");
                    $products = ProductsModel::get_products($filter);

                    PotsViews::open_container($title);
                    PotsViews::menu_steps($path, $actions, $paths[2]);
                    PotsViews::form_filter($path, $filter);
                    //PotsViews::list_requests($path, $products, null, $actions);
                    PotsViews::close_container();
                    break;

                case 'production':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['sections'] = isset($session[$path]['filter']['sections']) ? $session[$path]['filter']['sections'] : array();
                    $filter['checkall'] = isset($session[$path]['filter']['checkall']) ? $session[$path]['filter']['checkall'] : false;
                    $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-2 days"));
                    $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

                    $categories = PotsModel::get_categories($filter);
                    $products = PotsModel::get_product_queue($filter);
                    $orders = PotsModel::get_production_orders($filter);
                    $casts = PotsModel::get_available_casts();
                    $workers = PotsModel::get_workers();

                    if (isset($paths[3])) {
                        switch ($paths[3]) {
                            case 'addorder':
                                if (isset($_POST['action'])) {
                                    PotsModel::add_production_order(
                                        $_SESSION[$appname]['profile']['id'],
                                        $_POST['casts']
                                    );
                                }
                                echo "<script>window.history.go(-1);</script>";
                                break;

                            case 'finalize':
                                if (isset($paths[4])) {
                                    PotsModel::finalize_production_order(
                                        $paths[4]
                                    );
                                }
                                echo "<script>window.history.go(-1);</script>";
                                break;
                        }
                    }

                    PotsViews::open_container($title);
                    PotsViews::menu_steps($path, $actions, $paths[2]);
                    PotsViews::form_filter($path, $filter);
                    PotsViews::list_production_orders($path, $filter, $products, $categories, $orders, $casts, $workers, $actions);
                    PotsViews::close_container();
                    break;

                case 'inventory':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-2 days"));
                    $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

                    PotsViews::open_container($title);
                    PotsViews::menu_steps($path, $actions, $paths[2]);
                    PotsViews::form_filter($path, $filter);
                    PotsViews::close_container();
                    break;

                case 'deliveries':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-2 days"));
                    $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');

                    PotsViews::open_container($title);
                    PotsViews::menu_steps($path, $actions, $paths[2]);
                    PotsViews::form_filter($path, $filter);
                    PotsViews::close_container();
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

            if (isset($actions['production'])) {
                header("Location: $path/production");
            }
            else {
                header("Location: $path/requests");
            }
            /*$session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d');
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['sections'] = isset($session[$path]['filter']['sections']) ? $session[$path]['filter']['sections'] : array();
            $filter['product'] = isset($session[$path]['filter']['product']) ? $session[$path]['filter']['product'] : '';
            $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : '';
            $filter['worker'] = isset($session[$path]['filter']['worker']) ? $session[$path]['filter']['worker'] : '';
            // $filter['start_time'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d');
            // $filter['end_time'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['no_pending'] = isset($session[$path]['filter']['no_pending']) ? $session[$path]['filter']['no_pending'] : true;
            $filter['checkall'] = isset($session[$path]['filter']['checkall']) ? $session[$path]['filter']['checkall'] : false;

            $filter['status_options'] = Utilities::get_status_descriptions('dispatch');

            $filter['department'] = array(2,3,4,5);
            $workers = WorkersModel::get_workers($filter);

            $filter['workers'] = isset($session[$path]['filter']['workers']) ? $session[$path]['filter']['workers'] : array(-1);
            $workers_assigned = WorkersModel::get_workers($filter);

            $items = ReferralsModel::get_referral_items($filter);
            $extractions = PotsModel::get_extraction_tasks($filter);

            $products = ($extractions===null ? null : PotsModel::get_extraction_products(array_column($extractions, 'extraction_id')));

            PotsViews::open_container($title);
            PotsViews::form_filter($path);
            //PotsViews::form_actions($path, $actions);
            //PotsViews::form_filter($path, $filter);
            PotsViews::list_extraction_products($path, $items, $filter, $workers, $workers_assigned, $extractions, $products, $actions);
            //PotsViews::form_pagination($path);
            PotsViews::close_container();*/
        }

        return PotsViews::output(true);
    }
}
?>