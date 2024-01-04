<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class OccupationalTestsViews extends View {
    
    public static function list_applicants_tests($path, $applicants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/occupational_tests');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_applicants_tests.html',
            [
                'path' => $path,
                'applicants_tests' => $applicants,
                'actions' => $actions
            ]
        );
    }

    public static function form_test($path, $job_applicant_id) {
        $loader = new FilesystemLoader(__DIR__ . '/occupational_tests');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_test.html',
            [
                'path' => $path,
                'job_applicant_id' => $job_applicant_id
            ]
        );
    }

    public static function view_test($path, $test) {
        $loader = new FilesystemLoader(__DIR__ . '/occupational_tests');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'view_test.html',
            [
                'path' => $path,
                'test' => $test
            ]
        );
    }

}

?>