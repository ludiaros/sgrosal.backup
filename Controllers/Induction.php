<?php
class Controller {
    public function __construct(){
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Models/Induction.php');
        include_once('./Views/Induction.php');
        include_once('./Views/Applicants.php');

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
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }
                        if ($_POST['action']=='CLEAR') {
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

                    if (isset($_POST['type'])) {
                        $_SESSION[$appname][$path]['survey-generator']['survey']['title'] = $_POST['title'];
                        $_SESSION[$appname][$path]['survey-generator']['survey']['description'] = $_POST['description'];
                        $_SESSION[$appname][$path]['survey-generator']['resume']['type'] = $_POST['type'];
                    }

                    if (isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['survey-generator']['options'][$_POST['delete'] - 1]);
                    }

                    if (isset($_POST['action'])) {
                        if($_POST['action'] == 'ADD-OPTION') {
                            $_SESSION[$appname][$path]['survey-generator']['survey']['title'] = $_POST['title'];
                            $_SESSION[$appname][$path]['survey-generator']['survey']['description'] = $_POST['description'];
                            $_SESSION[$appname][$path]['survey-generator']['resume']['type'] = $_POST['type'];
                            $_SESSION[$appname][$path]['survey-generator']['resume']['text'] = $_POST['text'];

                            if($_POST['option'] != "") {
                                $count = isset($_SESSION[$appname][$path]['survey-generator']['options']) ? count($_SESSION[$appname][$path]['survey-generator']['options']) : 0;

                                $_SESSION[$appname][$path]['survey-generator']['options'][$count]['option_id'] = $count + 1;
                                $_SESSION[$appname][$path]['survey-generator']['options'][$count]['text'] = $_POST['option'];
                            }

                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if($_POST['action'] == 'ADD') {
                            $_SESSION[$appname][$path]['survey-generator']['survey']['title'] = $_POST['title'];
                            $_SESSION[$appname][$path]['survey-generator']['survey']['description'] = $_POST['description'];

                            if($_POST['text'] != "" && $_POST['type'] != "Elegir un ítem") {

                                $count = isset($_SESSION[$appname][$path]['survey-generator']['parts']) ? count($_SESSION[$appname][$path]['survey-generator']['parts']) : 0;
                                $options = isset($_SESSION[$appname][$path]['survey-generator']['options']) ? $_SESSION[$appname][$path]['survey-generator']['options'] : [];

                                $_SESSION[$appname][$path]['survey-generator']['parts'][$count]['part_id'] = $count + 1;
                                $_SESSION[$appname][$path]['survey-generator']['parts'][$count]['type'] = $_POST['type'];
                                $_SESSION[$appname][$path]['survey-generator']['parts'][$count]['text'] = $_POST['text'];
                                $_SESSION[$appname][$path]['survey-generator']['parts'][$count]['placeholder'] = isset($_POST['placeholder']) ? $_POST['placeholder'] : '';
                                $_SESSION[$appname][$path]['survey-generator']['parts'][$count]['options'] = $options;

                            }

                            unset($_SESSION[$appname][$path]['survey-generator']['options']);
                            unset($_SESSION[$appname][$path]['survey-generator']['resume']);

                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if($_POST['action'] == 'CREATE') {
                            unset($_SESSION[$appname][$path]['survey-generator']['survey']);
                            unset($_SESSION[$appname][$path]['survey-generator']['parts']);
                            unset($_SESSION[$appname][$path]['survey-generator']['resume']);
                        }
                    }
                    else {
                        $session = $_SESSION[$appname];
                        $types_generator = InductionModel::get_type_generator();

                        $survey = isset($session[$path]['survey-generator']['survey']) ? $session[$path]['survey-generator']['survey'] : null;
                        $resume = isset($session[$path]['survey-generator']['resume']) ? $session[$path]['survey-generator']['resume'] : null;
                        $options = isset($session[$path]['survey-generator']['options']) ? $session[$path]['survey-generator']['options'] : [];
                        $parts = isset($session[$path]['survey-generator']['parts']) ? $session[$path]['survey-generator']['parts'] : [];

                        InductionViews::open_container($home, $path, $group, $title);
                        InductionViews::form_survey_generator($path, $types_generator, $survey, $resume, $options, $parts);
                        InductionViews::close_container();
                    }
                    break;

                case 'surveys':

                    if (isset($paths[4])) {
                        
                        $survey_type = InductionModel::get_survey_type($paths[4])[0];
                        InductionViews::pre($survey_type);
                        $job_positions = InductionModel::get_job_positions();
                        $survey = InductionModel::get_survey_parts($survey_type['survey_type_id']);
                        InductionViews::pre($survey);
                        
                        switch($survey_type['survey_type_id']) {
                            case 1:
                                $options = InductionModel::get_options_survey_1();
                                $areas = InductionModel::get_areas();

                                if(isset($_POST['action'])) {
                                    InductionModel::answer_survey_1($paths[4], $_POST);
                                    echo "<script>window.location.href = '$path/surveys/$paths[3]';</script>";
                                } 
                                else if ($paths[3] == 'view'){
                                    $answer_survey = InductionModel::get_survey_1($paths[4])[0];
                                
                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::view_survey_1($path, $job_positions, $areas, $options, $answer_survey);
                                    InductionViews::close_container();
                                } 
                                else {
                                    
                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::form_survey_1($path, $paths[3], $paths[4], $job_positions, $areas, $options);
                                    InductionViews::close_container();
                                }
                                break;
                            
                            case 2:
                                $options = InductionModel::get_options_survey_2();
                                $areas = InductionModel::get_areas();

                                if(isset($_POST['action'])) {
                                    InductionModel::answer_survey_2($paths[4], $_POST);
                                    echo "<script>window.location.href = '$path/surveys/$paths[3]';</script>";
                                } 
                                else if ($paths[3] == 'view') {
                                    $answer_survey = InductionModel::get_survey_2($paths[4])[0];

                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::view_survey_2($path, $job_positions, $areas, $options, $answer_survey);
                                    InductionViews::close_container();
                                } 
                                else {
                    
                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::form_survey_2($path, $paths[3], $paths[4], $job_positions, $areas, $options);
                                    InductionViews::close_container();
                                }
                                break;
                            
                            case 3:
                                $options = InductionModel::get_options_survey_3();

                                if(isset($_POST['action'])) {
                                    InductionModel::answer_survey_3($paths[4], $_POST);
                                    echo "<script>window.location.href = '$path/surveys/$paths[3]';</script>";
                                } 
                                else if ($paths[3] == 'view') {
                                    $answer_survey = InductionModel::get_survey_3($paths[4])[0];

                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::view_survey_3($path, $options, $answer_survey);
                                    InductionViews::close_container();
                                }
                                else {

                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::form_survey_3($path, $paths[3], $paths[4], $options);
                                    InductionViews::close_container();
                                }
                                break;
                            
                            case 4:
                                $options = InductionModel::get_options_survey_4();
                                $areas = InductionModel::get_areas();

                                if(isset($_POST['action'])) {
                                    InductionModel::answer_survey_4($paths[4], $_POST);
                                    echo "<script>window.location.href = '$path/surveys/$paths[3]';</script>";
                                } 
                                else if ($paths[3] == 'view') {
                                    $answer_survey = InductionModel::get_survey_4($paths[4])[0];
                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::view_survey_4($path, $options, $answer_survey);
                                    InductionViews::close_container();
                                }
                                else {

                                    InductionViews::open_container($home, $path, $group, $title);
                                    InductionViews::form_survey_4($path, $paths[3], $paths[4], $job_positions, $areas, $options);
                                    InductionViews::close_container();
                                }
                                break;
                        }

                    } 
                    else {

                        if(isset($_POST['action']) && $_POST['action'] == "COMPLETE") {
                            JobApplicantsModel::edit_status(238, $paths[3]);
                            InductionModel::confirm_induction($paths[3]);
                            echo "<script>window.location.href = '$path';</script>";
                        }

                        $surveys_by_application = InductionModel::get_surveys($paths[3]);
                        $status = JobApplicantsModel::get_job_applicant_status($paths[3])[0]['status'];

                        InductionViews::open_container($home, $path, $group, $title);
                        InductionViews::list_surveys($path, $surveys_by_application, $paths[3], $status);
                        InductionViews::close_container();
                        
                    }
                    break;
                
                
                case 'no-induction':
                    JobApplicantsModel::edit_status(239, $paths[3]);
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
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [237,238,239];

            $filter['status_options'] = array_slice(Utilities::get_status_descriptions('induction'), 0, 3);

            $filter['stage'] = "induction";
            $applicants_induction = JobApplicantsModel::get_applicants($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $applicants_induction);
            $applicants_induction = $paginator['slice'];

            InductionViews::open_container($home, $path, $group, $title);
            InductionViews::form_actions($path, $actions);
            ApplicantsViews::form_filter($path, $filter);
            InductionViews::list_applicants_induction($path, $applicants_induction, $actions);
            InductionViews::form_pagination($path, $paginator);
            InductionViews::close_container();

        }

        return InductionViews::output(true);
    }
}


?>