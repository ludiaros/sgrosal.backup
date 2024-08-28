<?php
if (!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PhonesViews extends View {

    public static function form_add_phone($path, $workers, $roles, $departments) {

        $loader = new FilesystemLoader(__DIR__ . '/phones');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_phone.html',
            [
                'path' => $path,
                'workers' => $workers,
                'roles' => $roles,
                'departments' => $departments,
            ]
        );
    }

    public static function list_phones($path, $phones, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/phones');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_phones.html',
            [
                'path' => $path,
                'phones' => $phones,
                'actions' => $actions
            ]
        );
    }

    public static function form_edit_phone($path, $contact, $departments) {

        $loader = new FilesystemLoader(__DIR__ . '/phones');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_phone.html',
            [
                'path' => $path,
                'contact' => $contact,
                'departments' => $departments
            ]
        );
    }


    public static function form_filter($path, $filter) {
        $loader = new FilesystemLoader(__DIR__ . '/phones');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }
}