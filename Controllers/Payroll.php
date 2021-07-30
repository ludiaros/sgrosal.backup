<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Payroll.php");
        include_once("./Models/Utilities.php");
        include_once("./Views/Payroll.php");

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
                            $_SESSION[$appname][$path]['filter']['date_ini'] = $_POST['date_ini'];
                            $_SESSION[$appname][$path]['filter']['date_end'] = $_POST['date_end'];

                            if ($_POST['keyword']!='') { $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword']; }
                            if ($_POST['status']!='-') { $_SESSION[$appname][$path]['filter']['status'] = $_POST['status']; }
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'liquidate':
                    if (isset($_POST['action'])) {
                        PayrollModel::add_liquidation(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['date_ini'],
                            $_POST['date_end'],
                            $_POST['worker_ids']
                        );

                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $period = PayrollModel::get_period();
                        $liquidation_resume = PayrollModel::get_liquidation_resume($period[0]['date_ini'], $period[0]['date_end']);

                        PayrollViews::open_container($title);
                        PayrollViews::form_liquidate($path, $period[0], $liquidation_resume, $actions);
                        PayrollViews::close_container();
                    }
                break;

                case 'view':
                    /*
                    ShiftsViews::open_container($title);
                    ShiftsViews::form_view_shift($path, $shift[0], $shift_routes, $movements);
                    ShiftsViews::close_container();
                    */
                break;

                case 'settings':
                    if (isset($_POST['action'])) {
                        PayrollModel::add_parameters(
                            $_POST['parameter_description'],
                            $_POST['modifier'],
                            $_POST['value']
                        );
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $payroll_parameters = PayrollModel::get_parameters();

                        PayrollViews::open_container($title);
                        PayrollViews::form_settings($path, $payroll_parameters);
                        PayrollViews::close_container();
                    }
                break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';//date('Y-m-d');
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'));
            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';

            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            //$liquidation_resume = PayrollModel::get_liquidation_resume();

            PayrollViews::open_container($title);
            PayrollViews::form_actions($path, $actions);
            PayrollViews::form_filter($path, $filter);
            //PayrollViews::list_payroll_resume($path, $liquidation_resume, $actions);
            //ShiftsViews::form_pagination($path);
            PayrollViews::close_container();
        }

        return PayrollViews::output(true);
    }
}
?>
