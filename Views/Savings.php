<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class SavingsViews extends View {

    public static function form_add_fund($path, $filter, $workers, $categories) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_fund.html',
            [
                'path' => $path,
                'filter' => $filter,
                'workers' => $workers,
                'categories' => $categories
            ]
        );
    }

    public static function form_add_revenue($path, $filter, $period, $total, $nettotal, $collected, $investments, $distributions) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_revenue.html',
            [
                'path' => $path,
                'filter' => $filter,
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

    public static function form_invest_savings($path, $filter, $worker_id, $investments) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_invest_savings.html',
            [
                'path' => $path,
                'filter' => $filter,
                'worker_id' => $worker_id,
                'investments' => $investments
            ]
        );
    }

    public static function form_withdraw_savings($path, $filter, $worker_id, $income, $outcome, $revenue, $investments) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_withdraw_savings.html',
            [
                'path' => $path,
                'filter' => $filter,
                'worker_id' => $worker_id,
                'income' => $income,
                'outcome' => $outcome,
                'revenue' => $revenue,
                'investments' => $investments
            ]
        );
    }

    public static function form_view_savings($path, $income, $outcome, $revenue, $investments, $withdraws) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_savings.html',
            [
                'path' => $path,
                'income' => $income,
                'outcome' => $outcome,
                'revenue' => $revenue,
                'investments' => $investments,
                'withdraws' => $withdraws
            ]
        );
    }

    public static function form_view_ticket($path, $account, $type_name, $type, $id, $date, $income, $outcome, $balance, $document_type, $document_number, $name, $phone, $center, $category_description, $details) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'account' => $account,
                'type_name' => $type_name,
                'type' => $type,
                'id' => $id,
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

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_savings($path, $savings, $totals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/savings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_savings.html',
            [
                'path' => $path,
                'savings' => $savings,
                'totals' => $totals,
                'actions' => $actions
            ]
        );
    }
}
?>