<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Cashbox.php");
        include_once("./Models/Obligations.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Obligations.php");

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

                case 'add':
                    if (isset($_POST['action'])) {
                        if ($_POST['obligation_description']!='') {
                            ObligationsModel::add_obligation(
                                $_POST['created_by'],
                                $_POST['obligation_description'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['period'],
                                $_POST['alert_time'],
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
                        $types = CashboxModel::get_movement_types();
                        $categories = CashboxModel::get_movement_categories('obligations');

                        ObligationsViews::open_container($title);
                        ObligationsViews::form_add_obligation($path, $_SESSION[$appname]['profile']['id'], $departments, $workers, $types, $categories);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['obligation_description']!='') {
                            ObligationsModel::update_obligation(
                                $_POST['obligation_id'],
                                $_POST['obligation_description'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['period'],
                                $_POST['alert_time'],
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
                        $obligation = ObligationsModel::get_obligation($paths[3]);
                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers();
                        $types = CashboxModel::get_movement_types();
                        $categories = CashboxModel::get_movement_categories('obligations');
                        $periods = ObligationsModel::get_periods();

                        ObligationsViews::open_container($title);
                        ObligationsViews::form_edit_obligation($path, $obligation[0], $departments, $workers, $types, $categories, $periods);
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
                        if ($_POST['date_ini']!='') {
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
                        $obligation = ObligationsModel::get_obligation($paths[3]);
                        $payments = ObligationsModel::get_obligation_payments($paths[3]);

                        ObligationsViews::open_container($title);
                        ObligationsViews::form_obligation_payments($path, $obligation[0], $payments);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'approve':
                    ObligationsModel::approve_obligation($paths[3], $_SESSION[$appname]['profile']['id']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'view':
                    $obligation = ObligationsModel::get_obligation($paths[3]);
                    $obligation_items = ObligationsModel::get_obligation_items($paths[3], $paths[4]);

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

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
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
            $periods = ObligationsModel::get_periods();

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $obligations);
            $obligations = $paginator['slice'];

            ObligationsViews::open_container($title);
            ObligationsViews::form_actions($path, $actions);
            ObligationsViews::form_filter($path, $filter);
            ObligationsViews::list_obligations($path, $obligations, $periods, $actions);
            ObligationsViews::form_pagination($path, $paginator);
            ObligationsViews::close_container();
        }

        return ObligationsViews::output(true);
    }
}
?>