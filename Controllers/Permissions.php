<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Permissions.php");
        include_once("./Models/Users.php");
        include_once("./Models/Utilities.php");
        include_once("./Views/Permissions.php");
        include_once("./Views/Users.php");

        $path = $module['path'];
        $title = $module['name'];
        $actions = $module['actions'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            if ($_POST['keyword']!='') { $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword']; }
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'add':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    switch ($paths[3]) {
                        case 'module':
                            if (isset($_POST['action'])) {
                                $status = PermissionsModel::add_module(
                                    $_POST['group_id'],
                                    $_POST['module'],
                                    $_POST['file'],
                                    $_POST['pages'],
                                    $_POST['icon'],
                                    $_POST['name'],
                                    $_POST['description'],
                                    $_POST['access_to']
                                );
                                if ($status) {
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                                else {
                                    echo "<script>window.history.go(-1);</script>";
                                }
                            }
                            else {
                                $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

                                $groups = PermissionsModel::get_groups();
                                $roles = UsersModel::get_roles($filter);

                                UsersViews::open_container($title);
                                PermissionsViews::form_add_module($path, $groups, $roles, $permissions=null);
                                UsersViews::close_container();
                            }
                            break;

                        case 'action':
                            if (isset($_POST['action'])) {
                                $status = PermissionsModel::add_action(
                                    $_POST['module_id'],
                                    $_POST['action_name'],
                                    $_POST['action_path'],
                                    $_POST['action_title'],
                                    $_POST['action_icon'],
                                    $_POST['action_class'],
                                    $_POST['type'],
                                    $_POST['if_status'],
                                    $_POST['action_access_to']
                                );
                                if ($status) {
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                                else {
                                    echo "<script>window.history.go(-1);</script>";
                                }
                            }
                            else {
                                $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

                                $modules = PermissionsModel::get_modules();
                                $roles = UsersModel::get_roles($filter);

                                UsersViews::open_container($title);
                                PermissionsViews::form_add_action($path, $modules, $roles, $permissions=null);
                                UsersViews::close_container();
                            }
                            break;

                        default:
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

                                if (isset($paths[4]) && $paths[4]=='return') {
                                    $_SESSION[$appname][$path]['return'] = true;
                                }
                            }
                            break;
                    }
                    break;

                case 'edit':
                    switch ($paths[3]) {
                        case 'module':
                            if (isset($_POST['action'])) {
                                PermissionsModel::edit_module(
                                    $_POST['module_id'],
                                    $_POST['group_id'],
                                    $_POST['module'],
                                    $_POST['file'],
                                    $_POST['pages'],
                                    $_POST['icon'],
                                    $_POST['name'],
                                    $_POST['description'],
                                    $_POST['access_to']
                                );

                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

                                $module = PermissionsModel::get_module($paths[4]);
                                $groups = PermissionsModel::get_groups();
                                $roles = UsersModel::get_roles($filter);

                                UsersViews::open_container($title);
                                PermissionsViews::form_edit_module($path, $module[0], $groups, $roles, $permissions=null);
                                UsersViews::close_container();
                            }
                            break;

                        case 'action':
                            if (isset($_POST['action'])) {
                                PermissionsModel::edit_action(
                                    $_POST['action_id'],
                                    $_POST['module_id'],
                                    $_POST['action_name'],
                                    $_POST['action_path'],
                                    $_POST['action_title'],
                                    $_POST['action_icon'],
                                    $_POST['action_class'],
                                    $_POST['type'],
                                    $_POST['if_status'],
                                    $_POST['action_access_to']
                                );

                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

                                $action = PermissionsModel::get_action($paths[4]);
                                $modules = PermissionsModel::get_modules();
                                $roles = UsersModel::get_roles($filter);

                                UsersViews::open_container($title);
                                PermissionsViews::form_edit_action($path, $action[0], $modules, $roles, $permissions=null);
                                UsersViews::close_container();
                            }
                            break;

                        default:
                            if (isset($_POST['action'])) {
                                if ($_POST['name']!='') {
                                    /*UsersModel::edit_user(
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
                                    }*/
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
                    }
                    break;

                case 'view':
                    if ($paths[3]=='module') {
                    }
                    else {

                        $user = UsersModel::get_user($paths[3]);

                        UsersViews::open_container($title);
                        UsersViews::form_view_user($path, $user[0]);
                        UsersViews::close_container();
                    }
                    break;

                case 'enable':
                    UsersModel::enable_account($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'disable':
                    UsersModel::disable_account($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'on':
                    if ($paths[3]=="module") {
                        PermissionsModel::enable_module($_POST['module_id'], $_POST['role_name']);
                    }
                    if ($paths[3]=="action") {
                        PermissionsModel::enable_action($_POST['action_id'], $_POST['role_name']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'off':
                    if ($paths[3]=="module") {
                        PermissionsModel::disable_module($_POST['module_id'], $_POST['role_name']);
                    }
                    if ($paths[3]=="action") {
                        PermissionsModel::disable_action($_POST['action_id'], $_POST['role_name']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'sql':
                    $result = "";
                    if (isset($_POST['action'])) {
                        $result = PermissionsModel::execute_sql($_POST['command']);
                    }
                    $command = (isset($_POST['command']) ? $_POST['command'] : '');

                    PermissionsViews::open_container($title);
                    PermissionsViews::form_execute_sql($path, $command, $result);
                    PermissionsViews::close_container();
                    break;
            }
        }
        else {
            $_SESSION[$appname][$path]['error_message'] = "";

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

            $filter['status_options'] = Utilities::get_status_descriptions('users');

            $users = UsersModel::get_users($filter);
            $modules = PermissionsModel::get_modules($filter);
            $roles = [];//UsersModel::get_roles($fitler);

            PermissionsViews::open_container($title);
            PermissionsViews::form_actions($path, $actions);
            //$report_views->form_filter($path, $filter, $filter_data);
            PermissionsViews::list_modules($path, $users, $roles, $modules, $actions);
            //$report_views->form_pagination($path);
            PermissionsViews::close_container();
        }

        return PermissionsViews::output(true);
    }
}
?>