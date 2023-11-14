<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class AssignedTaskViews extends View {

    public static function form_add_assigned_task($path, $workers, $departments, $types) {

        $loader = new FilesystemLoader(__DIR__ . '/assigned_tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_assigned_task.html',
            [
                'path' => $path,
                'workers' => $workers,
                'departments' => $departments,
                'types' => $types
            ]
        );
    }

    public static function form_edit_assigned_task($path, $task, $workers, $departments, $types) {

        $loader = new FilesystemLoader(__DIR__ . '/assigned_tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_assigned_task.html',
            [
                'path' => $path,
                'task' => $task,
                'workers' => $workers,
                'departments' => $departments,
                'types' => $types
            ]
        );
    }

    public static function form_view_assigned_task($path, $task, $times) {

        $loader = new FilesystemLoader(__DIR__ . '/assigned_tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_assigned_task.html',
            [
                'path' => $path,
                'task' => $task,
                'times' => $times
            ]
        );
    }

    public static function form_add_times($path, $task_id, $times, $time) {

        $loader = new FilesystemLoader(__DIR__ . '/assigned_tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_times.html',
            [
                'path' => $path,
                'task_id' => $task_id,
                'times' => $times,
                'time' => $time
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/assigned_tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_assigned_tasks($path, $assigned_tasks, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/assigned_tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_assigned_tasks.html',
            [
                'path' => $path,
                'assigned_tasks' => $assigned_tasks,
                'actions' => $actions
            ]
        );
    }
}
?>
