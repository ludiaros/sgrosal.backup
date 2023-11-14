<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/Workers.php');
        include_once('./Models/Schedule.php');
        include_once('./Views/Schedule.php');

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
                    if(isset($_POST['action'])) {
                        if($_POST['action'] == 'SEARCH') {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }

                        if($_POST['action'] == 'CLEAR') {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'add':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if(isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['schedule']['workers'][$_POST['delete']]);
                    }

                    if(isset($_POST['action'])) {
                        if($_POST['action'] == 'CREATE') {
                            if (isset($_SESSION[$appname][$path]['schedule']['workers']) && count($_SESSION[$appname][$path]['schedule']['workers'])>0) {
                                $status = ScheduleModel::add_schedule(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['title'],
                                    $_POST['department_id'],
                                    $_POST['date_ini'],
                                    $_POST['date_end'],
                                    $_POST['time_ini'],
                                    $_POST['time_end'],
                                    $_SESSION[$appname][$path]['schedule']['workers']
                                );
                                if ($status) {
                                    unset($_SESSION[$appname][$path]['request']['resume']);
                                    unset($_SESSION[$appname][$path]['request']['items']);
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                            }
                        }

                        if($_POST['action'] == 'CLEAR') {
                            unset($_SESSION[$appname][$path]['schedule']);
                            echo "<script>window.location.href = '$path/add';</script>";

                        }

                        if($_POST['action'] == 'ADD') {
                            $_SESSION[$appname][$path]['schedule']['resume']['title'] = $_POST['title'];
                            $_SESSION[$appname][$path]['schedule']['resume']['department_id'] = $_POST['department_id'];
                            $_SESSION[$appname][$path]['schedule']['resume']['date_ini'] = $_POST['date_ini'];
                            $_SESSION[$appname][$path]['schedule']['resume']['date_end'] = $_POST['date_end'];
                            $_SESSION[$appname][$path]['schedule']['resume']['time_ini'] = $_POST['time_ini'];
                            $_SESSION[$appname][$path]['schedule']['resume']['time_end'] = $_POST['time_end'];
                            $_SESSION[$appname][$path]['schedule']['resume']['hour_ini'] = $_POST['hour_ini'];
                            $_SESSION[$appname][$path]['schedule']['resume']['hour_end'] = $_POST['hour_end'];

                            if(isset($_POST['worker_id']) && $_POST['worker_id'] != '') {
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']][$_POST['hour_ini']]['worker_id'] = $_POST['worker_id'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']][$_POST['hour_ini']]['worker_name'] = $_POST['worker_name'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']][$_POST['hour_ini']]['work_day'] = $_POST['work_day'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']][$_POST['hour_ini']]['hour_ini'] = $_POST['hour_ini'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']][$_POST['hour_ini']]['hour_end'] = $_POST['hour_end'];
                            }

                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    }
                    else {

                        $session = $_SESSION[$appname];

                        $filter['employee'] = true;
                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers($filter);

                        $resume = isset($session[$path]['schedule']['resume']) ? $session[$path]['schedule']['resume'] : null;
                        $scheduled_workers = isset($session[$path]['schedule']['workers']) ? $session[$path]['schedule']['workers']: [];

                        ScheduleViews::open_container($home, $path, $group, $title);
                        //ScheduleViews::pre($_SESSION[$appname][$path]['schedule']['workers']);
                        ScheduleViews::form_add_schedule($path, $workers, $departments, $scheduled_workers, $resume);
                        ScheduleViews::close_container();
                    }
                    break;

                case 'edit':
                    if(isset($_POST['action'])) {

                        if($_POST['action'] == 'ADD') {
                            $worker_exist = ScheduleModel::get_scheduled_worker_schedule($_POST['worker_id'], $_POST['work_day'], $_POST['hour_ini'], $_POST['hour_end']);
                            if(!empty($_POST['hour_ini']) && !empty($_POST['hour_end']) && !empty($_POST['worker_id']) && $worker_exist == null) {

                                ScheduleModel::add_scheduled_worker(
                                    $paths[3],
                                    $_POST['worker_id'],
                                    $_POST['work_day'],
                                    $_POST['hour_ini'],
                                    $_POST['hour_end']
                                );
                            }

                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";

                        }

                        if($_POST['action'] == 'UPDATE') {
                            ScheduleModel::edit_scheduled_worker($_POST['scheduled_worker_id'],
                             $_POST['work_day'],
                             $_POST['hour_ini'],
                             $_POST['hour_end']
                            );

                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if($_POST['action'] == 'CREATE') {
                            ScheduleModel::edit_schedule(
                                $_POST['schedule_id'],
                                $_POST['title'],
                                $_POST['department_id'],
                                $_POST['date_ini'],
                                $_POST['date_end'],
                                $_POST['time_ini'],
                                $_POST['time_end']
                            );

                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
                    else {
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $session['profile']['role'];
                        $filter['worker'] = true;
                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers($filter, $mode='FIRSTCOLUMNASKEY');

                        $worker = null;
                        if(isset($paths[2]) && $paths[2] == 'edit' && isset($paths[4])) {
                            $worker = ScheduleModel::get_scheduled_worker($paths[3], $paths[4])[0];
                        }

                        $schedule = ScheduleModel::get_schedule($paths[3])[0];
                        $selected_workers = ScheduleModel::get_scheduled_workers($paths[3]);

                        ScheduleViews::open_container($home, $path, $group, $title);
                        ScheduleViews::form_edit_schedule($path, $schedule, $workers, $worker, $departments, $selected_workers);
                        ScheduleViews::close_container();

                    }
                    break;

                case 'delete':
                    ScheduleModel::delete_scheduled_worker($paths[4]);
                    echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                    break;

                case 'review':
                    if(isset($_POST['action'])) {

                        $worked_complete_hours = [];

                        if(isset($_POST['worked_complete_hours'])) {
                            $worked_complete_hours= $_POST['worked_complete_hours'];
                        }

                        ScheduleModel::add_review_schedule(
                            $_POST['scheduled-workers-id'],
                            $_POST['hour-entrance'],
                            $_POST['hour-departure'],
                            $_POST['review_date'],
                            $worked_complete_hours
                        );
                        echo "<script>window.location.href = '$path';</script>";

                    }
                    else {
                        $scheduled_workers = ScheduleModel::get_scheduled_workers($paths[3]);
                        $schedule_days = ScheduleModel::get_schedule_days($paths[3]);
                        ScheduleViews::open_container($home, $path, $group, $title);
                        ScheduleViews::form_review_schedule($path, $scheduled_workers, $schedule_days);
                        ScheduleViews::close_container();
                    }
                    break;

                case 'historial':
                    if(isset($paths[3]) && $paths[3] == 'filter') {
                        if(isset($_POST['action'])) {
                            if($_POST['action'] == 'SEARCH') {
                                $_SESSION[$appname][$path]['filter_historial'] = $_POST;
                            }
                            if($_POST['action'] == 'CLEAR') {
                                unset($_SESSION[$appname][$path]['filter_historial']);
                            }
                            echo "<script>window.location.href = '$path/historial';</script>";
                        }
                    }

                    $session = $_SESSION[$appname];

                    $filter_historial['date_ini_historial'] = isset($session[$path]['filter_historial']['date_ini']) ? $session[$path]['filter_historial']['date_ini'] : "";
                    $filter_historial['date_end_historial'] = isset($session[$path]['filter_historial']['date_end']) ? $session[$path]['filter_historial']['date_end'] : "";
                    $filter_historial['keyword'] = isset($session[$path]['filter_historial']['keyword']) ? $session[$path]['filter_historial']['keyword'] : "";

                    $filter_historial['status_options'] = Utilities::get_status_descriptions('schedule');

                    $lst_review_schedules = ScheduleModel::get_review_schedule($filter_historial);

                    ScheduleViews::open_container($home, $path, $group, $title);
                    ScheduleViews::list_review_schedule($path, $lst_review_schedules, $filter_historial);
                    ScheduleViews::close_container();
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : "";
            $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : "";
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : "";

            $schedules = ScheduleModel::get_schedules($filter);

            ScheduleViews::open_container($home, $path, $group, $title);
            ScheduleViews::form_actions($path, $actions);
            ScheduleViews::form_filter($path, $filter);
            ScheduleViews::list_schedule($path, $schedules, $actions);
            ScheduleViews::close_container();
        }

        return ScheduleViews::output(true);
    }
}
?>