<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class HandbooksViews extends View {

    public static function form_add_handbook($path, $departments, $users) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_handbook.html',
            [
                'path' => $path,
                'departments' => $departments,
                'users' => $users
            ]
        );
    }

    public static function form_edit_handbook($path, $handbook, $chapters, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_sections.html',
            [
                'path' => $path,
                'handbook' => $handbook,
                'chapters' => $chapters
            ]
        );
    }

    public static function form_view_handbook($path, $handbook, $chapters) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_handbook.html',
            [
                'path' => $path,
                'handbook' => $handbook,
                'chapters' => $chapters
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_handbooks($path, $handbooks, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'handbooks/list_handbooks.html',
            [
                'path' => $path,
                'handbooks' => $handbooks,
                'actions' => $actions
            ]
        );
    }
}
?>
