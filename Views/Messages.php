<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class MessagesViews extends View {

    public static function form_departments($path, $department, $departments, $allusers, $users) {

        $loader = new FilesystemLoader(__DIR__ . '/messages');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_departments.html',
            [
                'path' => $path,
                'department' => $department,
                'departments' => $departments,
                'allusers' => $allusers,
                'users' => $users
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/messages');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_messages($path, $filter, $departments, $users, $messages, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/messages');
        $twig = new Environment($loader, ['debug'=>true]);
        $twig->addExtension(new \Twig\Extension\DebugExtension());

        parent::$html .= $twig->render(
            'list_messages.html',
            [
                'path' => $path,
                'filter' => $filter,
                'departments' => $departments,
                'users' => $users,
                'messages' => $messages,
                'actions' => $actions
            ]
        );
    }
}
?>