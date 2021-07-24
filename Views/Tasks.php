<?php
error_reporting(-1);

class TasksViews {

    private $html;

    public function __construct() {

        $html = "";
    }

    public function add($html) {
        $this->html .= $html;
    }

    public function output($return=false) {

        if ($return) {
            return $this->html;
        }
        else {
            echo $this->html;
        }
    }

    public function open_container($title) {
        $this->html .= "
            <h1 class='title'>$title</h1>
        ";
    }

    public function close_container() {
        $this->html .= "
        ";
    }

    public function form_open_task($path, $workers, $jobs) {
        $this->html .= "
                <div id='form_add_task' class='centered-content block'>
                    <form method='POST' action='$path/open'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Abrir turno
                        </span>

                        <br /><label>Fecha</label>
                        <input type='text' name='day' size='15' readonly='readonly' value='".date('Y-m-d')."' />

                        <br /><label>Trabajador</label>
                        <select name='document_number'>
                            <option value='0'>- Seleccione trabajador -</option>
        ";
        foreach ($workers as $worker) {
            $this->html .= "
                            <option value='".$worker['user_data_id']."'>".$worker['name']." (".$worker['alias'].")</option>
            ";
        }
        $this->html .= "
                        </select>

                        <br /><label>Destajo</label>
                        <select name='document_number'>
                            <option value='0'>- Seleccione destajo -</option>
        ";
        foreach ($jobs as $job) {
            $this->html .= "
                            <option value='".$job['job_id']."'>[".$job['internal_code']."] ".$job['job_description']."</option>
            ";
        }
        $this->html .= "
                        </select>

                        <br /><label>Seccion - Lote - Mesa</label>
                        <input type='number' name='seccion' min='1' max='99' value='1' />
                        <input type='number' name='lote' min='1' max='99' value='1' />
                        <input type='number' name='mesa' min='1' max='99' value='1' />

                        <br /><label>Categoría</label>
                        <input type='radio' name='labor' value='S' checked />Siembra
                        <input type='radio' name='labor' value='T' />Transplante
                        <input type='radio' name='llena' value='B' checked />Bolsa
                        <input type='radio' name='llena' value='M' />Matera

                        <br /><label>Cantidad</label>
                        <input type='text' placeholder='Fil * Col + Unidades' />

                        <br /><label>Observaciones</label>
                        <textarea placeholder='Observaciones...' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_liquidate_tasks($path, $resume) {
        $this->html .= "
                <div id='form_add_task' class='centered-content block'>
                    <form method='POST' action='$path/close'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Generar reporte de liquidación
                        </span>

                        <!--<br /><label>Dinero al cierre</label>-->
                        <table class='data'>
                            <thead>
                                <tr>
                                    <th><input type='checkbox' checked /></th>
                                    <th>Desde</th>
                                    <th>Hasta</th>
                                    <th>Trabajador</th>
                                    <th>Total a pagar</th>
                                </tr>
                            </thead>

                            <tbody>
        ";
        $total = 0;
        if ($resume!=null && count($resume)>0) {
            foreach ($resume as $worker) {
                $total += $worker['total'];
                $this->html .= "
                                <tr>
                                    <th style='vertical-align:middle; text-align:center;'><input type='checkbox' checked /></th>
                                    <td>".$worker['date_from']."</td>
                                    <td>".$worker['date_to']."</td>
                                    <td>".$worker['document_type']." ".$worker['document_number']." - ".$worker['name']." [".$worker['alias']."]</td>
                                    <td class='income'>$ ".number_format($worker['total'], 0, ',', '.')."</td>
                                </tr>
                ";
            }
        }
        $this->html .= "
                            </tbody>

                            <tfoot>
                                <tr class='totals'>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td>TOTAL</td>
                                    <td class='outcome'>$ ".number_format($total, 0, ',', '.')."</td>
                                </tr>
                            </tfoot>
                        </table>

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            <button name='action' value='PDF' title='Exportar a PDF'><i class='fas fa-file-pdf button pdf'></i></button>
                            <button name='action' value='XLS' title='Exportar a Excel'><i class='fas fa-file-excel button xls'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_settings($path, $jobs) {
        $this->html .= "
                <div id='form_edit_task' class='centered-content block'>
                    <form method='POST' action='$path/edit'>

                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Configurar destajos
                        </span>

                        <fieldset>
                            <legend>Nueva labor</legend>

                            <br /><label>Código interno</label>
                            <input type='text' size='10' />

                            <br /><label>Descripcion</label>
                            <input type='text' size='50' />

                            <br /><label>Precio por unidad</label>
                            <input type='number' step='0.1' min='0.1' value='1' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <br /><label>Destajos</label>
                        <table id='routes' class='data'>
                            <thead>
                                <tr>
                                    <th>Código interno</th>
                                    <th>Descripción</th>
                                    <th>P.U.</th>
                                </tr>
                            </thead>

                            <tbody>
        ";
        if ($jobs!=null && count($jobs)>0) {
            foreach ($jobs as $job) {
                $this->html .= "
                                <tr>
                                    <td>".$job['internal_code']."</td>
                                    <td>".$job['job_description']."</td>
                                    <td class='income'>$ ".number_format($job['price'], 0, ',', '.')."</td>
                                </tr>
                ";
            }
        }
        $this->html .= "
                            </tbody>

                            <tfoot>
                            </tfoot>
                        </table>

                        <!--
                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                        -->
                    </form>
                </div>
        ";
    }

    public function form_filter($path, $filter) {
        $this->html .= "
                <div class='right-aligned'>
                    <form class='form-filter' method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='Buscar por ID o nombre...' value='".$filter['keyword']."' />

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Estado...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['status_options'] as $option) {
            if (in_array($option['status'], $filter['status'])) {
                $this->html .= "
                                <span>
                                    <input type='checkbox' name='status[]' value='".$option['status']."' checked='checked' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
            else {
                $this->html .= "
                                <span >
                                    <input type='checkbox' name='status[]' value='".$option['status']."' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
        }
        $this->html .= "
                                <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_actions($path, $actions) {
        $this->html .= "
                <div class='left-aligned'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='global') {
                $this->html .= "
                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                    </a>
                ";
            }
        }
        $this->html .= "
                </div>
        ";
    }

    public function list_tasks($path, $tasks, $actions) {
        $this->html .= "
                <div id='card-list'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th><input type='checkbox' checked /></th>
                                <th>Fecha</th>
                                <th>Trabajador</th>
                                <th>Labor</th>
                                <th>S,L,M</th>
                                <th>Observaciones</th>
                                <th>Cantidad<br/>(F*C+U)</th>
                                <th>P.U.</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        $total = 0;
        if ($tasks!=null && count($tasks)>0) {
            foreach ($tasks as $task) {
                $total += $task['total'];
                $this->html .= "
                            <tr>
                                <th style='vertical-align:middle;'><input type='checkbox' checked /></th>
                                <td>".$task['day']."</td>
                                <td>".$task['document_type']." ".$task['document_number']."<br />".$task['name']."</td>
                                <td>".$task['internal_code']."<br />".$task['job_description']."</td>
                                <td>".$task['seccion'].",".$task['lote'].",".$task['mesa']."</td>
                                <td><span title='".$task['observations']."'>".substr($task['observations'], 0, 15)."...</span></td>
                                <td>".$task['cantidad_unidades']."<br />(".$task['cantidad_ingresada'].")</td>
                                <td class='outcome'>$ ".number_format($task['price'], 0, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($task['total'], 0, ',', '.')."</td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($task['status'], $action['if_status']) && $action['type']=='card') {
                        $this->html .= "
                            <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                            </a>
                        ";
                    }
                }
                $this->html .= "
                                </td>
                            </tr>
                ";
            }
        }
        $this->html .= "
                        </tbody>

                        <tfoot>
                            <tr class='totals'>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>TOTAL</td>
                                <td class='outcome'>$ ".number_format($total, 0, ',', '.')."</td>
                                <td> </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }

    public function form_pagination($path) {
        $this->html .= "
            <div class='footer'>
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
            </div>
        ";
    }
}
?>