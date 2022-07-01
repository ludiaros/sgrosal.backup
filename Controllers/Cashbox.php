<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Cashbox.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Cashbox.php");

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

                case 'add':
                    if (isset($_POST['action'])) {
                        if ($_POST['department_id']!=0) {
                            CashboxModel::add_cashbox(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['department_id'],
                                $_POST['position_name'],
                                $_POST['cashbox_title'],
                                $_POST['cashbox_description']
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $departments = WorkersModel::get_departments();

                        CashboxViews::open_container($title);
                        CashboxViews::form_add_cashbox($path, $departments);
                        CashboxViews::close_container();
                    }
                    break;

                case 'view':
                    $chapters = CashboxModel::get_cashbox_sections($paths[3]);

                    CashboxViews::open_container($title);
                    CashboxViews::form_view_cashbox($path, $chapters, $actions);
                    CashboxViews::close_container();
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : array(120,121);

            $filter['status_options'] = Utilities::get_status_descriptions('cashbox');

            $movements = CashboxModel::get_movements($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $movements);
            $movements = $paginator['slice'];

            CashboxViews::open_container($title);
            CashboxViews::form_actions($path, $actions);
            CashboxViews::form_filter($path, $filter);
            CashboxViews::list_movements($path, $movements, $actions);
            CashboxViews::form_pagination($path, $paginator);
            CashboxViews::close_container();
        }

        return CashboxViews::output(true);
    }
}
?>
