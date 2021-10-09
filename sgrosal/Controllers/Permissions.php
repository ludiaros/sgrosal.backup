<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Permissions.php");
        include_once("./Models/Users.php");
        include_once("./Views/Permissions.php");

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
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'enable':
                    if ($paths[2]=="module") {
                        PermissionsModel::enable_module($_POST['module_id'], $_POST['role_name']);
                    }
                    if ($paths[2]=="action") {
                        PermissionsModel::enable_action($_POST['action_id'], $_POST['role_name']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    if ($paths[2]=="module") {
                        PermissionsModel::disable_module($_POST['module_id'], $_POST['role_name']);
                    }
                    if ($paths[2]=="action") {
                        PermissionsModel::disable_action($_POST['action_id'], $_POST['role_name']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                break;
            }
        }
        else {
            $_SESSION[$appname][$path]['error_message'] = "";

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';

            $roles = UsersModel::get_roles();
            $modules = PermissionsModel::get_modules($filter);

            PermissionsViews::open_container($title);
            PermissionsViews::form_actions($path, $actions);
            //$report_views->form_filter($path, $filter, $filter_data);
            PermissionsViews::list_modules($path, $roles, $modules, $actions);
            //$report_views->form_pagination($path);
            PermissionsViews::close_container();
        }

        return PermissionsViews::output(true);
    }
}
?>
