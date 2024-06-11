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

        ScheduleViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset ($_SESSION[$appname][$path]['alerts']);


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
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Guardado",
                                        "message"=>"Guardado correctamente"
                                    ];    
                                    echo "<script>window.location.href = '$path';</script>";
                                    
                                }
                            }
                        }

                        if($_POST['action'] == 'CLEAR') {
                            unset($_SESSION[$appname][$path]['schedule']);
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"danger",
                                "title"=>"Eliminado",
                                "message"=>"Eliminado correctamente"
                            ];    
                            echo "<script>window.location.href = '$path/add';</script>";

                        }

                        if($_POST['action'] == 'ADD') {
                            $_SESSION[$appname][$path]['schedule']['resume']['title'] = $_POST['title'];
                            $_SESSION[$appname][$path]['schedule']['resume']['department_id'] = $_POST['department_id'];
                            $_SESSION[$appname][$path]['schedule']['resume']['date_ini'] = $_POST['date_ini'];
                            $_SESSION[$appname][$path]['schedule']['resume']['date_end'] = $_POST['date_end'];
                            $_SESSION[$appname][$path]['schedule']['resume']['time_ini'] = $_POST['time_ini'];
                            $_SESSION[$appname][$path]['schedule']['resume']['time_end'] = $_POST['time_end'];

                            if(isset($_POST['worker_id']) && $_POST['worker_id'] != '') {
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['worker_id'] = $_POST['worker_id'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['worker_name'] = $_POST['worker_name'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['work_day'] = $_POST['work_day'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['hour_ini1'] = $_POST['hour_ini1'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['hour_end1'] = $_POST['hour_end1'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['hour_ini2'] = $_POST['hour_ini2'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['hour_end2'] = $_POST['hour_end2'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['normal'] = $_POST['normal'];
                                $_SESSION[$appname][$path]['schedule']['workers'][$_POST['worker_id']][$_POST['work_day']]['extra'] = $_POST['extra'];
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

                case 'extras':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if ($_POST['worker_id']!='' && $_POST['review_date']!='' && $_POST['hour_ini']!='' && $_POST['hour_end']!='') {
                                ScheduleModel::add_schedule_manual_review(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['worker_id'],
                                    $_POST['day'],
                                    $_POST['review_date'],
                                    $_POST['hour_ini'],
                                    $_POST['hour_end']
                                );
                            }
                            echo "<script>window.location.href = '$path/extras';</script>";
                        }
                    }


                    $filter['employee'] = true;
                    $filter['status'] = [2];
                    $workers = WorkersModel::get_workers($filter);

                    $filter['review_ini'] = isset($_POST['review_ini']) ? $_POST['review_ini'] : date('Y-m-d', strtotime(date('Y-m-d').' -2 WEEKS'));
                    $filter['review_end'] = isset($_POST['review_end']) ? $_POST['review_end'] : date('Y-m-d');
                    $filter['keyword'] = isset($_POST['keyword']) ? $_POST['keyword'] : "";
                    $filter['status'] = [210, 211];

                    $reviews = ScheduleModel::get_schedule_manual_reviews($filter);

                    ScheduleViews::open_container($home, $path, $group, $title);
                    ScheduleViews::form_add_manual_review($path, $workers, $reviews, $filter);
                    ScheduleViews::close_container();
                    break;

                case 'log':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            ScheduleModel::add_schedule_manual_review(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['worker_id'],
                                $_POST['day'],
                                $_POST['review_date'],
                                $_POST['hour_ini'],
                                $_POST['hour_end']
                            );
                            echo "<script>window.location.href = '$path/log';</script>";
                        }
                        if ($_POST['action']=='SAVE') {
                            ScheduleModel::liquidate_hours(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['reviews']
                            );
                            echo "<script>window.location.href = '$path/log';</script>";
                        }
                    }

                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $range = ScheduleModel::get_date_range(210);

                    $filter['review_ini'] = isset($_POST['review_ini']) ? $_POST['review_ini'] : $range['min'];
                    $filter['review_end'] = isset($_POST['review_end']) ? $_POST['review_end'] : $range['max'];
                    $filter['keyword'] = isset($_POST['keyword']) ? $_POST['keyword'] : "";
                    $filter['days'] = isset($_POST['days']) ? $_POST['days'] : [];
                    $filter['status'] = [210];
                    $filter['extra'] = true;

                    $reviews1 = ScheduleModel::get_schedule_reviews($filter);
                    $reviews2 = ScheduleModel::get_schedule_manual_reviews($filter);

                    $reviews = array_merge(($reviews1 ?? []), ($reviews2 ?? []));

                    ScheduleViews::open_container($home, $path, $group, $title);
                    ScheduleViews::form_review_log($path, $reviews, $filter);
                    ScheduleViews::close_container();
                    break;

                case 'edit':
                    if(isset($_POST['action'])) {
                        if($_POST['action'] == 'ADD') {
                            $worker_exist = ScheduleModel::get_scheduled_worker_schedule($paths[3], $_POST['worker_id'], $_POST['work_day']);
                            if(!empty($_POST['hour_ini1']) && !empty($_POST['hour_end1']) && !empty($_POST['worker_id']) && $worker_exist == null) {
                                ScheduleModel::add_scheduled_worker(
                                    $paths[3],
                                    $_POST['worker_id'],
                                    $_POST['work_day'],
                                    $_POST['hour_ini1'],
                                    $_POST['hour_end1'],
                                    $_POST['hour_ini2'],
                                    $_POST['hour_end2'],
                                    $_POST['normal'],
                                    $_POST['extra']
                                );
                            }
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if($_POST['action'] == 'UPDATE') {
                            $status = ScheduleModel::edit_scheduled_worker(
                                $_POST['scheduled_workers_id'],
                                $_POST['work_day'],
                                $_POST['hour_ini1'],
                                $_POST['hour_end1'],
                                $_POST['hour_ini2'],
                                $_POST['hour_end2'],
                                $_POST['normal'],
                                $_POST['extra']
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"warning",
                                    "title"=>"Actualizado",
                                    "message"=>"Actualizado correctamente"
                                ];
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Verifica los datos e intenta nuevamente"
                                ];    
                            }
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if($_POST['action'] == 'CREATE') {
                            $status = ScheduleModel::edit_schedule(
                                $_POST['schedule_id'],
                                $_POST['title'],
                                $_POST['department_id'],
                                $_POST['date_ini'],
                                $_POST['date_end'],
                                $_POST['time_ini'],
                                $_POST['time_end']
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Guardado",
                                    "message"=>"Guardado correctamente"
                                ];
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Verifica los datos e intenta nuevamente"
                                ];    
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
                    else {
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['employee'] = true;
                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers($filter);

                        $worker = null;
                        if(isset($paths[2]) && $paths[2] == 'edit' && isset($paths[4])) {
                            $worker = ScheduleModel::get_scheduled_worker($paths[4])[0];
                        }

                        $schedule = ScheduleModel::get_schedule($paths[3])[0];
                        $scheduled_workers = ScheduleModel::get_scheduled_workers($paths[3]);

                        ScheduleViews::open_container($home, $path, $group, $title);
                        ScheduleViews::form_edit_schedule($path, $schedule, $workers, $worker, $departments, $scheduled_workers);
                        ScheduleViews::close_container();

                    }
                    break;

                case 'delete':
                    $status = ScheduleModel::delete_scheduled_worker($paths[4]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"danger",
                            "title"=>"Eliminado",
                            "message"=>"Eliminado correctamente"
                        ];
                    }
                    echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                    break;

                case 'review':
                    if(isset($_POST['action'])) {
                        if (isset($_POST['hours'])) {
                            ScheduleModel::add_schedule_review(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['type'],
                                $_POST['worker_id'],
                                $_POST['day'],
                                $_POST['review_date'],
                                $_POST['hour_ini1'],
                                $_POST['hour_end1'],
                                $_POST['hour_ini2'],
                                $_POST['hour_end2'],
                                $_POST['normal'],
                                $_POST['extra'],
                                $_POST['hours']
                            );
                        }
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