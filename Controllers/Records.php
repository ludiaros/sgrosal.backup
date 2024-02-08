<?php
class Controller
{

    public function _construct()
    {
    }

    public function start($home, $module, $paths, $appname)
    {

        include_once("./Models/Utilities.php");
        include_once("./Models/Records.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Records.php");


        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if ($paths[2] != 'filter' && $paths[2] != 'page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == "SEARCH") {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }
                        if ($_POST['action'] == "CLEAR") {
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
                    if (isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['request']['equipments'][$_POST['delete']]);
                    }

                    if (isset($_POST['action'])) {

                        if ($_POST['action'] == 'CREATE') {
                            $equipments = (isset($_SESSION[$appname][$path]['request']['equipments']) ? $_SESSION[$appname][$path]['request']['equipments'] : []);

                            RecordModel::add_record(
                                $_POST['creation_date'],
                                $_POST['worker_id'],
                                $_POST['department_id'],
                                $_POST['observations'],
                                $equipments
                            );
                            unset($_SESSION[$appname][$path]['request']['resume']);
                            unset($_SESSION[$appname][$path]['request']['equipments']);
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        if ($_POST['action'] == 'ADD') {
                            $_SESSION[$appname][$path]['request']['resume']['worker_id'] = $_POST['worker_id'];
                            $_SESSION[$appname][$path]['request']['resume']['worker_name'] = $_POST['worker_name'];
                            $_SESSION[$appname][$path]['request']['resume']['creation_date'] = $_POST['creation_date'];
                            $_SESSION[$appname][$path]['request']['resume']['department_id'] = $_POST['department_id'];
                            $_SESSION[$appname][$path]['request']['resume']['observations'] = $_POST['observations'];

                            if ($_POST['serial'] != "" && $_POST['brand'] != "" && $_POST['model'] != "") {
                                $_SESSION[$appname][$path]['request']['equipments'][$_POST['serial']]['serial'] = $_POST['serial'];
                                $_SESSION[$appname][$path]['request']['equipments'][$_POST['serial']]['brand'] = $_POST['brand'];
                                $_SESSION[$appname][$path]['request']['equipments'][$_POST['serial']]['model'] = $_POST['model'];
                                $_SESSION[$appname][$path]['request']['equipments'][$_POST['serial']]['details'] = $_POST['details'];
                            }

                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    } 
                    else {
                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers();
                        $departments = WorkersModel::get_departments($filter);
                        $resume = (isset($_SESSION[$appname][$path]['request']['resume']) ? $_SESSION[$appname][$path]['request']['resume'] : []);
                        $equipments = (isset($_SESSION[$appname][$path]['request']['equipments']) ? $_SESSION[$appname][$path]['request']['equipments'] : []);

                        RecordsViews::open_container($home, $path, $group, $title);
                        RecordsViews::form_add_record($path, $workers, $departments, $resume, $equipments);
                        RecordsViews::close_container();
                    }

                    break;

                case 'view':
                    $record = RecordModel::get_record($paths[3])[0];

                    RecordsViews::open_container($home, $path, $group, $title);
                    RecordsViews::view_record($home, $record);
                    RecordsViews::close_container();
                    break;

                case 'delivery':
                    RecordModel::edit_status(251, $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'return':
                    $_SESSION[$appname][$path]['request']['equipments'] = isset($_SESSION[$appname][$path]['request']['equipments']) ? $_SESSION[$appname][$path]['request']['equipments'] : RecordModel::get_equipments_by_record($paths[3], 'FIRSTCOLUMNASKEY');
                    $equipments = $_SESSION[$appname][$path]['request']['equipments'];
                    
                    if (isset($_POST['edit'])) {
                        $_SESSION[$appname][$path]['request']['equipment_resume'] =  $equipments[$_POST['edit']];
                    }   

                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == "UPDATE") {
                            $_SESSION[$appname][$path]['request']['equipments'][$_POST['equipment_id']][4] = $_POST['details'];
                            unset($_SESSION[$appname][$path]['request']['equipment_resume']);
                            echo "<script>window.location.href = '$path/return/$paths[3]';</script>";
                        }

                        if ($_POST['action'] == "SAVE") { 
                            $equipments = $_SESSION[$appname][$path]['request']['equipments'];
                            $status = RecordModel::update_equipments_details($equipments);
                            if ($status) {
                                 RecordModel::edit_status(252, $paths[3]);
                                 RecordModel::set_return_date($paths[3]);
                                 unset($_SESSION[$appname][$path]['request']['equipments']);
                                 unset($_SESSION[$appname][$path]['request']['equipment_resume']);
                                 echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                    }
                    else {
                        $record_resume = RecordModel::get_record($paths[3])[0];
                        $equipment_resume = isset($_SESSION[$appname][$path]['request']['equipment_resume']) ? $_SESSION[$appname][$path]['request']['equipment_resume'] : [];
                        RecordsViews::open_container($home, $path, $group, $title);
                        RecordsViews::form_edit_details($path, $record_resume, $equipments, $equipment_resume);
                        RecordsViews::close_container();
                    }
                    break;

                case 'delete':
                    RecordModel::edit_status(253, $paths[3]);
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

            $filter['employee'] = isset($session[$path]['filter']['employee'])      ? $session[$path]['filter']['employee']     : '';
            $filter['equipment'] = isset($session[$path]['filter']['equipment'])      ? $session[$path]['filter']['equipment']     : '';
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [250, 251, 252];
            $filter['status_options'] = Utilities::get_status_descriptions('records');

            $records = RecordModel::get_records($filter);
            
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $records);
            $paged_records = $paginator['slice'];

            RecordsViews::open_container($home, $path, $group, $title);
            RecordsViews::form_actions($path, $actions);
            RecordsViews::form_filter($path, $filter);
            RecordsViews::list_records($path, $paged_records, $actions);
            RecordsViews::form_pagination($path, $paginator);
            RecordsViews::close_container();
        }
        return RecordsViews::output(true);
    }
}
