<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Meetings.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Meetings.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        MeetingViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset ($_SESSION[$appname][$path]['alerts']);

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
                    if (isset($_POST['delete_assistant']) && $_POST['delete_assistant']!='') {
                        unset($_SESSION[$appname][$path]['meeting']['assistants'][$_POST['delete_assistant']]);
                    }
                    if (isset($_POST['delete_topic']) && $_POST['delete_topic']!='') {
                        unset($_SESSION[$appname][$path]['meeting']['topics'][$_POST['delete_topic']]);
                    }

                    if (isset($_POST['meeting_description']) && $_POST['meeting_description']!='') {
                        $_SESSION[$appname][$path]['meeting']['resume'] = [
                            'meeting_date' => $_POST['meeting_date'],
                            'start_hour' => $_POST['start_hour'],
                            'caller_id' => $_POST['caller_id'],
                            'caller_name' => $_POST['caller_name'],
                            'placement' => $_POST['placement'],
                            'department_id' => $_POST['department_id'],
                            'meeting_description' => $_POST['meeting_description']
                        ];
                    }

                    if (isset($_POST['assistant_id']) && $_POST['assistant_id']!='') {
                        $_SESSION[$appname][$path]['meeting']['assistants'][$_POST['assistant_id']] = [
                            'assistant_id'=>$_POST['assistant_id'],
                            'assistant_name'=>$_POST['assistant_name']
                        ];
                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='CREATE') {
                            if ($_POST['caller_id']!='' && $_POST['meeting_description']!='') {
                                $status = MeetingModel::add_meeting(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['meeting_date'],
                                    $_POST['start_hour'],
                                    $_POST['department_id'],
                                    $_POST['caller_id'],
                                    $_POST['placement'],
                                    $_POST['meeting_description'],
                                    $_SESSION[$appname][$path]['meeting']['topics'],
                                    $_SESSION[$appname][$path]['meeting']['assistants']
                                );
                                if ($status===true) {
                                    unset($_SESSION[$appname][$path]['meeting']);
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Guardado",
                                        "message"=>"Guardado correctamente."
                                    ];
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                                else {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"danger",
                                        "title"=>"Error",
                                        "message"=>"No se pudo guardar, verifique su información."
                                    ];
                                    echo "<script>window.history.go(-1);</script>";
                                }
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        if ($_POST['action']=='SEND') {
                            if ($_POST['comment']!='') {
                                $_SESSION[$appname][$path]['meeting']['topics'][] = [
                                    'topic_type'=>$_POST['topic_type'],
                                    'comment'=>$_POST['comment']
                                ];
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"warning",
                                    "title"=>"Error al agregar.",
                                    "message"=>"Agrega una anotación."
                                ];
                            }
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['employee'] = true;

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $meeting = $_SESSION[$appname][$path]['meeting']['resume'] ?? [];
                        $assistants = $_SESSION[$appname][$path]['meeting']['assistants'] ?? [];
                        $topics = $_SESSION[$appname][$path]['meeting']['topics'] ?? [];

                        MeetingViews::open_container($home, $path, $group, $title);
                        MeetingViews::form_add_meeting($path, $meeting, $workers, $departments, $assistants, $topics);
                        MeetingViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['delete'])) {
                        MeetingModel::remove_assistant($_POST['meeting_id'], $_POST['delete']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['assistant_id']) && $_POST['assistant_id']!='') {
                        MeetingModel::add_assistant($_POST['meeting_id'], $_POST['assistant_id']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['delete_topic'])) {
                        MeetingModel::remove_topic($_POST['delete_topic']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SEND') {
                            if ($_POST['comment']!='') {
                                MeetingModel::add_topic(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['meeting_id'],
                                    $_POST['comment'],
                                    $_POST['topic_type']
                                );
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"warning",
                                    "title"=>"Error al agregar.",
                                    "message"=>"Agrega una anotación."
                                ];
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
                                if ($status) {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Actualizado",
                                        "message"=>"Actualizado correctamente."
                                    ];
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                                else {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"danger",
                                        "title"=>"Error.",
                                        "message"=>"Error al actualizar."
                                    ];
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

                            MeetingViews::open_container($home, $path, $group, $title);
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
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Actualizado",
                                    "message"=>"Actualizado correctamente."
                                ];
                                echo "<script>window.location.href = '$path';</script>";
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Error al actualizar."
                                ];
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
                        $topics = MeetingModel::get_topics($paths[3]);

                        MeetingViews::open_container($home, $path, $group, $title);
                        MeetingViews::form_edit_meeting($path, $meeting, $workers, $departments, $assistants, $topics);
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
                        $assigned_tasks = MeetingModel::get_assigned_tasks($filter);

                        MeetingViews::open_container($home, $path, $group, $title);
                        MeetingViews::form_add_assigned_tasks($path, $meeting, $task, $assigned_tasks, $departments, $workers);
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

                        MeetingViews::open_container($home, $path, $group, $title);
                        MeetingViews::form_add_assigned_tasks($path, $meeting, $task, $tasks, $departments, $workers);
                        MeetingViews::close_container();
                    }
                    break;

                case 'view':
                    $meeting = MeetingModel::get_meeting($paths[3]);
                    $assistants = MeetingModel::get_assistants($paths[3]);
                    $topics = MeetingModel::get_topics($paths[3]);
                    $types = MeetingModel::get_meeting_types();
                    $assigned_tasks = MeetingModel::get_assigned_tasks_meeting($paths[3]);
                    $date = Utilities::get_date_format($meeting['meeting_date']);

                    MeetingViews::open_container($home, $path, $group, $title);
                    MeetingViews::record_meeting($path, $home, $meeting, $assistants, $topics, $types, $assigned_tasks, $date);
                    MeetingViews::close_container();
                    break;

                case 'export':
                    $meeting = MeetingModel::get_meeting($paths[3]);
                    $assistants = MeetingModel::get_assistants($paths[3]);
                    $topics = MeetingModel::get_topics($paths[3]);
                    $types = MeetingModel::get_meeting_types();
                    $assigned_tasks = MeetingModel::get_assigned_tasks_meeting($paths[3]);
                    $date = Utilities::get_date_format($meeting['meeting_date']);

                    $file = MeetingModel::export_meeting($path, $home, $meeting, $assistants, $topics, $types, $assigned_tasks, $date);

                    echo "<script>setTimeout(function() { window.location.href = '$path'; }, 500); window.location.href = '$home/$file';</script>";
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


            MeetingViews::open_container($home, $path, $group, $title);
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