<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Users.php");
        include_once("./Views/Users.php");

        $utilities = new Utilities();
        $user_model = new UsersModel();
        $user_views = new UsersViews();

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            if ($_POST['keyword']!='') { $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword']; }
                            if ($_POST['status']!='*') { $_SESSION[$appname][$path]['filter']['status'] = $_POST['status']; }
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'add':
                    if ($paths[2]=='user') {
                        if (isset($_POST['action'])) {
                            header('Access-Control-Allow-Origin: *');
                            $photo_status = $utilities->save_photo($_FILES['photo']);
                            if ($_POST['document_number']!='' && $_POST['name']!='' && substr($photo_status, 0, 7)=="uploads") {
                                $user_model->add_user(
                                    $_POST['created_by'],
                                    $_POST['document_type'],
                                    $_POST['document_number'],
                                    $_POST['name'],
                                    $_POST['gender'],
                                    $_POST['birth_date'],
                                    $_POST['phones'],
                                    $_POST['email'],
                                    $_POST['address'],
                                    $_POST['country'],
                                    $_POST['state'],
                                    $_POST['location'],
                                    $photo_status
                                );
                                if (isset($_SESSION[$appname][$path]['return'])) {
                                    unset($_SESSION[$appname][$path]['return']);
                                    echo "<script>window.history.go(-2);</script>";
                                }
                                else {
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        else {
                            $countries = $utilities->get_countries();
                            $states = $utilities->get_states(null);

                            $user_views->open_container($title);
                            $user_views->form_add_user($path, $_SESSION[$appname]['id']);
                            $user_views->close_container();

                            if (isset($paths[3]) && $paths[3]=='return') {
                                $_SESSION[$appname][$path]['return'] = true;
                            }
                        }
                    }
                    if ($paths[2]=='account') {

                        $countries = $utilities->get_countries();
                        $states = $utilities->get_states(null);

                        $user_views->open_container($title);
                        $user_views->form_add_account($path, $_SESSION[$appname]['id']);
                        $user_views->close_container();

                        if (isset($paths[3]) && $paths[3]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['name']!='') {
                            $user_model->edit_user(
                                $_POST['user_data_id'],
                                $_POST['name'],
                                $_POST['gender'],
                                $_POST['birth_date'],
                                $_POST['phones'],
                                $_POST['email'],
                                $_POST['address'],
                                $_POST['country'],
                                $_POST['state'],
                                $_POST['location']
                            );
                            if (isset($_SESSION[$appname][$path]['return'])) {
                                unset($_SESSION[$appname][$path]['return']);
                                echo "<script>window.history.go(-2);</script>";
                            }
                            else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $countries = $utilities->get_countries();
                        $states = $utilities->get_states(null);

                        $data = $user_model->get_user($paths[2]);

                        $user_views->open_container($title);
                        $user_views->form_edit_user($path, $countries, $states, $data[0]);
                        $user_views->close_container();
                    }
                break;

                case 'view':
                    $data = $user_model->get_user($paths[2]);

                    $user_views->open_container($title);
                    $user_views->form_view_user($path, $data[0]);
                    $user_views->close_container();
                break;

                case 'enable':
                    $user_model->enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    $user_model->disable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['role'], $modules[$paths[0]]['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(1,2,3);

            $filter['status_options'] = $utilities->get_status_descriptions('general');

            $filter['user_type'] = 'user';
            $filter['user_role'] = $_SESSION[$appname]['role'];
            $filter['user_id'] = $_SESSION[$appname]['id'];

            $users = $user_model->get_users($filter);

            $user_views->open_container($title);
            $user_views->form_actions($path, $actions);
            $user_views->form_filter($path, $filter);
            $user_views->list_users($path, $users, $actions);
            //$user_views->form_pagination($path);
            $user_views->close_container();
        }

        return $user_views->output(true);
    }
}
?>