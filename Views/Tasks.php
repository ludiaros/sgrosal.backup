<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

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
        parent::$html .= "
                <div id='form_add_task' class='form-action'>
                    <form method='POST' action='$path/add' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Reportar labor
                        </span>

                        <br /><label>Fecha</label>
                        <input type='date' name='day' value='".date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'))."' />

                        <br /><label>Trabajador</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' value='' />
                                <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                <span class='worker_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."]<br/>".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label>Labor</label>
                        <span class='select search' id='jobs'>
                            <div class='select-title'>
                                <input type='hidden' id='job_id' name='job_id' />
                                <input id='job_id_visible' type='text' size='50' placeholder='Seleccione labor...' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($jobs as $job) {
            parent::$html .= "
                                <span class='job_ids' data-value='".$job['job_id']."'>[".$job['internal_code']."]<br/>".$job['job_description']."<br/>(V.U $ ".$job['price'].")</span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>
                        <br /><label>Precio por unidad</label>
                        $ <input type='number' id='precio_unidad' name='precio_unidad' min='0.1' max='9999999' step='0.1' readonly />

                        <br /><label>Planta</label>
                        <input name='cantidad_ingresada' type='text' size='10' placeholder='Fil*Col+Uni' />
                        <span class='select search' id='plants'>
                            <div class='select-title'>
                                <input type='hidden' id='plant_id' name='plant_id' value='1' />
                                <input id='plant_id_visible' type='text' size='45' value='- Sin definir -' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($plants as $plant) {
            parent::$html .= "
                                <span class='plant_ids' data-value='".$plant['product_id']."'>".$plant['common_name']." [".$plant['packing']."]</span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label>Desde</label>
                        <input name='cantidad_usada' type='text' size='10' placeholder='Fil*Col+Uni' />
                        <span class='select search' id='plant_froms'>
                            <div class='select-title'>
                                <input type='hidden' id='plant_from_id' name='plant_from_id' value='1' />
                                <input id='plant_from_id_visible' type='text' size='45' value='- Sin definir -' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($plants as $plant) {
            parent::$html .= "
                                <span class='plant_from_ids' data-value='".$plant['product_id']."'>".$plant['common_name']." [".$plant['packing']."]</span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>


                        <input type='hidden' name='lote' value='0' />

                        <br /><label>Secci&oacute;n</label>
                        <input type='text' name='seccion' size='3' value='0' />

                        <br /><label>Secci&oacute;n origen</label>
                        <input type='text' name='seccion_origen' size='3' value='0' />

                        <br /><label>Mesa</label>
                        <input type='text' name='mesa' size='3' value='0' />

                        <br /><label>Observaciones</label>
                        <textarea name='observations' placeholder='Observaciones...' cols='45'></textarea>

                        <br /><label>Calificaci&oacute;n</label>
                        <input type='number' name='calification' min='0' max='100' value='100' />

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_task($path, $task) {
        parent::$html .= "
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
        ";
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

    public static function form_jobs($path, $jobs, $job) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_settings' method='POST' action='$path/jobs'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Configurar labores
                        </span>

                        <fieldset id='job'>
        ";
        if ($job!=null) {
            parent::$html .= "
                            <legend>Actualizar labor</legend>
            ";
        }
        else {
            parent::$html .= "
                            <legend>Nueva labor</legend>
            ";
        }
        parent::$html .= "

                            <br /><label>ID</label>
                            <input type='number' name='job_id' min='0' max='999999' value='".($job!=null ? $job['job_id'] : '0')."' readonly />
                            <a href='$path/jobs'><i class='fas fa-eraser action table clear'></i></a>

                            <br /><label>Código interno</label>
                            <input type='text' name='internal_code' size='4' value='".($job!=null ? $job['internal_code'] : '')."' />

                            <br /><label>Descripcion</label>
                            <textarea name='job_description' cols='30'>".($job!=null ? $job['job_description'] : '')."</textarea>

                            <br /><label>Precio por unidad</label>
                            $ <input type='number' name='price' step='0.1' min='0' max='999999' value='".($job!=null ? $job['price'] : '')."' />

                            <span class='actions'>
        ";
        if ($job!=null) {
            parent::$html .= "
                                <button name='action' value='UPDATE' title='Actualizar'><i class='fas fa-redo button update'></i></button>
            ";
        }
        else {
            parent::$html .= "
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
            ";
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset id='jobs'>
                            <legend>Labores</legend>
                            <div>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Descripción</th>
                                            <th class='quantity'>V.U.</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($jobs!=null && count($jobs)>0) {
            foreach ($jobs as $job) {
                parent::$html .= "
                                        <tr>
                                            <td>".$job['internal_code']."</td>
                                            <td>".$job['job_description']."</td>
                                            <td class='income'>$ ".number_format($job['price'], 0, ',', '.')."</td>
                                            <td>

                ";
                if ($job['status']=='2') {
                    parent::$html .= "
                                                <a href='$path/disable/".$job['job_id']."'><i class='fas fa-toggle-on action toggle on'></i></a>
                                                <a href='$path/jobs/edit/".$job['job_id']."'><i class='fas fa-edit action table edit'></i></a>
                    ";
                }
                else {
                    parent::$html .= "
                                                <a href='$path/enable/".$job['job_id']."'><i class='fas fa-toggle-off action toggle off'></i></a>
                    ";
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
                                    </tfoot>
                                </table>
                            </div>
                        </fieldset>

                        <!--
                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                        -->
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />
                        <input type='text' size='20' name='worker' placeholder='ID/Nombre trabajador' value='".$filter['worker']."' />

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_tasks($path, $tasks, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th>Reportó</th>
                                <th>Fecha</th>
                                <th>Trabajador</th>
                                <th>Labor</th>
                                <th>S.O. &raquo; S,M</th>
                                <th>Calificaci&oacute;n<br/>Observaciones</th>
                                <th class='quantity'>Cantidad<br/>(F*C+U)</th>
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
                                <td><span title='Ingresado: ".$task['creation_date']."'>".$task['username']."</span></td>
                                <td>".$task['day']."</td>
                                <td>".$task['document_type']."<br />".$task['document_number']."<br />".$task['name']."</td>

                                <td>".$task['internal_code']."<br /><span class='name' title='".$task['job_description']."'>".$task['job_description']."</span><br/>".$task['common_name']."</td>
                                <td>".$task['seccion_origen']." &raquo; ".$task['seccion'].", ".$task['mesa']."</td>
                                <td>
                                    <span class='quantity ".($task['calification']<90 ? 'outcome' : 'income')."'>".$task['calification']." %</span>
                                    <br />
                                    <span class='observations' title='".$task['observations']."'>".$task['observations']."</span>
                                </td>
                                <td class='quantity'>".$task['cantidad_unidades']."<br />(".$task['cantidad_ingresada'].")</td>
                                <td class='income'>$ ".number_format(($task['price']*$task['modifier']), 2, ',', '.')."</td>
                ";
                if (intval($task['total'])<0) {
                    parent::$html .= "
                                <td class='outcome'><strong>$ ".number_format($task['total'], 2, ',', '.')."</strong></td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'><strong>$ ".number_format($task['total'], 2, ',', '.')."</strong></td>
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
                                <td> </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }
}
?>
