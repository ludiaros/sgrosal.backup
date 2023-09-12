<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class SettingsViews extends View {

    public static function form_accounts($path, $accounts, $users_data = null, $roles = null) {
        $loader = new FilesystemLoader(__DIR__ . '/settings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'add_accounts.html',
            [
                'path' => $path,
                'accounts' => $accounts,
                'accounts_data' => $accounts_data,
                'roles' => $roles
            ]
            );
    }

}
?>