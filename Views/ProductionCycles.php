<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class CyclesViews extends View {

    public static function form_edit_production_cycle($path, $cycle) {

        $loader = new FilesystemLoader(__DIR__ . '/cycles');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_production_cycle.html',
            [
                'path' => $path,
                'cycle' => $cycle
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/cycles');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_production_cycles($path, $cycles, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/cycles');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_production_cycles.html',
            [
                'path' => $path,
                'cycles' => $cycles,
                'actions' => $actions
            ]
        );
    }
}
?>
