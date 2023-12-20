<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PosinterviewViews extends View {

    public static function list_applicants_post_interviews($path, $applicants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/post_interview');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_applicants_post_interview.html',
            [
                'path' => $path,
                'applicants_post_interview' => $applicants,
                'actions' => $actions
            ]
        );
    }

    public static function list_surveys($path, $surveys) {
        $loader = new FilesystemLoader(__DIR__ . '/post_interview');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_surveys.html',
            [
                'path' => $path,
                'surveys' => $surveys
            ]
        );
    }

    public static function form_survey_1($path, $application_id, $survey_id, $job_positions) {
        $loader = new FilesystemLoader(__DIR__ . '/post_interview');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey_1.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'survey_id' => $survey_id,
                'job_positions' => $job_positions
            ]
        );
    }

    public static function form_survey_2($path, $application_id, $survey_id, $job_positions) {
        $loader = new FilesystemLoader(__DIR__ . '/post_interview');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey_2.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'survey_id' => $survey_id,
                'job_positions' => $job_positions
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/post_interview');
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