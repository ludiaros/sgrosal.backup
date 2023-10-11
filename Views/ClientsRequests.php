<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class ClientsRequestsViews extends View {

  public static function list_requests($path, $clients_requests, $actions) {
    $loader = new FilesystemLoader(__DIR__ . '/clients_requests');
    $twig = new Environment($loader);
    parent::$html .= $twig->render(
        'list_requests.html',
        [
            'path' => $path,
            'clients_requests' => $clients_requests,
            'actions' => $actions
        ]
    );
  }

  public static function form_add_request($path, $products, $items, $resume) {
    $loader = new FilesystemLoader(__DIR__ . '/clients_requests');
    $twig = new Environment($loader);
    parent::$html .= $twig->render(
        'form_add_request.html',
        [
            'path' => $path,
            'products' => $products,
            'items' => $items,
            'resume' => $resume,
        ]
    );
  }

  public static function form_edit_request($path, $request) {
    $loader = new FilesystemLoader(__DIR__ . '/clients_requests');
    $twig = new Environment($loader);
    parent::$html .= $twig->render(
        'form_edit_request.html',
        [
            'path' => $path,
            'request' => $request
        ]
    );
  }

  public static function form_complete_request($path, $request) {
    $loader = new FilesystemLoader(__DIR__ . '/clients_requests');
    $twig = new Environment($loader);
    parent::$html .= $twig->render(
        'form_complete_request.html',
        [
            'path' => $path,
            'request' => $request
        ]
    );
  }

  public static function form_filter($path, $filter) {

    $loader = new FilesystemLoader(__DIR__ . '/clients_requests');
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