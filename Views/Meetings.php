<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class MeetingViews extends View {

    public static function form_add_meeting($path, $meeting, $workers, $departments, $assistants, $topics) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_meeting.html',
            [
                'path' => $path,
                'meeting' => $meeting,
                'workers' => $workers,
                'departments' => $departments,
                'assistants' => $assistants,
                'topics' => $topics
            ]
        );
    }

    public static function form_edit_meeting($path, $meeting, $workers, $departments, $assistants, $topics) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_meeting.html',
            [
                'path' => $path,
                'meeting' => $meeting,
                'workers' => $workers,
                'departments' => $departments,
                'assistants' => $assistants,
                'topics' => $topics
            ]
        );
    }

    public static function form_view_meeting($path, $meeting, $assistants, $topics) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_meeting.html',
            [
                'path' => $path,
                'meeting' => $meeting,
                'assistants' => $assistants,
                'topics' => $topics
            ]
        );
    }

    public static function form_add_assigned_tasks($path, $meeting, $assigned_task, $assigned_tasks, $departments, $workers) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_assigned_task.html',
            [
                'path' => $path,
                'meeting' => $meeting,
                'assigned_task' => $assigned_task,
                'assigned_tasks' => $assigned_tasks,
                'departments' => $departments,
                'workers' => $workers
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_meetings($path, $meetings, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_meetings.html',
            [
                'path' => $path,
                'meetings' => $meetings,
                'actions' => $actions
            ]
        );
    }

    public static function record_meeting($path, $home, $meeting, $meeting_asistants, $topics, $types, $tasks, $date) {
        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'record_meeting.html',
            [
                'path' => $path,
                'home' => $home,
                'meeting' => $meeting,
                'meeting_asistants' => $meeting_asistants,
                'topics' => $topics,
                'tasks' => $tasks,
                'types' => $types,
                'year' => $date['year'],
                'month' => $date['month'],
                'day' => $date['day']
            ]
        );
    }
}
?>