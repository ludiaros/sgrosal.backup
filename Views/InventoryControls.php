<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class ControlsViews extends View {

    public static function list_controls($path, $controls) {

        $loader = new FilesystemLoader(__DIR__ . '/controls');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_controls.html',
            [
                "path" => $path,
                "controls" => $controls,
            ]
        );
    }

    public static function form_view_inventory_control($path, $control_items) {

        $loader = new FilesystemLoader(__DIR__ . '/controls');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_inventory_control.html',
            [
                "path" => $path,
                "control_items" => $control_items,
            ]
        );
    }

    public static function form_print_inventory_control($path, $control_items, $full) {

        $loader = new FilesystemLoader(__DIR__ . '/controls');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_print_inventory_control.html',
            [
                'path' => $path,
                'control_items' => $control_items,
                'full' => $full,
            ]
        );
    }

    public static function form_add_inventory_control($path, $warehouses, $workers, $products, $lines, $resume, $items, $status) {

        $loader = new FilesystemLoader(__DIR__ . '/controls');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_inventory_control.html',
            [
                "path" => $path,
                "warehouses" => $warehouses,
                "workers" => $workers,
                "products" => $products,
                "lines" => $lines,
                "resume" => $resume,
                "items" => $items,
                "status" => $status,
            ]
        );
    }

    public static function form_update_inventory_control($path, $filter, $control_items) {

        $loader = new FilesystemLoader(__DIR__ . '/controls');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_update_inventory_control.html',
            [
                'path' => $path,
                'filter' => $filter,
                'control_items' => $control_items
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/controls');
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