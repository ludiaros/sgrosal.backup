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
                            if(!empty($_POST['username']) and !empty($_POST['password'])) {
                                UsersModel::add_account(
                                    $_POST['username'],
                                    $_POST['password'],
                                    $_POST["role_id"]
                                );
                            }

                            echo "<script>window.history.go(-1);</script>";
                        }
                    } else {
                        $roles = UsersModel::get_roles();
                        $accounts = UsersModel::get_user_accounts();
                        $account = null;
                        if(isset($paths[3]) && $paths[3] == 'edit') {
                            $account = UsersModel::get_user($paths[4])[0];
                        }
                        SettingsViews::open_container($home, $path, $group, $title);
                        SettingsViews::form_accounts($path, $accounts, $account, $roles);
                        SettingsViews:: close_container();
                    }
                break;
                case "permissions":
                    $list_modules = PermissionsModel::get_modules();
                    $list_total_actions = PermissionsModel::get_actions();
                    SettingsViews::open_container($home, $path, $group, $title);
                    SettingsViews::list_permissions($path, $list_modules, $list_total_actions);
                    SettingsViews:: close_container();
                break;
                case "add":
                    if(isset($paths[3]) && $paths[3] == 'module') {

                        if(isset($_POST["action"])) {
                            $access_to = array_slice($_POST, 7);
                            unset($access_to['action']);
                            View::pre($_POST);
                            if(!empty($_POST['path'])  and !empty($_POST['file']) and
                             !empty($_POST['pages'])  and !empty($_POST['icon']) and !empty($_POST['name'])) {
                                PermissionsModel::add_module(
                                    $_POST['group_id'],
                                    $_POST['path'],
                                    $_POST['file'],
                                    $_POST['pages'],
                                    $_POST['icon'],
                                    $_POST['name'],
                                    $_POST['description'],
                                    $access_to
                                ); 
                             }
                             echo "<script>window.location.href = '$path/add/module';</script>";
                        } else {

                            $roles = UsersModel::get_roles();
                            $groups = PermissionsModel::get_groups();
                            SettingsViews::open_container($home, $path, $group, $title);
                            SettingsViews::form_add_module($path, $groups, $roles);
                            SettingsViews:: close_container();
                        }
                    } else {
                        
                        if(isset($_POST["action"])) {
                            $access_to = array_slice($_POST, 8);
                            unset($access_to['action']);
                            if(!empty($_POST['action_name']) and !empty($_POST['action_path']) and !empty($_POST['action_title']) 
                            and !empty($_POST['action_icon']) and !empty($_POST['action_class'])
                            and !empty($_POST['type'])) {
                                PermissionsModel::add_action(
                                    $_POST["module_id"],
                                    $_POST['action_name'],
                                    $_POST['action_path'],
                                    $_POST['action_title'],
                                    $_POST['action_icon'],
                                    $_POST['action_class'],
                                    $_POST['type'],
                                    $_POST['if_status'],
                                    $access_to
                                );
                            }
                            echo "<script>window.location.href = '$path/add/action';</script>";
                        } else {
                            $list_modules = PermissionsModel::get_modules();
                            $roles = UsersModel::get_roles();
                            SettingsViews::open_container($home, $path, $group, $title);
                            SettingsViews::form_add_action($path, $list_modules, $roles);
                            SettingsViews:: close_container();
                        }
                    }
                    
                break;

                case "edit":
                    if(isset($paths[3]) && $paths[3] == 'module') {
                        $module = PermissionsModel::get_module($paths[4])[0];
                        $access_to = explode(",", $module["access_to"]);
                        if(isset($_POST["action"])) {
                            $access_to = array_slice($_POST, 7);
                            unset($access_to['action']);
                            if(!empty($_POST['path'])  and !empty($_POST['file']) and
                             !empty($_POST['pages'])  and !empty($_POST['icon']) and !empty($_POST['name'])) {
                                PermissionsModel::edit_module(
                                    $paths[4],
                                    $_POST['group_id'],
                                    $_POST['path'],
                                    $_POST['file'],
                                    $_POST['pages'],
                                    $_POST['icon'],
                                    $_POST['name'],
                                    $_POST['description'],
                                    $access_to
                                ); 
                             }
                             echo "<script>window.history.go(-1);</script>"; 

                        } else {
                            $roles = UsersModel::get_roles();
                            $groups = PermissionsModel::get_groups();
                            SettingsViews::open_container($home, $path, $group, $title);
                            SettingsViews::form_edit_module($path, $groups, $roles, $module, $access_to);
                            SettingsViews:: close_container();
                        }
                    } elseif ($paths[3] && $paths[3] == 'action'){
                        $action = PermissionsModel::get_action($paths[4])[0];
                        $access_to = explode(",", $action["action_access_to"]);
                        if(isset($_POST["action"])){
                            $access_to = array_slice($_POST, 8);
                            unset($access_to['action']);
                            if(!empty($_POST['action_name']) and !empty($_POST['action_path']) and !empty($_POST['action_title']) 
                            and !empty($_POST['action_icon']) and !empty($_POST['action_class'])
                            and !empty($_POST['type'])) {
                                PermissionsModel::edit_action(
                                    $paths[4],
                                    $_POST["module_id"],
                                    $_POST['action_name'],
                                    $_POST['action_path'],
                                    $_POST['action_title'],
                                    $_POST['action_icon'],
                                    $_POST['action_class'],
                                    $_POST['type'],
                                    $_POST['if_status'],
                                    $access_to
                                );
                            }
                            echo "<script>window.history.go(-1);</script>";
                        } else {
                            $list_modules = PermissionsModel::get_modules();
                            $roles = UsersModel::get_roles();
                            SettingsViews::open_container($home, $path, $group, $title);
                            SettingsViews::form_edit_action($path, $list_modules, $roles, $action, $access_to);
                            SettingsViews:: close_container();
                        }
                    }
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