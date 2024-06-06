<?php
error_reporting(-1);

class Controller
{

    public static function _construct()
    {
    }

    public static function start($home, $module, $paths, $appname)
    {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Workers.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if ($paths[2] != 'filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == "SEARCH") {
                            if ($_POST['keyword'] != '') {
                                $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword'];
                            }
                            if ($_POST['status'] != '*') {
                                $_SESSION[$appname][$path]['filter']['status'] = $_POST['status'];
                            }
                        }
                        if ($_POST['action'] == "CLEAR") {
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
                    } else {
                        $workers = WorkersModel::sync_pg_workers();

                        WorkersViews::open_container($home, $path, $group, $title);
                        WorkersViews::form_load_workers($path, $workers);
                        WorkersViews::close_container();
                    }
                    break;

                case 'add':
                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = Utilities::save_photo($_FILES['photo']);
                        if ($_POST['document_number'] != '' && $_POST['names'] != '' && $_POST['surnames'] != '') {
                            WorkersModel::add_worker(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['names'],
                                $_POST['surnames'],
                                $_POST['address'],
                                $_POST['city'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['driver_license'],
                                "",
                                $photo_status
                            );

                            /*WorkersModel::add_contract(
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
                            );*/
                            if (isset($_SESSION[$appname][$path]['return'])) {
                                unset($_SESSION[$appname][$path]['return']);
                                echo "<script>window.history.go(-2);</script>";
                            } else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        } else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    } else {
                        WorkersViews::open_container($home, $path, $group, $title);
                        WorkersViews::form_add_worker($path);
                        WorkersViews::close_container();

                        if (isset($paths[4]) && $paths[4] == 'return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                    break;

                case 'edit':
                    if (isset($_POST['delete_st'])) {
                        WorkersModel::delete_study($_POST['delete_st']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['delete_ex'])) {
                        WorkersModel::delete_experience($_POST['delete_ex']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['delete_rf'])) {
                        WorkersModel::delete_reference($_POST['delete_rf']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['delete_rl'])) {
                        WorkersModel::delete_relative($_POST['delete_rl']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == 'SEND') {
                            WorkersModel::add_observation(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['user_data_id'],
                                $_POST['observation']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                        if ($_POST['action'] == 'SAVE') {
                            header('Access-Control-Allow-Origin: *');
                            $photo_status = Utilities::save_photo($_FILES['photo']);

                            WorkersModel::edit_worker(
                                $_POST['user_data_id'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['name'],
                                $_POST['address'],
                                $_POST['city'],
                                $_POST['phones'],
                                $_POST['email'],
                                $_POST['driver_license'],
                                $_POST['marital_status'],
                                $_POST['profile'],
                                $photo_status
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }

                        if ($_POST['action'] == "SAVE_ST") {
                            WorkersModel::add_study(
                                $_POST['user_data_id'],
                                $_POST['obtained_title'],
                                $_POST['institution_name'],
                                $_POST['city'],
                                $_POST['graduation_year']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }

                        if ($_POST['action'] == "SAVE_EX") {
                            WorkersModel::add_experience(
                                $_POST['user_data_id'],
                                $_POST['company_name'],
                                $_POST['position_name'],
                                $_POST['city'],
                                $_POST['work_description'],
                                $_POST['start_date'],
                                $_POST['end_date'],
                                $_POST['time_desc']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }

                        if ($_POST['action'] == "SAVE_RF") {
                            WorkersModel::add_reference(
                                $_POST['user_data_id'],
                                $_POST['reference_type'],
                                $_POST['reference_name'],
                                $_POST['reference_occupation'],
                                $_POST['reference_address'],
                                $_POST['reference_phone']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }

                        if ($_POST['action'] == "SAVE_RL") {
                            WorkersModel::add_relative(
                                $_POST['user_data_id'],
                                $_POST['rel_document'],
                                $_POST['rel_name'],
                                $_POST['rel_type'],
                                $_POST['rel_occupation'],
                                $_POST['birthdate']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                    } else {
                        $worker = WorkersModel::get_worker($paths[3]);
                        $filter['worker_id'] = $worker[0]['user_data_id'];

                        $contracts = WorkersModel::get_contracts($filter);
                        $observations = WorkersModel::get_observations($filter);
                        $studies = WorkersModel::get_worker_studies($filter);
                        $experience = WorkersModel::get_worker_experience($filter);
                        $references = WorkersModel::get_worker_references($filter);
                        $relatives = WorkersModel::get_worker_relatives($filter);

                        WorkersViews::open_container($home, $path, $group, $title);
                        WorkersViews::form_edit_worker($path, $worker[0], $observations, $studies, $experience, $references, $relatives);
                        WorkersViews::close_container();
                    }
                    break;

                case 'contracts':
                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == "SAVE") {
                            WorkersModel::add_contract(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['worker_id'],
                                $_POST['department_id'],
                                $_POST['position_name'],
                                $_POST['wage'],
                                $_POST['start_date'],
                                $_POST['end_date'],
                                $_POST['contract_type'],
                                $_POST['eps'],
                                $_POST['afp'],
                                $_POST['ccf'],
                                $_POST['arp'],
                                $_POST['risk_level']
                            );
                            echo "<script>window.history.go(-2);</script>";
                        }
                        if ($_POST['action'] == "UPDATE") {
                            WorkersModel::edit_contract(
                                $_POST['contract_id'],
                                $_POST['start_date'],
                                $_POST['end_date'],
                                $_POST['department_id'],
                                $_POST['position_name'],
                                $_POST['contract_type'],
                                $_POST['wage'],
                                $_POST['eps'],
                                $_POST['afp'],
                                $_POST['ccf'],
                                $_POST['arp'],
                                $_POST['risk_level']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                    } else {
                        if (isset($paths[3])) {
                            $worker = WorkersModel::get_worker($paths[3]);
                            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                            $filter['employee'] = true;
                            $filter['worker_id'] = $worker[0]['document_number'];
                            $contracts = WorkersModel::get_contracts($filter);
                            $filter['worker_id'] = $worker[0]['user_data_id'];
                            $filter['worker'] = $worker[0]['user_data_id'];

                            $observations = WorkersModel::get_observations($filter);
                            $contract_types = WorkersModel::get_contract_types();
                            $departments = WorkersModel::get_departments();


                            WorkersViews::open_container($home, $path, $group, $title);
                            WorkersViews::form_contracts($path, $worker[0], null, $contracts, $observations, $contract_types, $departments);
                            WorkersViews::close_container();
                        } else {
                            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                            $filter['employee'] = true;
                            $workers = WorkersModel::get_workers($filter);

                            $contracts = WorkersModel::get_contracts($filter);
                            $observations = WorkersModel::get_observations($filter);
                            $contract_types = WorkersModel::get_contract_types();
                            $departments = WorkersModel::get_departments();

                            WorkersViews::open_container($home, $path, $group, $title);
                            WorkersViews::form_contracts($path, null, $workers, $contracts, $observations,  $contract_types, $departments);
                            WorkersViews::close_container();
                        }
                    }
                    break;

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
                    } else {
                        $worker = WorkersModel::get_worker($paths[3]);
                        $filter['worker_id'] = $worker[0]['user_data_id'];
                        $filter['worker'] = $worker[0]['user_data_id'];
                        $observations = WorkersModel::get_observations($filter);
                        $vacations = WorkersModel::get_vacations($paths[3]);
                        WorkersViews::open_container($home, $path, $group, $title);
                        WorkersViews::form_vacations($path, $worker[0], $observations, $vacations);
                        WorkersViews::close_container();
                    }
                    break;

                    /*case 'references':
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
                        $worker = WorkersModel::get_worker($paths[3]);
                        $references = WorkersModel::get_references($paths[3]);

                        WorkersViews::open_container($home, $path, $group, $title);
                        WorkersViews::form_references($path, $worker[0], $references);
                        WorkersViews::close_container();
                    }
                    break;*/

                case 'view':
                    $worker = WorkersModel::get_worker($paths[3]);
                    $filter['worker'] = $worker[0]['document_number'];
                    $filter['worker_id'] = $worker[0]['user_data_id'];
                    $observations = WorkersModel::get_observations($filter);

                    $mode = $paths[4] ?? '';

                    $data = [
                        'studies' => [],
                        'references' => [],
                        'experience' => [],
                        'relatives' => [],
                        'contracts' => [],
                        'contract_types' => [],
                        'departments' => []
                    ];

                    switch ($mode) {
                        case '':
                            $data['studies'] = WorkersModel::get_worker_studies($filter);
                            $data['references'] = WorkersModel::get_worker_references($filter);
                            $data['experience'] = WorkersModel::get_worker_experience($filter);
                            $data['relatives'] = WorkersModel::get_worker_relatives($filter);
                            $data['contracts'] = WorkersModel::get_contracts($filter);

                            break;                            

                        case 'contract':

                            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                            $filter['employee'] = true;
                            $filter['worker_id'] = $worker[0]['document_number'];
                            $data['contracts'] = WorkersModel::get_contracts($filter);
                            $filter['worker_id'] = $worker[0]['user_data_id'];
                            $filter['worker'] = $worker[0]['user_data_id'];
                            $data['observations'] = WorkersModel::get_observations($filter);
                            $data['contract_types'] = WorkersModel::get_contract_types();
                            $data['departments'] = WorkersModel::get_departments();

                            break;

                        case 'vacations':

                            $data['vacations'] = WorkersModel::get_vacations($paths[3]);
                            break;

                        case 'payroll':
                            break;
                    }

                    WorkersViews::open_container($home, $path, $group, $title);
                    WorkersViews::form_view_worker($path, $worker[0], $observations, $data, $mode);
                    WorkersViews::close_container();


                    break;

                case 'enable':
                    WorkersModel::enable_worker($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'disable':
                    WorkersModel::disable_worker($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                    break;
            }
        } else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : array(2, 3);
            $filter['employee'] = isset($session[$path]['filter']['employee'])  ? $session[$path]['filter']['employee'] : true;

            $filter['status_options'] = Utilities::get_status_descriptions('workers');

            $workers = WorkersModel::get_workers($filter);

            WorkersViews::open_container($home, $path, $group, $title);
            WorkersViews::form_actions($path, $actions);
            WorkersViews::form_filter($path, $filter);
            WorkersViews::list_workers($path, $workers, $actions);
            //WorkersViews::form_pagination($path);
            WorkersViews::close_container();
        }

        return WorkersViews::output(true);
    }
}
