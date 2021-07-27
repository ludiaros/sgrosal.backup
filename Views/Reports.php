<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ReportViews extends View {

    public static function form_view_task($path, $task) {
        parent::$html .= "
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
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' id='date_ini' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' id='date_end' name='date_end' value='".$filter['date_end']."' />
                        <input type='text' size='25' name='keyword' placeholder='ID/Nombre trabajador...' value='".$filter['keyword']."' />
                        <input type='text' size='20' name='keyword' placeholder='Labor...' value='".$filter['keyword']."' />
                        <input type='text' size='20' name='keyword' placeholder='Planta...' value='".$filter['keyword']."' />

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Estado...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['status_options'] as $option) {
            if (in_array($option['status'], $filter['status'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='status[]' value='".$option['status']."' checked='checked' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='status[]' value='".$option['status']."' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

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
                                <th></th>
                                <th>Fecha</th>
                                <th>Trabajador</th>
                                <th>Labor</th>
                                <th>S,L,M</th>
                                <th>Observaciones</th>
                                <th>Cantidad</th>
                                <th>V.U.</th>
                                <th>Total</th>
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
                                <td>".$task['day']."</td>
                                <td>".$task['name']."</td>
                                <td>".$task['job_description']."<br />".$task['common_name']."</td>
                                <td>".$task['seccion'].",".$task['lote'].",".$task['mesa']."</td>
                                <td><span title='".$task['observations']."'>".$task['observations']."</span></td>
                                <td class='income'>".$task['cantidad_unidades']."</td>
                                <td class='outcome'>$ ".number_format($task['price'], 2, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($task['total'], 2, ',', '.')."</td>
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
                                <td class='income'>$plants</td>
                                <td class='outcome'>$ ".($plants!=0 ? number_format(($earnings/$plants), 2, ',', '.') : '0')."</td>
                                <td class='outcome'>$ ".number_format($earnings, 2, ',', '.')."</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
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