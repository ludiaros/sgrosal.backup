<?php
class Controller {

    public function _construct() {
    }

    public function start($modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Shifts.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Shifts.php");

        $shift_model = new ShiftsModel();
        $worker_model = new WorkersModel();
        $shift_views = new ShiftsViews();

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

                case 'add':
                    if (isset($_POST['action'])) {
                        $shift_model->open_shift(
                            $_SESSION[$appname]['id'],
                            $_POST['day'],
                            $_POST['opened_at']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['role'];
                        $filter['user_id'] = $_SESSION[$appname]['id'];
                        $workers = $worker_model->get_workers($filter);
                        $jobs = $shift_model->get_jobs();

                        $shift_views->open_container($title);
                        $shift_views->form_open_shift($path, $workers, $jobs);
                        $shift_views->close_container();
                    }
                break;

                case 'liquidate':
                    if (isset($_POST['action'])) {
                        /*$shift_model->close_shift(
                            $_POST['shift_id'],
                            $_POST['closed_at'],
                            $_POST['routes']
                        );*/
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $resume = ShiftsModel::get_liquidation_resume();

                        $shift_views->open_container($title);
                        $shift_views->form_liquidate_shifts($path, $resume);
                        $shift_views->close_container();
                    }
                break;

                case 'settings':
                    if (isset($_POST['action'])) {
                        /*$shift_model->close_shift(
                            $_POST['shift_id'],
                            $_POST['closed_at'],
                            $_POST['routes']
                        );*/
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $jobs = ShiftsModel::get_jobs();

                        $shift_views->open_container($title);
                        $shift_views->form_settings($path, $jobs);
                        $shift_views->close_container();
                    }
                break;

                case 'view':
                    $shift = $shift_model->get_shift($paths[2]);

                    $filter['user_role'] = 'collector';
                    $filter['user_id'] = $shift[0]['collector_id'];
                    $filter['opened_at'] = ($shift[0]['opened_at']=='' ? "" : $shift[0]['day']." ".$shift[0]['opened_at']);
                    $filter['closed_at'] = ($shift[0]['closed_at']=='' ? "" : $shift[0]['day']." ".$shift[0]['closed_at']);

                    $shift_routes = $shift_model->get_shift_routes($filter);
                    $movements = $report_model->get_movements($filter);

                    $shift_views->open_container($title);
                    $shift_views->form_view_shift($path, $shift[0], $shift_routes, $movements);
                    $shift_views->close_container();
                break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(4);

            $filter['status_options'] = Utilities::get_status_descriptions('all');

            $filter['user_role'] = $_SESSION[$appname]['role'];
            $filter['user_id'] = $_SESSION[$appname]['id'];

            $shifts = ShiftsModel::get_shifts($filter);

            $shift_views->open_container($title);
            $shift_views->form_actions($path, $actions);
            $shift_views->form_filter($path, $filter);
            $shift_views->list_shifts($path, $shifts, $actions);
            //$shift_views->form_pagination($path);
            $shift_views->close_container();
        }

        return $shift_views->output(true);
    }
}
?>
