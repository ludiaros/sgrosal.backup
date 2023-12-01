<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class MaterialRequestsViews extends View {

    public static function form_add_request($path, $workers, $products, $items, $resume) {

        $loader = new FilesystemLoader(__DIR__ . '/material_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_request.html',
            [
                'path' => $path,
                'workers' => $workers,
                'products' => $products,
                'items' => $items,
                'resume' => $resume,
            ]
        );
    }

    public static function form_edit_request($path, $material_request) {
        $loader = new FilesystemLoader(__DIR__ . '/material_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_edit_request.html',
            [
                'path' => $path,
                'request' => $material_request
            ]
        );
    }

    public static function list_loaned_material($path, $loaned_materials) {

        $loader = new FilesystemLoader(__DIR__ . '/material_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_loaned_material.html',
            [
                'path' => $path,
                'materials' => $loaned_materials,
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/material_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter,
            ]
        );
    }
    
}
?>