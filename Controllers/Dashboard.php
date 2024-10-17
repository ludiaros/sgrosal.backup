<?php
class Controller {

    public function _construct() {
    }

    public function start(string $home, array $module, array $paths, string $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Dashboard.php");
        include_once("./Views/Dashboard.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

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

                default:
                    echo "<script>window.history.go(-1);</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['client_id'] = $_SESSION[$appname]['profile']['client_id'];
            $filter['zone_id'] = $_SESSION[$appname]['profile']['zone_id'];

            $modules = DashboardModel::get_module_notifications($home, $appname, $filter, $session);

            DashboardViews::open_container($home, $path, $group, $title);
            DashboardViews::render(
                './dashboard',
                'form_filter.html',
                ['path'=>$path, 'filter'=>$filter]
            );
            DashboardViews::render(
                './dashboard',
                'list_notifications.html',
                ['path'=>$path, 'modules'=>$modules]
            );
            DashboardViews::close_container();
        }

        return DashboardViews::output(true);
    }
}
?>