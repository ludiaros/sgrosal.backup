<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
class PotProductionViews extends View {

    public static function form_filter($path, $filter) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_production');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter,
            ]
        );
    }

    public static function form_add_production_order($path, $casts, $products, $requests, $workers, $ds_products, $ds_requests, $items, $resume) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_production');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_production.html',
            [
                'path' => $path,
                'casts' => $casts,
                'products' => $products,
                'requests' => $requests,
                'workers' => $workers,
                'ds_products' => $ds_products,
                'ds_requests' => $ds_requests,
                'items' => $items,
                'resume' => $resume
            ]
        );
    }

    public static function list_production_orders($path, $filter,$orders, $actions) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_production');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_production_orders.html',
            [
                'path' => $path,
                'filter' => $filter,
                'orders' => $orders,
                'actions' => $actions
            ]
        );
    }
}
?>