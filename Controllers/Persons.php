<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Persons.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Persons.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        PersonsViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset($_SESSION[$appname][$path]['alerts']);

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
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = Utilities::save_photo($_FILES['photo']);
                        if ($_POST['document_number']!='' && $_POST['names']!='') {
                            UsersModel::add_user(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['names'],
                                $_POST['surnames'],
                                $photo_status,
                                $_POST['address'],
                                $_POST['phones'],
                                $_POST['email'],
                                $_POST['user_type']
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


                        PersonsViews::open_container($title);
                        PersonsViews::form_add_person($path);
                        PersonsViews::close_container();

                        if (isset($paths[4]) && $paths[4]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['name']!='') {
                            UsersModel::edit_user(
                                $_POST['user_data_id'],
                                $_POST['name'],
                                $_POST['phones'],
                                $_POST['email'],
                                $_POST['password'],
                                $_POST['photo']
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
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $user = UsersModel::get_user($paths[3]);

                        UsersViews::open_container($title);
                        UsersViews::form_edit_user($path, $user[0]);
                        UsersViews::close_container();
                    }
                    break;

                case 'view':
                    $task = UsersModel::get_user($paths[3]);

                    PersonsViews::open_container($home, $path, $group, $title);
                    //PersonsViews::form_view_task($path, $task[0]);
                    PersonsViews::close_container();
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

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $tasks);
            $paged_tasks = $paginator['slice'];

            PersonsViews::open_container($home, $path, $group, $title);
            PersonsViews::form_actions($path, $actions);
            PersonsViews::form_filter($path, $filter);
            PersonsViews::list_tasks($path, $tasks, $actions);
            //PersonsViews::form_pagination($path);
            PersonsViews::close_container();
        }

        return PersonsViews::output(true);
    }
}
?>
