<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class OrdersViews extends View {

    public static function form_liquidate($path, $date_ini, $date_end, $liquidation_resume, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_liquidate_orders.html',
            [
                'path' => $path,
                'date_ini' => $date_ini,
                'date_end' => $date_end,
                'liquidation_resume' => $liquidation_resume,
                'actions' => $actions
            ]
        );
    }

    public static function view_orders($path, $orders, $orders_resume, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_orders.html',
            [
                'path' => $path,
                'orders' => $orders,
                'orders_resume' => $orders_resume,
                'actions' => $actions
            ]
        );
    }

    public static function form_settings($path, $orders_parameters) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_settings.html',
            [
                'path' => $path,
                'orders_parameters' => $orders_parameters,
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_orders($path, $orderss, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_orders.html',
            [
                'path' => $path,
                'orderss' => $orderss,
                'actions' => $actions
            ]
        );
    }
}
?>