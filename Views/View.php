<?php
error_reporting(-1);

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class View {

    public static $html;

    public static function add($html) {

        self::$html .= $html;
    }

    public static function render($root, $template, $context) {

        $loader = new FilesystemLoader(__DIR__ . "/$root");
        $twig = new Environment($loader);

        self::$html .= $twig->render($template, $context);
    }

    public static function pre($html) {

        if (is_array($html)) {
            self::$html .= "<pre>".print_r($html, true)."</pre>";
        }
        else {
            self::$html .= "<pre>$html</pre>";
        }
    }

    public static function post() {

        self::$html .= "<pre>".print_r($_POST, true)."</pre>";
    }

    public static function output($return=false) {

        if ($return) {
            return self::$html;
        }
        else {
            echo self::$html;
        }
    }

    public static function reset() {

        self::$html = "";
    }

    public static function open_container($home, $path="", $group="", $module="") {

        self::$html .= "
            <section class='m-0 p-0'>
        ";
        if ($path!="") {
            self::$html .= "
                <h1 class='fs-5 text-success border-bottom border-success m-0 p-0 p-0 py-1' aria-label='breadcrumb'>
                    <ol class='breadcrumb fw-bold m-0 p-0 ps-1'>
                        <li class='breadcrumb-item'><a class='link-default text-decoration-none link-success' href='$home'><i class='fas fa-table'></i></a></li>
                        <li class='breadcrumb-item'>$group</li>
                        <li class='breadcrumb-item active' aria-current='page'><a class='link-secondary text-decoration-none' href='$path'>$module</a></li>
                    </ol>
                </h1>
            ";
        }
        else {
            self::$html .= "
                <h1 class='title fs-5 m-0 p-0'>".$home."</h1>
            ";
        }
    }

    public static function close_container() {

        self::$html .= "
            </section>
        ";
    }

    public static function form_actions($path, $actions) {

        $loader = new FilesystemLoader(__DIR__ . "/layout");
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'actions.html',
            [
                'path' => $path,
                'actions' => $actions
            ]
        );
    }

    public static function menu_steps($path, $actions, $current) {

        $loader = new FilesystemLoader(__DIR__ . "/layout");
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'steps.html',
            [
                'path' => $path,
                'actions' => $actions,
                'current' => $current
            ]
        );
    }

    public static function form_pagination($path, $paginator) {

        $loader = new FilesystemLoader(__DIR__ . "/layout");
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'pagination.html',
            [
                'path' => $path,
                'paginator' => $paginator
            ]
        );
    }

    public static function alerts($alerts) {

        $loader = new FilesystemLoader(__DIR__ . "/layout");
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'alerts.html',
            [
                'alerts' => $alerts
            ]
        );
    }
}
?>