<?php
error_reporting(-1);

class Controller {

    public static function _construct() {
    }

    public static function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Reports.php");
        include_once("./Models/Tasks.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Reports.php");

        $path = $module['path'];
        $group = $module['group'];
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

                case 'view':
                    $task = TasksModel::get_task($paths[3]);

                    ReportViews::open_container($home, $path, $group, $title);
                    ReportViews::form_view_task($path, $task[0]);
                    ReportViews::close_container();
                    break;

                case 'pdf':
                    ReportViews::open_container($home, $path, $group, $title);
                    ReportViews::pdf_export($path);
                    ReportViews::close_container();
                    //header("Location: ../export");
                    break;

                case 'xls':
                    header("Location: ../../export/index.php?type=xls");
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

            $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
            $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : date('Y-m-d');
            $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
            $filter['labor']        = isset($session[$path]['filter']['labor'])         ? $session[$path]['filter']['labor']        : '';
            $filter['job']          = isset($session[$path]['filter']['job'])           ? $session[$path]['filter']['job']          : '';
            $filter['seccion']      = isset($session[$path]['filter']['seccion'])       ? $session[$path]['filter']['seccion']      : '';
            $filter['lote']         = isset($session[$path]['filter']['lote'])          ? $session[$path]['filter']['lote']         : '';
            $filter['mesa']         = isset($session[$path]['filter']['mesa'])          ? $session[$path]['filter']['mesa']         : '';
            $filter['plant']        = isset($session[$path]['filter']['plant'])         ? $session[$path]['filter']['plant']        : '';
            $filter['task_status']  = isset($session[$path]['filter']['task_status'])   ? $session[$path]['filter']['task_status']  : array(4,5);

            $filter['status_options'] = Utilities::get_status_descriptions('tasks');
            $filter['min_value'] = 1.1;
            $tasks = TasksModel::get_tasks($filter);

            $filter['status'] = array(2);
            $filter['employee'] = true;
            $workers = WorkersModel::get_workers($filter);
            $jobs = TasksModel::get_jobs($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $tasks);
            $paged_tasks = $paginator['slice'];

            ReportViews::open_container($home, $path, $group, $title);
            ReportViews::form_actions($path, $actions);
            ReportViews::form_filter($path, $filter);
            ReportViews::form_filter_modal($path, $filter, $workers, $jobs);
            ReportViews::list_tasks($path, $paged_tasks, $actions);
            ReportViews::form_pagination($path, $paginator);
            ReportViews::close_container();

            $_SESSION['export']['data'] = $tasks;
            $_SESSION['export']['from'] = $filter['date_ini'];
            $_SESSION['export']['to'] = $filter['date_end'];
        }

        return ReportViews::output(true);
    }
}
?>
