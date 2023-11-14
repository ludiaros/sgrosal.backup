<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/FundState.php");
        include_once("./Models/Workers.php");
        include_once("./Views/FundState.php");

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

                case 'add':
                    if (isset($_POST['action'])) {
                        if ($_POST['department_id']!=0) {
                            FundStateModel::add_state(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['department_id'],
                                $_POST['position_name'],
                                $_POST['state_title'],
                                $_POST['state_description']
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

                        FundStateViews::open_container($home, $path, $group, $title);
                        FundStateViews::form_add_state($path, $departments);
                        FundStateViews::close_container();
                    }
                    break;

                case 'section':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            FundStateModel::add_state_section(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['section_type'],
                                $_POST['state_id'],
                                $_POST['chapter_id'],
                                $_POST['section_id'],
                                $_POST['section_index'],
                                $_POST['section_title']
                            );
                        }
                        if ($_POST['action']=='EDIT') {
                            FundStateModel::edit_section_title(
                                $_POST['hb_section_id'],
                                $_POST['section_index'],
                                $_POST['section_title']
                            );
                        }
                        if ($_POST['action']=='DELETE') {
                            FundStateModel::delete_state_section(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['hb_section_id']
                            );
                        }
                    }
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'edit':
                    $state = FundStateModel::get_state($paths[3])[0];
                    $chapters = FundStateModel::get_state_sections($paths[3]);

                    FundStateViews::open_container($home, $path, $group, $title);
                    FundStateViews::form_edit_state($path, $state, $chapters, $actions);
                    FundStateViews::close_container();
                    break;

                case 'view':
                    $state = FundStateModel::get_state($paths[3])[0];
                    $chapters = FundStateModel::get_state_sections($paths[3]);

                    FundStateViews::open_container($home, $path, $group, $title);
                    FundStateViews::form_view_state($path, $state, $chapters);
                    FundStateViews::close_container();
                    break;

                case 'delete':
                    FundStateModel::delete_state($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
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

            $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : array();
            $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(110,111);

            $states = FundStateModel::get_states($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            //$paginator = Utilities::get_pagination($page, $pages, $states);
            //$states = $paginator['slice'];

            FundStateViews::open_container($home, $path, $group, $title);
            FundStateViews::form_actions($path, $actions);
            FundStateViews::form_filter($path, $filter);
            FundStateViews::list_states($path, $states, $actions);
            //FundStateViews::form_pagination($path, $paginator);
            FundStateViews::close_container();
        }

        return FundStateViews::output(true);
    }
}
?>
