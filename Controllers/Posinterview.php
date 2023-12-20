<?php
class Controller {
    public function __construct() {
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Models/Posinterview.php');
        include_once('./Models/Interviews.php');
        include_once('./Views/Posinterview.php');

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

                case 'test':
                    InterviewsModel::edit_status(236, $paths[3]);
                    PosinterviewModel::start_induction($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
                
                case 'no-test':
                    InterviewsModel::edit_status(235, $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
                
                case 'induction':
                    $surveys_by_application = PosinterviewModel::get_surveys($paths[3]);
                    
                    if(isset($paths[5])) {

                        $survey_type = PosinterviewModel::get_survey_type($paths[5])[0]['survey_type_id'];
                        
                        switch($survey_type) {
                            case 1:

                                if(isset($_POST['action'])) {
                                    PosinterviewViews::pre($_POST);
                                } 
                                else {
                                    $job_positions = PosinterviewModel::get_job_positions();
                                    PosinterviewViews::open_container($home, $path, $group, $title);
                                    PosinterviewViews::form_survey_1($path, $paths[3], $paths[5], $job_positions);
                                    PosinterviewViews::close_container();
                                }
                                break;
                            
                            case 2:
                                if(isset($_POST['action'])) {
                                    PosinterviewViews::pre($_POST);
                                } 
                                else {
                                    $job_positions = PosinterviewModel::get_job_positions();
                                    PosinterviewViews::open_container($home, $path, $group, $title);
                                    PosinterviewViews::form_survey_2($path, $paths[3], $paths[5], $job_positions);
                                    PosinterviewViews::close_container();
                                }
                                break;
                        }

                    } 
                    else {
                        PosinterviewViews::open_container($home, $path, $group, $title);
                        PosinterviewViews::list_surveys($path, $surveys_by_application);
                        PosinterviewViews::close_container();
                    }
                    break;
                
                case 'no-induction':
                    InterviewsModel::edit_status(238, $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];

            $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
            $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [234,236,237];

            $filter['status_options'] = Utilities::get_status_descriptions('posinterview');

            $filter['stage'] = "post-interview";
            $applicants_post_interview = JobApplicantsModel::get_applicants($filter);
            
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $applicants_post_interview);
            $applicants_post_interview = $paginator['slice'];

            PosinterviewViews::open_container($home, $path, $group, $title);
            PosinterviewViews::form_actions($path, $actions);
            PosinterviewViews::form_filter($path, $filter);
            PosinterviewViews::list_applicants_post_interviews($path, $applicants_post_interview, $actions);
            PosinterviewViews::form_pagination($path, $paginator);
            PosinterviewViews::close_container();
        }

        return PosinterviewViews::output(true);
    }
}
?>