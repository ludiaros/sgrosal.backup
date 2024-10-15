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

    public static function render($dir, $template, $args) {

        $loader = new FilesystemLoader(__DIR__ . "/$dir");
        $twig = new Environment($loader);

        self::$html .= $twig->render($template, $args);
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

        self::$html .= "
                <div class='global-actions position-fixed bottom-0 end-0 mx-2 my-1'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='global') {
                self::$html .= "
                    <a class='btn btn-lg btn-primary rounded-circle border-0 p-2 fs-5 global ".$action['action_class']."' href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                        <i class='fas ".$action['action_icon']."'></i>
                    </a>
                ";
            }
        }
        self::$html .= "
                </div>
        ";
    }

    public static function menu_steps($path, $actions, $current) {
        self::$html .= "
                <div class='global-actions steps-menu'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='step') {
                if ($action['action']==$current) {
                    self::$html .= "
                        <a class='step selected' href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                            <span>
                                <i class='fas ".$action['action_icon']." icon'></i>
                                <br/>
                                ".$action['action_title']."
                            </span>
                            <i class='fas fa-angles-right arrow selected'></i>
                        </a>
                    ";
                }
                else {
                    self::$html .= "
                        <a class='step' href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                            <span>
                                <i class='fas ".$action['action_icon']." icon'></i>
                                <br/>
                                ".$action['action_title']."
                            </span>
                            <i class='fas fa-angles-right arrow'></i>
                        </a>
                    ";
                }
            }
        }
        self::$html .= "
                </div>
        ";
    }

    public static function form_pagination($path, $paginator) {

        self::$html .= "
            <footer>
        ";
        if ($paginator['results']==0) {
            self::$html .= "
                <span>No se encontraron registros</span>
            ";
        }
        else {
            if ($paginator['page']>1) {
                self::$html .= "
                <a href='$path/page/1'><i class='fas fa-angles-left'></i></a>
                <a href='$path/page/".($paginator['page']-1)."'><i class='fas fa-angle-left'></i></a>
                ";
            }
            self::$html .= "
                <span>Mostrando resultados <b>".$paginator['from']."</b> a <b>".$paginator['to']."</b> de <b>".$paginator['results']."</b></span>
            ";
            if ($paginator['page']<$paginator['pages']) {
                self::$html .= "
                <a href='$path/page/".($paginator['page']+1)."'><i class='fas fa-chevron-right'></i></a>
                <a href='$path/page/".$paginator['pages']."'><i class='fas fa-angles-right'></i></a>
                ";
            }
        }
        self::$html .= "
            </footer>
        ";
    }

    public static function alerts($alerts) {
        self::$html .= "
            <div class='toast-container bg-opacity-100 top-0 start-50 translate-middle-x'>
        ";
        foreach ($alerts as $alert) {
            self::$html .= "
                <div class='toast role='alert' aria-live='assertive' aria-atomic='true'>
                    <div class='toast-header bg-opacity-50 text-bg-".$alert['type']."'>
                        <strong class='me-auto'>".$alert['title']."</strong>
                        <small>".date('h:i a')."</small>
                        <button type='button' class='btn-close' data-bs-dismiss='toast' aria-label='Close'></button>
                    </div>
                    <div class='toast-body bg-opacity-75 text-bg-".$alert['type']."'>
                        ".$alert['message']."
                    </div>
                </div>
            ";
        }
        self::$html .= "
            </div>
        ";
    }

    public static function load($root, $template, $context) {

        $loader = new FilesystemLoader(__DIR__ . $root);
        $twig = new Environment($loader);

        self::$html .= $twig->render($template, $context);
    }
}
?>