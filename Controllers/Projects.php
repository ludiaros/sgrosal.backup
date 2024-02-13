<?php
class Controller {

    public function __construct() {

    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Projects.php");
        include_once("./Views/Projects.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        ProjectsViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset ($_SESSION[$appname][$path]['alerts']);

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

                case 'add':
                    if (isset($_POST['delete']) && $_POST['delete']!='') {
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
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"warning",
                                    "title"=>"No se pudo agregar.",
                                    "message"=>"Ítem, cantidad y precio son campos necesarios."
                                ];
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
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Guardado",
                                        "message"=>"Guardado correctamente."
                                    ];
                                }
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error al guardar",
                                    "message"=>"Título, descripción y objetivos del proyecto son campos necesarios. Intente nuevamente."
                                ];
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
                
                case 'accept':
                    ProjectsModel::accept_project($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'edit':

                    if(isset($_POST['delete']) && $_POST['delete'] != '') {
                        ProjectsModel::delete_project_associate($paths[3], $_POST['delete'] );
                    }

                    if(isset($_POST['associate_id']) && $_POST['associate_id'] != '') {
                        ProjectsModel::add_project_associate($paths[3], $_POST['associate_id']);
                    }

                    if(isset($_POST['delete_item']) && $_POST['delete_item'] != '') {
                        ProjectsModel::delete_project_budget($_POST['delete_item']);
                    }

                    if (isset($_POST['action'])) {

                        if ($_POST['action'] == 'ADD') {

                            if (isset($_POST['item'])  && $_POST['item'] != '') {
                                ProjectsModel::add_project_budget(
                                    $paths[3],
                                    $_POST['item'],
                                    $_POST['quantity'],
                                    $_POST['price']
                                );
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"warning",
                                    "title"=>"No se pudo agregar.",
                                    "message"=>"Ítem, cantidad y precio son campos necesarios."
                                ];
                            }
                            echo "<script>window.location.href = '$path/edit/$paths[3]';</script>";

                        }

                        if ($_POST['action'] == 'UPDATE') {

                            $status = ProjectsModel::update_project(
                                $paths[3],
                                $_POST['title'],
                                $_POST['start_date'],
                                $_POST['estimated_time'],
                                $_POST['units'],
                                $_POST['department_id'],
                                $_POST['worker_id'],
                                $_POST['scope'],
                                $_POST['goals'],
                                $_SESSION[$appname]['profile']['id']
                            );
                            if ($status) {
                                unset($_SESSION[$appname][$path]['project']); 
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Actualizado",
                                        "message"=>"Actualizado correctamente."
                                ];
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
                        $project = ProjectsModel::get_project($paths[3])[0];
                        $project_associates = ProjectsModel::get_project_associates($paths[3]);
                        $project_budget_items = ProjectsModel::get_project_budget($paths[3]);

                        ProjectsViews::open_container($home, $path, $group, $title);
                        ProjectsViews::form_edit_project($path, $project, $departments, $workers, $project_associates, $project_budget_items);
                        ProjectsViews::close_container();
                    }
                    break;
                
                case 'view':
                    $project = ProjectsModel::get_project($paths[3])[0];
                    $project_associates = ProjectsModel::get_project_associates($paths[3]);
                    $project_budget_items = ProjectsModel::get_project_budget($paths[3]);

                    ProjectsViews::open_container($home, $path, $group, $title);
                    ProjectsViews::form_view_project($path, $project, $project_associates, $project_budget_items);
                    ProjectsViews::close_container();
                    break;
                
                case 'reject':
                    $status = ProjectsModel::reject_project($paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Rechazado",
                            "message"=>"Rechazado correctamente."
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
            $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
            $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
            $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : array();
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(240,241,242);

            $filter['status_options'] = Utilities::get_status_descriptions('projects');
            $filter['departments'] = WorkersModel::get_departments();

            $projects = ProjectsModel::get_projects($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $projects);
            $projects = $paginator['slice'];

            ProjectsViews::open_container($home, $path, $group, $title);
            ProjectsViews::form_actions($path, $actions);
            ProjectsViews::form_filter($path, $filter);
            ProjectsViews::list_projects($path, $projects, $actions);
            ProjectsViews::form_pagination($path, $paginator);
            ProjectsViews::close_container();
        }

        return ProjectsViews::output(true);
    }
}

?>