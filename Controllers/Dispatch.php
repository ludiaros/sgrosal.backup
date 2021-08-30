<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Referrals.php");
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
                    if (isset($_POST['check'])) {
                        $_SESSION[$appname][$path]['filter'][$_POST['index']]['sections'][$_POST['check']] = $_POST['check'];
                    }
                    if (isset($_POST['uncheck'])) {
                        unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['sections'][$_POST['uncheck']]);
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            $_SESSION[$appname][$path]['filter'][$_POST['index']]['zone'] = $_POST['zone'];
                            $_SESSION[$appname][$path]['filter'][$_POST['index']]['product'] = $_POST['product'];
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['zone']);
                            unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['product']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'screens':
                    if ($_SESSION[$appname][$path]['filter']['screens']<4) {
                        $_SESSION[$appname][$path]['filter']['screens'] = $_SESSION[$appname][$path]['filter']['screens']*2;
                    }
                    else {
                        $_SESSION[$appname][$path]['filter']['screens'] = 1;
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
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $sections = ProductsModel::get_sections();
            $_SESSION[$appname][$path]['filter']['screens'] = isset($session[$path]['filter']['screens']) ? $session[$path]['filter']['screens'] : 2;
            $subsections = array_chunk($sections, count($sections)/$_SESSION[$appname][$path]['filter']['screens'], true);

            $dispatch_resumes = array();
            for($i=0; $i<count($subsections); $i++) {
                $filter['zone']     = isset($session[$path]['filter'][$i]['zone'])      ? $session[$path]['filter'][$i]['zone']     : null;
                $filter['product']  = isset($session[$path]['filter'][$i]['product'])   ? $session[$path]['filter'][$i]['product']  : null;
                $filter['sections'] = isset($session[$path]['filter'][$i]['sections'])  ? $session[$path]['filter'][$i]['sections'] : null;
                $_SESSION[$appname][$path]['filter'][$i]['sections'] = $filter['sections'];
                $dispatch_resumes[] = array(
                    'filter' => $filter,
                    'data' => DispatchModel::get_dispatch_resume($filter)
                );
            }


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