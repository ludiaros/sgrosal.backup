<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PayrollViews extends View {

    public static function form_open_shift($path, $workers, $jobs) {
        parent::$html .= "
                <div id='form_add_shift' class='form-action'>
                    <form method='POST' action='$path/open'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Abrir turno
                        </span>

                        <br /><label>Fecha</label>
                        <input type='text' name='day' size='15' readonly='readonly' value='".date('Y-m-d')."' />

                        <br /><label>Trabajador</label>
                        <select name='document_number'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                            <option value='".$worker['user_data_id']."'>".$worker['name']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label>Labor</label>
                        <select name='document_number'>
        ";
        foreach ($jobs as $job) {
            parent::$html .= "
                            <option value='".$job['job_id']."'>[".$job['internal_code']."] ".$job['job_description']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label>Seccion - Lote - Mesa</label>
                        <input type='number' name='seccion' min='1' max='99' value='1' />
                        <input type='number' name='lote' min='1' max='99' value='1' />
                        <input type='number' name='mesa' min='1' max='99' value='1' />

                        <br /><label>Cantidad</label>
                        <input type='text' placeholder='Fil * Col + Unidades' />

                        <br /><label>Observaciones</label>
                        <input type='text' size='75' placeholder='Observaciones...' />

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_close_shift($path, $data, $routes) {
        parent::$html .= "
                <div id='form_add_shift' class='form-action'>
                    <form method='POST' action='$path/close'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Cerrar turno
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <br /><label>Fecha</label>
                        <input type='text' name='day' size='15' readonly='readonly' value='".$data['day']."' />

                        <br /><label>Horario</label>
                        <input type='text' name='opened_at' size='10' readonly='readonly' value='".$data['opened_at']."' />
                        <input type='text' name='closed_at' size='10' readonly='readonly' value='".date('H:i:s')."' />

                        <br /><label>Dinero al cierre</label>
                        <table id='details' class='data'>
                            <thead>
                                <tr>
                                    <th>RUTA</th>
                                    <th>EFECTIVO</th>
                                </tr>
                            </thead>

                            <tbody>
        ";
        $i=0;
        $total = 0;
        if ($routes!=null && count($routes)>0) {
            foreach ($routes as $route) {
                $total += $route['balance'];
                parent::$html .= "
                                <tr>
                                    <td>".$route['route_name']."</td>
                                    <td>
                                        <input type='hidden' name='routes[$i][route_id]' value='".$route['route_id']."' />
                                        <input type='hidden' name='routes[$i][cashbox_id]' value='".$route['cashbox_id']."' />
                                        <input type='hidden' name='routes[$i][expected_balance_at_closing]' value='".$route['balance']."' />
                                        <input type='number' name='routes[$i][balance_at_closing]' min='0' />
                                        <span class='obligatory'>(*)</span>
                                    </td>
                                </tr>
                ";
                $i++;
            }
        }
        parent::$html .= "
                            </tbody>
                        </table>

                        <span class='actions'>
                            <input type='hidden' name='shift_id' value='".$data['shift_id']."' />
                            <button name='action' value='CLOSE' title='Cerrar turno'><i class='fas fa-stop button close'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_shift($path, $data, $routes, $movements) {
        parent::$html .= "
                <div id='form_edit_shift' class='form-action'>
                    <form method='POST' action='$path/edit'>

                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del turno
                        </span>

                        <br /><label>Fecha</label>
                        <input type='text' class='' size='15' readonly='readonly' value='".$data['day']."' />

                        <br /><label>Horario</label>
                        <input type='text' class='' size='10' readonly='readonly' value='".$data['opened_at']."' />
                        <input type='text' class='' size='10' readonly='readonly' value='".$data['closed_at']."' />

                        <br /><label>Cobrador asignado</label>
                        <input type='text' class='' size='50' readonly='readonly' value='".$data['name']."' />

                        <br /><label>Rutas</label>
                        <table id='routes' class='data'>
                            <thead>
                                <tr>
                                    <th>RUTA</th>
                                    <th>ABRE CON</th>
                                    <th colspan='2'>CIERRE</th>
                                </tr>
                            </thead>

                            <tbody>
        ";
        $total_opened = 0;
        $total_expected = 0;
        $total_closed = 0;
        if ($routes!=null && count($routes)>0) {
            foreach ($routes as $route) {
                $total_opened += $route['balance_at_opening'];
                $total_expected += $route['expected_balance_at_closing'];
                $total_closed += $route['balance_at_closing'];
                parent::$html .= "
                                <tr>
                                    <td>".$route['route_name']."</td>
                                    <td class='income'>$ ".number_format($route['balance_at_opening'], 0, ',', '.')."</td>
                                    <td class='income'>$ ".number_format($route['expected_balance_at_closing'], 0, ',', '.')."</td>
                                    <td class='income'>$ ".number_format($route['balance_at_closing'], 0, ',', '.')."</td>
                                </tr>
                ";
            }
        }
        parent::$html .= "
                            </tbody>

                            <tfoot>
                                <tr class='totals'>
                                    <td>TOTAL</td>
                                    <td class='income'>$ ".number_format($total_opened, 0, ',', '.')."</td>
                                    <td class='income'>$ ".number_format($total_expected, 0, ',', '.')."</td>
                                    <td class='income'>$ ".number_format($total_closed, 0, ',', '.')."</td>
                                </tr>
                            </tfoot>
                        </table>

                        <br /><label>Movimientos</label>
                        <table id='movements' class='data'>
                            <thead>
                                <tr>
                                    <th>CAJA</th>
                                    <th>DESC.</th>
                                    <th>INGRESO</th>
                                    <th>GASTO</th>
                                </tr>
                            </thead>

                            <tbody>
        ";
        $income = 0;
        $outcome = 0;
        if ($movements!=null && count($movements)>0) {
            foreach ($movements as $movement) {
                $income += $movement['income'];
                $outcome += $movement['outcome'];
                parent::$html .= "
                                <tr>
                                    <td>".$movement['this_cashbox_name']."</td>
                                    <td>".$movement['description']."</td>
                                    <td class='income'>$ ".number_format($movement['income'], 0, ',', '.')."</td>
                                    <td class='outcome'>$ ".number_format($movement['outcome'], 0, ',', '.')."</td>
                                </tr>
                ";
            }
        }
        parent::$html .= "
                            </tbody>

                            <tfoot>
                                <tr class='totals'>
                                    <td></td>
                                    <td>TOTAL</td>
                                    <td class='income'>$ ".number_format($income, 0, ',', '.')."</td>
                                    <td class='outcome'>$ ".number_format($outcome, 0, ',', '.')."</td>
                                </tr>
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

    public static function form_filter($path, $filter) {
        $options = array('*'=>'-Cualquier estado-', '4'=>'Abierto', '5'=>'Cerrado');
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' id='date_ini' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' id='date_end' name='date_end' value='".$filter['date_end']."' />
                        <input type='text' size='20' name='keyword' placeholder='ID/Nombre trabajador' value='".$filter['keyword']."' />

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_payroll_resume($path, $liquidation_resume, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th><input type='checkbox' checked /></th>
                                <th>Desde<br/>Hasta</th>
                                <th>Trabajador</th>
                                <th class='quantity'>Destajo</th>
                                <th class='quantity'>Prestaciones</th>
                                <th class='quantity'>Otros</th>
                                <th class='quantity'>Balance</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        $total_earnings = 0;
        $total_deductions = 0;
        $total_other_earnings = 0;
        $net_total = 0;
        if ($liquidation_resume!=null && count($liquidation_resume)>0) {
            foreach ($liquidation_resume as $liquidation) {
                $total_earnings += $liquidation['earnings'];
                $total_deductions += $liquidation['deductions'];
                $total_other_earnings += $liquidation['other_earnings'];
                $net_total += $liquidation['net_total'];
                parent::$html .= "
                            <tr>
                                <td style='vertical-align:middle; text-align:center;'><input type='checkbox' checked /></td>
                                <td>".$liquidation['date_from']."<br />".$liquidation['date_to']."</td>
                                <td>".$liquidation['document_type']." ".$liquidation['document_number']."<br />".$liquidation['name']."</td>
                                <td class='income'>$ ".number_format($liquidation['earnings'], 2, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($liquidation['deductions'], 2, ',', '.')."</td>
                ";

                if (intval($liquidation['other_earnings'])<0) {
                    parent::$html .= "
                                <td class='outcome'>$ ".number_format($liquidation['other_earnings'], 2, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>$ ".number_format($liquidation['other_earnings'], 2, ',', '.')."</td>
                    ";
                }

                parent::$html .= "
                ";

                if (intval($liquidation['net_total'])<0) {
                    parent::$html .= "
                                <td class='outcome'>$ ".number_format($liquidation['net_total'], 2, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>$ ".number_format($liquidation['net_total'], 2, ',', '.')."</td>
                    ";
                }

                parent::$html .= "
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($liquidation['status'], $action['if_status']) && $action['type']=='card') {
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
                                <td>TOTAL</td>
                                <td class='income'>$ ".number_format($total_earnings, 2, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($total_deductions, 2, ',', '.')."</td>
                ";

                if (intval($total_other_earnings)<0) {
                    parent::$html .= "
                                <td class='outcome'>$ ".number_format($total_other_earnings, 2, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>$ ".number_format($total_other_earnings, 2, ',', '.')."</td>
                    ";
                }

                parent::$html .= "
                ";

                if (intval($net_total)<0) {
                    parent::$html .= "
                                <td class='outcome'>$ ".number_format($net_total, 2, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>$ ".number_format($net_total, 2, ',', '.')."</td>
                    ";
                }

                parent::$html .= "
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }
}
?>