<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class LaboratoryViews extends View {

    public static function form_add_product($path, $filter, $products, $sections) {

        $loader = new FilesystemLoader(__DIR__ . '/laboratory');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_product.html',
            [
                'path' => $path,
                'filter' => $filter,
                'products' => $products,
                'sections' => $sections
            ]
        );
    }

    public static function form_edit_product($path, $product, $sections) {

        $loader = new FilesystemLoader(__DIR__ . '/laboratory');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_product.html',
            [
                'path' => $path,
                'product' => $product,
                'sections' => $sections
            ]
        );
    }

    public static function form_transfer_product($path, $filter, $workers, $products, $types, $movements) {

        $loader = new FilesystemLoader(__DIR__ . '/laboratory');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_transfer_product.html',
            [
                'path' => $path,
                'filter' => $filter,
                'workers' => $workers,
                'products' => $products,
                'types' => $types,
                'movements' => $movements
            ]
        );
    }

    public static function form_add_task($path, $filter, $workers, $products, $tasks) {

        $loader = new FilesystemLoader(__DIR__ . '/laboratory');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_task.html',
            [
                'path' => $path,
                'filter' => $filter,
                'workers' => $workers,
                'products' => $products,
                'tasks' => $tasks
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/laboratory');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_products($path, $role, $products, $total, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/laboratory');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_products.html',
            [
                'path' => $path,
                'role' => $role,
                'products' => $products,
                'total' => $total,
                'actions' => $actions
            ]
        );
    }

    public static function list_movements($path, $movements, $total) {

        $loader = new FilesystemLoader(__DIR__ . '/laboratory');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_movements.html',
            [
                'path' => $path,
                'movements' => $movements,
                'total' => $total
            ]
        );
    }
}
?>