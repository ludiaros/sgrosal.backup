<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
class PotInventoryViews extends View {

    
    public static function list_inventory($path, $inventory, $actions) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_inventory');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_inventory.html',
            [
                'path' => $path,
                'inventory' => $inventory,
                'actions' => $actions
            ]
        );
    }

    public static function form_filter($path, $filter) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_inventory');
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