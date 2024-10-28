<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ReportsViews extends View {

    public static function form_add_report($path, $departments) {

        $loader = new FilesystemLoader(__DIR__ . '/reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_report.html',
            [
                'path' => $path,
                'departments' => $departments
            ]
        );
    }

    public static function form_edit_report($path, $report, $sections, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_sections.html',
            [
                'path' => $path,
                'report' => $report,
                'sections' => $sections
            ]
        );
    }

    public static function form_view_report($path, $report, $sections) {

        $loader = new FilesystemLoader(__DIR__ . '/reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_report.html',
            [
                'path' => $path,
                'report' => $report,
                'sections' => $sections
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_reports($path, $reports, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_reports.html',
            [
                'path' => $path,
                'reports' => $reports,
                'actions' => $actions
            ]
        );
    }
}
?>