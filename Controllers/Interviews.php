<?php
class Controller {
    public function __construct() {
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Models/Interviews.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Views/Interviews.php');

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

                case 'interview':

                    if(isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['interviews']['laboral_experiences'][$_POST['delete'] - 1]);
                    }
                    if(isset($_POST['action'])) {
                        if($_POST['action'] == 'ADD') {

                            $_SESSION[$appname][$path]['interviews']['resume']['interview_date'] = $_POST['interview_date'];
                            $_SESSION[$appname][$path]['interviews']['resume']['name'] = $_POST['name'];
                            $_SESSION[$appname][$path]['interviews']['resume']['age'] = $_POST['age'];
                            $_SESSION[$appname][$path]['interviews']['resume']['city'] = $_POST['city'];
                            $_SESSION[$appname][$path]['interviews']['resume']['housemates'] = $_POST['housemates'];
                            $_SESSION[$appname][$path]['interviews']['resume']['marital_status'] = $_POST['marital_status'];
                            $_SESSION[$appname][$path]['interviews']['resume']['children'] = $_POST['children'];
                            $_SESSION[$appname][$path]['interviews']['resume']['age_children'] = $_POST['age_children'];
                            $_SESSION[$appname][$path]['interviews']['resume']['qualities'] = $_POST['qualities'];
                            $_SESSION[$appname][$path]['interviews']['resume']['flaws'] = $_POST['flaws'];
                            $_SESSION[$appname][$path]['interviews']['resume']['is_tolerant'] = $_POST['is_tolerant'];
                            $_SESSION[$appname][$path]['interviews']['resume']['field_labor'] = $_POST['field_labor'];
                            $_SESSION[$appname][$path]['interviews']['resume']['vacant_responsabilities'] = $_POST['vacant_responsabilities'];
                            $_SESSION[$appname][$path]['interviews']['resume']['familiars_in_nursery'] = $_POST['familiars_in_nursery'];
                            $_SESSION[$appname][$path]['interviews']['resume']['disponibility_for_other_positions'] = $_POST['disponibility_for_other_positions'];
                            $_SESSION[$appname][$path]['interviews']['resume']['has_disease'] = $_POST['has_disease'];
                            $_SESSION[$appname][$path]['interviews']['resume']['diseases'] = $_POST['diseases'];
                            $_SESSION[$appname][$path]['interviews']['resume']['is_allergic_to'] = $_POST['is_allergic_to'];
                            $_SESSION[$appname][$path]['interviews']['resume']['allergic_to'] = $_POST['allergic_to'];
                            $_SESSION[$appname][$path]['interviews']['resume']['has_accidents'] = $_POST['has_accidents'];
                            $_SESSION[$appname][$path]['interviews']['resume']['accidents'] = $_POST['accidents'];
                            $_SESSION[$appname][$path]['interviews']['resume']['has_surgeries'] = $_POST['has_surgeries'];
                            $_SESSION[$appname][$path]['interviews']['resume']['surgeries'] = $_POST['surgeries'];
                            $_SESSION[$appname][$path]['interviews']['resume']['has_hernia'] = $_POST['has_hernia'];
                            $_SESSION[$appname][$path]['interviews']['resume']['liquor_and_drug_preferences'] = $_POST['liquor_and_drug_preferences'];
                            $_SESSION[$appname][$path]['interviews']['resume']['knowledge_of_nursery'] = $_POST['knowledge_of_nursery'];
                            $_SESSION[$appname][$path]['interviews']['resume']['employment_reason'] = $_POST['employment_reason'];
                            $_SESSION[$appname][$path]['interviews']['resume']['hobbies'] = $_POST['hobbies'];
                            $_SESSION[$appname][$path]['interviews']['resume']['hiring_reason'] = $_POST['hiring_reason'];
                            $_SESSION[$appname][$path]['interviews']['resume']['job_concerns'] = $_POST['job_concerns'];
                            
                            echo "<script>window.location.href = '$path/interview/$paths[3]';</script>";

                            if ($_POST['company'] && $_POST['position'] && $_POST['duration'] && $_POST['unemployment_causes'] && $_POST['work_duties']) {

                                $count = isset($_SESSION[$appname][$path]['interviews']['laboral_experiences']) ? count($_SESSION[$appname][$path]['interviews']['laboral_experiences']) : 0;

                                $_SESSION[$appname][$path]['interviews']['laboral_experiences'][$count]['company'] = $_POST['company'];
                                $_SESSION[$appname][$path]['interviews']['laboral_experiences'][$count]['position'] = $_POST['position'];
                                $_SESSION[$appname][$path]['interviews']['laboral_experiences'][$count]['duration'] = $_POST['duration'];
                                $_SESSION[$appname][$path]['interviews']['laboral_experiences'][$count]['unemployment_causes'] = $_POST['unemployment_causes'];
                                $_SESSION[$appname][$path]['interviews']['laboral_experiences'][$count]['work_duties'] = $_POST['work_duties'];
                            }
                        }

                        if($_POST['action'] == 'CREATE') {
                            $laboral_experiences = isset($_SESSION[$appname][$path]['interviews']['laboral_experiences']) ? $_SESSION[$appname][$path]['interviews']['laboral_experiences'] : [];
            
                            $status = InterviewsModel::make_interview($_POST, $laboral_experiences, $paths[3]);
                            if($status) {
                                unset($_SESSION[$appname][$path]['interviews']['laboral_experiences']);
                                unset($_SESSION[$appname][$path]['interviews']['resume']);
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                    } 
                    else {
                        $session = $_SESSION[$appname];

                        $resume = isset($session[$path]['interviews']['resume']) ? $session[$path]['interviews']['resume'] : [];
                        $laboral_experiences = isset($session[$path]['interviews']['laboral_experiences']) ? $session[$path]['interviews']['laboral_experiences'] : [];

                        InterviewsViews::open_container($home, $path, $group, $title);
                        InterviewsViews::form_make_interview($path, $paths[3], $resume, $laboral_experiences);
                        InterviewsViews::close_container();
                    }
                    break;
                
                case 'inassistance':
                    JobApplicantsModel::edit_status(233, $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
                
                case 'observation':
                    JobApplicantsModel::edit_observations($_POST['observations'], $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
                
                case 'view':
                    $interview = InterviewsModel::get_interview($paths[3])[0];
                    
                    InterviewsViews::open_container($home, $path, $group, $title);
                    InterviewsViews::view_interview($path, $interview);
                    InterviewsViews::close_container();
                    break;
                
                case 'accept':
                    JobApplicantsModel::edit_status(234, $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
                case 'reject':
                    JobApplicantsModel::edit_status(245, $paths[3]);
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
            $filter['gender'] = isset($session[$path]['filter']['gender'])    ? $session[$path]['filter']['gender']   : ['F', 'M', ''];
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [230, 232, 233];

            $filter['status_options'] = Utilities::get_status_descriptions('interviews');
            $filter['gender_options'] = ['Mujer', 'Hombre'];

            $filter['stage'] = "interview";
            $applicants_to_interview = JobApplicantsModel::get_applicants($filter);
         
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $applicants_to_interview);
            $applicants_to_interview = $paginator['slice'];

            InterviewsViews::open_container($home, $path, $group, $title);
            InterviewsViews::form_actions($path, $actions);
            InterviewsViews::form_filter($path, $filter);
            InterviewsViews::list_applicants_to_interview($path, $applicants_to_interview, $actions);
            InterviewsViews::form_pagination($path, $paginator);
            InterviewsViews::close_container();
        }

        return InterviewsViews::output(true);
    }
}
?>