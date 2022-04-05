<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Extraction.php");
        include_once("./Views/Extraction.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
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
                            unset($_SESSION[$appname][$path]['filter']['workers']);
                        }
                        if ($_POST['action']=="SEARCH TASKS") {
                            $_SESSION[$appname][$path]['filter']['product'] = $_POST['product'];
                            $_SESSION[$appname][$path]['filter']['section'] = $_POST['section'];
                            $_SESSION[$appname][$path]['filter']['worker'] = $_POST['worker'];
                            $_SESSION[$appname][$path]['filter']['packing'] = $_POST['packing'];
                        }
                        if ($_POST['action']=="CLEAR TASKS") {
                            unset($_SESSION[$appname][$path]['filter']['product']);
                            unset($_SESSION[$appname][$path]['filter']['section']);
                            unset($_SESSION[$appname][$path]['filter']['worker']);
                            unset($_SESSION[$appname][$path]['filter']['packing']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'stop':
                    ExtractionModel::stop_extraction_task($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'print':
                    if (isset($_SESSION[$appname][$path]['filter'])) {

                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d');
                        $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
                        $filter['sections'] = isset($session[$path]['filter']['sections']) ? $session[$path]['filter']['sections'] : array();
                        $filter['workers'] = isset($session[$path]['filter']['workers']) ? $session[$path]['filter']['workers'] : array();
                        $filter['no_pending'] = isset($session[$path]['filter']['no_pending']) ? $session[$path]['filter']['no_pending'] : true;

                        if (($filter['sections']!=null) && count($filter['sections'])>0 && $filter['workers']!=null && count($filter['workers'])>0) {

                            $products = ReferralsModel::get_referral_items($filter);
                            $workers = WorkersModel::get_workers($filter);

                            ExtractionViews::open_container($title);
                            ExtractionViews::form_view_ticket($path, $filter['sections'], $products, $workers);
                            ExtractionViews::close_container();

                            ExtractionModel::add_extraction_task($filter['sections'], $products, $workers);

                            unset($_SESSION[$appname][$path]['filter']['workers']);
                            unset($_SESSION[$appname][$path]['filter']['sections']);

                            if (in_array('JDT', $filter['sections']) || in_array('MTO', $filter['sections']) || in_array('DSC', $filter['sections'])) {
                                //echo "<script>window.location.href = '$path';</script>";
                            }
                            else {
                                echo "<script>window.print();</script>";
                                //echo "<script>window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                            }
                        }
                        else {
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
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

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d');
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['sections'] = isset($session[$path]['filter']['sections']) ? $session[$path]['filter']['sections'] : array();
            $filter['product'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['product'] : '';
            $filter['section'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['section'] : '';
            $filter['worker'] = isset($session[$path]['filter']['worker']) ? $session[$path]['filter']['worker'] : '';
            $filter['packing'] = isset($session[$path]['filter']['packing']) ? $session[$path]['filter']['packing'] : '';
            // $filter['start_time'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d');
            // $filter['end_time'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['no_pending'] = isset($session[$path]['filter']['no_pending']) ? $session[$path]['filter']['no_pending'] : true;
            $filter['checkall'] = isset($session[$path]['filter']['checkall']) ? $session[$path]['filter']['checkall'] : false;

            $filter['status_options'] = Utilities::get_status_descriptions('dispatch');

            $filter['department'] = array(2,3,4,5);
            $workers = WorkersModel::get_workers($filter);

            $filter['workers'] = isset($session[$path]['filter']['workers']) ? $session[$path]['filter']['workers'] : array(-1);
            $workers_assigned = WorkersModel::get_workers($filter);

            $products = ReferralsModel::get_referral_items($filter);
            $sections = ProductsModel::get_sections($filter);
            $extractions = ExtractionModel::get_extraction_tasks($filter);

            ExtractionViews::open_container($title);
            ExtractionViews::form_actions($path, $actions);
            ExtractionViews::form_filter($path, $filter);
            ExtractionViews::list_extraction_products($path, $products, $filter, $workers, $workers_assigned, $sections, $extractions, $actions);
            //ExtractionViews::form_pagination($path);
            ExtractionViews::close_container();
        }

        return ExtractionViews::output(true);
    }
}
?>