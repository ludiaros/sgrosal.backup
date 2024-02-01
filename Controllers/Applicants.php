<?php
class Controller {
    public function __construct() {
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Models/Interviews.php');
        include_once('./Models/OccupationalTests.php');
        include_once('./Views/Applicants.php');
        include_once('./Views/Interviews.php');
        include_once('./Views/OccupationalTests.php');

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
                
                case 'view-interview':
                    $interview = InterviewsModel::get_interview($paths[3])[0];
                    ApplicantsViews::open_container($home, $path, $group, $title);
                    InterviewsViews::view_interview($path, $interview);
                    ApplicantsViews::close_container();
                    break;
                
                case 'view-test':
                    $test = OccupationalTestsModel::get_test($paths[3])[0];
                    ApplicantsViews::open_container($home, $path, $group, $title);
                    OccupationalTestsViews::view_test($path, $test);
                    ApplicantsViews::close_container();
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
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [230, 231, 232, 233, 234, 235, 236, 237, 238, 239, 243, 244];

            $filter['status_options'] = array_merge(
                Utilities::get_status_descriptions('preselection'), 
                array_slice(Utilities::get_status_descriptions('interviews'), 1),
                Utilities::get_status_descriptions('tests'), 
                array_slice(Utilities::get_status_descriptions('induction'), 0, 3));
            $filter['gender_options'] = ['Mujer', 'Hombre'];

            $applicants = JobApplicantsModel::get_applicants($filter);
      
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $applicants);
            $applicants = $paginator['slice'];
            
            ApplicantsViews::open_container($home, $path, $group, $title);
            ApplicantsViews::form_actions($path, $actions);
            ApplicantsViews::form_filter($path, $filter);
            ApplicantsViews::list_applicants($path, $applicants, $actions);
            ApplicantsViews::form_pagination($path, $paginator);
            ApplicantsViews::close_container();
        }

        return ApplicantsViews::output(true);
    }

}

?>