<?php
include"./Models/AppModel.php";
include"./Views/AppViews.php";

include"./Models/Referrals.php";

$paths = AppModel::getURL();
$appname = $_INFO['name'];

switch ($paths[0]) {

    case '':
        if (isset($_SESSION[$_INFO['name']]['default-path'])) {
            header("Location: ".$_SESSION[$_INFO['name']]['default-path']);
        }
        else {
            header("Location: ".$_INFO['default-location']);
        }
        break;

    case 'index.php':
        if (isset($_SESSION[$_INFO['name']]['default-path'])) {
            header("Location: ".$_SESSION[$_INFO['name']]['default-path']);
        }
        else {
            header("Location: ".$_INFO['default-location']);
        }
        break;

    case 'reload':
        $_SESSION[$_INFO['name']]['modules'] = AppModel::get_modules($_INFO['home'], $_SESSION[$_INFO['name']]['profile']['role']);
        header("Location: ".$_SESSION[$_INFO['name']]['default-path']);
        break;

    case 'login':
        if (isset($_POST['action'])) {

            $session = AppModel::login($_POST['user'], $_POST['pass']);

            if ($session['error']=='ok') {
                $_SESSION[$_INFO['name']]['profile'] = $session['profile'];

                $_SESSION[$_INFO['name']]['default-path'] = $_INFO['home']."/".$session['path'];
                $_SESSION[$_INFO['name']]['modules'] = AppModel::get_modules($_INFO['home'], $session['profile']['role']);

                header("Location: ".$_SESSION[$_INFO['name']]['default-path']);
            }
            else {
                $_SESSION[$_INFO['name']]['error'] = $session['error'];
                header("Location: ".$_INFO['default-location']);
            }
        }
        else {
            if (isset($_SESSION[$_INFO['name']]['modules'])) {
                $modules = $_SESSION[$_INFO['name']]['modules'];

            }
            else {
                $modules = AppModel::get_unlogged_menu($_INFO['home']);
            }

            $user = (isset($_SESSION[$_INFO['name']]['profile']['user']) ? $_SESSION[$_INFO['name']]['profile']['user'] : null);
            $name = (isset($_SESSION[$_INFO['name']]['profile']['name']) ? $_SESSION[$_INFO['name']]['profile']['name'] : null);
            $role = (isset($_SESSION[$_INFO['name']]['profile']['role']) ? $_SESSION[$_INFO['name']]['profile']['role'] : 'unlogged');
            $desc = (isset($_SESSION[$_INFO['name']]['profile']['desc']) ? $_SESSION[$_INFO['name']]['profile']['desc'] : 'unlogged');

            $error = "";
            if (isset($_SESSION[$_INFO['name']]['error']) && $_SESSION[$_INFO['name']]['error']!=='') {
                $error = $_SESSION[$_INFO['name']]['error'];
                unset($_SESSION[$_INFO['name']]['error']);
            }

            AppViews::make_header($_INFO['home'], "viveroelrosal.com", $name, $user, $desc);
            AppViews::make_menu($_INFO['home'], $paths, $modules, $role);
            AppViews::form_login($_INFO['home'], $error);
        }
    break;

    case 'register':
        if (isset($_POST['action'])) {

            header('Access-Control-Allow-Origin: *');
            include_once("./Models/Utilities.php");
            $utilities = new Utilities();
            $photo_status = $utilities->save_photo($_FILES['photo']);

            if ($_POST['document_number']!='' && $_POST['name']!='') {

                include_once("./Models/Users.php");

                $user_model = new UsersModel();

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
                    $photo_status,
                    $_POST['username'],
                    $_POST['password1'],
                    $_POST['password2']
                );
                echo "<script>window.history.go(-2);</script>";
            }
            else {
                echo "<script>window.history.go(-1);</script>";
            }
        }
        else {

            include_once("./Models/Utilities.php");

            $utilities = new Utilities();

            $countries = $utilities->get_countries();
            $states = $utilities->get_states(null);

            if (isset($_SESSION[$_INFO['name']]['modules'])) {
                $modules = $_SESSION[$_INFO['name']]['modules'];
            }
            else {
                $modules = AppModel::get_unlogged_menu($_INFO['home']);
            }

            $user = (isset($_SESSION[$_INFO['name']]['profile']['user']) ? $_SESSION[$_INFO['name']]['profile']['user'] : null);
            $name = (isset($_SESSION[$_INFO['name']]['profile']['name']) ? $_SESSION[$_INFO['name']]['profile']['name'] : null);
            $role = (isset($_SESSION[$_INFO['name']]['profile']['role']) ? $_SESSION[$_INFO['name']]['profile']['role'] : 'unlogged');
            $desc = (isset($_SESSION[$_INFO['name']]['profile']['desc']) ? $_SESSION[$_INFO['name']]['profile']['desc'] : 'unlogged');

            AppViews::make_header($_INFO['home'], "", $name, $user, $desc);
            AppViews::make_menu($_INFO['home'], $paths, $modules, $role);
            AppViews::form_register($_INFO['home'], $countries, $states, 0);
        }
    break;

    case 'contact':
        if (isset($_POST['action'])) {

            if ($_POST['name']!='' && $_POST['subject']!='' && $_POST['message']!='') {

                AppModel::send_mail(
                    $_POST['name'],
                    $_POST['subject'],
                    $_POST['email'],
                    $_POST['message']
                );
                //echo "<script>window.history.go(-2);</script>";
            }
            else {
                //echo "<script>window.history.go(-1);</script>";
            }
        }
        else {
            if (isset($_SESSION[$_INFO['name']]['modules'])) {
                $modules = $_SESSION[$_INFO['name']]['modules'];
            }
            else {
                $modules = AppModel::get_unlogged_menu($_INFO['home']);
            }
            $user = (isset($_SESSION[$_INFO['name']]['profile']['user']) ? $_SESSION[$_INFO['name']]['profile']['user'] : null);
            $role = (isset($_SESSION[$_INFO['name']]['profile']['role']) ? $_SESSION[$_INFO['name']]['profile']['role'] : 'unlogged');
            $desc = (isset($_SESSION[$_INFO['name']]['profile']['desc']) ? $_SESSION[$_INFO['name']]['profile']['desc'] : 'unlogged');

            AppViews::make_header($_INFO['home'], "viveroelrosal.com", $user, $desc);
            AppViews::make_menu($_INFO['home'], $paths, $modules, $role);
            AppViews::form_contact($_INFO['home']);
        }
    break;

    case 'logout':
        unset($_SESSION[$_INFO['name']]);
        header("Location: ".$_INFO['default-location']);
    break;

    /*case 'password':
        if (isset($_SESSION[$_INFO['name']]['modules'])) {
            $modules = $_SESSION[$_INFO['name']]['modules'];

        }
        else {
            $modules = AppModel::get_unlogged_menu($_INFO['home']);
        }

        $user = (isset($_SESSION[$_INFO['name']]['user']) ? $_SESSION[$_INFO['name']]['user'] : null);
        $name = (isset($_SESSION[$_INFO['name']]['name']) ? $_SESSION[$_INFO['name']]['name'] : null);
        $role = (isset($_SESSION[$_INFO['name']]['role']) ? $_SESSION[$_INFO['name']]['role'] : 'unlogged');
        $desc = (isset($_SESSION[$_INFO['name']]['desc']) ? $_SESSION[$_INFO['name']]['desc'] : 'unlogged');

        AppViews::make_header($_INFO['home'], "viveroelrosal.com", $name, $user, $desc);
        AppViews::make_menu($_INFO['home'], $paths, $modules, $role);
        AppViews::recover_password($_INFO['home']);
    break;*/

    case '401':
        AppViews::error401($_INFO['home']);
    break;

    case '404':
        AppViews::error404($_INFO['home']);
    break;

    default:
        $user = (isset($_SESSION[$_INFO['name']]['profile']['user']) ? $_SESSION[$_INFO['name']]['profile']['user'] : null);
        $name = (isset($_SESSION[$_INFO['name']]['profile']['name']) ? $_SESSION[$_INFO['name']]['profile']['name'] : null);
        $role = (isset($_SESSION[$_INFO['name']]['profile']['role']) ? $_SESSION[$_INFO['name']]['profile']['role'] : 'unlogged');
        $desc = (isset($_SESSION[$_INFO['name']]['profile']['desc']) ? $_SESSION[$_INFO['name']]['profile']['desc'] : 'unlogged');

        $server = $_INFO['home'];
        $modules = (isset($_SESSION[$_INFO['name']]['modules']) ? $_SESSION[$_INFO['name']]['modules'] : $modules);

        $controller = AppModel::get_controller($paths, $modules, $role);
        if ($controller != null) {
            $comment_resume = ReferralsModel::get_comments_resume($_SESSION[$_INFO['name']]['profile']);
            AppViews::make_header($_INFO['home'], "", $name, $user, $desc, $comment_resume);
            //AppViews::form_messages_resume($_INFO['home'], $comment_resume);
            AppViews::make_menu($_INFO['home'], $paths, $modules, $role);
            AppViews::open_content_area();
            if (!@include_once($controller)) {
                AppViews::error404($_INFO['home']);//header("Location: ".$_INFO['error-404']);
            }
            else {
                $c = new Controller();
                AppViews::add( $c->start($server, $modules[$paths[0]], $paths, $_INFO['name']) );
            }
            AppViews::close_content_area();
        }
        else {
            if (isset($_SESSION[$_INFO['name']]['default-path'])) {
                header("Location: ".$_SESSION[$_INFO['name']]['default-path']);
            }
            else {
                header("Location: ".$_INFO['default-location']);
            }
        }
    break;
}

AppViews::output();
?>