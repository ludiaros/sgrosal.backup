<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ProjectsViews extends View {


    public static function form_add_project($path, $project, $workers, $associates, $departments, $budget_items) {

        $loader = new FilesystemLoader(__DIR__ . '/projects');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_project.html',
            [
                'path' => $path,
                'project' => $project,
                'workers' => $workers,
                'associates' => $associates,
                'departments' => $departments,
                'budget_items' => $budget_items,
            ]
        );
    }

    public static function form_edit_project($path, $project, $departments, $workers, $associates, $budget_items) {

        $loader = new FilesystemLoader(__DIR__ . '/projects');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_project.html',
            [
                'path' => $path,
                'project' => $project,
                'departments' => $departments,
                'workers' => $workers,
                'associates' => $associates,
                'budget_items' => $budget_items,
            ]
        );
    }

    public static function form_view_project($path, $project, $associates, $budget_items) {
        $loader = new FilesystemLoader(__DIR__ . '/projects');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_project.html',
            [
                'path' => $path,
                'project' => $project,
                'associates' => $associates,
                'budget_items' => $budget_items,
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/projects');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_projects($path, $projects, $actions) {
        $loader = new FilesystemLoader(__DIR__ . '/projects');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_projects.html',
            [
                'path' => $path,
                'projects' => $projects,
                'actions' => $actions,

            ]
        );
    }
}

?>