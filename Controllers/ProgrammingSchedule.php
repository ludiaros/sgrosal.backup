<?php
class Controller {
    public function _constructor() {

    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Views/ProgrammingSchedule.php');
        include_once('./Models/Utilities.php');
        include_once('./Models/Workers.php');
        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];


        if(isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch($paths[2]) {
                case 'filter':
                break;



                case 'add':

                    if(isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['schedule']['selected_employees'][$_POST['delete']]);
                    }

                    if(isset($_POST['action'])) {

                        if($_POST['action'] == 'CREATE') {

                            if (isset($_SESSION[$appname][$path]['request']['items']) && count($_SESSION[$appname][$path]['request']['items'])>0) {
                                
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
                            $_SESSION[$appname][$path]['schedule']['resume']['start_hour'] = $_POST['start_hour'];
                            $_SESSION[$appname][$path]['schedule']['resume']['end_hour'] = $_POST['end_hour'];

                            if(isset($_POST['employee_id']) && $_POST['employee_id'] != '') {
                                $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['employee_id'] = trim($_POST['employee_id']);
                                $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['work_day'] = $_POST['work_day'];
                                $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['work_start_hour'] = $_POST['work_start_hour'];
                                $_SESSION[$appname][$path]['schedule']['selected_employees'][trim($_POST["employee_id"])]['work_end_hour'] = $_POST['work_end_hour'];
                            }

                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                    } else {

                        $session = $_SESSION[$appname];

                        $filter['employee'] = true;
                        $departments = WorkersModel::get_departments();
                        $employees = WorkersModel::get_workers($filter, $mode='FIRSTCOLUMNASKEY');
                        
                        $selected_employees = isset($session[$path]['schedule']['selected_employees']) ? $session[$path]['schedule']['selected_employees']: [];
                        $resume = isset($session[$path]['schedule']['resume']) ? $session[$path]['schedule']['resume'] : null;

                        
                        ProgrammingScheduleViews::open_container($home, $path, $group, $title);
                        ProgrammingScheduleViews::form_add_programming_schedule($path, $employees, $departments, $selected_employees, $resume);
                        ProgrammingScheduleViews::close_container();
                    }
                  
                break;

            }
        } else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            ProgrammingScheduleViews::open_container($home, $path, $group, $title);
            ProgrammingScheduleViews::form_actions($path, $actions);
            ProgrammingScheduleViews::close_container();
            
        }

        return ProgrammingScheduleViews::output(true);
    }
}
?>