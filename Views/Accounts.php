<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class AccountsViews extends View {

    public static function form_add_transaction($path, $workers, $departments, $resume, $transactions) {

        $loader = new FilesystemLoader(__DIR__ . '/transactions');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_transaction.html',
            [
                'path' => $path,
                'workers' => $workers,
                'departments' => $departments,
                'resume' => $resume,
                'transactions' => $transactions
            ]
        );
    }

    public static function form_edit_movement($path, $movement, $workers, $accounts, $banks, $departments, $cash_regs, $types, $categories, $transactions) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_movement.html',
            [
                'path' => $path,
                'movement' => $movement,
                'workers' => $workers,
                'accounts' => $accounts,
                'banks' => $banks,
                'departments' => $departments,
                'cash_regs' => $cash_regs,
                'types' => $types,
                'categories' => $categories,
                'transactions' => $transactions
            ]
        );
    }

    public static function form_view_movement($path, $movement, $reference, $linked, $invoices) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_movement.html',
            [
                'path' => $path,
                'movement' => $movement,
                'reference' => $reference,
                'linked' => $linked,
                'invoices' => $invoices
            ]
        );
    }

    public static function form_view_ticket($path, $movements) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'resume' => $movements[0],
                'movements' => $movements
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/transactions');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_transactions($path, $transactions, $totals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/transactions');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_transactions.html',
            [
                'path' => $path,
                'transactions' => $transactions,
                'totals' => $totals,
                'actions' => $actions
            ]
        );
    }
}
?>