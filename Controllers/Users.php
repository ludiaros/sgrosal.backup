<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Users.php");
        include_once("./Views/Users.php");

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

                case 'add':
                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = Utilities::save_photo($_FILES['photo']);
                        if ($_POST['document_number']!='' && $_POST['name']!='' && $_POST['username']!='' && $_POST['password']!='') {
                            UsersModel::add_user(
                                $_POST['created_by'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['name'],
                                $_POST['phones'],
                                $_POST['email'],
                                $photo_status,
                                $_POST['role_id'],
                                $_POST['username'],
                                $_POST['password']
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

                        $roles = UsersModel::get_roles();

                        UsersViews::open_container($title);
                        UsersViews::form_add_user($path, $roles, $_SESSION[$appname]['profile']['id']);
                        UsersViews::close_container();

                        if (isset($paths[3]) && $paths[3]=='return') {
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
                        $user = UsersModel::get_user($paths[2]);

                        UsersViews::open_container($title);
                        UsersViews::form_edit_user($path, $user[0]);
                        UsersViews::close_container();
                    }
                break;

                case 'view':
                    $user = UsersModel::get_user($paths[2]);

                    UsersViews::open_container($title);
                    UsersViews::form_view_user($path, $user[0]);
                    UsersViews::close_container();
                break;

                case 'enable':
                    UsersModel::enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    UsersModel::disable_account($paths[2]);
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
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['status_options'] = Utilities::get_status_descriptions('users');

            $users = UsersModel::get_users($filter);

            UsersViews::open_container($title);
            UsersViews::form_actions($path, $actions);
            UsersViews::form_filter($path, $filter);
            UsersViews::list_users($path, $users, $actions);
            //UsersViews::form_pagination($path);
            UsersViews::close_container();
        }

        return UsersViews::output(true);
    }
}
?>