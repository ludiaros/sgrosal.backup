<?php
class Controller
{
    public function _construct(){}

    public function start($home, $module, $paths, $appname)
    {
        include_once("./Models/Utilities.php");
        include_once("./Models/Phones.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Phones.php");
        include_once("./Models/Users.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        PhonesViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset ($_SESSION[$appname][$path]['alerts']);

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
                        unset($_SESSION[$appname][$path]['request']['phones'][$_POST['delete']]);
                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == 'CREATE') {
                            $status = PhoneModel::add_phone(
                                $_POST['worker_name'],
                                $_POST['role'],
                                $_POST['department_id'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['extension'],
                            );

                            if ($status===true) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Guardado",
                                    "message"=>"Guardado correctamente"
                                ];
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error al guardar",
                                    "message"=>"Verifique los datos e intente nuevamente"
                                ];
                            }

                            echo "<script>window.location.href = '$path';</script>";
                        }

                        if ($_POST['action'] == 'CLEAR') {
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    }
                    else {
                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers();
                        $departments = WorkersModel::get_departments();
                        $roles = UsersModel::get_roles($filter);

                        PhonesViews::open_container($home, $path, $group, $title);
                        PhonesViews::form_add_phone($path, $workers, $roles, $departments);
                        PhonesViews::close_container();
                    }
                    break;

                    case 'edit':
                        if (isset($_POST['action'])) {
                            if ($_POST['action'] == "UPDATE") {

                                $status = PhoneModel::update_phone(
                                    $paths[3],
                                    $_POST['role'],
                                    $_POST['department_id'],
                                    $_POST['phone'],
                                    $_POST['extension'],
                                    $_POST['email']
                                );

                                if ($status) {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"warning",
                                        "title"=>"Modificado",
                                        "message"=>"Modificado correctamente"
                                    ];
                                }
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                        else {
                            $contact = PhoneModel::get_phone_by_id($paths[3])[0];
                            $departments = WorkersModel::get_departments();

                            PhonesViews::open_container($home, $path, $group, $title);
                            PhonesViews::form_edit_phone($path, $contact, $departments);
                            PhonesViews::close_container();
                        }
                        break;

                case 'delete':
                    PhoneModel::update_status($paths[3], 1);
                    $_SESSION[$appname][$path]['alerts'][] = [
                        "type"=>"danger",
                        "title"=>"Eliminado",
                        "message"=>"Eliminado correctamente"
                    ];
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

            $filter['worker_name'] = isset($session[$path]['filter']['worker_name'])      ? $session[$path]['filter']['worker_name']     : '';
            $filter['phone'] = isset($session[$path]['filter']['phone'])      ? $session[$path]['filter']['phone']     : '';
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [1, 2];
            $filter['status_options'] = array_slice(Utilities::get_status_descriptions('all'), 1,2);

            $phones = PhoneModel::get_phones($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $phones);
            $paged_phones = $paginator['slice'];

            PhonesViews::open_container($home, $path, $group, $title);
            PhonesViews::form_actions($path, $actions);
            PhonesViews::form_filter($path, $filter);
            PhonesViews::list_phones($path, $paged_phones, $actions);
            PhonesViews::form_pagination($path, $paginator);
            PhonesViews::close_container();
        }
        return PhonesViews::output(true);
    }
}