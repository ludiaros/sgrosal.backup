<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Reports.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Reports.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        ReportsViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset ($_SESSION[$appname][$path]['alerts']);

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && $paths[2]!='section' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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
                            $status = ReportsModel::add_report(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['department_id'],
                                $_POST['position_name'],
                                $_POST['report_title'],
                                $_POST['report_description']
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

                        ReportsViews::open_container($home, $path, $group, $title);
                        ReportsViews::form_add_report($path, $departments);
                        ReportsViews::close_container();
                    }
                    break;

                case 'section':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            ReportsModel::add_report_section(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['report_id'],
                                $_POST['section_title']
                            );
                        }
                        if ($_POST['action']=='EDIT') {
                            ReportsModel::edit_section_title(
                                $_POST['section_id'],
                                $_POST['section_title']
                            );
                        }
                        if ($_POST['action']=='DELETE') {
                            ReportsModel::delete_report_section(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['section_id']
                            );
                        }
                    }
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'edit':
                    $report = ReportsModel::get_report($paths[3])[0];
                    $sections = ReportsModel::get_report_sections($paths[3]);

                    ReportsViews::open_container($home, $path, $group, $title);
                    ReportsViews::form_edit_report($path, $report, $sections, $actions);
                    ReportsViews::close_container();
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
                        $report = ReportsModel::get_report($paths[3])[0];
                        $sections = ReportsModel::get_report_sections($paths[3]);

                        ReportsViews::open_container($home, $path, $group, $title);
                        ReportsViews::form_view_report($path, $report, $sections);
                        ReportsViews::close_container();
                    }
                    break;

                case 'review':
                    $status = ReportsModel::review_report($paths[3]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Revisado.",
                            "message"=>"Revisado correctamente."
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'delete':
                    $status = ReportsModel::delete_report($paths[3]);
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

            $reports = ReportsModel::get_reports($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $reports);
            $reports = $paginator['slice'];

            ReportsViews::open_container($home, $path, $group, $title);
            ReportsViews::form_actions($path, $actions);
            ReportsViews::form_filter($path, $filter);
            ReportsViews::list_reports($path, $reports, $actions);
            ReportsViews::form_pagination($path, $paginator);
            ReportsViews::close_container();
        }

        return ReportsViews::output(true);
    }
}
?>