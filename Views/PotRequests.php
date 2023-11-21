<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
class PotRequestsViews extends View {

    public static function form_add_request($path, $products, $zones, $items) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_request.html',
            [
                'path' => $path,
                'products' => $products,
                'zones' => $zones,
                'items' => $items
            ]
        );
    }

    public static function list_requests($path, $requests, $actions) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_requests.html',
            [
                'path' => $path,
                'requests' => $requests,
                'actions' => $actions
            ]
        );
    }

    public static function form_edit_request($path, $request) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_edit_request.html',
            [
                'path' => $path,
                'request' => $request
            ]
        );
    }

    public static function form_view_requests($path, $requests) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_view_requests.html',
            [
                'path' => $path,
                'requests' => $requests
            ]
        );
    }

    
    public static function form_filter($path, $filter) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_requests');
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