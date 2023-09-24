<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PDVDispatchViews extends View {

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function form_add_partials($path, $filter, $products, $partials, $workers, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_partials.html',
            [
                'path' => $path,
                'filter' => $filter,
                'products' => $products,
                'partials' => $partials,
                'workers' => $workers,
                'actions' => $actions
            ]
        );
    }

    public static function form_review_partials($path, $partials, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_review_partials.html',
            [
                'path' => $path,
                'partials' => $partials,
                'actions' => $actions
            ]
        );
    }
}
?>
