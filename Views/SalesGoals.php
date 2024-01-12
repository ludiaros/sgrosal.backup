<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class SalesGoalsViews extends View {


    public static function form_add_sale_goal($path, $products, $salesmen) {
        
        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_sale_goal.html',
            [
                'path' => $path,
                'products' => $products,
                'salesmen' => $salesmen
            ]
        );
    }
}




?>