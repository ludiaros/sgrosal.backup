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

            AppViews::make_header($_INFO['home'], "viveroelrosal.com", $name, $user, $role);
            AppViews::make_menu($_INFO['home'], $paths, $modules, $role);
            AppViews::open_content_area();
            AppViews::form_login($_INFO['home'], $error);
            AppViews::close_content_area();
        }
        break;

    case 'logout':
        unset($_SESSION[$_INFO['name']]);
        header("Location: ".$_INFO['default-location']);
        break;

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

        $home = $_INFO['home'];
        $modules = (isset($_SESSION[$_INFO['name']]['modules']) ? $_SESSION[$_INFO['name']]['modules'] : AppModel::get_unlogged_menu($home));

        $controller = AppModel::get_controller($paths, $modules, $role);
        if ($controller != null) {
            $comment_resume = ReferralsModel::get_comments_resume($_SESSION[$_INFO['name']]['profile']);
            AppViews::make_header($_INFO['home'], "", $name, $user, $role, $comment_resume);
            AppViews::make_menu($_INFO['home'], $paths, $modules, $role);
            AppViews::open_content_area();
            if (!@include_once($controller)) {
                AppViews::error404($_INFO['home']);
            }
            else {
                $c = new Controller();
                AppViews::add( $c->start($home, $modules[$paths[0]][$paths[1]], $paths, $_INFO['name']) );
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
