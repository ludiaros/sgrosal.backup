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

                    if(isset($_POST['action'])) {

                        if($_POST['action'] == 'ADD') {
                            $_SESSION[$appname][$path]['schedule']['resume']['title'] = $_POST['title'];
                            $_SESSION[$appname][$path]['schedule']['resume']['deparment_id'] = $_POST['deparment_id'];
                            $_SESSION[$appname][$path]['schedule']['resume']['start_date'] = $_POST['start_date'];
                            $_SESSION[$appname][$path]['schedule']['resume']['end_date'] = $_POST['end_date'];
                            $_SESSION[$appname][$path]['schedule']['resume']['start_hour'] = $_POST['start_hour'];
                            $_SESSION[$appname][$path]['schedule']['resume']['end_hour'] = $_POST['end_hour'];

                            if(isset($_POST['employee_id']) && $_POST['employee_id'] != '') {

                            }
                        }

                    } else {
                        $filter['employee'] = true;
                        $departments = WorkersModel::get_departments();
                        $employees = WorkersModel::get_workers($filter, $mode='FIRSTCOLUMNASKEY');
    
                        ProgrammingScheduleViews::open_container($home, $path, $group, $title);
                        ProgrammingScheduleViews::form_add_programming_schedule($path, $employees, $departments, null, null);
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