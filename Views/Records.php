<?php
if (!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class RecordsViews extends View {
    public static function form_add_record($path, $workers, $departments, $resume, $equipments) {

        $loader = new FilesystemLoader(__DIR__ . '/records');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_record.html',
            [
                'path' => $path,
                'workers' => $workers,
                'departments' => $departments,
                'resume' => $resume,
                'equipments' => $equipments,
            ]
        );
    }
    
    public static function view_record($home, $record) {
        $loader = new FilesystemLoader(__DIR__ . '/records');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'view_record.html',
            [
                'record' => $record,
                'home' => $home
            ]
        );        
    }

    public static function form_edit_details($path, $record_resume, $equipments, $equipment_resume) {
        $loader = new FilesystemLoader(__DIR__ . '/records');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_details.html',
            [
                'path' => $path,
                'record_resume' => $record_resume,
                'equipments' => $equipments,
                'equipment_resume' => $equipment_resume
            ]
        );
    }

    public static function list_records($path, $records, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/records');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_records.html',
            [
                'path' => $path,
                'records' => $records,
                'actions' => $actions,
            ]
        );
    }

    public static function form_filter($path, $filter) {
        $loader = new FilesystemLoader(__DIR__ . '/records');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter,
            ]
        );
    }
}
