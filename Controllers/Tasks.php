<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Tasks.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Tasks.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        TasksViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset($_SESSION[$appname][$path]['alerts']);

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='enable' && $paths[2]!='disable' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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

                case 'enable':
                    $status = TasksModel::enable_job($paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Habilitado",
                            "message"=>"Labor habilitada."
                        ];
                    }
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'disable':
                    $status = TasksModel::disable_job($paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Deshabilitado",
                            "message"=>"Labor deshabilitada."
                        ];
                    }
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'add':
                    if (isset($_POST['action'])) {
                        if ($_POST['worker_id']!=0 && $_POST['job_id']!=0 && $_POST['precio_unidad']!="0") {
                            $status = TasksModel::add_task(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['day'],
                                $_POST['worker_id'],
                                $_POST['job_id'],
                                $_POST['plant_id'],
                                $_POST['plant_from_id'],
                                $_POST['seccion'],
                                $_POST['seccion_origen'],
                                $_POST['mesa'],
                                $_POST['cantidad_ingresada'],
                                $_POST['cantidad_usada'],
                                $_POST['precio_unidad'],
                                $_POST['observations'],
                                $_POST['calification']
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Guardado",
                                    "message"=>"Guardado correctamente."
                                ];
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Error al guardar."
                                ];
                            }
                            if ($_POST['action']=='CREATE') {
                                unset($_SESSION[$appname][$path]['resume']);
                                echo "<script>window.location.href = '$path';</script>";
                            }
                            if ($_POST['action']=='CONTINUE') {
                                $_SESSION[$appname][$path]['resume']['worker_id'] = $_POST['worker_id'];
                                $_SESSION[$appname][$path]['resume']['worker_name'] = $_POST['worker_name'];
                                echo "<script>window.location.href = '$path/add';</script>";
                            }
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['employee'] = true;
                        //$filter['department'] = array(1,2,3,4,5);

                        $filter['status'] = array(2);
                        $workers = WorkersModel::get_workers($filter);

                        $filter['status'] = array(2);
                        $jobs = TasksModel::get_jobs($filter);

                        $filter['status'] = array(2);
                        //$plants = PlantsModel::get_products($filter);
                        $plants = PlantsModel::pg_get_plants();

                        $filter['worker_id'] = $_SESSION[$appname][$path]['resume']['worker_id'] ?? '';
                        $filter['worker_name'] = $_SESSION[$appname][$path]['resume']['worker_name'] ?? '';

                        TasksViews::open_container($home, $path, $group, $title);
                        TasksViews::form_add_task($path, $filter, $workers, $jobs, $plants);
                        TasksViews::close_container();
                    }
                    break;

                case 'upload':
                    if (isset($_POST['action'])) {
                        TasksModel::update_prices($_FILES['file']);
                    }
                    else {
                        TasksViews::open_container($home, $path, $group, $title);
                        TasksViews::form_upload_prices($path);
                        TasksViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['cantidad_ingresada']!=='') {
                            $status = TasksModel::edit_task(
                                $_POST['task_id'],
                                $_POST['seccion'],
                                $_POST['seccion_origen'],
                                $_POST['mesa'],
                                $_POST['cantidad_ingresada'],
                                $_POST['precio_unidad'],
                                $_POST['observations'],
                                $_POST['calification'],
                                isset($_POST['status']) ? $_POST['status'] : null
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Editado",
                                    "message"=>"Editado correctamente."
                                ];
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Error al editar."
                                ];
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $task = TasksModel::get_task($paths[3]);

                        $filter['employee'] = true;
                        //$filter['department'] = array(1,2,3,4,5);

                        $filter['status'] = array(2);
                        $workers = WorkersModel::get_workers($filter);

                        $filter['status'] = array(2);
                        $jobs = TasksModel::get_jobs($filter);

                        $filter['status'] = array(2);
                        //$plants = PlantsModel::get_products($filter);
                        $plants = PlantsModel::pg_get_plants();

                        TasksViews::open_container($home, $path, $group, $title);
                        TasksViews::form_edit_task($path, $task[0], $workers, $jobs, $plants);
                        TasksViews::close_container();
                    }
                    break;

                case 'view':
                    $task = TasksModel::get_task($paths[3]);

                    TasksViews::open_container($home, $path, $group, $title);
                    TasksViews::form_view_task($path, $task[0]);
                    TasksViews::close_container();
                    break;

                case 'jobs':
                    if (isset($_POST['action'])) {
                        if ($_POST['job_id']>0) {
                            $status = TasksModel::edit_job(
                                $_POST['job_id'],
                                $_POST['internal_code'],
                                $_POST['job_description'],
                                $_POST['price']
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Actualizado",
                                    "message"=>"Labor actualizada."
                                ];
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Error al actualizar labor."
                                ];
                            }
                            echo "<script>window.history.go(-2);</script>";
                        }
                        else {
                            $status = TasksModel::add_job(
                                $_POST['internal_code'],
                                $_POST['job_description'],
                                $_POST['price']
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Agregado",
                                    "message"=>"Labor agregada."
                                ];
                            }
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = array(2);
                        $jobs = TasksModel::get_jobs($filter);
                        $job = null;

                        if (isset($paths[3]) && $paths[3]=='edit') {
                            $job = TasksModel::get_job($paths[4])[0];
                        }

                        TasksViews::open_container($home, $path, $group, $title);
                        TasksViews::form_configure_jobs($path, $jobs, $job);
                        TasksViews::close_container();
                    }
                    break;

                case 'approve':
                    $status = TasksModel::approve_task($_SESSION[$appname]['profile']['id'], $paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Aprobado",
                            "message"=>"Registro aprobado."
                        ];
                    } else {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"danger",
                            "title"=>"Error",
                            "message"=>"Error al aprobar registro."
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'delete':
                    $task = TasksModel::get_task($paths[3]);

                    if ($_SESSION[$appname]['profile']['id']==$task[0]['created_by'] && $task[0]['elapsed']<900) {
                        $status = TasksModel::delete_task(
                            $_SESSION[$appname]['profile']['id'],
                            $task[0]['task_id']
                        );
                        if ($status) {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"warning",
                                "title"=>"Alerta",
                                "message"=>"Se ha eliminado eliminado el registro."
                            ];
                        }
                        else {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"danger",
                                "title"=>"Error",
                                "message"=>"No se pudo eliminar el registro."
                            ];
                        }
                    }
                    else {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"danger",
                            "title"=>"Error",
                            "message"=>"No se pudo eliminar el registro."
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

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [4, 7];

            $filter['status_options'] = Utilities::get_status_descriptions('production');

            $tasks = TasksModel::get_tasks($filter);

            TasksViews::open_container($home, $path, $group, $title);
            TasksViews::form_actions($path, $actions);
            TasksViews::form_filter($path, $filter);
            TasksViews::list_tasks($path, $tasks, $filter, $actions);
            //TasksViews::form_pagination($path);
            TasksViews::close_container();
        }

        return TasksViews::output(true);
    }
}
?>
