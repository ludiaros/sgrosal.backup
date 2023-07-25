<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class TasksViews extends View {

    public static function form_upload_prices($path) {
        parent::$html .= "
                <div id='form_upload_prices' class='form-action'>
                    <form method='POST' action='$path/upload' enctype='multipart/form-data' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Actualizar precios
                        </span>

                        <label>Seleccionar archivo</label>
                        <input type='file' name='file' accept='.xlsx'>

                        <span class='actions'>
                            <button name='action' value='UPLOAD' title='Abrir'><i class='fas fa-upload button upload'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_add_task($path, $workers, $jobs, $plants) {

        $loader = new FilesystemLoader(__DIR__ . '/tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_task.html',
            [
                'path' => $path,
                'workers' => $workers,
                'jobs' => $jobs,
                'plants' => $plants
            ]
        );
    }

    public static function form_edit_task($path, $task, $workers, $jobs, $plants) {

        $loader = new FilesystemLoader(__DIR__ . '/tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_task.html',
            [
                'path' => $path,
                'task' => $task,
                'workers' => $workers,
                'jobs' => $jobs,
                'plants' => $plants
            ]
        );
        /**parent::$html .= "
                <div id='form_editar_task' class='form-action'>
                    <form method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Editar labor
                        </span>

                        <input type='hidden' name='task_id' value='".$task['task_id']."' />

                        <br /><label>Fecha de labor</label>
                        <input type='date' size='15' value='".$task['day']."' readonly />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$task['document_type']." ".$task['document_number']."] ".$task['name']."' readonly />

                        <br /><label>Labor</label>
                        <input type='text' size='50' value='[".$task['internal_code']."] ".$task['job_description']."' readonly />

                        <br /><label>Planta</label>
                        <input type='text' size='50' value='".$task['common_name']." <<".$task['scientific_name'].">>' readonly />

                        <br /><label>Seccion</label>
                        <input type='text' name='seccion' size='3' value='".$task['seccion']."' />

                        <br /><label>Seccion origen</label>
                        <input type='text' name='seccion_origen' size='3' value='".$task['seccion_origen']."' />

                        <br /><label>Mesa</label>
                        <input type='text' name='mesa' size='3' value='".$task['mesa']."' />

                        <br /><label>Cantidad</label>
                        <input type='text' name='cantidad_ingresada' size='15' value='".$task['cantidad_ingresada']."' />

                        <br /><label>Precio unidad</label>
                        <input type='number' name='precio_unidad' value='".$task['price']."' />

                        <br /><label>Observaciones</label>
                        <textarea name='observations' cols='50'>".$task['observations']."</textarea>

                        <br /><label>Eliminar?</label>
                        <input type='checkbox' name='status' value='6' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Abrir'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";*/
    }

    public static function form_view_task($path, $task) {
        parent::$html .= "
                <div id='form_add_task' class='form-action'>
                    <form method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Ver labor
                        </span>

                        <br /><label>Fecha de registro</label>
                        <input type='text' size='25' value='".$task['creation_date']."' disabled />

                        <br /><label>Fecha de labor</label>
                        <input type='text' size='15' value='".$task['day']."' disabled />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$task['document_type']." ".$task['document_number']."] ".$task['name']."' disabled />

                        <br /><label>Labor</label>
                        <input type='text' size='50' value='[".$task['internal_code']."] ".$task['job_description']."' disabled />

                        <br /><label>Planta</label>
                        <input type='text' size='50' value='".$task['common_name']." <<".$task['scientific_name'].">>' disabled />

                        <br /><label>Seccion</label>
                        <input type='text' size='3' value='".$task['seccion']."' disabled />

                        <br /><label>Seccion origen</label>
                        <input type='text' size='3' value='".$task['seccion_origen']."' disabled />

                        <br /><label>Mesa</label>
                        <input type='text' size='3' value='".$task['mesa']."' disabled />

                        <br /><label>Cantidad</label>
                        <input type='text' size='50' value='".$task['cantidad_ingresada']." = ".$task['cantidad_unidades']."' disabled />

                        <br /><label>Precio unidad</label>
                        <input type='text' size='15' value='$ ".number_format($task['price'], 2, ',', '.')."' disabled />

                        <br /><label>Total a pagar</label>
                        <input type='text' size='25' value='$ ".number_format($task['cantidad_unidades']*$task['price'], 2, ',', '.')."' disabled />

                        <br /><label>Observaciones</label>
                        <textarea cols='50' disabled>".$task['observations']."</textarea>
                    </form>
                </div>
        ";
    }

    public static function form_configure_jobs($path, $jobs, $job) {

        $loader = new FilesystemLoader(__DIR__ . '/tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_configure_jobs.html',
            [
                'path' => $path,
                'jobs' => $jobs,
                'job' => $job
            ]
        );
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_tasks($path, $tasks, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/tasks');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_tasks.html',
            [
                'path' => $path,
                'tasks' => $tasks,
                'actions' => $actions
            ]
        );
    }
}
?>
