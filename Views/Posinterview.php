<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PosinterviewViews extends View {

    public static function list_candidates_post_interviews($path, $candidates, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/post_interview');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_candidates_post_interview.html',
            [
                'path' => $path,
                'candidates_to_test' => $candidates,
                'actions' => $actions
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/post_interview');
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