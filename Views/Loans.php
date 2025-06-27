<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class LoansViews extends View {

    public static function form_add_loan($path, $filter, $workers, $periods, $accounts) {

        $loader = new FilesystemLoader([__DIR__ . '/loans', __DIR__ . '/shared']);
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_loan.html',
            [
                'path' => $path,
                'filter' => $filter,
                'workers' => $workers,
                'periods' => $periods,
                'accounts' => $accounts
            ]
        );
    }

    public static function form_extend_loan($path, $loan, $periods) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_extend_loan.html',
            [
                'path' => $path,
                'loan' => $loan,
                'periods' => $periods
            ]
        );
    }

    public static function form_view_loan($path, $loan, $periods, $payments, $extensions) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_loan.html',
            [
                'path' => $path,
                'loan' => $loan,
                'periods' => $periods,
                'payments' => $payments,
                'extensions' => $extensions
            ]
        );
    }

    public static function form_view_ticket($path, $account, $type_name, $type, $id, $ref, $date, $income, $outcome, $balance, $document_type, $document_number, $name, $phone, $center, $category_description, $details) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'account' => $account,
                'type_name' => $type_name,
                'type' => $type,
                'id' => $id,
                'ref' => $ref,
                'date' => $date,
                'income' => $income,
                'outcome' => $outcome,
                'balance' => $balance,
                'document_type' => $document_type,
                'document_number' => $document_number,
                'name' => $name,
                'phone' => $phone,
                'center' => $center,
                'category_description' => $category_description,
                'details' => $details
            ]
        );
    }

    public static function form_view_projection($path, $projection) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_projection.html',
            [
                'path' => $path,
                'projection' => $projection
            ]
        );
    }

    public static function form_update_payment($path, $loan, $date_end, $payments, $periods) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_update_payment.html',
            [
                'path' => $path,
                'loan' => $loan,
                'date_end' => $date_end,
                'payment' => $payments[0]??[],
                'payments' => $payments,
                'periods' => $periods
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

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_loans.html',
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