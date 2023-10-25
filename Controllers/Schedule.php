<?php
class Controller {
    public function _constructor() {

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

        if(isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch($paths[2]) {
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

                    if(isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['schedule']['selected_employees'][$_POST['delete']]);
                    }

                    if(isset($_POST['action'])) {

                        if($_POST['action'] == 'CREATE') {

                            if (isset($_SESSION[$appname][$path]['schedule']['selected_employees']) && count($_SESSION[$appname][$path]['schedule']['selected_employees'])>0) {
                                
                                $status = ScheduleModel::add_schedule(
                                    $_POST['title'], 
                                    $_POST['department_id'], 
                                    $_POST['start_date'],
                                    $_POST['end_date'],
                                    $_POST['time_frame_start'],
                                    $_POST['time_frame_end'],
                                    $_SESSION[$appname][$path]['schedule']['selected_employees']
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
                            $_SESSION[$appname][$path]['schedule']['resume']['deparment_id'] = $_POST['department_id'];
                            $_SESSION[$appname][$path]['schedule']['resume']['start_date'] = $_POST['start_date'];
                            $_SESSION[$appname][$path]['schedule']['resume']['end_date'] = $_POST['end_date'];
                            $_SESSION[$appname][$path]['schedule']['resume']['time_frame_start'] = $_POST['time_frame_start'];
                            $_SESSION[$appname][$path]['schedule']['resume']['time_frame_end'] = $_POST['time_frame_end'];
                            $_SESSION[$appname][$path]['schedule']['resume']['hour_entrance'] = $_POST['hour_entrance'];
                            $_SESSION[$appname][$path]['schedule']['resume']['hour_departure'] = $_POST['hour_departure'];

                            if(isset($_POST['employee_id']) && $_POST['employee_id'] != '') {
                                $worker_exist = ScheduleModel::get_scheduled_worker_schedule($_POST['employee_id'], $_POST['work_day'], $_POST['hour_entrance'], $_POST['hour_departure']);
                                if($worker_exist == null) {
                                    $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['employee_id'] = trim($_POST['employee_id']);
                                    $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['work_day'] = $_POST['work_day'];
                                    $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['hour_entrance'] = $_POST['hour_entrance'];
                                    $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['hour_departure'] = $_POST['hour_departure'];
                                }
                            }

                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                    } 
                    else {

                        $session = $_SESSION[$appname];

                        $filter['employee'] = true;
                        $departments = WorkersModel::get_departments();
                        $employees = WorkersModel::get_workers($filter, $mode='FIRSTCOLUMNASKEY');
                      
                        $selected_employees = isset($session[$path]['schedule']['selected_employees']) ? $session[$path]['schedule']['selected_employees']: [];
                        $resume = isset($session[$path]['schedule']['resume']) ? $session[$path]['schedule']['resume'] : null;

                        
                        ScheduleViews::open_container($home, $path, $group, $title);
                        ScheduleViews::form_add_schedule($path, $employees, $departments, $selected_employees, $resume);
                        ScheduleViews::close_container();
                    }
                  
                break;

                case 'edit':
                    if(isset($_POST['action'])) {

                        if($_POST['action'] == 'ADD') {
                            $worker_exist = ScheduleModel::get_scheduled_worker_schedule($_POST['employee_id'], $_POST['work_day'], $_POST['hour_entrance'], $_POST['hour_departure']);
                            if(!empty($_POST['hour_entrance']) && !empty($_POST['hour_departure']) && !empty($_POST['employee_id']) && $worker_exist == null) {

                                ScheduleModel::add_scheduled_worker(
                                    $paths[3],
                                    $_POST['employee_id'],
                                    $_POST['work_day'],
                                    $_POST['hour_entrance'],
                                    $_POST['hour_departure']
                                );
                            }

                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";

                        }

                        if($_POST['action'] == 'UPDATE') {
                            ScheduleModel::edit_scheduled_worker($_POST['scheduled_employee_id'], 
                             $_POST['work_day'],
                             $_POST['hour_entrance'],
                             $_POST['hour_departure']
                            );

                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";
                        }

                        if($_POST['action'] == 'CREATE') {
                            ScheduleViews::pre($_POST);
                            ScheduleModel::edit_schedule(
                                $_POST['schedule_id'],
                                $_POST['title'],
                                $_POST['department_id'],
                                $_POST['start_date'],
                                $_POST['end_date'],
                                $_POST['time_frame_start'],
                                $_POST['time_frame_end']
                            );

                            echo "<script>window.location.href = '$path';</script>";
                        }



                    } else {
                        $session = $_SESSION[$appname];

                        $filter['employee'] = true;
                        $departments = WorkersModel::get_departments();
                        $employees = WorkersModel::get_workers($filter, $mode='FIRSTCOLUMNASKEY');

                        $employee = null;
                        if(isset($paths[2]) && $paths[2] == 'edit' && isset($paths[4])) {
                            $employee = ScheduleModel::get_scheduled_worker($paths[3], $paths[4])[0];
                        }

                        $schedule = ScheduleModel::get_schedule($paths[3])[0];
                        $selected_employees = ScheduleModel::get_scheduled_workers($paths[3]);

                        ScheduleViews::open_container($home, $path, $group, $title);
                        ScheduleViews::form_edit_schedule($path, $schedule, $employees, $employee, $departments, $selected_employees);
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

                        ScheduleViews::pre($_POST['hour-entrance']);
                        ScheduleViews::pre($_POST['hour-departure']);
                        ScheduleViews::pre($_POST['scheduled-workers-id']);
                        ScheduleModel::add_review_schedule(
                            $_POST['scheduled-workers-id'],
                            $_POST['hour-entrance'],
                            $_POST['hour-departure'],
                            $_POST['review_date'],
                            $worked_complete_hours
                        );
                        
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

                    $filter_historial['start_date_historial'] = isset($session[$path]['filter_historial']['start_date']) ? $session[$path]['filter_historial']['start_date'] : "";
                    $filter_historial['end_date_historial'] = isset($session[$path]['filter_historial']['end_date']) ? $session[$path]['filter_historial']['end_date'] : "";
                    $filter_historial['worker_document_number'] = isset($session[$path]['filter_historial']['worker_document_number']) ? $session[$path]['filter_historial']['worker_document_number'] : "";
                    $filter_historial['worker_name'] = isset($session[$path]['filter_historial']['worker_name']) ? $session[$path]['filter_historial']['worker_name'] : "";
                    $filter_historial['review_status'] = (isset($session[$path]['filter_historial']['review_status']) ? $session[$path]['filter_historial']['review_status'] : null);

                    $filter_historial['status_options'] = Utilities::get_status_descriptions('schedule');
         
                    $lst_review_schedules = ScheduleModel::get_review_schedule($filter_historial);

                    ScheduleViews::open_container($home, $path, $group, $title);
                    ScheduleViews::form_historial_filter($path, $filter_historial);
                    ScheduleViews::list_review_schedule($path, $lst_review_schedules);
                    ScheduleViews::close_container();

                break;

            }
        } 
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];

            $filter['start_date'] = isset($session[$path]['filter']['start_date']) ? $session[$path]['filter']['start_date'] : "";
            $filter['end_date'] = isset($session[$path]['filter']['end_date']) ? $session[$path]['filter']['end_date'] : "";
            $filter['worker_document_number'] = isset($session[$path]['filter']['worker_document_number']) ? $session[$path]['filter']['worker_document_number'] : "";
            $filter['worker_name'] = isset($session[$path]['filter']['worker_name']) ? $session[$path]['filter']['worker_name'] : "";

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