<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ExtractionViews extends View {

    public static function form_view_ticket($path, $sections, $items, $workers) {

        $loader = new FilesystemLoader(__DIR__ . '/extraction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'sections' => $sections,
                'items' => $items,
                'workers' => $workers
            ]
        );
    }

    public static function form_view_workers($path, $date_ini, $date_end, $workers, $packings) {

        $loader = new FilesystemLoader(__DIR__ . '/extraction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_workers.html',
            [
                'path' => $path,
                'date_ini' => $date_ini,
                'date_end' => $date_end,
                'workers' => $workers,
                'packings' => $packings
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/extraction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_extraction_products($path, $items, $filter, $workers, $workers_assigned, $sections, $extractions, $extraction_products, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/extraction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_extraction_products.html',
            [
                'path' => $path,
                'items' => $items,
                'filter' => $filter,
                'workers' => $workers,
                'workers_assigned' => $workers_assigned,
                'sections' => $sections,
                'extractions' => $extractions,
                'extraction_products' => $extraction_products,
                'actions' => $actions
            ]
        );
    }
}
?>