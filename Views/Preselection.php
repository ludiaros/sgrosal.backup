<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PreselectionViews extends View {

    public static function form_add_candidate($path, $candidates, $positions, $resume) {

        $loader = new FilesystemLoader(__DIR__ . '/preselection');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_candidate.html',
            [
                'path' => $path,
                'candidates' => $candidates,
                'positions' => $positions,
                'resume' => $resume,
            ]
        );
    }

    public static function list_preselected_candidates($path, $preselected_candidates, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/preselection');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_preselected_candidates.html',
            [
                'path' => $path,
                'preselected_candidates' => $preselected_candidates,
                'actions' => $actions
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/preselection');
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