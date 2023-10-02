<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class ClientsRequestsViews extends View {

  public static function list_requests($path, $clients_requests) {
    $loader = new FilesystemLoader(__DIR__ . '/clients_requests');
    $twig = new Environment($loader);
    parent::$html .= $twig->render(
        'list_requests.html',
        [
            'path' => $path,
            'clients_requests' => $clients_requests,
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

}


?>