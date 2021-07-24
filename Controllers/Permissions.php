<?php
class Controller {

    public function _construct() {
    }

    public function start($modules, $paths, $title, $appname) {

        include_once("./Models/Permissions.php");
        include_once("./Models/Users.php");
        include_once("./Views/Permissions.php");

        $permissions_model = new PermissionsModel();
        $users_model = new UsersModel();
        $permissions_views = new PermissionsViews();

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['role'], $actions[$paths[1]]['action_access_to'])) {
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

                default:
                    echo "<script>window.location.href = '$path';</script>";
                break;
            }
        }
        else {
            $_SESSION[$appname][$path]['error_message'] = "";

            $session = $_SESSION[$appname];
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';

            $filter['user_role'] = $_SESSION[$appname]['role'];
            $filter['user_id'] = $_SESSION[$appname]['id'];

            $roles = $users_model->get_roles($where="status=2 AND role_id>2");
            $modules = $permissions_model->get_modules($filter);

            $permissions_views->open_container($title);
            $permissions_views->form_actions($path, $actions);
            //$report_views->form_filter($path, $filter, $filter_data);
            $permissions_views->list_modules($path, $roles, $modules, $actions);
            //$report_views->form_pagination($path);
            $permissions_views->close_container();
        }

        return $permissions_views->output(true);
    }
}
?>
