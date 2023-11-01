<?php
class Controller {

    public function __construct() {

    }

    public function start($home, $module, $paths, $appname) {
        include_once("./Models/Workers.php");
        include_once("./Models/Projects.php");
        include_once("./Views/Projects.php");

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
                case 'add':
                    if (isset($_POST['action'])) {

                        #echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();

                        ProjectsViews::open_container($home, $path, $group, $title);
                        ProjectsViews::form_add_project($path, $workers, $departments);
                        ProjectsViews::close_container();
                    }
                break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            ProjectsViews::open_container($home, $path, $group, $title);
            ProjectsViews::form_actions($path, $actions);
            ProjectsViews::close_container();
        }

        return ProjectsViews::output(true);
    }
}

?>