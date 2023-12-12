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
                        PreselectionViews::pre($_POST);
                        if ($_POST['names'] != "" &&  $_POST['surnames'] != "" && $_POST['phone'] != "" && $_POST['email'] != "") {
                            PreselectionModel::add_application(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['candidate_id'],
                                $_POST['names'], 
                                $_POST['surnames'],
                                $_POST['address'],
                                $_POST['city'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['position'],
                                $_POST['application_date'],
                                $_POST['preselected']
                            );

                            echo "<script>window.location.href = '$path';</script>";
                        }
                    } 
                    else {
                        $session = $_SESSION[$appname];
                        if (isset($_POST['candidate_id']) && $_POST['candidate_id'] != "") {
                            $session[$path]['preselection']['resume']['candidate_id'] = $_POST['candidate_id'];
                        }

                        $candidates = JobApplicantsModel::get_candidates(null, $mode = 'FIRSTCOLUMNASKEY');
                        $positions = Utilities::get_deparments_positions();
                        $resume = isset($session[$path]['preselection']['resume']) ? $session[$path]['preselection']['resume'] : null;

                        PreselectionViews::open_container($home, $path, $group, $title);
                        PreselectionViews::form_add_candidate($path, $candidates, $positions, $resume);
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
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [230, 231];

            $filter['status_options'] = Utilities::get_status_descriptions('preselection');

            $filter['stage'] = "preselection";
            $preselected_candidates = JobApplicantsModel::get_candidates($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $preselected_candidates);
            $paged_preselected_candidates = $paginator['slice'];

            PreselectionViews::open_container($home, $path, $group, $title);
            PreselectionViews::form_actions($path, $actions);
            PreselectionViews::form_filter($path, $filter);
            PreselectionViews::list_preselected_candidates($path, $paged_preselected_candidates, $actions);
            PreselectionViews::form_pagination($path, $paginator);
            PreselectionViews::close_container();
        }

        return PreselectionViews::output(true);
    }
}
?>