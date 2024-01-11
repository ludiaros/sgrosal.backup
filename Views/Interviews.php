<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class InterviewsViews extends View {

    public static function form_make_interview($path, $application_id, $resume, $laboral_experiences) {

        $loader = new FilesystemLoader(__DIR__ . '/interviews');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_make_interview.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'resume' => $resume,
                'laboral_experiences' => $laboral_experiences,
            ]
        );
    }

    public static function list_applicants_to_interview($path, $applicants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/interviews');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_applicants_to_interview.html',
            [
                'path' => $path,
                'applicants_to_interview' => $applicants,
                'actions' => $actions
            ]
        );
    }

    public static function view_interview($path, $interview) {

        $loader = new FilesystemLoader(__DIR__ . '/interviews');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'view_interview.html',
            [
                'path' => $path,
                'interview' => $interview,
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/interviews');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }
}
?>