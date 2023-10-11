<?php
class Controller {
    public function _constructor() {

    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Views/ProgrammingSchedule.php');
        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];


        if(isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch(isset($paths[2])) {

                case 'filter':
                break;

                case 'add':
                    if(isset($_POST['action'])) {

                    } else {
                        ProgrammingScheduleViews::open_container($home, $path, $group, $title);
                        ProgrammingScheduleViews::form_add_programming_schedule($path, null, null, null);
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