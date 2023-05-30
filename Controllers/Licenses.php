<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Licenses.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Licenses.php");

        $path = $module['path'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && $paths[2]!='enable' && $paths[2]!='disable' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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

                case 'license':
                    if (isset($_POST['action'])) {
                        if ($_POST['worker_id']!=0 && $_POST['start_date']<=$_POST['end_date']) {
                            LicensesModel::add_license(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['worker_id'],
                                $_POST['start_date'],
                                $_POST['end_date'],
                                $_POST['type'].($_POST['paid']==0 ? "" : " remunerada"),
                                htmlentities($_POST['motive']),
                                $_POST['spreadsheet_id'],
                                $_POST['observations']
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

                        $filter['status'] = array(2);

                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);

                        LicensesViews::open_container($title);
                        LicensesViews::form_add_license($path, $workers);
                        LicensesViews::close_container();
                    }
                    break;

                case 'permit':
                    if (isset($_POST['action'])) {
                        if ($_POST['worker_id']!=0) {
                            LicensesModel::add_license(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['worker_id'],
                                $_POST['start_date']." ".$_POST['start_hour'],
                                $_POST['end_hour']!='' ? $_POST['start_date']." ".$_POST['end_hour'] : '',
                                $_POST['type'].($_POST['paid']==0 ? "" : " pagado"),
                                htmlentities($_POST['motive']),
                                $_POST['spreadsheet_id'],
                                $_POST['observations']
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

                        $filter['status'] = array(2);

                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);

                        LicensesViews::open_container($title);
                        LicensesViews::form_add_permit($path, $workers);
                        LicensesViews::close_container();
                    }
                    break;

                case 'register':
                    if ($_POST['internal_reference']!="") {
                        LicensesModel::add_internal_reference($_POST['license_id'], $_POST['internal_reference']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'time':
                    if ($_POST['start_hour']<$_POST['end_hour']) {
                        LicensesModel::add_end_time(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['license_id'],
                            $_POST['start_date'],
                            $_POST['start_hour'],
                            $_POST['end_hour']
                        );
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'type':
                    if ($_POST['type']!="") {
                        LicensesModel::edit_type($_POST['license_id'], $_POST['type']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'observations':
                    if ($_POST['observations']!="") {
                        LicensesModel::add_observations($_POST['license_id'], $_POST['observations']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'approve':
                    if ($_POST['spreadsheet_id']!="") {
                        LicensesModel::approve_license(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['license_id'],
                            $_POST['spreadsheet_id']
                        );
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'view':
                    $license = LicensesModel::get_license($paths[3]);

                    LicensesViews::open_container($title);
                    LicensesViews::form_view_license($path, $license[0]);
                    LicensesViews::close_container();
                    break;

                case 'liquidate':
                    if (isset($_POST['action']) && $_POST['action']=='SAVE') {
                        LicensesViews::open_container($title);
                        LicensesViews::close_container();
                        LicensesModel::liquidate_licenses(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['license_ids'],
                            $_POST['internal_references']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $period = LicensesModel::get_period();

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['date_ini'] = (isset($_POST['date_ini']) ? $_POST['date_ini'] : $period[0]['date_ini']);
                        $filter['date_end'] = (isset($_POST['date_end']) ? $_POST['date_end'] : $period[0]['date_end']);
                        $filter['status'] = array(30);
                        $licenses = LicensesModel::get_liquidation_resume($filter);

                        LicensesViews::open_container($title);
                        LicensesViews::form_liquidate($path, $filter['date_ini'], $filter['date_end'], $licenses, $actions);
                        LicensesViews::close_container();
                    }
                    break;

                case 'settings':
                    if (isset($_POST['action'])) {
                        LicensesModel::add_job(
                            $_POST['internal_code'],
                            $_POST['job_description'],
                            $_POST['price']
                        );
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $jobs = LicensesModel::get_jobs($status="(1,2)");

                        LicensesViews::open_container($title);
                        LicensesViews::form_settings($path, $jobs);
                        LicensesViews::close_container();
                    }
                    break;

                case 'cancel':
                    $jobs = LicensesModel::cancel_license($paths[3]);
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'xls':
                    $session = $_SESSION[$appname];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

                    $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
                    $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';
                    $filter['motive']   = isset($session[$path]['filter']['motive'])    ? $session[$path]['filter']['motive']   : '';
                    $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
                    $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : array(29,30);

                    $_SESSION['export']['data'] = LicensesModel::get_licenses($filter);
                    $_SESSION['export']['settings']['columns'] = [
                        ['id'=>'A', 'title'=>'DOCUMENTO', 'field'=>'document_number'],
                        ['id'=>'B', 'title'=>'TRABAJADOR', 'field'=>'name'],
                        ['id'=>'C', 'title'=>'DESDE', 'field'=>'start_date'],
                        ['id'=>'D', 'title'=>'HASTA', 'field'=>'end_date'],
                        ['id'=>'E', 'title'=>'TIEMPO', 'field'=>'time'],
                        ['id'=>'F', 'title'=>'DESCUENTO', 'field'=>'value'],
                        ['id'=>'G', 'title'=>'TIPO', 'field'=>'type'],
                        ['id'=>'H', 'title'=>'MOTIVO', 'field'=>'motive'],
                        ['id'=>'I', 'title'=>'DETALLES', 'field'=>'observations'],
                        ['id'=>'J', 'title'=>'PLANILLA', 'field'=>'spreadsheet_id']
                    ];
                    $_SESSION['export']['settings']['title'] = "A1:J1";
                    $_SESSION['export']['settings']['money'] = "F";

                    header("Location: ../../export/index.php?type=export");
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';
            $filter['motive']   = isset($session[$path]['filter']['motive'])    ? $session[$path]['filter']['motive']   : '';
            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : array(29,30);

            $filter['status_options'] = Utilities::get_status_descriptions('licenses');

            $licenses = LicensesModel::get_licenses($filter);
            $totals = LicensesModel::get_totals($filter)[0];

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $licenses);
            $licenses = $paginator['slice'];

            LicensesViews::open_container($title);
            LicensesViews::form_actions($path, $actions);
            LicensesViews::form_filter($path, $filter);
            LicensesViews::list_licenses($path, $filter['user_role'], $licenses, $totals, $actions);
            LicensesViews::form_pagination($path, $paginator);
            LicensesViews::close_container();
        }

        return LicensesViews::output(true);
    }
}
?>
