<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;


class SalesGoalsViews extends View {


    public static function form_add_sale_goal($path, $products, $salesmen, $warehouses, $resume, $sales_goals, $current_page, $total_pages, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_sales_goals.html',
            [
                'path' => $path,
                'products' => $products,
                'salesmen' => $salesmen,
                'warehouses' => $warehouses,
                'resume' => $resume,
                'sales_goals' => $sales_goals,
                'current_page' => $current_page,
                'total_pages' => $total_pages,
                'filter' => $filter
            ]
        );
    }

    public static function form_stock_orders($path, $orders, $order=null, $products=null) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_stock_orders.html',
            [
                'path' => $path,
                'orders' => $orders,
                'order' => $order,
                'products' => $products
            ]
        );
    }
    public static function form_add_stock_order($path, $resume, $warehouses, $catalogs, $products, $stocks) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_stock_order.html',
            [
                'path' => $path,
                'resume' => $resume,
                'warehouses' => $warehouses,
                'catalogs' => $catalogs,
                'products' => $products,
                'stocks' => $stocks
            ]
        );
    }

    public static function form_edit_sales_goals($path, $sales_goals_id, $products, $sales_goals, $sales_goals_products, $current_page, $total_pages, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_sales_goals.html',
            [
                'path' => $path,
                'sales_goals_id' => $sales_goals_id,
                'products' => $products,
                'sales_goals' => $sales_goals,
                'sales_goals_products' => $sales_goals_products,
                'current_page' => $current_page,
                'total_pages' => $total_pages,
                'filter' => $filter
            ]
        );
    }

    public static function form_view_sale_goal($path, $filter, $products) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_sales_goals.html',
            [
                'path' => $path,
                'filter' => $filter,
                'products' => $products
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter,
            ]
        );
    }

    public static function form_list_goals($path, $sales_goals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_list_goals.html',
            [
                'path' => $path,
                'sales_goals' => $sales_goals,
                'actions' => $actions
            ]
        );
    }

    public static function list_sales_goals($path, $group, $goals, $stocks, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/sales_goals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_sales_goals.html',
            [
                'path' => $path,
                'group' => $group,
                'goals' => $goals,
                'stocks' => $stocks,
                'actions' => $actions
            ]
        );
    }
}
?>