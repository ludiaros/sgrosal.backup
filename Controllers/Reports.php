<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Reports.php");
        include_once("./Models/Shifts.php");
        include_once("./Views/Reports.php");

        $report_model = new ReportsModel();
        $report_views = new ReportsViews();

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

                            if ($_POST['requested_by']!='*') { $_SESSION[$appname][$path]['filter']['requested_by'] = $_POST['requested_by']; }
                            if ($_POST['approved_by']!='*') { $_SESSION[$appname][$path]['filter']['approved_by'] = $_POST['approved_by']; }
                            if ($_POST['cashbox_id']!='*') { $_SESSION[$appname][$path]['filter']['cashbox_id'] = $_POST['cashbox_id']; }
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'pdf':
                    $report_views->open_container($title);
                    $report_views->pdf_export($path);
                    $report_views->close_container();
                    //header("Location: ../export");
                break;

                case 'xls':
                    header("Location: ../export/index.php?type=xls");
                break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';//date('Y-m-d');
            $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : date('Y-m-d');
            $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(4);

            $filter['status_options'] = Utilities::get_status_descriptions('all');

            $filter['user_role'] = $_SESSION[$appname]['role'];
            $filter['user_id'] = $_SESSION[$appname]['id'];

            $shifts = ShiftsModel::get_shifts($filter);

            $report_views->open_container($title);
            $report_views->form_actions($path, $actions);
            $report_views->form_filter($path, $filter);
            $report_views->list_shifts($path, $shifts, $actions);
            //$report_views->form_pagination($path);
            $report_views->close_container();

            $_SESSION['export']['data'] = $shifts;
            $_SESSION['export']['from'] = $filter['date_ini'];
            $_SESSION['export']['to'] = $filter['date_end'];
        }

        return $report_views->output(true);
    }
}
?>