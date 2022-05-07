﻿<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PayrollViews extends View {

    public static function form_liquidate($path, $date_ini, $date_end, $liquidation_resume, $actions) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_liquidate' method='POST' action='$path/liquidate'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Generar nómina
                        </span>
                        <br /><label>Periodo</label>
                        <input type='date' id='date_ini' name='date_ini' value='".$date_ini."' />
                        <input type='date' id='date_end' name='date_end' value='".$date_end."' />
                        <button name='action' value='SEARCH' title='Buscar planillas'><i class='fas fa-search button search'></i></button>
                        <div style='height:calc(100% - 145px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th style='vertical-align:middle; text-align:center;'><input id='check_all' type='checkbox' checked/></th>
                                        <th>Periodo</th>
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
                                        <td style='vertical-align:middle; text-align:center;'><input type='checkbox' name='worker_ids[]' value='".$liquidation['worker_id']."' checked /></td>
                                        <td>".$liquidation['date_from']."<br />".$liquidation['date_to']."</td>
                                        <td>".$liquidation['document_type']." ".$liquidation['document_number']."<br />".$liquidation['worker_id']." - ".$liquidation['name']."</td>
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
                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function view_payroll($path, $payroll, $payroll_resume, $actions) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_liquidate' method='POST' action='$path'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Resumen de n&oacute;mina
                        </span>
                        <div style='height:calc(100% - 50px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th style='vertical-align:middle; text-align:center;'><input id='check_all' type='checkbox' checked/></th>
                                        <th>Periodo</th>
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
        if ($payroll_resume!=null && count($payroll_resume)>0) {
            foreach ($payroll_resume as $payroll) {
                $total_earnings += $payroll['earnings'];
                $total_deductions += $payroll['deductions'];
                $total_other_earnings += $payroll['other_earnings'];
                $net_total += $payroll['net_total'];
                parent::$html .= "
                                    <tr>
                                        <td style='vertical-align:middle; text-align:center;'><input type='checkbox' name='worker_ids[]' value='".$payroll['worker_id']."' checked /></td>
                                        <td>".$payroll['date_from']."<br />".$payroll['date_to']."</td>
                                        <td>".$payroll['document_type']." ".$payroll['document_number']."<br />".$payroll['worker_id']." - ".$payroll['name']."</td>
                                        <td class='income'>$ ".number_format($payroll['earnings'], 2, ',', '.')."</td>
                                        <td class='outcome'>$ ".number_format($payroll['deductions'], 2, ',', '.')."</td>
                ";

                if (intval($payroll['other_earnings'])<0) {
                    parent::$html .= "
                                        <td class='outcome'>$ ".number_format($payroll['other_earnings'], 2, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                        <td class='income'>$ ".number_format($payroll['other_earnings'], 2, ',', '.')."</td>
                    ";
                }

                parent::$html .= "
                ";

                if (intval($payroll['net_total'])<0) {
                    parent::$html .= "
                                        <td class='outcome'>$ ".number_format($payroll['net_total'], 2, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                        <td class='income'>$ ".number_format($payroll['net_total'], 2, ',', '.')."</td>
                    ";
                }

                parent::$html .= "
                                        <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($payroll['status'], $action['if_status']) && $action['type']=='card') {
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
                    </form>
                </div>
        ";
    }

    public static function form_settings($path, $payroll_parameters) {
        parent::$html .= "
                <div id='form_settings' class='form-action'>
                    <form method='POST' action='$path/settings'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Configurar parámetros de nómina
                        </span>
                        <fieldset>
                            <legend>Nuevo parámetro</legend>
                            <br /><label>Descripción</label>
                            <input type='text' name='parameter_description' size='50' />
                            <br /><label>Tipo</label>
                            <select name='modifier'>
                                <option value='-1'>Descuento</option>
                                <option value='1'>Incremento</option>
                            </select>
                            <br /><label>Valor</label>
                            <input type='number' name='value' step='0.1' min='0.1' max='99999999' value='0' />
                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>
                        <fieldset>
                            <legend>Parámetros</legend>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Descripción</th>
                                        <th class='quantity'>Valor</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($payroll_parameters!=null && count($payroll_parameters)>0) {
            foreach ($payroll_parameters as $payroll_parameter) {
                parent::$html .= "
                                    <tr>
                                        <td>".$payroll_parameter['parameter_description']."</td>
                ";

                if (intval($payroll_parameter['modifier'])>0) {
                    parent::$html .= "
                                        <td class='income'>$ ".number_format($payroll_parameter['modifier']*$payroll_parameter['value'], 0, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                        <td class='outcome'>$ ".number_format($payroll_parameter['modifier']*$payroll_parameter['value'], 0, ',', '.')."</td>
                    ";
                }

                parent::$html .= "
                                    </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                                <tfoot>
                                </tfoot>
                            </table>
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
        $options = array('*'=>'-Cualquier estado-', '4'=>'Abierto', '5'=>'Cerrado');
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_payrolls($path, $payrolls, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Desde</th>
                                <th>Hasta</th>
                                <th>Pagos<br/>Total</th>
                                <th>Report&oacute;<br/>Fecha</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
        ";
        if ($payrolls!=null) {
            foreach ($payrolls as $payroll) {
                parent::$html .= "
                            <tr>
                                <td>".$payroll['payroll_id']."</td>
                                <td>".$payroll['date_ini']."</td>
                                <td>".$payroll['date_end']."</td>
                                <td>".$payroll['workers']."<br/><span class='quantity income'>$ ".number_format($payroll['total'], 0, ',', '.')."</span></td>
                                <td>".$payroll['name']."<br/>".$payroll['creation_date']."</td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($payroll['status'], $action['if_status']) && $action['type']=='table') {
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
                    </table>
                </div>
        ";
    }
}
?>