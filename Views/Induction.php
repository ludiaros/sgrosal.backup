<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class InductionViews extends View {

    public static function list_applicants_induction($path, $applicants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_applicants_induction.html',
            [
                'path' => $path,
                'applicants_induction' => $applicants,
                'actions' => $actions
            ]
        );
    }

    public static function list_surveys($path, $surveys, $application_id, $status) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_surveys.html',
            [
                'path' => $path,
                'surveys' => $surveys,
                'application_id' => $application_id,
                'status' => $status,
            ]
        );
    }

    public static function form_survey($path, $application_id, $survey_id, $survey, $survey_parts) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'survey_id' => $survey_id,
                'survey' => $survey,
                'survey_parts' => $survey_parts
            ]
        );
    }

    public static function form_view_survey($path, $survey_id, $survey, $answers) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_survey.html',
            [
                'path' => $path,
                'survey_id' => $survey_id,
                'survey' => $survey,
                'answers' => $answers
            ]
        );
    }

    public static function form_survey_generator($path, $types_generator, $survey, $resume, $options, $parts) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey_generator.html',
            [
                'path' => $path,
                'types_generator' => $types_generator,
                'survey' => $survey,
                'resume' => $resume,
                'options' => $options,
                'parts' => $parts
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/induction');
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