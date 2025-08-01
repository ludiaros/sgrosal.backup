<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Handbooks.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Users.php");
        include_once("./Views/Handbooks.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        HandbooksViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset ($_SESSION[$appname][$path]['alerts']);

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
                            $access_to = isset($_POST['access_to']) ? implode(',', $_POST['access_to']) : '';
                            $status = HandbooksModel::add_handbook(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['department_id'],
                                $_POST['position_name'],
                                $_POST['handbook_title'],
                                $_POST['handbook_description'],
                                $access_to
                            );

                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Guardado",
                                    "message"=>"Guardado correctamente."
                                ];
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $departments = WorkersModel::get_departments();
                        $users = UsersModel::get_user_accounts();

                        HandbooksViews::open_container($home, $path, $group, $title);
                        HandbooksViews::form_add_handbook($path, $departments, $users);
                        HandbooksViews::close_container();
                    }
                    break;

                case 'section':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            HandbooksModel::add_handbook_section(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['section_type'],
                                $_POST['handbook_id'],
                                $_POST['chapter_id'],
                                $_POST['section_id'],
                                $_POST['section_index'],
                                $_POST['section_title']
                            );
                        }
                        if ($_POST['action']=='EDIT') {
                            HandbooksModel::edit_section_title(
                                $_POST['hb_section_id'],
                                $_POST['section_index'],
                                $_POST['section_title']
                            );
                        }
                        if ($_POST['action']=='DELETE') {
                            HandbooksModel::delete_handbook_section(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['hb_section_id']
                            );
                        }
                    }
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'edit':
                    $handbook = HandbooksModel::get_handbook($paths[3])[0];
                    $chapters = HandbooksModel::get_handbook_sections($paths[3]);

                    HandbooksViews::open_container($home, $path, $group, $title);
                    HandbooksViews::form_edit_handbook($path, $handbook, $chapters, $actions);
                    HandbooksViews::close_container();
                    break;

                case 'view':
                    if (isset($_POST['action'])) {
                        switch ($_POST['action']) {
                            case 'EXPORT':
                                /*$handbook = HandbooksModel::get_handbook($paths[3])[0] ?? null;
                                if ($handbook!=null) {
                                    $chapters = HandbooksModel::get_handbook_sections($handbook['handbook_id']);

                                    $file = HandbooksModel::export_handbook($home, $handbook, $chapters);
                                    echo "<script>setTimeout(function() { window.history.go(-1); }, 500); window.location.href = '$home/$file';</script>";
                                }
                                break;*/
                            default:
                                echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $handbook = HandbooksModel::get_handbook($paths[3])[0];
                        $chapters = HandbooksModel::get_handbook_sections($paths[3]);

                        HandbooksViews::open_container($home, $path, $group, $title);
                        HandbooksViews::form_view_handbook($path, $handbook, $chapters);
                        HandbooksViews::close_container();
                    }
                    break;

                case 'delete':
                    $status = HandbooksModel::delete_handbook($paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Eliminado.",
                            "message"=>"Eliminado correctamente."
                        ];
                    }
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
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['groups'] = $_SESSION[$appname]['profile']['departments'];

            $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : array();
            $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(110,111);

            $filter['status_options'] = Utilities::get_status_descriptions('handbooks');
            $filter['departments'] = WorkersModel::get_departments();

            $handbooks = HandbooksModel::get_handbooks($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $handbooks);
            $handbooks = $paginator['slice'];

            HandbooksViews::open_container($home, $path, $group, $title);
            HandbooksViews::form_actions($path, $actions);
            HandbooksViews::form_filter($path, $filter);
            HandbooksViews::list_handbooks($path, $handbooks, $actions);
            HandbooksViews::form_pagination($path, $paginator);
            HandbooksViews::close_container();
        }

        return HandbooksViews::output(true);
    }
}
?>