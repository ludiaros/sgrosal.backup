<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class LicensesViews extends View {

    public static function form_add_license($path, $workers, $motives) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_license.html',
            [
                'path' => $path,
                'workers' => $workers,
                'motives' => $motives
            ]
        );
    }

    public static function form_add_permit($path, $workers, $motives) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_permit.html',
            [
                'path' => $path,
                'workers' => $workers,
                'motives' => $motives
            ]
        );
    }

    public static function form_edit_license($path, $motivesP, $motivesL, $license) {
        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_license.html',
            [
                'path' => $path,
                'motivesP' => $motivesP,
                'motivesL' => $motivesL,
                'license' => $license
            ]
        );
    }


    public static function form_liquidate($path, $date_ini, $date_end, $licenses, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_liquidate_licenses.html',
            [
                'path' => $path,
                'date_ini' => $date_ini,
                'date_end' => $date_end,
                'licenses' => $licenses
            ]
        );
    }

    public static function form_view_license($path, $license) {
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_licenses($path, $role, $licenses, $types, $totals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_licenses.html',
            [
                'path' => $path,
                'role' => $role,
                'licenses' => $licenses,
                'types' => $types,
                'totals' => $totals,
                'actions' => $actions
            ]
        );
    }
}
?>
