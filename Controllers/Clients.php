<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Clients.php");
        include_once("./Views/Clients.php");

        $path = $module['path'];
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

                case 'order':
                    ClientsModel::set_route_order($_POST['client_id'], $_POST['zone_id'], $_POST['subzone'], $_POST['route_order']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'enable':
                    ClientsModel::enable_account($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'disable':
                    ClientsModel::disable_account($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.history.go(-1);</script>";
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

            $filter['zone'] = isset($session[$path]['filter']['zone']) ? $session[$path]['filter']['zone'] : '';
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

            $filter['status_options'] = Utilities::get_status_descriptions('clients');

            $clients = ClientsModel::get_clients($filter);
            $zones = ClientsModel::get_zones($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $clients);
            $paged_clients = $paginator['slice'];

            ClientsViews::open_container($title);
            ClientsViews::form_actions($path, $actions);
            ClientsViews::form_filter($path, $filter);
            ClientsViews::list_clients($path, $paged_clients, $zones, $actions);
            ClientsViews::form_pagination($path, $paginator);
            ClientsViews::close_container();
        }

        return ClientsViews::output(true);
    }
}
?>