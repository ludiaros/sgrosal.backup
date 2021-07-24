<?php
error_reporting(-1);

class ReportsViews {

    private $html;

    public function __construct() {

        $this->html = "";
    }
    public function clear() {

        $this->html = "";
    }

    public function add($html) {
        $this->html .= $this->html;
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

    public function pdf_export($path) {
        $this->html .= "
                <div id='form_add_payment' class='centered-content block'>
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

    public function form_filter($path, $filter) {
        $this->html .= "
                <div class='right-aligned'>
                    <form class='form-filter' method='POST' action='$path/filter'>
                        <input type='date' id='date_ini' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' id='date_end' name='date_end' value='".$filter['date_end']."' />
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
                                <th></th>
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
                                <td><h1 class='status ".$task['class']."' title='".$task['title']."'><i class='fas ".$task['icon']."'></i></h1></td>
                                <td>".$task['day']."</td>
                                <td>".$task['document_type']." ".$task['document_number']."<br />".$task['name']."</td>
                                <td>".$task['internal_code']."<br />".$task['job_description']."</td>
                                <td>".$task['seccion'].",".$task['lote'].",".$task['mesa']."</td>
                                <td>".$task['observations']."</td>
                                <td>".$task['cantidad_unidades']."<br />(".$task['cantidad_ingresada'].")</td>
                                <td class='outcome'>$ ".number_format($task['price'], 0, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($task['total'], 0, ',', '.')."</td>
                                <td>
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
                                <td></td>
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