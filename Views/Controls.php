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
                "path" => $path,
                "control_items" => $control_items,
                "full" => $full,
            ]   
        );
    }
}
?>