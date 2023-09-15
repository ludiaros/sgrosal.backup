<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class SettingsViews extends View {

    public static function form_accounts($path, $accounts, $user_data = null, $roles, $error) {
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

}
?>