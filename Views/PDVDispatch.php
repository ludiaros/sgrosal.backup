<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PDVDispatchViews extends View {

    public static function form_add_partials($path, $filter, $products, $partials, $workers) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_partials.html',
            [
                'path' => $path,
                'filter' => $filter,
                'products' => $products,
                'partials' => $partials,
                'workers' => $workers
            ]
        );
    }

    public static function form_review_partials($path, $partials) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_review_partials.html',
            [
                'path' => $path,
                'partials' => $partials
            ]
        );
    }

    public static function form_view_ticket($path, $partial, $items) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'partial' => $partial,
                'items' => $items
            ]
        );
    }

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

    public static function list_pdvreferrals($path, $referrals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/pdvdispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_pdvreferrals.html',
            [
                'path' => $path,
                'referrals' => $referrals,
                'actions' => $actions
            ]
        );
    }
}
?>
