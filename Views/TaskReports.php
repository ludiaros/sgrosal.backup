<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class TaskReportViews extends View {

    public static function form_view_task($path, $task) {

        $loader = new FilesystemLoader(__DIR__ . '/task_reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_task.html',
            [
                'path' => $path,
                'task' => $task
            ]
        );
        /*parent::$html .= "
                <div id='form_add_task' class='form-action'>
                    <form method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Ver reporte de labor
                        </span>

                        <br /><label>Fecha de registro</label>
                        <input type='datetime' value='".$task['creation_date']."' disabled />

                        <br /><label>Fecha de labor</label>
                        <input type='text' size='15' value='".$task['day']."' disabled />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$task['document_type']." ".$task['document_number']."] ".$task['name']."' disabled />

                        <br /><label>Labor</label>
                        <input type='text' size='50' value='[".$task['internal_code']."] ".$task['job_description']."' disabled />

                        <br /><label>Planta</label>
                        <input type='text' size='50' value='".$task['common_name']." <<".$task['scientific_name'].">>' disabled />

                        <br /><label>Seccion - Lote - Mesa</label>
                        <input type='text' size='15' value='".$task['seccion']." - ".$task['lote']." - ".$task['mesa']."' disabled />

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
        ";*/
    }

    public static function form_filter($path, $filter, $workers, $jobs) {

        $loader = new FilesystemLoader(__DIR__ . '/task_reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter,
                'workers' => $workers,
                'jobs' => $jobs
            ]
        );
        /*
        parent::$html .= "
                <div id='modal-box' class='modal'>
                    <div class='modal-box-content'>
                        <div class='modal-box-header'>
                            <span id='modal-box-close'>&times;</span>
                            <h1 id='modal-box-title'>Búsqueda avanzada</h1>
                        </div>

                        <div class='modal-box-body'>
                            <form class='in-modal' method='POST' action='$path/filter'>

                                <br /><label>Desde</label>
                                <input type='date' id='date_ini' name='date_ini' value='".$filter['date_ini']."' />

                                <br /><label>Hasta</label>
                                <input type='date' id='date_end' name='date_end' value='".$filter['date_end']."' />

                                <br /><label>Trabajador</label>
                                <span class='select search' id='search-worker'>
                                    <div class='select-title'>
                                        <input id='worker' name='worker' type='text' size='50' placeholder='Seleccione trabajador...' value='".$filter['worker']."' autocomplete='off' />
                                    </div>

                                    <div class='select-content'>
                ";
                foreach ($workers as $worker) {
                    parent::$html .= "
                                        <option class='worker_ids' value='".$worker['name']."'>".$worker['name']."</option>
                    ";
                }
                parent::$html .= "
                                    </div>
                                </span>

                                <br /><label>Labor</label>
                                <span class='select search' id='search-job'>
                                    <div class='select-title'>
                                        <input type='text' size='50' id='job' name='job' placeholder='Labor...' value='".$filter['job']."' autocomplete='off' />
                                    </div>

                                    <div class='select-content'>
                ";
                foreach ($jobs as $job) {
                    parent::$html .= "
                                        <option class='job_ids' value='".$job['job_description']."'>".$job['job_description']."</option>
                    ";
                }
                parent::$html .= "
                                    </div>
                                </span>


                                <br /><label>Seccción - Lote - Mesa</label>
                                <input type='number' min='1' max='99' name='seccion' placeholder='S' value='".$filter['seccion']."' />
                                <input type='number' min='1' max='99' name='lote' placeholder='L' value='".$filter['lote']."' />
                                <input type='number' min='1' max='99' name='mesa' placeholder='M' value='".$filter['mesa']."' />

                                <br /><label>Planta</label>
                                <input type='text' size='25' name='plant' placeholder='Planta' value='".$filter['plant']."' />

                                <br /><label>Estado</label>
                                <span class='options'>
        ";
        foreach ($filter['status_options'] as $option) {
            if (in_array($option['status'], $filter['task_status'])) {
                parent::$html .= "
                                    <span>
                                        <input type='checkbox' name='task_status[]' value='".$option['status']."' checked />
                                        <i class='fas ".$option['icon']."'></i>
                                        ".$option['description']."
                                    </span>
                ";
            }
            else {
                parent::$html .= "
                                    <span >
                                        <input type='checkbox' name='task_status[]' value='".$option['status']."' />
                                        <i class='fas ".$option['icon']."'></i>
                                        ".$option['description']."
                                    </span>
                ";
            }
        }
        parent::$html .= "
                                </span>

                                <span class='actions'>
                                    <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search button search'></i></button>
                                    <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser button clear'></i></button>
                                </span>
                            </form>
                        </div>
                        </div>
                    </div>
                </div>
        ";*/
    }

    /*public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>


                        <span id='modal-filter'>
                            <i class='fas fa-search-plus'></i>
        ";
        if ($filter['date_ini']!='') { parent::$html .= " [Desde: ".$filter['date_ini']."]"; }
        if ($filter['date_end']!='') { parent::$html .= " [Hasta: ".$filter['date_end']."]"; }
        if ($filter['worker']!='') { parent::$html .= " [Trabajador: ".$filter['worker']."]"; }
        if ($filter['labor']!='') { parent::$html .= " [Labor: ".$filter['labor']."]"; }
        if ($filter['seccion']!='') { parent::$html .= " [Secc.: ".$filter['seccion']."]"; }
        if ($filter['lote']!='') { parent::$html .= " [Lote: ".$filter['lote']."]"; }
        if ($filter['mesa']!='') { parent::$html .= " [Mesa: ".$filter['mesa']."]"; }
        if ($filter['plant']!='') { parent::$html .= " [Planta: ".$filter['plant']."]"; }
        parent::$html .= "
                        </span>

                        <span class='actions'>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }*/

    public static function list_tasks($path, $tasks, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/task_reports');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_tasks.html',
            [
                'path' => $path,
                'tasks' => $tasks,
                'actions' => $actions
            ]
        );
        /*parent::$html .= "
                <div class='content'>
                    <table class='data' id='tasks'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Fecha<br/>Trabajador</th>
                                <th>Labor</th>
                                <th>Planta</th>
                                <th>S.O. &raquo; S,M</th>
                                <th>Calificaci&oacute;n<br/>Observaciones</th>
                                <th class='quantity'>Cantidad</th>
                                <th class='quantity'>V.U.</th>
                                <th class='quantity'>Total</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        $plants = 0;
        $earnings = 0;
        if ($tasks!=null && count($tasks)>0) {
            foreach ($tasks as $task) {
                $plants += $task['cantidad_unidades'];
                $earnings += $task['total'];
                parent::$html .= "
                            <tr>
                                <td style='text-align:center;'><h1 class='status ".$task['class']."' title='".$task['title']."'><i class='fas ".$task['icon']."'></i></h1></td>
                                <td>".$task['day']."<br/>".$task['name']."</td>
                                <td><span title='".$task['job_description']."'>".$task['internal_code']."<br/>".$task['job_description']."</span></td>
                                <td>
                                    ".$task['common_name']."
                                    <br/>
                                    ".($task['packing_from']!='' ? 'De <b>'.$task['packing_from'].'</b>' : '')."
                                    ".($task['packing_to']!='' ? ' a <b>'.$task['packing_to'].'</b>' : '')."
                                </td>
                                <td>".$task['seccion_origen']." &raquo; ".$task['seccion'].", ".$task['mesa']."</td>
                                <td>
                                    <span class='quantity ".($task['calification']<90 ? 'outcome' : 'income')."'>".$task['calification']." %</span>
                                    <br />
                                    <span title='".$task['observations']."'>".$task['observations']."</span>
                                </td>
                                <td class='quantity'>".$task['cantidad_unidades']."</td>
                                <td class='income'>$ ".number_format($task['price'], 2, ',', '.')."</td>
                ";
                if (intval($task['total'])<0) {
                    parent::$html .= "
                                <td class='outcome'>$ ".number_format($task['total'], 2, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>$ ".number_format($task['total'], 2, ',', '.')."</td>
                    ";
                }
                parent::$html .= "
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($task['status'], $action['if_status']) && $action['type']=='card') {
                        parent::$html .= "
                                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                                    </a>
                        ";
                    }
                }
                parent::$html .= "
                                </td>
                            </tr>
                ";
            }
        }
        parent::$html .= "
                        </tbody>

                        <tfoot>
                            <tr class='totals'>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>TOTAL</td>
                                <td class='quantity'>$plants</td>
                                <td class='income'>$ ".($plants!=0 ? number_format(($earnings/$plants), 2, ',', '.') : '0')."</td>
        ";
        if (intval($earnings)<0) {
            parent::$html .= "
                                <td class='outcome'>$ ".number_format($earnings, 2, ',', '.')."</td>
            ";
        }
        else {
            parent::$html .= "
                                <td class='income'>$ ".number_format($earnings, 2, ',', '.')."</td>
            ";
        }
        parent::$html .= "
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";*/
    }

    public static function pdf_export($path) {
        parent::$html .= "
                <div id='form_add_payment' class='form-action'>
                    <form method='POST'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Reporte de movimientos
                        </span>
                        <object width='400' height='500' type='application/pdf' data='../export/index.php?type=pdf'>
                            <p>No se ha podido generar el documento</p>
                        </object>
                    </form>
                </div>
        ";
    }
}
?>
