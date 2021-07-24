<?php
include"./Models/ModelPage.php";
include"./Views/ViewPage.php";

$model = new ModelPage();
$views = new ViewPage();

$paths = $model->getURL();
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

    case 'login':
        if (isset($_POST['action'])) {

            $session = $model->login($_POST['user'], $_POST['pass']);

            if ($session['error']=='ok') {
                $_SESSION[$_INFO['name']]['id'] = $session['id'];

                $_SESSION[$_INFO['name']]['user'] = $session['user'];
                $_SESSION[$_INFO['name']]['name'] = $session['name'];
                $_SESSION[$_INFO['name']]['role'] = $session['role'];
                $_SESSION[$_INFO['name']]['desc'] = $session['desc'];

                $_SESSION[$_INFO['name']]['icon'] = $session['icon'];

                $_SESSION[$_INFO['name']]['default-path'] = $_INFO['home']."/".$session['path'];
                $_SESSION[$_INFO['name']]['modules'] = $model->get_modules($_INFO['home'], $session['role']);

                header("Location: ".$_SESSION[$_INFO['name']]['default-path']);
            }
        }
        else {
            if (isset($_SESSION[$_INFO['name']]['modules'])) {
                $modules = $_SESSION[$_INFO['name']]['modules'];

            }
            else {
                $modules = $model->get_unlogged_menu($_INFO['home']);
            }

            $user = (isset($_SESSION[$_INFO['name']]['user']) ? $_SESSION[$_INFO['name']]['user'] : null);
            $name = (isset($_SESSION[$_INFO['name']]['name']) ? $_SESSION[$_INFO['name']]['name'] : null);
            $role = (isset($_SESSION[$_INFO['name']]['role']) ? $_SESSION[$_INFO['name']]['role'] : 'unlogged');
            $desc = (isset($_SESSION[$_INFO['name']]['desc']) ? $_SESSION[$_INFO['name']]['desc'] : 'unlogged');

            $views->make_header($_INFO['home'], "viveroelrosal.com", $name, $user, $desc);
            $views->make_menu($_INFO['home'], $paths, $modules, $role);
            $views->form_login($_INFO['home']);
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
                $modules = $model->get_unlogged_menu($_INFO['home']);
            }

            $user = (isset($_SESSION[$_INFO['name']]['user']) ? $_SESSION[$_INFO['name']]['user'] : null);
            $name = (isset($_SESSION[$_INFO['name']]['name']) ? $_SESSION[$_INFO['name']]['name'] : null);
            $role = (isset($_SESSION[$_INFO['name']]['role']) ? $_SESSION[$_INFO['name']]['role'] : 'unlogged');
            $desc = (isset($_SESSION[$_INFO['name']]['desc']) ? $_SESSION[$_INFO['name']]['desc'] : 'unlogged');

            $views->make_header($_INFO['home'], "", $name, $user, $desc);
            $views->make_menu($_INFO['home'], $paths, $modules, $role);
            $views->form_register($_INFO['home'], $countries, $states, 0);
        }
    break;

    case 'contact':
        if (isset($_POST['action'])) {

            if ($_POST['name']!='' && $_POST['subject']!='' && $_POST['message']!='') {

                $model->send_mail(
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
                $modules = $model->get_unlogged_menu($_INFO['home']);
            }
            $user = (isset($_SESSION[$_INFO['name']]['user']) ? $_SESSION[$_INFO['name']]['user'] : null);
            $role = (isset($_SESSION[$_INFO['name']]['role']) ? $_SESSION[$_INFO['name']]['role'] : 'unlogged');
            $desc = (isset($_SESSION[$_INFO['name']]['desc']) ? $_SESSION[$_INFO['name']]['desc'] : 'unlogged');

            $views->make_header($_INFO['home'], "viveroelrosal.com", $user, $desc);
            $views->make_menu($_INFO['home'], $paths, $modules, $role);
            $views->form_contact($_INFO['home']);
        }
    break;

    case 'logout':
        unset($_SESSION[$_INFO['name']]);
        header("Location: ".$_INFO['default-location']);
    break;

    case 'password':
        $views->recover_password($_INFO['home']);
    break;

    case '401':
        $views->error401($_INFO['home']);
    break;

    case '404':
        $views->error404($_INFO['home']);
    break;

    default:
        $user = (isset($_SESSION[$_INFO['name']]['user']) ? $_SESSION[$_INFO['name']]['user'] : null);
        $name = (isset($_SESSION[$_INFO['name']]['name']) ? $_SESSION[$_INFO['name']]['name'] : null);
        $role = (isset($_SESSION[$_INFO['name']]['role']) ? $_SESSION[$_INFO['name']]['role'] : 'unlogged');
        $desc = (isset($_SESSION[$_INFO['name']]['desc']) ? $_SESSION[$_INFO['name']]['desc'] : 'unlogged');

        $modules = (isset($_SESSION[$_INFO['name']]['modules']) ? $_SESSION[$_INFO['name']]['modules'] : $modules);

        $controller = $model->get_controller($paths, $modules, $role);
        if ($controller != null) {
            $views->make_header($_INFO['home'], "", $name, $user, $desc);
            $views->make_menu($_INFO['home'], $paths, $modules, $role);
            $views->open_content_area();
            if (!@include_once($controller)) {
                header("Location: ".$_INFO['error-404']);
            }
            else {
                $c = new Controller();
                $views->add( $c->start($modules, $paths, $modules[$paths[0]]['name'], $_INFO['name']) );
            }
            $views->close_content_area();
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

$views->output();
?>
