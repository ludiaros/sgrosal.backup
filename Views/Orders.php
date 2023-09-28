<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class OrdersViews extends View {

    public static function form_add_order($path, $order, $requested, $departments, $providers, $products, $items) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_order.html',
            [
                'path' => $path,
                'order' => $order,
                'requested' => $requested,
                'departments' => $departments,
                'providers' => $providers,
                'products' => $products,
                'items' => $items
            ]
        );
    }

    public static function form_review_order($path, $order, $items) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_review_order.html',
            [
                'path' => $path,
                'order' => $order,
                'items' => $items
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

    public static function list_orders($path, $orders, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/orders');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_orders.html',
            [
                'path' => $path,
                'orders' => $orders,
                'actions' => $actions
            ]
        );
    }
}
?>