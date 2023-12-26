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
                    if(isset($_POST['action'])) {
                        $status = InterviewsModel::make_interview($_POST, $paths[3]);
                        if($status) {
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    } 
                    else {
                        InterviewsViews::open_container($home, $path, $group, $title);
                        InterviewsViews::form_make_interview($path, $paths[3]);
                        InterviewsViews::close_container();
                    }
                    break;
                
                case 'inassistance':
                    JobApplicantsModel::edit_status(233, $paths[3]);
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
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [230, 232, 233];

            $filter['status_options'] = Utilities::get_status_descriptions('interviews');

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