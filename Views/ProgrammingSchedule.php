<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ProgrammingScheduleViews extends View {

    public static function list_programming_tasks($path, $programming_tasks, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/programming_schedule');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_programming_schedule.html',
            [
                'path' => $path,
                'programming_tasks' => $programming_tasks,
                'actions' => $actions
            ]
        );

    }

    public static function form_add_programming_schedule($path, $employees, $departments, $selected_employees, $resume) {

        $loader = new FilesystemLoader(__DIR__ . '/programming_schedule');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_programming_schedule.html',
            [
                'path' => $path,
                'employees' => $employees,
                'departments' => $departments,
                'resume' => $resume,
                'selected_employees' => $selected_employees
            ]
        );


    }
}

?>