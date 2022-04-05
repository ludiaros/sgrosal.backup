<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Obligations.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Obligations.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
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
                        if ($_POST['obligation_description']!='') {
                            ObligationsModel::add_obligation(
                                $_POST['created_by'],
                                $_POST['obligation_description'],
                                $_POST['alert_time'],
                                $_POST['obligation_type'],
                                $_POST['department_id'],
                                $_POST['observations']
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers();

                        ObligationsViews::open_container($title);
                        ObligationsViews::form_add_obligation($path, $_SESSION[$appname]['profile']['id'], $departments, $workers);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'observation':
                    if ($_POST['observations']!="") {
                        ObligationsModel::add_observation($_POST['obligation_id'], $_POST['observations']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'register':
                    if ($_POST['internal_reference']!="") {
                        ObligationsModel::add_internal_reference($_POST['obligation_id'], $_POST['internal_reference']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'payment':
                    if (isset($_POST['action'])) {
                        if ($_POST['date_ini']!='' && $_POST['date_end']!='') {
                            ObligationsModel::add_payment(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['obligation_id'],
                                $_POST['date_ini'],
                                $_POST['date_end'],
                                $_POST['paid'],
                                $_POST['provider'],
                                $_POST['contact_name'],
                                $_POST['contact_phone'],
                                $_POST['observations'],
                                $_POST['internal_reference']
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $obligation = ObligationsModel::get_obligation($paths[2]);
                        $payments = ObligationsModel::get_obligation_payments($paths[2]);

                        ObligationsViews::open_container($title);
                        ObligationsViews::form_obligation_payments($path, $obligation[0], $payments);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'approve':
                    ObligationsModel::approve_obligation($paths[2], $_SESSION[$appname]['profile']['id']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
                    
                case 'view':
                    $obligation = ObligationsModel::get_obligation($paths[2]);
                    $obligation_items = ObligationsModel::get_obligation_items($paths[2], $paths[3]);

                    ObligationsViews::open_container($title);
                    ObligationsViews::form_view_obligation($path, $obligation[0], $obligation_items);
                    ObligationsViews::close_container();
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

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : '';
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['client'] = isset($session[$path]['filter']['client']) ? $session[$path]['filter']['client'] : '';
            $filter['zone'] = isset($session[$path]['filter']['zone']) ? $session[$path]['filter']['zone'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(33,34,35,36);

            $filter['status_options'] = Utilities::get_status_descriptions('obligations');

            $obligations = ObligationsModel::get_obligations($filter);

            ObligationsViews::open_container($title);
            ObligationsViews::form_actions($path, $actions);
            ObligationsViews::form_filter($path, $filter);
            ObligationsViews::list_obligations($path, $obligations, $actions);
            //ObligationsViews::form_pagination($path);
            ObligationsViews::close_container();
        }

        return ObligationsViews::output(true);
    }
}
?>