<?php
error_reporting(-1);

class Controller {

    public static function _construct() {
    }

    public static function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Workers.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            if ($_POST['keyword']!='') { $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword']; }
                            if ($_POST['status']!='*') { $_SESSION[$appname][$path]['filter']['status'] = $_POST['status']; }
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'upload':
                    if (isset($_POST['action'])) {
                        WorkersModel::upload_workers(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['workers']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $root = "D:/Nómina";
                        $workers = WorkersModel::get_exported_workers($root);

                        WorkersViews::open_container($title);
                        WorkersViews::form_load_workers($path, $root, $workers);
                        WorkersViews::close_container();
                    }
                break;

                case 'add':
                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = Utilities::save_photo($_FILES['photo']);
                        if ($_POST['document_number']!='' && $_POST['names']!='' && $_POST['surnames']!='') {
                            WorkersModel::add_worker(
                                $_POST['created_by'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['names'],
                                $_POST['surnames'],
                                $_POST['address'],
                                $_POST['phone'],
                                $_POST['email'],
                                $photo_status
                            );

                            WorkersModel::add_contract(
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['start_date'],
                                $_POST['end_date'],
                                $_POST['department_id'],
                                $_POST['department_position'],
                                $_POST['wage'],
                                $_POST['overtime_type_id'],
                                $_POST['overtime'],
                                $_POST['eps'],
                                $_POST['afp'],
                                $_POST['risk_level']
                            );
                            if (isset($_SESSION[$appname][$path]['return'])) {
                                unset($_SESSION[$appname][$path]['return']);
                                echo "<script>window.history.go(-2);</script>";
                            }
                            else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $departments = WorkersModel::get_departments();
                        $overtime_types = WorkersModel::get_overtime_types();

                        WorkersViews::open_container($title);
                        WorkersViews::form_add_worker($path, $_SESSION[$appname]['profile']['id'], $departments, $overtime_types);
                        WorkersViews::close_container();

                        if (isset($paths[3]) && $paths[3]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        WorkersModel::edit_worker(
                            $_POST['user_data_id'],
                            $_POST['names'],
                            $_POST['surnames'],
                            $_POST['address'],
                            $_POST['phone'],
                            $_POST['email']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $worker = WorkersModel::get_worker($paths[2]);

                        WorkersViews::open_container($title);
                        WorkersViews::form_edit_worker($path, $worker[0]);
                        WorkersViews::close_container();
                    }
                    break;

                /*case 'observations':
                    $worker = WorkersModel::get_worker($paths[2]);

                    WorkersViews::open_container($title);
                    WorkersViews::form_vacations($path, $worker[0], null);
                    WorkersViews::close_container();
                    break;*/

                case 'vacations':
                    if (isset($_POST['action'])) {
                        WorkersModel::add_vacation(
                            $_POST['worker_id'],
                            $_POST['date_ini'],
                            $_POST['period'],
                            $_POST['days'],
                            $_POST['status']
                        );
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $worker = WorkersModel::get_worker($paths[2]);
                        $vacations = WorkersModel::get_vacations($paths[2]);

                        WorkersViews::open_container($title);
                        WorkersViews::form_vacations($path, $worker[0], $vacations);
                        WorkersViews::close_container();
                    }
                    break;

                case 'references':
                    if (isset($_POST['action'])) {
                        WorkersModel::add_reference(
                            $_POST['worker_id'],
                            $_POST['ref_name'],
                            $_POST['ref_address'],
                            $_POST['ref_phone'],
                            $_POST['type'],
                            $_POST['details']
                        );
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $worker = WorkersModel::get_worker($paths[2]);
                        $references = WorkersModel::get_references($paths[2]);

                        WorkersViews::open_container($title);
                        WorkersViews::form_references($path, $worker[0], $references);
                        WorkersViews::close_container();
                    }
                    break;

                case 'relatives':
                    if (isset($_POST['action'])) {
                        WorkersModel::add_relative(
                            $_POST['worker_id'],
                            $_POST['rel_name'],
                            $_POST['relationship'],
                            $_POST['birthdate']
                        );
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $worker = WorkersModel::get_worker($paths[2]);
                        $relatives = WorkersModel::get_relatives($paths[2]);

                        WorkersViews::open_container($title);
                        WorkersViews::form_relatives($path, $worker[0], $relatives);
                        WorkersViews::close_container();
                    }
                    break;

                case 'view':
                    $worker = WorkersModel::get_worker($paths[2]);

                    WorkersViews::open_container($title);
                    WorkersViews::form_view_worker($path, $worker[0]);
                    WorkersViews::close_container();
                    break;

                case 'enable':
                    WorkersModel::enable_worker($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'disable':
                    WorkersModel::disable_worker($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $modules[$paths[0]]['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_type'] = 'worker';
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(1,2,3);

            $filter['status_options'] = Utilities::get_status_descriptions('workers');

            $workers = WorkersModel::get_workers($filter);

            WorkersViews::open_container($title);
            WorkersViews::form_actions($path, $actions);
            WorkersViews::form_filter($path, $filter);
            WorkersViews::list_workers($path, $workers, $actions);
            //WorkersViews::form_pagination($path);
            WorkersViews::close_container();
        }

        return WorkersViews::output(true);
    }
}
?>