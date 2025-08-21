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

            if (!in_array($paths[2], ['filter', 'reprint']) && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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
                            $partial = PDVDispatchModel::add_referral_partial(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['dispatch_date'],
                                $_POST['worker_id'],
                                $_POST['items'],
                                $_POST['referrals'],
                                $_POST['products'],
                                $_POST['details'],
                                $_POST['quantities']
                            );

                            if (isset($_POST['ticket']) && $partial!=null) {
                                $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                                $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                                $filter['partial_id'] = $partial['partial_id'];
                                $partial = PDVDispatchModel::get_referral_partial($filter['partial_id']);
                                $items = PDVDispatchModel::get_referral_partial_items($filter);

                                PDVDispatchViews::open_container($home, $path, $group, $title);
                                PDVDispatchViews::form_view_ticket($path, $partial[0], $items);
                                PDVDispatchViews::close_container();

                            echo "<script>window.print(); window.onafterprint = function(event) { window.history.go(-1); }</script>";
                            }
                            else {
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'));
                        $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
                        $filter['referral_type']     = isset($session[$path]['filter']['referral_type'])     ? $session[$path]['filter']['referral_type']     : ['PR1'];
                        $filter['referral_id']       = isset($session[$path]['filter']['referral_id'])       ? $session[$path]['filter']['referral_id']       : '';

                        $filter['department'] = [2, 3, 4, 5];
                        $filter['employee'] = true;

                        $products = PDVDispatchModel::get_referral_items($filter);
                        $partials = PDVDispatchModel::get_referral_partials($filter);
                        $workers = WorkersModel::get_workers($filter);

                        PDVDispatchViews::open_container($home, $path, $group, $title);
                        PDVDispatchViews::form_add_partials($path, $filter, $products, $partials, $workers);
                        PDVDispatchViews::close_container();
                    }
                    break;

                case 'review':
                    if (isset($_POST['received']) && $_POST['received']!=='' && $_POST['received']>=0) {
                        PDVDispatchModel::review_referral_partial_items(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['partial_id'],
                            $_POST['referral_type'],
                            $_POST['referral_id'],
                            $_POST['product_id'],
                            $_POST['details'],
                            $_POST['received']
                        );
                        echo "<script>window.location.href = '$path/review';</script>";
                    }
                    else {
                        $filter = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d', strtotime(date('Y-m-d').' -2 DAYS'));
                        $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
                        $filter['referral_type']     = isset($session[$path]['filter']['referral_type'])     ? $session[$path]['filter']['referral_type']     : ['PR1'];
                        $filter['referral_id']       = isset($session[$path]['filter']['referral_id'])       ? $session[$path]['filter']['referral_id']       : '';

                        $partials = PDVDispatchModel::get_referral_partials($filter);

                        PDVDispatchViews::open_container($home, $path, $group, $title);
                        PDVDispatchViews::form_review_partials($path, $partials);
                        PDVDispatchViews::close_container();
                    }
                    break;

                case 'update':
                    PDVDispatchModel::sync_referral_partial_items($paths[3], $paths[4]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'delete':
                    PDVDispatchModel::delete_referral_partial($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'reprint':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $partial = PDVDispatchModel::get_referral_partial($paths[3]);

                    if ($partial!=null) {

                        $filter['partial_id'] = $partial[0]['partial_id'];
                        $items = PDVDispatchModel::get_referral_partial_items($filter);

                        PDVDispatchViews::open_container($home, $path, $group, $title);
                        PDVDispatchViews::form_view_ticket($path, $partial[0], $items);
                        PDVDispatchViews::close_container();

                        echo "<script>window.print(); window.onafterprint = function(event) { window.history.go(-1); }</script>";
                    }
                    else {
                        echo "<script>window.location.href = '$path/add';</script>";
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

            $filter['referral_date_ini']    = isset($session[$path]['filter']['referral_date_ini']) ?   $session[$path]['filter']['referral_date_ini']  : date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'));
            $filter['referral_date_end']    = isset($session[$path]['filter']['referral_date_end']) ?   $session[$path]['filter']['referral_date_end']  : date('Y-m-d');
            $filter['referral_type']        = isset($session[$path]['filter']['referral_type'])     ?   $session[$path]['filter']['referral_type']      : ['PR1'];
            $filter['referral_id']          = isset($session[$path]['filter']['referral_id'])       ?   $session[$path]['filter']['referral_id']        : '';

            $referrals = ReferralsModel::get_pdvreferrals($filter);

            PDVDispatchViews::open_container($home, $path, $group, $title);
            PDVDispatchViews::form_actions($path, $actions);
            PDVDispatchViews::form_filter($path, $filter);
            PDVDispatchViews::list_pdvreferrals($path, $referrals, $actions);
            PDVDispatchViews::close_container();
        }

        return PDVDispatchViews::output(true);
    }
}
?>