<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\TwigFunction;
use Twig\Loader\FilesystemLoader;

class HandbooksViews extends View {

    public static function form_add_handbook($path, $departments) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_handbook.html',
            [
                'path' => $path,
                'departments' => $departments
            ]
        );
        /*parent::$html .= "
                <div id='form_add_handbook' class='form-action'>
                    <form method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Reportar incapacidad
                        </span>

                        <br /><label class='small'>&Aacute;rea</label>
                        <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>Cargo</label>
                        <input type='text' name='position_name' size='30' placeholder='Cargo...' required />

                        <br /><label class='small'>T&iacute;tulo</label>
                        <input type='text' name='handbook_title' size='40' placeholder='T&iacute;tulo...' required />

                        <br /><label class='small'>Descripci&oacute;n</label>
                        <textarea name='handbook_description' placeholder='Descripci&oacute;n...' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";*/
    }

    public static function form_edit_handbook($path, $handbook_id, $chapters, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_sections.html',
            [
                'path' => $path,
                'handbook_id' => $handbook_id,
                'chapters' => $chapters
            ]
        );
        /*parent::$html .= "
        ";*/
    }

    public static function form_view_handbook($path, $chapters) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_handbook.html',
            [
                'path' => $path,
                'chapters' => $chapters
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/handbooks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_handbooks($path, $handbooks, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'handbooks/list_handbooks.html',
            [
                'path' => $path,
                'handbooks' => $handbooks,
                'actions' => $actions
            ]
        );
    }
}
?>
