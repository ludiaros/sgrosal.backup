<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class DashboardViews extends View {

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/clients');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_client_debts($path, $clients) {

        $loader = new FilesystemLoader(__DIR__ . '/clients');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_client_debts.html',
            [
                'path' => $path,
                'clients' => $clients
            ]
        );
    }

    public static function list_clients($path, $clients, $zones, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/clients');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_clients.html',
            [
                'path' => $path,
                'clients' => $clients,
                'zones' => $zones,
                'actions' => $actions
            ]
        );
    }
}
?>