<?php
error_reporting(-1);

class LiquidationViews {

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

    public function form_open_shift($path, $workers, $jobs) {
        $this->html .= "
                <div id='form_add_shift' class='centered-content block'>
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
            $this->html .= "
                            <option value='".$worker['user_data_id']."'>".$worker['name']." (".$worker['alias'].")</option>
            ";
        }
        $this->html .= "
                        </select>

                        <br /><label>Labor</label>
                        <select name='document_number'>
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

    public function form_close_shift($path, $data, $routes) {
        $this->html .= "
                <div id='form_add_shift' class='centered-content block'>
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
                $this->html .= "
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
        $this->html .= "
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

    public function form_view_shift($path, $data, $routes, $movements) {
        $this->html .= "
                <div id='form_edit_shift' class='centered-content block'>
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
                $this->html .= "
                                <tr>
                                    <td>".$route['route_name']."</td>
                                    <td class='income'>$ ".number_format($route['balance_at_opening'], 0, ',', '.')."</td>
                                    <td class='income'>$ ".number_format($route['expected_balance_at_closing'], 0, ',', '.')."</td>
                                    <td class='income'>$ ".number_format($route['balance_at_closing'], 0, ',', '.')."</td>
                                </tr>
                ";
            }
        }
        $this->html .= "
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
                $this->html .= "
                                <tr>
                                    <td>".$movement['this_cashbox_name']."</td>
                                    <td>".$movement['description']."</td>
                                    <td class='income'>$ ".number_format($movement['income'], 0, ',', '.')."</td>
                                    <td class='outcome'>$ ".number_format($movement['outcome'], 0, ',', '.')."</td>
                                </tr>
                ";
            }
        }
        $this->html .= "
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

    public function form_filter($path, $filter) {
        $options = array('*'=>'-Cualquier estado-', '4'=>'Abierto', '5'=>'Cerrado');
        $this->html .= "
                <div class='right-aligned'>
                    <form class='form-filter' method='POST' action='$path/filter'>
                        <input type='date' id='date_ini' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' id='date_end' name='date_end' value='".$filter['date_end']."' />
                        <input type='text' size='25' name='keyword' placeholder='Search...' value='".$filter['keyword']."' />
                        <select name='status'>
        ";
        foreach ($options as $value=>$text) {
            if ($value == $filter['status']) {
                $this->html .= "
                            <option value='$value' selected='selected'>$text</option>
                ";
            }
            else {
                $this->html .= "
                            <option value='$value'>$text</option>
                ";
            }
        }
        $this->html .= "
                        </select>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action search'></i></button>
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

    public function list_shifts($path, $shifts, $actions) {
        $this->html .= "
                <div id='card-list'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Trabajador</th>
                                <th>Labor</th>
                                <th>S/L/M</th>
                                <th>Cantidad (F*C+U)</th>
                                <th>Observaciones</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        $total = 0;
        if ($shifts!=null && count($shifts)>0) {
            foreach ($shifts as $shift) {
                $total += $shift['total'];
                $this->html .= "
                            <tr>
                                <td>".$shift['day']."</td>
                                <td>".$shift['document_type']." ".$shift['document_number']." - ".$shift['name']." [".$shift['alias']."]</td>
                                <td>".$shift['internal_code']." - ".$shift['job_description']."</td>
                                <td>".$shift['seccion']." - ".$shift['lote']." - ".$shift['mesa']."</td>
                                <td>".$shift['quantity']." (".$shift['inserted_quantity'].")</td>
                                <td>".$shift['observations']."</td>
                                <td class='outcome'>$ ".number_format($shift['total'], 0, ',', '.')."</td>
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
                                <td>TOTAL</td>
                                <td class='outcome'>$ ".number_format($total, 0, ',', '.')."</td>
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