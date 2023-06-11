<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\TwigFunction;
use Twig\Loader\FilesystemLoader;

class LoansViews extends View {

    public static function form_add_loan($path, $workers, $periods) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_loan.html',
            [
                'path' => $path,
                'workers' => $workers,
                'periods' => $periods
            ]
        );
    }

    public static function form_view_loan($path, $loan, $periods, $payments) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_loan.html',
            [
                'path' => $path,
                'loan' => $loan,
                'periods' => $periods,
                'payments' => $payments
            ]
        );
    }

    public static function form_view_ticket($path, $loan, $periods, $payments) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'loan' => $loan,
                'periods' => $periods,
                'payments' => $payments
            ]
        );
    }

    public static function form_update_payment($path, $loan, $payments, $periods) {

        $payment = $payments[0];
        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_update_payment.html',
            [
                'path' => $path,
                'loan' => $loan,
                'payment' => $payments[0],
                'payments' => $payments,
                'periods' => $periods
            ]
        );
    }

    public static function form_add_revenue($path, $period, $total, $nettotal, $collected, $investments, $distributions) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_revenue.html',
            [
                'path' => $path,
                'period' => $period,
                'total' => $total,
                'nettotal' => $nettotal,
                'collected' => $collected['total'],
                'insurance' => $collected['insurance'],
                'investments' => $investments,
                'distributions' => $distributions
            ]
        );
    }

    public static function form_add_investment($path, $workers, $categories, $group, $investments) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_investments.html',
            [
                'path' => $path,
                'workers' => $workers,
                'categories' => $categories,
                'group' => $group,
                'investments' => $investments
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);


        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_loans($path, $loans, $periods, $totals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/');
        $twig = new Environment($loader);

        $eval = new TwigFunction('eval', function ($str) { return eval($str); });
        $twig->addFunction($eval);

        parent::$html .= $twig->render(
            'loans/list_loans.html',
            [
                'path' => $path,
                'loans' => $loans,
                'periods' => $periods,
                'totals' => $totals,
                'actions' => $actions
            ]
        );
    }
}
?>
