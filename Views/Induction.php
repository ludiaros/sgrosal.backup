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

    public static function form_survey_1($path, $application_id, $survey_id, $job_positions, $areas, $options) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey_1.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'survey_id' => $survey_id,
                'job_positions' => $job_positions,
                'areas' => $areas,
                'options' => $options
            ]
        );
    }

    public static function form_survey_2($path, $application_id, $survey_id, $job_positions, $areas, $options) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey_2.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'survey_id' => $survey_id,
                'job_positions' => $job_positions,
                'areas' => $areas,
                'options' => $options
            ]
        );
    }

    public static function form_survey_3($path, $application_id, $survey_id, $options) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey_3.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'survey_id' => $survey_id,
                'options' => $options
            ]
        );
    }

    public static function form_survey_4($path, $application_id, $survey_id, $job_positions, $areas, $options) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_survey_4.html',
            [
                'path' => $path,
                'application_id' => $application_id,
                'survey_id' => $survey_id,
                'job_positions' => $job_positions,
                'areas' => $areas,
                'options' => $options
            ]
        );
    }

    public static function view_survey_1($path, $job_positions, $areas, $options, $answers) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'view_survey_1.html',
            [
                'path' => $path,
                'job_positions' => $job_positions,
                'areas' => $areas,
                'options' => $options,
                'answers' => $answers
            ]
        );
    }

    public static function view_survey_2($path, $job_positions, $areas, $options, $answers) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'view_survey_2.html',
            [
                'path' => $path,
                'job_positions' => $job_positions,
                'areas' => $areas,
                'options' => $options,
                'answers' => $answers
            ]
        );
    }

    public static function view_survey_3($path, $options, $answers) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'view_survey_3.html',
            [
                'path' => $path,
                'options' => $options,
                'answers' => $answers
            ]
        );
    }

    public static function view_survey_4($path, $options, $answers) {
        $loader = new FilesystemLoader(__DIR__ . '/induction');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'view_survey_4.html',
            [
                'path' => $path,
                'options' => $options,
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