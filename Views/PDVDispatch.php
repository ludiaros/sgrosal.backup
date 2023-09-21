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

    public static function list_products_and_referrals($path, $filter, $products, $routes, $vehicles, $workers, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_products_and_referrals.html',
            [
                'path' => $path,
                'filter' => $filter,
                'products' => $products,
                'routes' => $routes,
                'vehicles' => $vehicles,
                'workers' => $workers,
                'actions' => $actions
            ]
        );
    }
}
?>
