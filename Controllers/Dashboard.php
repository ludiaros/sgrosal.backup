<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Dashboard.php");
        include_once("./Models/Pets.php");
        include_once("./Models/Users.php");
        include_once("./Views/Dashboard.php");

        $utilities = new Utilities();
        $dashboard_model = new DashboardModel();
        $pets_model = new PetsModel();
        $users_model = new UsersModel();
        $dashboard_views = new DashboardViews();

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            /*if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }*/

            switch ($paths[1]) {
                case 'add':
                    if (isset($_POST['action'])) {
                        if ($_POST['document_number']!='' && $_POST['name']!='') {
                            $dashboard_model->add_user(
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
                                $_POST['photo']
                            );
                            if (isset($_SESSION[$appname][$path]['return'])) {
                                unset($_SESSION[$appname][$path]['return']);
                                echo "<script>window.history.go(-2);</script>";
                            }
                            else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                    }
                    else {
                        $countries = $utilities->get_countries();
                        $states = $utilities->get_states(null);

                        $dashboard_views->open_container($title);
                        $dashboard_views->form_add_user($path, $countries, $states, $_SESSION[$appname]['profile']['id']);
                        $dashboard_views->close_container();

                        if (isset($paths[3]) && $paths[3]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['name']!='') {
                            $dashboard_model->edit_user(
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

                        $data = $dashboard_model->get_user($paths[2]);

                        $dashboard_views->open_container($title);
                        $dashboard_views->form_edit_user($path, $countries, $states, $data[0]);
                        $dashboard_views->close_container();
                    }
                break;

                case 'view':
                    echo "<script>window.location.href = '$path/../pets';</script>";
                break;

                case 'enable':
                    $dashboard_model->enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    $dashboard_model->disable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $modules[$paths[0]]['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $filter['limit'] = 5;

            $filter['user_type'] = 'user';
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $profile = $users_model->get_user($_SESSION[$appname]['profile']['id']);
            $pets = $pets_model->get_pets($filter, $limit=4);

            $dashboard_views->open_container($title);
            $dashboard_views->view_my_profile($path, $profile[0], $pets);
            $dashboard_views->close_container();
        }

        return $dashboard_views->output(true);
    }
}
?>