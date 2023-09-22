<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class ControlsViews extends View {
    
    public static function list_controls() {
        $loader = new FilesystemLoader(__DIR__ . '/controls');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_controls.html',
            [
            ]
            );
    }
}
?>