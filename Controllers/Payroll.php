<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Payroll.php");
        include_once("./Models/Utilities.php");
        include_once("./Views/Payroll.php");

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
                    if (isset($_POST['action']) && $_POST['action']=='CREATE') {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        PayrollModel::add_liquidation(
                            $filter,
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['date_ini'],
                            $_POST['date_end'],
                            $_POST['worker_ids']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $period = PayrollModel::get_period();
                        $date_ini = (isset($_POST['date_ini']) ? $_POST['date_ini'] : $period[0]['date_ini']);
                        $date_end = (isset($_POST['date_end']) ? $_POST['date_end'] : $period[0]['date_end']);
                        $liquidation_resume = PayrollModel::get_liquidation_resume($filter, $date_ini, $date_end);

                        PayrollViews::open_container($home, $path, $group, $title);
                        PayrollViews::form_liquidate($path, $date_ini, $date_end, $liquidation_resume, $actions);
                        PayrollViews::close_container();
                    }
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

                        PayrollViews::open_container($home, $path, $group, $title);
                        PayrollViews::form_settings($path, $payroll_parameters);
                        PayrollViews::close_container();
                    }
                    break;

                case 'export':
                    if (isset($paths[3])) {
                        $payroll = PayrollModel::get_payroll($paths[3]);
                        PayrollModel::export_liquidation($payroll[0]);
                        echo "<script>
                            window.location.href = '$path/../../".$payroll[0]['export_file']."';
                            setTimeout(function() { window.location.href = '$path'; }, 1000);
                        </script>";
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'view':
                    if (isset($paths[3])) {
                        $payroll = PayrollModel::get_payroll($paths[3]);
                        $payroll_resume = PayrollModel::get_payroll_resume($paths[3]);

                        PayrollViews::open_container($home, $path, $group, $title);
                        PayrollViews::view_payroll($path, $payroll[0], $payroll_resume, $actions);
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
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';

            $payrolls = PayrollModel::get_payrolls($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $payrolls);
            $payrolls = $paginator['slice'];

            PayrollViews::open_container($home, $path, $group, $title);
            PayrollViews::form_actions($path, $actions);
            PayrollViews::form_filter($path, $filter);
            PayrollViews::list_payrolls($path, $payrolls, $actions);
            PayrollViews::form_pagination($path, $paginator);
            PayrollViews::close_container();
        }

        return PayrollViews::output(true);
    }
}
?>