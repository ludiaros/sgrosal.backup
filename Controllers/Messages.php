<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/Users.php');
        include_once('./Models/Workers.php');
        include_once('./Models/Messages.php');
        include_once('./Views/Messages.php');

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
                    if(isset($_POST['action'])) {
                        if($_POST['action'] == 'SEARCH') {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }

                        if($_POST['action'] == 'CLEAR') {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'departments':
                    if (isset($_POST['add'])) {
                        UsersModel::add_to_group($_POST['department_code'], $_POST['add']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['remove'])) {
                        UsersModel::remove_from_group($_POST['department_code'], $_POST['remove']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    $filter['exclude'] = [1];
                    $departments = WorkersModel::get_departments($filter);

                    $department = null;
                    $allusers = null;
                    $users = null;
                    if (isset($paths[3])) {
                        $department = WorkersModel::get_department($paths[3])[0];

                        unset($filter['exclude']);
                        $filter['department'] = $department['department_code'];
                        $users = UsersModel::get_user_accounts($filter);

                        unset($filter['department']);
                        $allusers = UsersModel::get_user_accounts();
                    }

                    MessagesViews::open_container($home, $path, $group, $title);
                    MessagesViews::form_departments($path, $department, $departments, $allusers, $users);
                    MessagesViews::close_container();
                    break;

                case 'address':
                    if (isset($_POST['department'])) {
                        if (isset($_SESSION[$appname][$path]['filter']['departments'][$_POST['department']])) {
                            unset($_SESSION[$appname][$path]['filter']['departments'][$_POST['department']]);
                        }
                        else {
                            $_SESSION[$appname][$path]['filter']['departments'][$_POST['department']] = $_POST['department'];
                        }
                    }
                    if (isset($_POST['user'])) {
                        if (isset($_SESSION[$appname][$path]['filter']['users'][$_POST['user']])) {
                            unset($_SESSION[$appname][$path]['filter']['users'][$_POST['user']]);
                        }
                        else {
                            $_SESSION[$appname][$path]['filter']['users'][$_POST['user']] = $_POST['user'];
                        }
                    }
                    if (isset($paths[3])) {
                        if ($paths[3]=='d') {
                            if (isset($_SESSION[$appname][$path]['filter']['departments'][$paths[4]])) {
                                unset($_SESSION[$appname][$path]['filter']['departments'][$paths[4]]);
                            }
                            else {
                                $_SESSION[$appname][$path]['filter']['departments'][$paths[4]] = $paths[4];
                            }
                        }
                        if ($paths[3]=='u') {
                            if (isset($_SESSION[$appname][$path]['filter']['users'][$paths[4]])) {
                                unset($_SESSION[$appname][$path]['filter']['users'][$paths[4]]);
                            }
                            else {
                                $_SESSION[$appname][$path]['filter']['users'][$paths[4]] = $paths[4];
                            }
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'message':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if(isset($_POST['action'])) {
                        if($_POST['action'] == 'SEND') {
                            if (isset($_SESSION[$appname][$path]['filter']['departments']) || isset($_SESSION[$appname][$path]['filter']['users'])) {
                                MessagesModel::add_message(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['addressed_to'],
                                    $_POST['message']
                                );
                            }
                        }
                    }
                    echo "<script>window.location.href = '$path#last';</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['groups'] = $_SESSION[$appname]['profile']['departments'];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : "";
            $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : "";
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : "";

            $filter['departments'] = isset($session[$path]['filter']['departments']) ? $session[$path]['filter']['departments'] : [];
            $filter['users'] = isset($session[$path]['filter']['users']) ? $session[$path]['filter']['users'] : [];

            //$filter['exclude'] = [1];
            $departments = WorkersModel::get_departments($filter);
            $users = UsersModel::get_user_accounts($filter);
            $messages = MessagesModel::get_messages($filter);

            $message_ids = array_column(($messages!=null ? $messages : []), 'message_id');
            MessagesModel::update_message_views($filter['user_id'], $message_ids);

            MessagesViews::open_container($home, $path, $group, $title);
            MessagesViews::form_actions($path, $actions);
            //MessagesViews::form_filter($path, $filter);
            MessagesViews::list_messages($path, $filter, $departments, $users, $messages, $actions);
            MessagesViews::close_container();
        }

        return MessagesViews::output(true);
    }
}
?>