<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ApplicantsViews extends View {

    public static function list_applicants($path, $applicants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/applicants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_applicants.html',
            [
                'path' => $path,
                'applicants' => $applicants,
                'actions' => $actions
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/applicants');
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
?>