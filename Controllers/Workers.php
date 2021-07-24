<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Workers.php");

        $worker_model = new WorkersModel();
        $worker_views = new WorkersViews();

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
                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = $utilities->save_photo($_FILES['photo']);
                        if ($_POST['document_number']!='' && $_POST['name']!='' && substr($photo_status, 0, 7)=="uploads") {
                            $worker_model->add_worker(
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

                        $worker_views->open_container($title);
                        $worker_views->form_add_worker($path, $_SESSION[$appname]['id']);
                        $worker_views->close_container();

                        if (isset($paths[3]) && $paths[3]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['name']!='') {
                            $worker_model->edit_worker(
                                $_POST['worker_data_id'],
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

                        $data = $worker_model->get_worker($paths[2]);

                        $worker_views->open_container($title);
                        $worker_views->form_edit_worker($path, $countries, $states, $data[0]);
                        $worker_views->close_container();
                    }
                break;

                case 'view':
                    $data = $worker_model->get_worker($paths[2]);

                    $worker_views->open_container($title);
                    $worker_views->form_view_worker($path, $data[0]);
                    $worker_views->close_container();
                break;

                case 'enable':
                    $worker_model->enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    $worker_model->disable_account($paths[2]);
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

            $filter['status_options'] = Utilities::get_status_descriptions('all');

            $filter['user_type'] = 'worker';
            $filter['user_role'] = $_SESSION[$appname]['role'];
            $filter['user_id'] = $_SESSION[$appname]['id'];

            $workers = $worker_model->get_workers($filter);

            $worker_views->open_container($title);
            $worker_views->form_actions($path, $actions);
            $worker_views->form_filter($path, $filter);
            $worker_views->list_workers($path, $workers, $actions);
            //$worker_views->form_pagination($path);
            $worker_views->close_container();
        }

        return $worker_views->output(true);
    }
}
?>