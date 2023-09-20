<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class SettingsViews extends View {

    public static function form_accounts($path, $accounts, $user_data, $roles, $error) {
        $loader = new FilesystemLoader(__DIR__ . '/settings');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'add_accounts.html',
            [
                'path' => $path,
                'accounts' => $accounts,
                'user_data' => $user_data,
                'roles' => $roles,
                'error' => $error,
            ]
            );
    }

    public static function list_permissions($path, $modules, $actions) {
        $loader = new FilesystemLoader(__DIR__ . '/settings');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_permissions.html',
            [
                'path' => $path,
                'modules' => $modules,
                'actions' => $actions,
            ]
        );
    }

    public static function form_add_module($path, $groups, $roles) {
        $loader = new FilesystemLoader(__DIR__ . '/settings');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_module.html',
            [
                'path' => $path,
                'groups' => $groups,
                'roles' => $roles,
            ]
        );
    }

    public static function form_edit_module($path, $groups, $roles, $module, $access_to) {
        $loader = new FilesystemLoader(__DIR__ . '/settings');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_edit_module.html',
            [
                'path' => $path,
                'groups' => $groups,
                'roles' => $roles,
                'module' => $module,
                'access_to' => $access_to,
            ]
        );
    }

    public static function form_add_action($path, $modules, $roles) {
        $loader = new FilesystemLoader(__DIR__ . '/settings');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_actions.html',
            [
                'path' => $path,
                'modules' => $modules,
                'roles' => $roles,
            ]
        );
    }

    public static function form_edit_action($path,$modules,$roles, $action, $access_to) {
        $loader = new FilesystemLoader(__DIR__ . '/settings');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_edit_action.html',
            [
                'path' => $path,
                'modules' => $modules,
                'roles' => $roles,
                'action' => $action,
                'access_to' => $access_to,
            ]
        );
    }

}
?>