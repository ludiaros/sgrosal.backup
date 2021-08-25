<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Dispatch.php");
        include_once("./Views/Dispatch.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            $_SESSION[$appname][$path]['filter'][$_POST['index']] = $_POST;
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter'][$_POST['index']]);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'add':
                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = Utilities::save_photo($_FILES['photo']);
                        if ($_POST['document_number']!='' && $_POST['name']!='' && $_POST['username']!='' && $_POST['password']!='') {
                            DispatchModel::add_user(
                                $_POST['created_by'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['name'],
                                $_POST['phones'],
                                $_POST['email'],
                                $photo_status,
                                $_POST['role_id'],
                                $_POST['username'],
                                $_POST['password']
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

                        $roles = DispatchModel::get_roles();

                        DispatchViews::open_container($title);
                        DispatchViews::form_add_user($path, $roles, $_SESSION[$appname]['profile']['id']);
                        DispatchViews::close_container();

                        if (isset($paths[3]) && $paths[3]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['name']!='') {
                            DispatchModel::edit_user(
                                $_POST['user_data_id'],
                                $_POST['name'],
                                $_POST['phones'],
                                $_POST['email'],
                                $_POST['photo'],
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
                        $user = DispatchModel::get_user($paths[2]);

                        DispatchViews::open_container($title);
                        DispatchViews::form_edit_user($path, $user[0]);
                        DispatchViews::close_container();
                    }
                break;

                case 'view':
                    $user = DispatchModel::get_user($paths[2]);

                    DispatchViews::open_container($title);
                    DispatchViews::form_view_user($path, $user[0]);
                    DispatchViews::close_container();
                break;

                case 'enable':
                    DispatchModel::enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    DispatchModel::disable_account($paths[2]);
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

            $session = $_SESSION[$appname];

            $filter['status_options'] = Utilities::get_status_descriptions('dispatch');

            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['product']  = isset($session[$path]['filter'][0]['product'])    ? $session[$path]['filter'][0]['product']   : '';
            $filter['status']   = isset($session[$path]['filter'][0]['status'])     ? $session[$path]['filter'][0]['status']    : array(17,18);
            $filter['sections'] = isset($session[$path]['filter'][0]['sections'])   ? $session[$path]['filter'][0]['sections']  : array('"01"','"02"','"03"','"04"');
            $dispatch_resumes[] = array(
                'filter' => $filter,
                'data' => DispatchModel::get_dispatch_resume($filter)
            );

            $filter['product']  = isset($session[$path]['filter'][1]['product'])    ? $session[$path]['filter'][1]['product']   : '';
            $filter['status']   = isset($session[$path]['filter'][1]['status'])     ? $session[$path]['filter'][1]['status']    : array(17,18);
            $filter['sections'] = isset($session[$path]['filter'][1]['sections'])   ? $session[$path]['filter'][1]['sections']  : array('"05"','"06"','"07"','"08"');
            $dispatch_resumes[] = array(
                'filter' => $filter,
                'data' => DispatchModel::get_dispatch_resume($filter)
            );

            $sections = ProductsModel::get_sections();

            DispatchViews::open_container($title);
            DispatchViews::form_actions($path, $actions);
            //DispatchViews::form_filter($path, $filter);
            DispatchViews::list_dispatch_resume($path, $dispatch_resumes, $sections, $actions);
            //DispatchViews::form_pagination($path);
            DispatchViews::close_container();
        }

        return DispatchViews::output(true);
    }
}
?>