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
                    if (isset($_POST['delete']) && $_POST['delete']!='') {
                        ProjectsViews::pre($_POST['delete']);
                        unset($_SESSION[$appname][$path]['project']['associates'][$_POST['delete']]);
                    }

                    if (isset($_POST['delete_item']) && $_POST['delete_item']!='') {
                        unset($_SESSION[$appname][$path]['project']['budget_items'][$_POST['delete_item']]);
                    }

                    if(isset($_POST['associate_id']) && $_POST['associate_id'] != '') {

                        $_SESSION[$appname][$path]['project']['title'] = $_POST['title'];
                        $_SESSION[$appname][$path]['project']['start_date'] = $_POST['start_date'];
                        $_SESSION[$appname][$path]['project']['estimated_time'] = $_POST['estimated_time'];
                        $_SESSION[$appname][$path]['project']['units'] = $_POST['units'];
                        $_SESSION[$appname][$path]['project']['department_id'] = $_POST['department_id'];
                        $_SESSION[$appname][$path]['project']['worker_id'] = $_POST['worker_id'];
                        $_SESSION[$appname][$path]['project']['worker_name'] = $_POST['worker_name'];
                        $_SESSION[$appname][$path]['project']['scope'] = $_POST['scope'];
                        $_SESSION[$appname][$path]['project']['goals'] = $_POST['goals'];
                        $_SESSION[$appname][$path]['project']['associates'][$_POST['associate_id']]['associate_id'] = $_POST['associate_id'];
                        $_SESSION[$appname][$path]['project']['associates'][$_POST['associate_id']]['associate_name'] = $_POST['associate_name'];
                    }

                    if (isset($_POST['action'])) {

                        if ($_POST['action'] == 'ADD') {

                            $_SESSION[$appname][$path]['project']['title'] = $_POST['title'];
                            $_SESSION[$appname][$path]['project']['start_date'] = $_POST['start_date'];
                            $_SESSION[$appname][$path]['project']['estimated_time'] = $_POST['estimated_time'];
                            $_SESSION[$appname][$path]['project']['units'] = $_POST['units'];
                            $_SESSION[$appname][$path]['project']['department_id'] = $_POST['department_id'];
                            $_SESSION[$appname][$path]['project']['worker_id'] = $_POST['worker_id'];
                            $_SESSION[$appname][$path]['project']['worker_name'] = $_POST['worker_name'];
                            $_SESSION[$appname][$path]['project']['scope'] = $_POST['scope'];
                            $_SESSION[$appname][$path]['project']['goals'] = $_POST['goals'];

                            if (isset($_POST['item'])  && $_POST['item'] != '') {
                                $_SESSION[$appname][$path]['project']['budget_items'][$_POST['item']]['item'] = $_POST['item'];
                                $_SESSION[$appname][$path]['project']['budget_items'][$_POST['item']]['quantity'] = $_POST['quantity'];
                                $_SESSION[$appname][$path]['project']['budget_items'][$_POST['item']]['price'] = $_POST['price'];
                            }
                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if ($_POST['action'] == 'CREATE') {

                            $associates = isset($_SESSION[$appname][$path]['project']['associates']) ? $_SESSION[$appname][$path]['project']['associates'] : [];

                            $budget_items = isset($_SESSION[$appname][$path]['project']['budget_items']) ? $_SESSION[$appname][$path]['project']['budget_items'] : [];

                            if (!empty($_POST['title']) && !empty($_POST['scope']) && !empty($_POST['goals'])) {
                                
                                $status = ProjectsModel::add_projects(
                                    $_POST['title'],
                                    $_POST['start_date'],
                                    $_POST['estimated_time'],
                                    $_POST['units'],
                                    $_POST['department_id'],
                                    $_POST['worker_id'],
                                    $_POST['scope'],
                                    $_POST['goals'],
                                    $_SESSION[$appname]['profile']['id'],
                                    $associates,
                                    $budget_items
                                );

                                if ($status) {
                                    unset($_SESSION[$appname][$path]['project']); 
                                }
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
                    else {

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $associates = (isset($_SESSION[$appname][$path]['project']['associates']) ? $_SESSION[$appname][$path]['project']['associates'] : []);
                        $project = (isset($_SESSION[$appname][$path]['project']) ? $_SESSION[$appname][$path]['project'] : null);
                        $budget_items = (isset($_SESSION[$appname][$path]['project']['budget_items']) ? $_SESSION[$appname][$path]['project']['budget_items'] : []);

                        ProjectsViews::open_container($home, $path, $group, $title);
                        ProjectsViews::form_add_project($path, $project, $workers, $associates, $departments, $budget_items);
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