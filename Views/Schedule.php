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

    public static function list_review_schedule($path, $review_schedule, $filter_historial) {

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'historial_schedule.html',
            [
                'path' => $path,
                'review_schedule' => $review_schedule,
                'filter' => $filter_historial
            ]
        );
    }

    public static function form_add_schedule($path, $workers, $departments, $scheduled_workers, $resume) {

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_schedule.html',
            [
                'path' => $path,
                'workers' => $workers,
                'departments' => $departments,
                'resume' => $resume,
                'scheduled_workers' => $scheduled_workers
            ]
        );
    }

    public static function form_edit_schedule($path,$schedule, $workers, $worker, $departments, $selected_workers) {

        $days_week = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_schedule.html',
            [
                'path' => $path,
                'schedule' => $schedule,
                'workers' => $workers,
                'worker' => $worker,
                'departments' => $departments,
                'selected_workers' => $selected_workers,
                'days_week' => $days_week
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function form_historial_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_historial_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function form_review_schedule($path, $scheduled_workers, $schedule_days) {

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_review_schedule.html',
            [
                'path' => $path,
                'scheduled_workers' => $scheduled_workers,
                'schedule_days' => $schedule_days,
                'current_date' => date('Y-m-d')
            ]
        );
    }
}
?>