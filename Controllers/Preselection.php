<?php
class Controller {
    public function __construct() {

    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/Preselection.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Views/Preselection.php');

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
                    if(isset($_POST['action'])) {
                        if ($_POST['names'] != "" &&  $_POST['surnames'] != "" && $_POST['phone'] != "") {
                            PreselectionModel::add_application(
                                $_POST['applicant_document_number'],
                                $_POST['names'],
                                $_POST['surnames'],
                                $_POST['address'],
                                $_POST['city'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['position'],
                                $_POST['gender'],
                                $_POST['application_date'],
                                $_POST['preselected'],
                                isset($_POST['no_preselected_reason']) ? $_POST['no_preselected_reason'] : 'NULL'
                            );

                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            PreselectionViews::open_container($home, $path, $group, $title);
                            PreselectionViews::post();
                            PreselectionViews::close_container();
                        }
                    }
                    else {
                        $session = $_SESSION[$appname];

                        if (isset($_POST['preselected'])) {

                            $session[$path]['preselection']['resume']['applicant_id'] = $_POST['applicant_id'];
                            $session[$path]['preselection']['resume']['applicant_document_number'] = $_POST['applicant_document_number'];
                            $session[$path]['preselection']['resume']['names'] = $_POST['names'];
                            $session[$path]['preselection']['resume']['surnames'] = $_POST['surnames'];
                            $session[$path]['preselection']['resume']['address'] = $_POST['address'];
                            $session[$path]['preselection']['resume']['city'] = $_POST['city'];
                            $session[$path]['preselection']['resume']['phone'] = $_POST['phone'];
                            $session[$path]['preselection']['resume']['email'] = $_POST['email'];
                            $session[$path]['preselection']['resume']['position'] = $_POST['position'];
                            $session[$path]['preselection']['resume']['gender'] = $_POST['gender'];
                            $session[$path]['preselection']['resume']['preselected'] = $_POST['preselected'];
                            $session[$path]['preselection']['resume']['application_date'] = $_POST['application_date'];
                            
                        }

                        if (isset($_POST['applicant_id']) && $_POST['applicant_id'] != "") {

                            $applicant = JobApplicantsModel::get_applicant($_POST['applicant_id'])[0];
                            $session[$path]['preselection']['resume']['applicant_id'] = $_POST['applicant_id'];
                            $session[$path]['preselection']['resume']['applicant_document_number'] = $_POST['applicant_document_number'];
                            $session[$path]['preselection']['resume']['names'] = $applicant['names'];
                            $session[$path]['preselection']['resume']['surnames'] = $applicant['surnames'];
                            $session[$path]['preselection']['resume']['address'] = $applicant['address'];
                            $session[$path]['preselection']['resume']['city'] = $applicant['city'];
                            $session[$path]['preselection']['resume']['phone'] = $applicant['phone'];
                            $session[$path]['preselection']['resume']['email'] = $applicant['email'];
                            $session[$path]['preselection']['resume']['gender'] = $applicant['gender'];
                            $session[$path]['preselection']['resume']['position'] = $_POST['position'];
                            $session[$path]['preselection']['resume']['preselected'] = isset($_POST['preselected']) ? $_POST['preselected'] : '';
                            $session[$path]['preselection']['resume']['application_date'] = $_POST['application_date'];
                        }

                        $applicants = JobApplicantsModel::get_applicants(null, $mode = 'FIRSTCOLUMNASKEY');
                        $positions = Utilities::get_deparments_positions();
                        $resume = isset($session[$path]['preselection']['resume']) ? $session[$path]['preselection']['resume'] : null;
                        
                        PreselectionViews::open_container($home, $path, $group, $title);
                        PreselectionViews::form_add_applicant($path, $applicants, $positions, $resume);
                        PreselectionViews::close_container();
                    }
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['gender'] = isset($session[$path]['filter']['gender'])    ? $session[$path]['filter']['gender']   : ['F', 'M', ''];
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [230, 231];

            $filter['status_options'] = Utilities::get_status_descriptions('preselection');
            $filter['gender_options'] = ['Mujer', 'Hombre'];

            $filter['stage'] = "preselection";
            $preselected_applicants = JobApplicantsModel::get_applicants($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $preselected_applicants);
            $preselected_applicants = $paginator['slice'];
           
            PreselectionViews::open_container($home, $path, $group, $title);
            PreselectionViews::form_actions($path, $actions);
            PreselectionViews::form_filter($path, $filter);
            PreselectionViews::list_preselected_applicants($path, $preselected_applicants, $actions);
            PreselectionViews::form_pagination($path, $paginator);
            PreselectionViews::close_container();
        }

        return PreselectionViews::output(true);
    }
}
?>