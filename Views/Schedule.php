<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ScheduleViews extends View {

    public static function form_add_schedule($path, $workers, $departments, $scheduled_workers, $resume) {

        $days_week = ['LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB', 'DOM'];

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_schedule.html',
            [
                'path' => $path,
                'workers' => $workers,
                'departments' => $departments,
                'resume' => $resume,
                'scheduled_workers' => $scheduled_workers,
                'days_week' => $days_week
            ]
        );
    }

    public static function form_edit_schedule($path,$schedule, $workers, $worker, $departments, $scheduled_workers) {

        $days = ['LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB', 'DOM'];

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
                'scheduled_workers' => $scheduled_workers,
                'days_week' => $days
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

    public static function form_add_manual_review($path, $workers, $reviews, $filter) {

        $days = ['LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB', 'DOM'];

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_manual_review.html',
            [
                'path' => $path,
                'days' => $days,
                'workers' => $workers,
                'reviews' => $reviews,
                'filter' => $filter
            ]
        );
    }

    public static function form_review_log($path, $workers, $reviews, $filter) {

        $days = ['LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB', 'DOM'];

        $loader = new FilesystemLoader(__DIR__ . '/schedule');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_review_log.html',
            [
                'path' => $path,
                'days' => $days,
                'workers' => $workers,
                'reviews' => $reviews,
                'filter' => $filter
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
}
?>