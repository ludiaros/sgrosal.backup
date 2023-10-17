<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ScheduleViews extends View {

    public static function list_schedule($path, $schedules, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_schedule.html',
            [
                'path' => $path,
                'schedules' => $schedules,
                'actions' => $actions
            ]
        );

    }

    public static function form_add_schedule($path, $employees, $departments, $selected_employees, $resume) {

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_schedule.html',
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