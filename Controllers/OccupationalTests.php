<?php
class Controller {
    public function __construct() {
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Models/Induction.php');
        include_once('./Models/OccupationalTests.php');
        include_once('./Models/JobApplicants.php');
        include_once('./Views/OccupationalTests.php');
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
                    if (isset($_POST['action'])) {
                        
                        if ($_POST['result'] == "Elegir") return;

                        InductionModel::start_induction($paths[3]);
                        OccupationalTestsModel::confirm_test(
                            $paths[3],
                            $_POST['result'],
                            $_POST['comment']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                        
                    } else {
                        OccupationalTestsViews::open_container($home, $path, $group, $title);
                        OccupationalTestsViews::form_test($path, $paths[3]);
                        OccupationalTestsViews::close_container();
                    }
                    break;
                
                case 'no-test':
                    JobApplicantsModel::edit_status(235, $paths[3]);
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
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [234,236,237];

            $filter['status_options'] = Utilities::get_status_descriptions('tests');
            $filter['gender_options'] = ['Mujer', 'Hombre'];

            $filter['stage'] = "occupational-tests";
            $applicants_tests = JobApplicantsModel::get_applicants($filter);
            
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $applicants_tests);
            $applicants_tests = $paginator['slice'];

            OccupationalTestsViews::open_container($home, $path, $group, $title);
            OccupationalTestsViews::form_actions($path, $actions);
            ApplicantsViews::form_filter($path, $filter);
            OccupationalTestsViews::list_applicants_tests($path,$applicants_tests, $actions);
            OccupationalTestsViews::form_pagination($path, $paginator);
            OccupationalTestsViews::close_container();
        }

        return OccupationalTestsViews::output(true);
    }
}
?>