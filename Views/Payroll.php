﻿<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class PayrollViews extends View {

    public static function form_liquidate($path, $date_ini, $date_end, $liquidation_resume, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/payroll');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_liquidate_payroll.html',
            [
                'path' => $path,
                'date_ini' => $date_ini,
                'date_end' => $date_end,
                'liquidation_resume' => $liquidation_resume,
                'actions' => $actions
            ]
        );
    }

    public static function view_payroll($path, $payroll, $payroll_resume, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/payroll');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_payroll.html',
            [
                'path' => $path,
                'payroll' => $payroll,
                'payroll_resume' => $payroll_resume,
                'actions' => $actions
            ]
        );
    }

    public static function form_settings($path, $payroll_parameters) {

        $loader = new FilesystemLoader(__DIR__ . '/payroll');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_settings.html',
            [
                'path' => $path,
                'payroll_parameters' => $payroll_parameters,
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/payroll');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_payrolls($path, $payrolls, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/payroll');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_payrolls.html',
            [
                'path' => $path,
                'payrolls' => $payrolls,
                'actions' => $actions
            ]
        );
    }
}
?>