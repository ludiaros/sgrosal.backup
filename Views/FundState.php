<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class FundStateViews extends View {

    public static function form_add_state($path, $departments) {

        $loader = new FilesystemLoader(__DIR__ . '/fund_state');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_state.html',
            [
                'path' => $path,
                'departments' => $departments
            ]
        );
    }

    public static function form_edit_state($path, $state, $chapters, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/fund_state');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_sections.html',
            [
                'path' => $path,
                'state' => $state,
                'chapters' => $chapters
            ]
        );
    }

    public static function form_view_state($path, $state, $chapters) {

        $loader = new FilesystemLoader(__DIR__ . '/fund_state');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_state.html',
            [
                'path' => $path,
                'state' => $state,
                'chapters' => $chapters
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/fund_state');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_states($path, $states, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/fund_state');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_states.html',
            [
                'path' => $path,
                'states' => $states,
                'actions' => $actions
            ]
        );
    }
}
?>
