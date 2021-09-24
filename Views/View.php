<?php
error_reporting(-1);

class View {

    public static $html;

    public static function add($html) {

        self::$html .= $html;
    }

    public static function pre($html) {

        if (is_array($html)) {
            self::$html .= "<pre>".print_r($html, true)."</pre>";
        }
        else {
            self::$html .= "<pre>$html</pre>";
        }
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

    public static function open_container($title) {

        self::$html .= "
            <h1 class='title'>".utf8_decode($title)."</h1>
        ";
    }

    public static function close_container() {

        self::$html .= "
        ";
    }

    public static function form_actions($path, $actions) {

        self::$html .= "
                <div class='global-actions'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='global') {
                self::$html .= "
                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                    </a>
                ";
            }
        }
        self::$html .= "
                </div>
        ";
    }

    public static function form_pagination($path) {

        self::$html .= "
            <footer>
                <span>
                    <a href=''><i class='fas fa-chevron-left'></i></a>
                    <a href=''>1</a>
                    <a href=''>2</a>
                    <a href=''>3</a>
                    <a href=''>4</a>
                    <a href=''><i class='fas fa-chevron-right'></i></a>
                    Mostrar
                    <select>
                        <option>9</option>
                        <option>12</option>
                        <option>15</option>
                    </select>
                </span>
            </footer>
        ";
    }
}
?>