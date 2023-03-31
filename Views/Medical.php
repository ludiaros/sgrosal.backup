<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class MedicalViews extends View {

    public static function form_add_medical_report($path, $workers) {
        parent::$html .= "
                <div id='form_add_medical_report' class='form-action'>
                    <form method='POST' action='$path/add' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Reportar incapacidad
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <br /><label class='obligatory'>Trabajador</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' />
                                <input id='worker_id_visible' type='text' size='55' placeholder='Seleccione trabajador...' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                <span class='worker_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."] ".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label class='obligatory'>Duraci&oacute;n</label>
                        <input type='date' name='start_date' />
                        <input type='number' name='days' min='1' max='999' value='1' onclick='this.select()' />
                        <label>Días</label>

                        <br /><label class='obligatory'>Diagn&oacute;stico</label>
                        <select name='event_type'>
                            <option>A.T.</option>
                            <option>E.G.</option>
                        </select>
                        <input type='text' name='diagnosis_code' size='10' placeholder='C&oacute;digo...' />
                        <input type='text' name='diagnosis_description' size='50' placeholder='Descripci&oacute;n...' />

                        <br /><label>Observaciones</label>
                        <textarea name='observations' placeholder='Observaciones...' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_medical_report($path, $medical_report) {
        parent::$html .= "
                <div id='form_editar_medical_report' class='form-action'>
                    <form method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Editar incapacidad
                        </span>

                        <input type='hidden' name='report_id' value='".$medical_report['report_id']."' />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$medical_report['document_type']." ".$medical_report['document_number']."] ".$medical_report['name']."' disabled />

                        <br /><label>Tiempo</label>
                        <input type='date' name='start_date' value=".$medical_report['start_date']." disabled />
                        <input type='date' name='end_date' value=".$medical_report['end_date']." disabled />

                        <br /><label>Diagn&oacute;stico</label>
                        <input type='text' size='50' value='".$medical_report['event_type']." [".$medical_report['diagnosis_code']."] - ".$medical_report['diagnosis_description']."' disabled />

        ";
        if ($medical_report['tracking_code']=='') {
            parent::$html .= "

                        <br /><label>Radicar?</label>
                        <input type='checkbox' name='status' value='26' />
                        <input type='text' name='tracking_code' size='25' placeholder='Número de radicado...' />
            ";
        }
        else {
            parent::$html .= "

                        <br /><label># Radicado</label>
                        <input type='hidden' name='status' value='".$medical_report['status']."' />
                        <input type='text' name='tracking_code' size='25' value='".$medical_report['tracking_code']."' readonly />
            ";
        }

        parent::$html .= "

                        <br /><label>Observaciones</label>
                        <textarea name='observations' cols='50'>".$medical_report['observations'].", </textarea>

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Abrir'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_medical_report($path, $medical_report) {
        parent::$html .= "
                <div id='form_add_medical_report' class='form-action'>
                    <form method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Ver incapacidad
                        </span>

                        <br /><label>Fecha de registro</label>
                        <input type='text' size='25' value='".$medical_report['creation_date']."' disabled />

                        <br /><label>Fecha de labor</label>
                        <input type='text' size='15' value='".$medical_report['day']."' disabled />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$medical_report['document_type']." ".$medical_report['document_number']."] ".$medical_report['name']."' disabled />

                        <br /><label>Labor</label>
                        <input type='text' size='50' value='[".$medical_report['internal_code']."] ".$medical_report['job_description']."' disabled />

                        <br /><label>Planta</label>
                        <input type='text' size='50' value='".$medical_report['common_name']." <<".$medical_report['scientific_name'].">>' disabled />

                        <br /><label>Seccion - Lote - Mesa</label>
                        <input type='text' size='15' value='".$medical_report['seccion']." - ".$medical_report['lote']." - ".$medical_report['mesa']."' disabled />

                        <br /><label>Cantidad</label>
                        <input type='text' size='50' value='".$medical_report['cantidad_ingresada']." = ".$medical_report['cantidad_unidades']."' disabled />

                        <br /><label>Precio unidad</label>
                        <input type='text' size='15' value='$ ".number_format($medical_report['price'], 2, ',', '.')."' disabled />

                        <br /><label>Total a pagar</label>
                        <input type='text' size='25' value='$ ".number_format($medical_report['cantidad_unidades']*$medical_report['price'], 2, ',', '.')."' disabled />

                        <br /><label>Observaciones</label>
                        <textarea cols='50' disabled>".$medical_report['observations']."</textarea>
                    </form>
                </div>
        ";
    }

    public static function form_payment_record($path, $actions, $epss, $payments) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_payment_record' method='POST' action='$path/payments'>

                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Registrar pago de las EPS
                        </span>

                        <fieldset class='width35 left'>
                            <legend>Nueva pago</legend>

                            <br /><label>Fecha</label>
                            <input type='date' name='date' value='".date('Y-m-d')."' />

                            <br /><label>EPS</label>
                            <select name='eps'>
        ";
        foreach ($epss as $eps) {
            parent::$html .= "
                                <option>".$eps['eps']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label>C&oacute;digo seguimiento</label>
                            <input type='text' name='tracking_code' size='20' />

                            <br /><label>Valor pagado</label>
                            <input type='number' name='payment' step='0.1' min='0.1' max='99999999' value='0' />

                            <br /><label>Observaciones</label>
                            <textarea name='observations' cols='25'></textarea>

                            <span class='actions'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='form') {
                parent::$html .= "
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset class='width65 right'>
                            <legend>Labores</legend>

                            <div style='height:calc(100% - 5px); overflow:auto;'>
                                <table class='data' id='payment-records'>
                                    <thead>
                                        <tr>
                                            <th>Empleado</th>
                                            <th>Inicio<br/>Tiempo</th>
                                            <th>EPS<br/>Radicado</th>
                                            <th class='quantity'>Pendiente<br/>Total</th>
                                            <th class='centered'>Pagos</th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        $last_eps = '';
        if ($payments!=null && count($payments)>0) {
            foreach ($payments as $payment) {
                if ($payment['eps']!==$last_eps) {
                    parent::$html .= "
                                        <tr style='border-top:5px solid silver;'>
                    ";
                }
                else {
                    parent::$html .= "
                                        <tr>
                    ";
                }
                $last_eps = $payment['eps'];
                parent::$html .= "
                                            <td>C.C. ".$payment['document_number']."<br/><span>".$payment['name']."</span></td>
                                            <td>".$payment['start_date']."<br/>".$payment['days']." D&iacute;as</td>
                                            <td>".$payment['eps']."<br/>".$payment['tracking_code']."</td>
                                            <td class='quantity'>$ ".number_format($payment['pending'], 0, ',', '.')."<br/>$ ".number_format($payment['value'], 0, ',', '.')."</td>
                                            <td>
                                                <span class='select search' id='payments'>
                                                    <div class='select-title'>
                                                        <input type='hidden' id='payment_id' name='payment_id' value='' />
                                                        <input id='payment_id_visible' type='text' size='50' placeholder='Seleccione pago...' />
                                                    </div>

                                                    <div class='select-content'>
                ";
                if ($payment['eps_payments']!="") {
                    foreach (explode('!', $payment['eps_payments']) as $unassigned_payment) {
                        $unassigned_payment = explode('|', $unassigned_payment);
                        parent::$html .= "
                                                        <span>
                                                            [".$unassigned_payment[1]."]
                                                            ".$unassigned_payment[2]."
                                                            - ".$unassigned_payment[3]."
                                                            <br/>
                        ";
                        if ($unassigned_payment[5]<($payment['pending']-1)) {
                            parent::$html .= "
                                                            $ ".number_format($unassigned_payment[5], 0, ',', '.')."
                                                            de
                                                            $ ".number_format($unassigned_payment[4], 0, ',', '.')."
                            ";
                        }
                        else {
                            parent::$html .= "
                                                            $ ".number_format($unassigned_payment[5], 0, ',', '.')."
                                                            de
                                                            $ ".number_format($unassigned_payment[4], 0, ',', '.')."
                            ";
                        }
                        parent::$html .= "
                                                        </span>
                                                    </div>
                                                </span>
                        ";
                    }
                }
                /*if ($payment['eps_payments']!="") {
                    foreach (explode('!', $payment['eps_payments']) as $unassigned_payment) {
                        $unassigned_payment = explode('|', $unassigned_payment);
                        parent::$html .= "
                                                <div class='payment'>
                                                    <span>
                                                        [".$unassigned_payment[1]."]
                                                        ".$unassigned_payment[2]."
                                                        - ".$unassigned_payment[3]."
                                                        <br/>
                                                        <span style='padding-right:0.25em;'>Disp.: </span>
                        ";
                        if ($unassigned_payment[5]<($payment['pending']-1)) {
                            parent::$html .= "
                                                        <span class='quantity outcome'>$ ".number_format($unassigned_payment[5], 0, ',', '.')."</span>
                            ";
                        }
                        else {
                            parent::$html .= "
                                                        <span class='quantity income'>$ ".number_format($unassigned_payment[5], 0, ',', '.')."</span>
                            ";
                        }
                        parent::$html .= "
                                                        <span style='padding:0 0.25em;'> de </span>
                                                        <span class='quantity'>$ ".number_format($unassigned_payment[4], 0, ',', '.')."</span>
                                                    </span>
                        ";
                        foreach ($actions as $action) {
                            if ($action['type']=='table') {
                                parent::$html .= "
                                                <a href='$path/pay/".$payment['report_id']."/".$unassigned_payment[0]."'>
                                                    <i class='fas fa-money-bill-transfer action big pay'></i>
                                                </a>
                                ";
                            }
                        }
                        parent::$html .= "
                                                </div>
                        ";
                    }
                }*/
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
/*
    public static function form_payment_record($path, $actions, $epss, $payments) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_payment_record' method='POST' action='$path/payments'>

                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Registrar pago de las EPS
                        </span>

                        <fieldset style='height:calc(100% - 43px); min-width:calc(30% - 10px);'>
                            <legend>Nueva pago</legend>

                            <br /><label>Fecha</label>
                            <input type='date' name='date' value='".date('Y-m-d')."' />

                            <br /><label>EPS</label>
                            <select name='eps'>
        ";
        foreach ($epss as $eps) {
            parent::$html .= "
                                <option>".$eps['eps']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label>C&oacute;digo seguimiento</label>
                            <input type='text' name='tracking_code' size='20' />

                            <br /><label>Valor pagado</label>
                            <input type='number' name='payment' step='0.1' min='0.1' max='99999999' value='0' />

                            <br /><label>Observaciones</label>
                            <textarea name='observations' cols='25'></textarea>

                            <span class='actions'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='form') {
                parent::$html .= "
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset style='height:calc(100% - 43px); float:right; min-width:calc(70% - 10px);'>
                            <legend>Labores</legend>

                            <div style='height:calc(100% - 5px); overflow:auto;'>
                                <table class='data' id='payment-records'>
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>EPS<br/>Referencia</th>
                                            <th class='quantity'>Pago<br/>Sin asignar</th>
                                            <th class='centered'>Pendientes</th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($payments!=null && count($payments)>0) {
            foreach ($payments as $payment) {
                parent::$html .= "
                                        <tr>
                                            <td>".$payment['date']."</td>
                                            <td>".$payment['eps']."<br/>".$payment['tracking_code']."</td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['payment'], 0, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['unassigned'], 0, ',', '.')."
                                            </td>
                                            <td class='centered'>
                ";
                if ($payment['pending']!="") {
                    foreach (explode('!', $payment['pending']) as $pending_payment) {
                        $pending_payment = explode('|', $pending_payment);
                        parent::$html .= "
                                                <div style='float:left; width:100%; clear:both; border-bottom:1px solid silver;'>
                                                    <span style='width:6em; padding:0.25em;'>[".$pending_payment[1]."]</span>
                                                    <span style='width:15em; padding:0.25em; text-align:left;'>".$pending_payment[2]."</span>
                                                    <span style='width:7.5em; padding:5px; text-align:right;'>$ ".number_format($pending_payment[3], 2, ',', '.')."</span>
                        ";
                        foreach ($actions as $action) {
                            if ($action['type']=='table') {
                                if (in_array($pending_payment[4], $action['if_status'])) {
                                    parent::$html .= "
                                                        <a href='$path/pay/".$payment['payment_id']."/".$pending_payment[0]."'>
                                                            <i class='fas fa-money-check-alt action toggle on'></i>
                                                        </a>
                                                    <br/>
                                    ";
                                }
                                else {
                                    parent::$html .= "
                                                        <a>
                                                            <i class='fas fa-money-check-alt action toggle off'></i>
                                                        </a>
                                                    <br/>
                                    ";
                                }
                            }
                        }
                        parent::$html .= "
                                                </div>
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
*/
    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />
                        <input type='text' size='20' name='worker' placeholder='ID/Nombre trabajador' value='".$filter['worker']."' />
                        <input type='text' size='20' name='eps_arl' placeholder='EPS/ARL' value='".$filter['eps_arl']."' />

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Tipo...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['event_types'] as $key=>$event) {
            if (in_array($key, $filter['event_type'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='event_type[]' value='".$key."' checked='checked' />
                                    ".$event."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='event_type[]' value='".$key."' />
                                    ".$event."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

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
                                <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter medical_report'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_medical_reports($path, $role, $medical_reports, $totals, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>

                                <!--
                                <th>Report&oacute;<br/>Fecha</th>
                                -->

                                <th>Empleado</th>
                                <th>Diagn&oacute;stico</th>
                                <th>Desde<br/>Hasta</th>
                                <th>EPS<br/>Radicado</th>
                                <th>D&iacute;as EMP.<br/>Valor</th>
                                <th>D&iacute;as EPS<br/>Valor [Recibido]</th>
                                <th>Observaciones</th>        ";
        if ($role=='ssgt') {
            parent::$html .= "
                                <th>Nro. Incapacidad<br/>Nombre m&eacute;dico</th>
            ";
        }
        else {
            parent::$html .= "
                                <th>Consecutivo</th>
            ";
        }
        parent::$html .= "
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($medical_reports!=null) {
            foreach ($medical_reports as $medical_report) {
                parent::$html .= "
                            <tr>
                                <td style='text-align:center;'><h1 class='status ".$medical_report['class']."' title='".$medical_report['title']."'><i class='fas ".$medical_report['icon']."'></i></h1></td>

                                <!--
                                <td>".$medical_report['username']."<br/>".$medical_report['creation_date']."</td>
                                -->

                                <td>".$medical_report['document_type']." ".$medical_report['document_number']."<br/>".$medical_report['name']."</td>
                                <td>
                                    ".$medical_report['event_type']." [".$medical_report['diagnosis_code']."]
                                    <br/>
                                    <span style='max-width:25em;' title='".$medical_report['diagnosis_description']."'>".$medical_report['diagnosis_description']."</span>
                                </td>
                                <td>".$medical_report['start_date']."<br/>".$medical_report['end_date']."</td>
                                <td>
                                    ".$medical_report['eps']."
                                    <br/>
                ";
                if ($medical_report['tracking_code']!='') {
                    parent::$html .= "
                                    ".$medical_report['tracking_code']."
                    ";
                }
                else {
                    parent::$html .= "
                                    <form method='POST' action='$path/radicar'>
                                        <input type='hidden' name='report_id' value='".$medical_report['report_id']."' />
                                        <input type='hidden' name='observations' />
                                        <input type='text' name='tracking_code' size='5' value='' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                    ";
                }
                parent::$html .= "
                                </td>
                                <td>

                ";
                if ($medical_report['payroll_days']>0) {
                    parent::$html .= "
                                    ".$medical_report['payroll_days']." D&iacute;as
                                    <br/>
                                    <span class='quantity'>$ ".number_format($medical_report['payroll'], 2, ',', '.')."</span>

                    ";
                }
                parent::$html .= "
                                </td>
                                <td>

                ";
                if ($medical_report['eps_days']>0) {
                    parent::$html .= "
                                    ".$medical_report['eps_days']." D&iacute;as
                                    <br/>
                                    <span class='quantity'>$ ".number_format($medical_report['value'], 2, ',', '.')."</span>

                    ";
                    if (abs($medical_report['payment']-$medical_report['value'])<1) {
                        parent::$html .= "
                                    <span class='quantity income'>&nbsp;[$ ".number_format($medical_report['payment'], 2, ',', '.')."]</span>
                        ";
                    }
                    else {
                        parent::$html .= "
                                    <span class='quantity outcome'>&nbsp;[$ ".number_format($medical_report['payment'], 2, ',', '.')."]</span>
                        ";
                    }
                }
                parent::$html .= "
                                </td>
                                <td>".$medical_report['observations']."</td>
                                <td>
                ";
                if ($role=='ssgt') {
                    parent::$html .= "
                                    <form method='POST' action='$path/document'>
                                        <input type='hidden' name='report_id' value='".$medical_report['report_id']."' />
                                        <input type='text' name='document_code' size='10' placeholder='# Referencia' value='".$medical_report['document_code']."' />
                                        <br/>
                                        <input type='text' name='medic_name' size='25' placeholder='Nombre m&eacute;dico' value='".$medical_report['medic_name']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                    ";
                }
                else {
                    if ($medical_report['internal_reference']!='') {
                        parent::$html .= "
                                    ".$medical_report['internal_reference']."
                        ";
                    }
                    else {
                        parent::$html .= "
                                    <form method='POST' action='$path/register'>
                                        <input type='hidden' name='report_id' value='".$medical_report['report_id']."' />
                                        <input type='text' name='internal_reference' size='5' value='".$medical_report['internal_reference']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                        ";
                    }
                }
                parent::$html .= "
                                </td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($medical_report['status'], $action['if_status']) && $action['type']=='card') {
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
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>TOTAL</td>
                                <td style='white-space:nowrap;'>
                                    ".number_format($totals['payroll_days'], 0, ',', '.')." D&iacute;as
                                    <br/>
                                    $ ".number_format($totals['payroll_value'], 2, ',', '.')."
                                </td>
                                <td>
                                    ".number_format($totals['eps_days'], 0, ',', '.')." D&iacute;as
                                    <br/>
                                    $ ".number_format($totals['eps_value'], 2, ',', '.')."
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }
}
?>
