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

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['role'], $actions[$paths[1]]['action_access_to'])) {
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


                case 'view':
                    /*
                    ShiftsViews::open_container($title);
                    ShiftsViews::form_view_shift($path, $shift[0], $shift_routes, $movements);
                    ShiftsViews::close_container();
                    */
                break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';//date('Y-m-d');
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';//date('Y-m-d');
            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';

            $filter['user_role'] = $_SESSION[$appname]['role'];
            $filter['user_id'] = $_SESSION[$appname]['id'];

            $liquidation_resume = PayrollModel::get_liquidation_resume();

            PayrollViews::open_container($title);
            PayrollViews::form_actions($path, $actions);
            PayrollViews::form_filter($path, $filter);
            PayrollViews::list_payroll_resume($path, $liquidation_resume, $actions);
            //ShiftsViews::form_pagination($path);
            PayrollViews::close_container();
        }

        return PayrollViews::output(true);
    }
}
?>
