<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class OrganizatonialStructureViews extends View {

    public static function show_mission($home, $path) {

        $loader = new FilesystemLoader(__DIR__ . '/organizatonial_structure');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'show_mission.html',
            [
                'path' => $path,
                'home' => $home
            ]
        );

    }

    public static function show_vision($home, $path) {

        $loader = new FilesystemLoader(__DIR__ . '/organizatonial_structure');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'show_vision.html',
            [
                'path' => $path,
                'home' => $home
            ]
        );

    }

    public static function show_goal($home, $path) {

        $loader = new FilesystemLoader(__DIR__ . '/organizatonial_structure');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'show_goal.html',
            [
                'path' => $path,
                'home' => $home
            ]
        );

    }

    public static function show_rules_SST($home, $path) {

        $loader = new FilesystemLoader(__DIR__ . '/organizatonial_structure');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'show_rules_SST.html',
            [
                'path' => $path,
                'home' => $home
            ]
        );

    }

    public static function show_rules_2($home, $path) {

        $loader = new FilesystemLoader(__DIR__ . '/organizatonial_structure');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'show_rules_2.html',
            [
                'path' => $path,
                'home' => $home
            ]
        );

    }

    public static function show_regulation($home, $path) {
        $loader = new FilesystemLoader(__DIR__ . '/organizatonial_structure');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'show_regulation.html',
            [
                'path' => $path,
                'home' => $home
            ]
        );
    }

    public static function show_organigram($home, $path) {
        $loader = new FilesystemLoader(__DIR__ . '/organizatonial_structure');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'show_organigram.html',
            [
                'path' => $path,
                'home' => $home
            ]
        );
    }
}
?>