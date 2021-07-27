<?php
error_reporting(-1);

class Controller {

    public static function _construct() {
    }

    public static function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Reports.php");
        include_once("./Models/Tasks.php");
        include_once("./Views/Reports.php");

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

                case 'view':
                    $task = TasksModel::get_task($paths[2]);

                    ReportViews::open_container($title);
                    ReportViews::form_view_task($path, $task[0]);
                    ReportViews::close_container();
                break;

                case 'pdf':
                    ReportViews::open_container($title);
                    ReportViews::pdf_export($path);
                    ReportViews::close_container();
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

            $filter['status_options'] = Utilities::get_status_descriptions('tasks');

            $filter['user_role'] = $_SESSION[$appname]['role'];
            $filter['user_id'] = $_SESSION[$appname]['id'];

            $tasks = TasksModel::get_tasks($filter);

            ReportViews::open_container($title);
            ReportViews::form_actions($path, $actions);
            ReportViews::form_filter($path, $filter);
            ReportViews::list_tasks($path, $tasks, $actions);
            //ReportViews::form_pagination($path);
            ReportViews::close_container();

            $_SESSION['export']['data'] = $tasks;
            $_SESSION['export']['from'] = $filter['date_ini'];
            $_SESSION['export']['to'] = $filter['date_end'];
        }

        return ReportViews::output(true);
    }
}
?>