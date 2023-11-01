<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ProjectsViews extends View {


    public static function form_add_project($path, $workers, $departments) {

        $loader = new FilesystemLoader(__DIR__ . '/projects');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_project.html',
            [
                'path' => $path,
                'workers' => $workers,
                'departments' => $departments,
            ]
        );
    }
}

?>