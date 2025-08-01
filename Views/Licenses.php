<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class LicensesViews extends View {

    public static function form_add_license($path, $workers, $motives) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_license.html',
            [
                'path' => $path,
                'workers' => $workers,
                'motives' => $motives
            ]
        );
    }

    public static function form_add_permit($path, $workers, $motives) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_permit.html',
            [
                'path' => $path,
                'workers' => $workers,
                'motives' => $motives
            ]
        );
    }

    public static function form_edit_license($path, $license) {
        parent::$html .= "
                <div id='form_editar_license' class='form-action'>
                    <form method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atr�s'><i class='fas fa-chevron-left action back'></i></a>
                            Editar labor
                        </span>

                        <input type='hidden' name='license_id' value='".$license['license_id']."' />

                        <br /><label>Fecha de labor</label>
                        <input type='date' size='15' value='".$license['day']."' readonly />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$license['document_type']." ".$license['document_number']."] ".$license['name']."' readonly />

                        <br /><label>Labor</label>
                        <input type='text' size='50' value='[".$license['internal_code']."] ".$license['job_description']."' readonly />

                        <br /><label>Planta</label>
                        <input type='text' size='50' value='".$license['common_name']." <<".$license['scientific_name'].">>' readonly />

                        <br /><label>Seccion - Lote - Mesa</label>
                        <input type='number' name='seccion' min='0' max='99' value='".$license['seccion']."' />
                        <input type='number' name='lote' min='0' max='99' value='".$license['lote']."' />
                        <input type='number' name='mesa' min='0' max='99' value='".$license['mesa']."' />

                        <br /><label>Cantidad</label>
                        <input type='text' name='cantidad_ingresada' size='15' value='".$license['cantidad_ingresada']."' />

                        <br /><label>Precio unidad</label>
                        <input type='number' name='precio_unidad' value='".$license['price']."' />

                        <br /><label>Observaciones</label>
                        <textarea name='observations' cols='50'>".$license['observations']."</textarea>

                        <br /><label>Eliminar?</label>
                        <input type='checkbox' name='status' value='6' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Abrir'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }


    public static function form_liquidate($path, $date_ini, $date_end, $licenses, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_liquidate_licenses.html',
            [
                'path' => $path,
                'date_ini' => $date_ini,
                'date_end' => $date_end,
                'licenses' => $licenses
            ]
        );
    }

    public static function form_view_license($path, $license) {
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_licenses($path, $role, $licenses, $types, $totals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/licenses');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_licenses.html',
            [
                'path' => $path,
                'role' => $role,
                'licenses' => $licenses,
                'types' => $types,
                'totals' => $totals,
                'actions' => $actions
            ]
        );
    }
}
?>
