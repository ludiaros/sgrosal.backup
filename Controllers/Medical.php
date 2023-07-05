<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Medical.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Medical.php");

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
                        if ($_POST['worker_id']!=0 && $_POST['start_date']!='' && $_POST['diagnosis_code']!='' && $_POST['diagnosis_description']!='') {
                            MedicalModel::add_medical_report(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['worker_id'],
                                $_POST['event_type'],
                                $_POST['start_date'],
                                $_POST['days'],
                                $_POST['diagnosis_code'],
                                $_POST['diagnosis_description'],
                                $_POST['observations'],
                                $_POST['document_code'],
                                $_POST['ips'],
                                $_POST['medic_name'],
                                (isset($_POST['extended']) ? 1 : 0)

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
                        $event_types = MedicalModel::get_event_types();

                        MedicalViews::open_container($home, $path, $group, $title);
                        MedicalViews::form_add_medical_report($path, $workers, $event_types);
                        MedicalViews::close_container();
                    }
                    break;

                case 'radicar':
                    if ($_POST['tracking_code']!="") {
                        MedicalModel::add_tracking_code(
                            $_POST['report_id'],
                            $_POST['tracking_code']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        //ERROR MESSAGE
                        echo "<script>window.history.go(-1);</script>";
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['report_id']!="") {
                            MedicalModel::edit_medical_report(
                                $_POST['report_id'],
                                $_POST['event_type'],
                                $_POST['start_date'],
                                $_POST['days'],
                                $_POST['diagnosis_code'],
                                $_POST['diagnosis_description'],
                                $_POST['observations'],
                                $_POST['tracking_code'],
                                $_POST['document_code'],
                                $_POST['ips'],
                                $_POST['medic_name'],
                                (isset($_POST['extended']) ? 1 : 0)
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $medical_report = MedicalModel::get_medical_report($paths[3]);
                        $event_types = MedicalModel::get_event_types();

                        MedicalViews::open_container($home, $path, $group, $title);
                        MedicalViews::form_edit_medical_report($path, $medical_report[0], $event_types);
                        MedicalViews::close_container();
                    }
                    break;

                case 'register':
                    if ($_POST['internal_reference']!="") {
                        MedicalModel::add_internal_reference($_POST['report_id'], $_POST['internal_reference']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'document':
                    if ($_POST['document_code']!="") {
                        MedicalModel::add_document($_POST['report_id'], $_POST['document_code'], $_POST['medic_name']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'view':
                    $medical_report = MedicalModel::get_medical_report($paths[3]);
                    $event_types = MedicalModel::get_event_types();

                    MedicalViews::open_container($home, $path, $group, $title);
                    MedicalViews::form_view_medical_report($path, $medical_report[0], $event_types);
                    MedicalViews::close_container();
                    break;

                case 'delete':
                    MedicalModel::delete_medical_report($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'payments':
                    if (isset($_POST['action'])) {
                        MedicalModel::add_payment(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['date'],
                            $_POST['eps'],
                            $_POST['tracking_code'],
                            $_POST['payment'],
                            $_POST['observations']
                        );
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $epss = MedicalModel::get_eps();
                        $payments = MedicalModel::get_pending_payments();//get_eps_payments();

                        MedicalViews::open_container($home, $path, $group, $title);
                        MedicalViews::form_payment_record($path, $actions, $epss, $payments);
                        MedicalViews::close_container();
                    }
                    break;

                case 'pay':
                    MedicalModel::assign_payment($paths[3], $paths[4]);
                    echo "<script>window.history.go(-1);</script>";
                    break;

                case 'xls':
                    $session = $_SESSION[$appname];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

                    $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
                    $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
                    $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
                    $filter['eps_arl']      = isset($session[$path]['filter']['eps_arl'])       ? $session[$path]['filter']['eps_arl']      : '';
                    $filter['event_type']   = isset($session[$path]['filter']['event_type'])    ? $session[$path]['filter']['event_type']   : array('A.T.', 'E.G.');
                    $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(40,41);

                    $_SESSION['export']['data'] = MedicalModel::get_medical_reports($filter);
                    $_SESSION['export']['settings']['columns'] = [
                        ['id'=>'A', 'title'=>'DOCUMENTO', 'field'=>'document_number'],
                        ['id'=>'B', 'title'=>'TRABAJADOR', 'field'=>'name'],
                        ['id'=>'C', 'title'=>'TIPO', 'field'=>'event_type'],
                        ['id'=>'D', 'title'=>'CÓDIGO', 'field'=>'diagnosis_code'],
                        ['id'=>'E', 'title'=>'DIAGNÓSTICO', 'field'=>'diagnosis_description'],
                        ['id'=>'F', 'title'=>'DESDE', 'field'=>'start_date'],
                        ['id'=>'G', 'title'=>'HASTA', 'field'=>'end_date'],
                        ['id'=>'H', 'title'=>'EPS', 'field'=>'eps'],
                        ['id'=>'I', 'title'=>'RADICADO', 'field'=>'tracking_code'],
                        ['id'=>'J', 'title'=>'DÍAS EMP.', 'field'=>'payroll_days'],
                        ['id'=>'K', 'title'=>'DÍAS EPS', 'field'=>'eps_days']
                    ];
                    $_SESSION['export']['settings']['title'] = "A1:K1";
                    //$_SESSION['export']['settings']['money'] = "F";

                    header("Location: ../../export/index.php?type=export");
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

            $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
            $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
            $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
            $filter['eps_arl']      = isset($session[$path]['filter']['eps_arl'])       ? $session[$path]['filter']['eps_arl']      : '';
            $filter['event_type']   = isset($session[$path]['filter']['event_type'])    ? $session[$path]['filter']['event_type']   : array('A.T.', 'E.G.');
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(40,41);

            $filter['status_options'] = Utilities::get_status_descriptions('medical');
            $filter['event_types'] = MedicalModel::get_event_types();

            $medical_reports = MedicalModel::get_medical_reports($filter);
            $totals = MedicalModel::get_totals($filter)[0];

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $medical_reports);
            $medical_reports = $paginator['slice'];

            MedicalViews::open_container($home, $path, $group, $title);
            MedicalViews::form_actions($path, $actions);
            MedicalViews::form_filter($path, $filter);
            MedicalViews::list_medical_reports($path, $filter['user_role'], $medical_reports, $totals, $actions);
            MedicalViews::form_pagination($path, $paginator);
            MedicalViews::close_container();
        }

        return MedicalViews::output(true);
    }
}
?>
