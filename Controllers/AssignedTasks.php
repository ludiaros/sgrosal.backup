<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Models/AssignedTasks.php");
        include_once("./Views/AssignedTasks.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        AssignedTaskViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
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
                    if (isset($_POST['action'])) {
                        $status = AssignedTasksModel::add_assigned_task(
                            $_SESSION[$appname]['profile']['id'],
                            $meeting_id='NULL',
                            $_POST['start_date'],
                            $_POST['estimated_time'],
                            $_POST['units'],
                            $_POST['task_description'],
                            $_POST['type_id'],
                            $_POST['worker_id'],
                            $_POST['department_id'],
                            $_POST['observations'],
                            $_POST['score'],
                            $_POST['priority']

                        );
                        if ($status) {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"success",
                                "title"=>"Guardado.",
                                "message"=>"Guardado correctamente."
                            ];
                        }
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = array(2);

                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $types = AssignedTasksModel::get_types();

                        AssignedTaskViews::open_container($home, $path, $group, $title);
                        AssignedTaskViews::form_add_assigned_task($path, $workers, $departments, $types);
                        AssignedTaskViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        $status = AssignedTasksModel::edit_assigned_task(
                            $_POST['task_id'],
                            $_POST['start_date'],
                            $_POST['estimated_time'],
                            $_POST['units'],
                            $_POST['task_description'],
                            $_POST['type_id'],
                            $_POST['worker_id'],
                            $_POST['department_id'],
                            $_POST['observations'],
                            $_POST['score'],
                            $_POST['priority']
                        );

                        if ($status) {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"success",
                                "title"=>"Editado.",
                                "message"=>"Editado correctamente."
                            ];
                        }
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = array(2);

                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $types = AssignedTasksModel::get_types();

                        $task = AssignedTasksModel::get_assigned_task($paths[3]);

                        AssignedTaskViews::open_container($home, $path, $group, $title);
                        AssignedTaskViews::form_edit_assigned_task($path, $task[0], $workers, $departments, $types);
                        AssignedTaskViews::close_container();
                    }
                    break;

                case 'time':
                    if (isset($_POST['action'])) {
                        if ($_POST['time_id']>0) {
                            AssignedTasksModel::edit_task_time(
                                $_POST['time_id'],
                                $_POST['day'],
                                $_POST['start_hour'],
                                $_POST['end_hour'],
                                $_POST['details']
                            );
                            echo "<script>window.history.go(-2);</script>";
                        }
                        else {
                            AssignedTasksModel::add_task_time(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['task_id'],
                                $_POST['day'],
                                $_POST['start_hour'],
                                $_POST['end_hour'],
                                $_POST['details']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['task_id'] = $paths[3];
                        $filter['status'] = [2, 3];
                        $times = AssignedTasksModel::get_task_times($filter);
                        $time = null;

                        if (isset($paths[4]) && $paths[4]=='edit') {
                            $time = AssignedTasksModel::get_task_time($paths[5])[0];
                        }

                        AssignedTaskViews::open_container($home, $path, $group, $title);
                        AssignedTaskViews::form_add_times($path, $filter['task_id'], $times, $time);
                        AssignedTaskViews::close_container();
                    }
                break;

                case 'view':
                    $task = AssignedTasksModel::get_assigned_task($paths[3]);

                    $filter['task_id'] = $paths[3];
                    $filter['status'] = [2];
                    $times = AssignedTasksModel::get_task_times($filter);

                    AssignedTaskViews::open_container($home, $path, $group, $title);
                    AssignedTaskViews::form_view_assigned_task($path, $task[0], $times);
                    AssignedTaskViews::close_container();
                    break;

                case 'priority':
                    AssignedTasksModel::set_priority($_POST['task_id'], $_POST['priority']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'score':
                    AssignedTasksModel::set_score($_POST['task_id'], $_POST['score']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'complete':
                    $status = AssignedTasksModel::complete_assigned_task($_SESSION[$appname]['profile']['id'], $paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Finalizado",
                            "message"=>"Tarea finalizada."
                        ];
                    } else {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"danger",
                            "title"=>"Error",
                            "message"=>"Error al finalizar tarea."
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'reject':
                    $status = AssignedTasksModel::reject_assigned_task($_SESSION[$appname]['profile']['id'], $paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Rechazado",
                            "message"=>"Rechazado correctamente."
                        ];
                    } else {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"danger",
                            "title"=>"Error",
                            "message"=>"Error al rechazar tarea."
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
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

            $filter = AssignedTasksModel::get_default_filter($path, $filter, $session);

            $filter['status_options'] = Utilities::get_status_descriptions('assigned_tasks');
            $filter['departments'] = WorkersModel::get_departments();
            $filter['task_types'] = AssignedTasksModel::get_types();

            $assigned_tasks = AssignedTasksModel::get_assigned_tasks($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $assigned_tasks);
            $assigned_tasks = $paginator['slice'];

            AssignedTaskViews::open_container($home, $path, $group, $title);
            AssignedTaskViews::form_actions($path, $actions);
            AssignedTaskViews::form_filter($path, $filter);
            AssignedTaskViews::list_assigned_tasks($path, $assigned_tasks, $actions);
            AssignedTaskViews::form_pagination($path, $paginator);
            AssignedTaskViews::close_container();
        }

        return AssignedTaskViews::output(true);
    }
}
?>
