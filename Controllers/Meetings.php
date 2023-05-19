<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Meetings.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Meetings.php");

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

                case 'add':
                    if (isset($_POST['delete']) && $_POST['delete']!='') {
                        unset($_SESSION[$appname][$path]['meeting']['assistants'][$_POST['delete']]);
                    }
                    if (isset($_POST['assistant_id']) && $_POST['assistant_id']!='') {
                        $_SESSION[$appname][$path]['meeting']['meeting_date'] = $_POST['meeting_date'];
                        $_SESSION[$appname][$path]['meeting']['start_hour'] = $_POST['start_hour'];
                        $_SESSION[$appname][$path]['meeting']['caller_id'] = $_POST['caller_id'];
                        $_SESSION[$appname][$path]['meeting']['caller_name'] = $_POST['caller_name'];
                        $_SESSION[$appname][$path]['meeting']['placement'] = $_POST['placement'];
                        $_SESSION[$appname][$path]['meeting']['department_id'] = $_POST['department_id'];
                        $_SESSION[$appname][$path]['meeting']['meeting_description'] = $_POST['meeting_description'];
                        $_SESSION[$appname][$path]['meeting']['topics'] = $_POST['topics'];
                        $_SESSION[$appname][$path]['meeting']['assistants'][$_POST['assistant_id']]['assistant_id'] = $_POST['assistant_id'];
                        $_SESSION[$appname][$path]['meeting']['assistants'][$_POST['assistant_id']]['assistant_name'] = $_POST['assistant_name'];
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['caller_id']!='' && $_POST['meeting_description']) {
                            $status = MeetingModel::add_meeting(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['meeting_date'],
                                $_POST['start_hour'],
                                $_POST['department_id'],
                                $_POST['caller_id'],
                                $_POST['placement'],
                                $_POST['meeting_description'],
                                $_POST['topics'],
                                $_SESSION[$appname][$path]['meeting']['assistants']
                            );
                            if ($status===true) {
                                unset($_SESSION[$appname][$path]['meeting']);
                                echo "<script>window.location.href = '$path';</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $assistants = (isset($_SESSION[$appname][$path]['meeting']) ? $_SESSION[$appname][$path]['meeting']['assistants'] : []);
                        $meeting = (isset($_SESSION[$appname][$path]['meeting']) ? $_SESSION[$appname][$path]['meeting'] : null);

                        MeetingViews::open_container($title);
                        MeetingViews::form_add_meeting($path, $meeting, $workers, $departments, $assistants);
                        MeetingViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['delete'])) {
                        MeetingModel::remove_topic($_POST['delete']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SEND') {
                            if ($_POST['comment']!='') {
                                MeetingModel::add_topic(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['meeting_id'],
                                    $_POST['comment']
                                );
                            }
                            else {
                                //ERROR MESSAGE
                            }
                            echo "<script>window.history.go(-1);</script>";
                        }
                        if ($_POST['action']=='UPDATE') {
                            if ($_POST['caller_id']!='') {
                                $status = MeetingModel::edit_meeting(
                                    $_POST['meeting_id'],
                                    $_POST['meeting_date'],
                                    $_POST['start_hour'],
                                    $_POST['department_id'],
                                    $_POST['caller_id'],
                                    $_POST['placement'],
                                    $_POST['meeting_description'],
                                    $_POST['topics']
                                );
                                if ($status===true) {
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                                else {
                                    //ERROR MESSAGE
                                    echo "<script>window.history.go(-1);</script>";
                                }
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['employee'] = true;

                        if (isset($paths[3])) {
                            $meeting = MeetingModel::get_meeting($paths[3]);
                            $workers = WorkersModel::get_workers($filter);
                            $departments = WorkersModel::get_departments();
                            $assistants = MeetingModel::get_assistants($paths[3]);
                            $topics = MeetingModel::get_topics($paths[3]);

                            MeetingViews::open_container($title);
                            MeetingViews::form_edit_meeting($path, $meeting, $workers, $departments, $assistants, $topics);
                            MeetingViews::close_container();
                        }
                    }
                    break;

                case 'postedit':
                    if (isset($_POST['action'])) {
                        if ($_POST['worker_id']!='') {
                            $status = MeetingModel::edit_meeting(
                                $_POST['meeting_id'],
                                $_POST['meeting_date'],
                                $_POST['start_hour'],
                                $_POST['department_id'],
                                $_POST['worker_id'],
                                $_POST['placement'],
                                $_POST['meeting_description'],
                                $_POST['topics']
                            );
                            if ($status===true) {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['employee'] = true;

                        $meeting = MeetingModel::get_meeting($paths[3]);
                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $assistants = $_SESSION[$appname][$path]['assistants'];

                        MeetingViews::open_container($title);
                        MeetingViews::form_edit_meeting($path, $meeting, $workers, $departments, $assistants);
                        MeetingViews::close_container();
                    }
                    break;

                case 'view':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $meeting = MeetingModel::get_meeting($paths[3]);
                    $assistants = MeetingModel::get_assistants($paths[3]);
                    $topics = MeetingModel::get_topics($paths[3]);

                    MeetingViews::open_container($title);
                    MeetingViews::form_view_meeting($path, $meeting, $assistants, $topics);
                    MeetingViews::close_container();
                    break;

                case 'assistants':
                    if (isset($_POST['delete']) && $_POST['delete']!='') {
                        $assistants = MeetingModel::remove_assistant($_POST['meeting_id'], $_POST['delete']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['assistant_id'])) {
                        if ($_POST['assistant_id']!='') {
                            $assistants = MeetingModel::add_assistant($_POST['meeting_id'], $_POST['assistant_id']);
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['employee'] = true;

                        $meeting = MeetingModel::get_meeting($paths[3]);
                        $workers = WorkersModel::get_workers($filter);
                        $assistants = MeetingModel::get_assistants($paths[3]);

                        MeetingViews::open_container($title);
                        MeetingViews::form_add_assistants($path, $meeting, $workers, $assistants);
                        MeetingViews::close_container();
                    }
                    break;

                case 'tasks':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            MeetingModel::add_assigned_task(
                                $_SESSION[$appname]['profile']['id'],
                                (isset($_POST['meeting_id']) ? $_POST['meeting_id'] : 0),
                                $_POST['start_date'],
                                $_POST['estimated_time'],
                                $_POST['units'],
                                $_POST['task_description'],
                                $_POST['worker_id'],
                                $_POST['department_id'],
                                $_POST['observations'],
                                $_POST['score'],
                                $_POST['priority']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $task = null;
                        $meeting = null;
                        if (isset($paths[3])) {
                            //$assistants = MeetingModel::get_assistants($paths[3], $mode='ONLYCOLUMN');
                            //$filter['workers'] = $assistants;
                            $filter['meeting_id'] = $paths[3];

                            $meeting = MeetingModel::get_meeting($paths[3]);

                            if (isset($paths[4]) && $paths[4]=='edit') {
                                $task = MeetingModel::get_assigned_task($paths[5]);
                            }
                        }

                        $filter['employee'] = true;

                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers($filter);
                        $tasks = MeetingModel::get_assigned_tasks($filter);

                        MeetingViews::open_container($title);
                        MeetingViews::form_add_assigned_tasks($path, $meeting, $task, $tasks, $departments, $workers);
                        MeetingViews::close_container();
                    }
                    break;

                case 'tasklist':
                    if (isset($_POST['action'])) {
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $task = null;
                        $meeting = null;
                        if (isset($paths[3])) {
                            //$assistants = MeetingModel::get_assistants($paths[3], $mode='ONLYCOLUMN');
                            //$filter['workers'] = $assistants;
                            $filter['meeting_id'] = $paths[3];

                            $meeting = MeetingModel::get_meeting($paths[3]);

                            if (isset($paths[4]) && $paths[4]=='edit') {
                                $task = MeetingModel::get_assigned_task($paths[5]);
                            }
                        }

                        $filter['employee'] = true;

                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers($filter);
                        $tasks = MeetingModel::get_assigned_tasks($filter);

                        MeetingViews::open_container($title);
                        MeetingViews::form_add_assigned_tasks($path, $meeting, $task, $tasks, $departments, $workers);
                        MeetingViews::close_container();
                    }
                    break;

                case 'upload':
                    //INSERT INTO `module_actions` (`action_id`, `module_id`, `action`, `action_path`, `action_icon`, `action_class`, `action_title`, `type`, `if_status`, `action_access_to`) VALUES (NULL, '6', 'upload', 'return $path.\'/upload\';', 'fa-file-upload', 'action global add', 'Actualizar precios', 'global', '', 'devel,supervisor,administrator')

                    if (isset($_POST['action'])) {
                        MeetingModel::update_prices($_FILES['file']);
                    }
                    else {
                        MeetingViews::open_container($title);
                        MeetingViews::form_upload_prices($path);
                        MeetingViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['seccion']!=='' && $_POST['lote']!=='' && $_POST['cantidad_ingresada']!=='') {
                            MeetingModel::edit_meeting(
                                $_POST['meeting_id'],
                                $_POST['seccion'],
                                $_POST['lote'],
                                $_POST['mesa'],
                                $_POST['cantidad_ingresada'],
                                $_POST['precio_unidad'],
                                $_POST['observations'],
                                isset($_POST['status']) ? $_POST['status'] : null
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $meeting = MeetingModel::get_meeting($paths[3]);

                        MeetingViews::open_container($title);
                        MeetingViews::form_edit_meeting($path, $meeting[0]);
                        MeetingViews::close_container();
                    }
                    break;

                case 'view':
                    $meeting = MeetingModel::get_meeting($paths[3]);

                    MeetingViews::open_container($title);
                    MeetingViews::form_view_meeting($path, $meeting[0]);
                    MeetingViews::close_container();
                break;

                case 'jobs':
                    if (isset($_POST['action'])) {
                        if ($_POST['job_id']>0) {
                            MeetingModel::edit_job(
                                $_POST['job_id'],
                                $_POST['internal_code'],
                                $_POST['job_description'],
                                $_POST['price']
                            );
                            echo "<script>window.history.go(-2);</script>";
                        }
                        else {
                            MeetingModel::add_job(
                                $_POST['internal_code'],
                                $_POST['job_description'],
                                $_POST['price']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = array(2);
                        $jobs = MeetingModel::get_jobs($filter);
                        $job = null;

                        if (isset($paths[3]) && $paths[3]=='edit') {
                            $job = MeetingModel::get_job($paths[4])[0];
                        }

                        MeetingViews::open_container($title);
                        MeetingViews::form_jobs($path, $jobs, $job);
                        MeetingViews::close_container();
                    }
                    break;

                case 'approve':
                    $jobs = MeetingModel::approve_meeting($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $_SESSION[$appname][$path]['assistants'] = isset($session[$path]['assistants'])  ? $session[$path]['assistants'] : array();

            $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
            $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
            $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : array();
            $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
            $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(131,132,133);

            $filter['status_options'] = Utilities::get_status_descriptions('meetings');
            $filter['departments'] = WorkersModel::get_departments();

            $meetings = MeetingModel::get_meetings($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $meetings);
            $meetings = $paginator['slice'];

            MeetingViews::open_container($title);
            MeetingViews::form_actions($path, $actions);
            MeetingViews::form_filter($path, $filter);
            MeetingViews::list_meetings($path, $meetings, $actions);
            MeetingViews::form_pagination($path, $paginator);
            MeetingViews::close_container();
        }

        return MeetingViews::output(true);
    }
}
?>
