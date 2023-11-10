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
    
}
?>