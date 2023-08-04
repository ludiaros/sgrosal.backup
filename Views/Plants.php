<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PlantsViews extends View {

    public static function form_add_plant($path, $tags) {

        $loader = new FilesystemLoader(__DIR__ . '/plants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_plant.html',
            [
                'path' => $path,
                'tags' => $tags
            ]
        );
    }

    public static function form_edit_plant($path, $plant, $tags, $plant_tags) {

        $loader = new FilesystemLoader(__DIR__ . '/plants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_plant.html',
            [
                'path' => $path,
                'plant' => $plant,
                'tags' => $tags,
                'plant_tags' => $plant_tags
            ]
        );
    }

    public static function form_view_plant($path, $plant, $products) {

        $loader = new FilesystemLoader(__DIR__ . '/plants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_plant.html',
            [
                'path' => $path,
                'plant' => $plant,
                'products' => $products
            ]
        );
    }

    public static function form_printable_card($path, $plant) {

        $loader = new FilesystemLoader(__DIR__ . '/plants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_printable_card.html',
            [
                'path' => $path,
                'plant' => $plant
            ]
        );
    }

    public static function form_catalogue($path, $plants) {

        $loader = new FilesystemLoader(__DIR__ . '/plants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_catalogue.html',
            [
                'path' => $path,
                'plants' => $plants
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/plants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_plants($path, $plants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/plants');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_plants.html',
            [
                'path' => $path,
                'plants' => $plants,
                'actions' => $actions
            ]
        );
    }
}
?>
