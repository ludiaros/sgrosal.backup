<?php
class Controller {

    public function _construct() {

    }

    public function start($home, $module, $paths, $appname) {
        
        include_once("./Models/Users.php");
        include_once("./Models/Permissions.php");
        include_once("./Views/Settings.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];
        $error = null;
        $roles = UsersModel::get_roles();
        if(isset($paths[2])) {
            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }
            switch($paths[2]) {
                case 'accounts':
                    if(isset($_POST['action'])) {
                        if($_POST['user_id']> 0){
                            UsersModel::edit_user_account(
                                $_POST['user_id'],
                                $_POST['username'],
                                $_POST["role_id"],
                                $_POST['password'],
                            );
                            echo "<script>window.history.go(-2);</script>";
                        } else {
                            if(!empty($_POST['username']) or !empty($_POST['password'])) {
                                UsersModel::add_account(
                                    $_POST['username'],
                                    $_POST['password'],
                                    $_POST["role_id"]
                                );
                            } else {
                                $error= "Proporciona datos para la creación de una cuenta.";
                            }

                            echo "<script>window.history.go(-1);</script>";
                        }
                    } else {
                        $accounts = UsersModel::get_user_accounts();
                        $account = null;
                        if(isset($paths[3]) && $paths[3] == 'edit') {
                            $account = UsersModel::get_user($paths[4])[0];
                        }
                        SettingsViews::open_container($home, $path, $group, $title);
                        SettingsViews::form_accounts($path, $accounts, $account, $roles, $error);
                        SettingsViews:: close_container();
                    }
                break;
                case "permissions":
                    SettingsViews::open_container($home, $path, $group, $title);
                    SettingsViews::list_permissions($path);
                    SettingsViews:: close_container();
                break;
                case "add": 
                    $groups = PermissionsModel::get_groups();
                    View::pre($path);
                    if(isset($paths[3]) && $paths[3] == 'module') {

                        if(isset($_POST["action"])) {
                            View::pre($_POST);
                            Permissions::add_module(
                                $_POST['group_id'],
                                $_POST['path'],
                                $_POST['file'],
                                $_POST['pages'],
                                $_POST['icon'],
                                $_POST['name'],
                                $_POST['description'],
                            );
                            ##echo "<script>window.history.go(-1);</script>";
                        } else {
                            SettingsViews::open_container($home, $path, $group, $title);
                            SettingsViews::form_add_module($path, $groups, $roles);
                            SettingsViews:: close_container();
                        }
                    }
                    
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

            SettingsViews::open_container($home, $path, $group, $title);
            SettingsViews::form_actions($path, $actions);
            SettingsViews::close_container();
        }

        return SettingsViews::output(true);
    }
}
?>