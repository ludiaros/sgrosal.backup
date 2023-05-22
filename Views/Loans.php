<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class LoansViews extends View {

    public static function form_add_loan($path, $workers, $periods) {
        parent::$html .= "
                <div id='form_add_loan' class='form-action'>
                    <form method='POST' action='$path/add' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Registrar préstamo
                        </span>

                        <fieldset>
                            <legend>Resumen</legend>

                            <br /><label>Fecha</label>
                            <input type='date' id='loan_date' name='loan_date' value='".date('Y-m-d')."' required />

                            <br /><label>Recibe</label>
                            <span class='select search' id='workers'>
                                <div class='select-title'>
                                    <input type='hidden' id='worker_id' name='worker_id' value='' />
                                    <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione vinculado...' required />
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

                            <br /><label>Cantidad prestada</label>
                            <input type='number' id='quantity' name='quantity' min='50000' max='10000000' step='50' placeholder='Valor...' value='200000' required />

                            <br /><label>Tasa de interés</label>
                            <input type='number' id='interest' name='interest' min='0.01' max='100' step='0.01' placeholder='interés...' value='1' required /> <label>%</label>

                            <br /><label>Cuotas</label>
                            <input type='number' id='fees' name='fees' min='1' max='24' placeholder='Cuotas...' value='4' required /> <span>de</span> <span id='fee'>$ 0</span>

                            <br /><label>Periodo de pago</label>
                            <select id='period' name='period'>
        ";
        foreach ($periods as $period) {
            parent::$html .= "
                                <option value='".$period['period_id']."'>".$period['period_description']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label>Observaciones</label>
                            <textarea name='observations' placeholder='Observaciones adicionales...' cols='50'></textarea>

                            <span class='actions'>
                                <button name='action' value='CREATE' title='Crear'><i class='fas fa-plus button create'></i></button>
                                <button name='action' value='PRINT' title='Imprimir'><i class='fas fa-print button print'></i></button>
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Amortización</legend>
                            <div style='height:34em; overflow-y:scroll;'>
                                <table class='data' id='payments'>
                                    <thead>
                                        <tr>
                                            <th>Fecha pago<br/>Fecha límite</th>
                                            <th class='quantity'>Cuota</th>
                                            <th class='quantity'>Interés<br/>Capital</th>
                                            <th class='quantity'>Saldo</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_view_loan($path, $loan, $periods, $payments) {
        parent::$html .= "
                <div id='form_view_loan' class='form-action'>
                    <form method='POST' action='$path/view' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Ver préstamo
                        </span>

                        <fieldset>
                            <legend>Resumen</legend>

                            <br /><label>Fecha</label>
                            <input type='date' value='".$loan['loan_date']."' disabled />

                            <br /><label>Recibe</label>
                            <input type='text' size='50' value='[".$loan['document_type']." ".$loan['document_number']."] ".$loan['name']."' disabled />

                            <br /><label>Cantidad prestada</label>
                            <input type='text' size='10' value='$ ".number_format($loan['quantity'], 0, ',', '.')."' disabled />

                            <br /><label>Tasa de interés</label>
                            <input type='text' size='20' value='".$loan['interest']." % ".$periods[$loan['period']]['period_description']."' disabled />

                            <br /><label>Cuotas</label>
                            <input type='text' size='30' value='".$loan['fees']." cuotas de $ ".number_format($loan['fee'], 0, ',', '.')."' disabled />

                            <br /><label>Observaciones</label>
                            <textarea name='observations' placeholder='Observaciones adicionales...' cols='50' disabled>".$loan['observations']."</textarea>
                        </fieldset>

                        <fieldset>
                            <legend>Pagos</legend>

                            <div style='height:34em; overflow-y:scroll;'>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Reportó</th>
                                            <th>Fecha pago<br/>Fecha límite</th>
                                            <th class='quantity'>Recibido<br/>Cuota</th>
                                            <th class='quantity'>Interés<br/>Capital</th>
                                            <th class='quantity'>Saldo<br/>Mora</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        foreach ($payments as $payment) {
            parent::$html .= "
                                        <tr class='".$payment['class']."'>
                                            <td style='text-align:center;'><h1 class='status ".$payment['class']."' title='".$payment['title']."'><i class='fas ".$payment['icon']."'></i></h1></td>
                                            <td class='users'>
                                                <span title='Ingresado: ".$payment['update_date']."'>".$payment['updated_by']."</span>
                                            </td>
                                            <td>
                                                ".$payment['payment_date']."
                                                <br/>
                                                ".$payment['due_date']."
                                            </td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['received'], 0, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['expected'], 0, ',', '.')."
                                            </td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['interest'], 2, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['capital'], 2, ',', '.')."
                                            </td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['balance'], 2, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['penalty'], 2, ',', '.')."
                                            </td>
                                            <td></td>
                                        </tr>
            ";
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_update_payment($path, $loan, $payments) {

        $payment = $payments[0];

        parent::$html .= "
                <div id='form_update_payment' class='form-action'>
                    <form method='POST' action='$path/payment'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar pago
                        </span>
                        <input type='hidden' name='payment_id' value='".$payment['payment_id']."' />
                        <input type='hidden' name='loan_id' value='".$loan['loan_id']."' />

                        <fieldset>
                            <legend>Nuevo pago</legend>

                            <br /><label>Deudor</label>
                            <input type='text' size='50' value='".$loan['name']."' readonly />

                            <br /><label>Préstamo</label>
                            <input type='text' size='30' value='$ ".number_format($loan['quantity'], 0, ',', '.')." al ".$loan['interest']." % en ".$loan['fees']." cuotas' readonly />

                            <br /><label>Fecha esperada</label>
                            <input type='date' value='".$payment['due_date']."' readonly />

                            <br /><label>Fecha de pago</label>
                            <input type='date' name='payment_date' min='".date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'))."' max='".date('Y-m-d')."' value='".date('Y-m-d')."' />

                            <br /><label>Pago recibido</label>
                            <input type='number' name='received' min='1' max='999999999' step='1' value='".($payment['expected']+$payment['penalty'])."' required />
                            de
                            <span class='quantity'>$ ".number_format($payment['expected'], 0, ',', '.')."</span>
                            ".($payment['penalty']>0 ? "<span class='quantity outcome'> (+ $ ".number_format($payment['penalty'], 0, ',', '.').")</span>" : "")."

                            <br /><label>Observaciones</label>
                            <textarea name='observations' placeholder='Observaciones...' cols='50'></textarea>
        ";
        if ($payment['received']==0) {
            parent::$html .= "
                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>
            ";
        }
        parent::$html .= "
                        </fieldset>

                        <fieldset>
                            <legend>Pagos</legend>

                            <div style='height:34em; overflow-y:scroll;'>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>ID</th>
                                            <th>Reportó</th>
                                            <th>Fecha pago<br/>Fecha límite</th>
                                            <th class='quantity'>Recibido<br/>Cuota</th>
                                            <th class='quantity'>Interés<br/>Capital</th>
                                            <th class='quantity'>Saldo<br/>Mora</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        foreach ($payments as $payment) {
            parent::$html .= "
                                        <tr class='".$payment['class']."'>
                                            <td></td>
                                            <td>".$payment['payment_id']."</td>
                                            <td class='users'>
                                                <span title='Ingresado: ".$payment['update_date']."'>".$payment['updated_by']."</span>
                                            </td>
                                            <td>
                                                ".$payment['payment_date']."
                                                <br/>
                                                ".$payment['due_date']."
                                            </td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['received'], 0, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['expected'], 0, ',', '.')."
                                            </td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['interest'], 2, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['capital'], 2, ',', '.')."
                                            </td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['balance'], 2, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['penalty'], 2, ',', '.')."
                                            </td>
                                            <td></td>
                                        </tr>
            ";
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_view_ticket($path, $loan) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_ticket' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver ticket
                        </span>
                        <div class='printable'>
                            <br/>S.G. ROSAL
                            <br/>NIT.
                            <br/>Tel.
                            <br/>
                            <br/>".($loan['income']>0 ? 'INGRESO' : 'EGRESO')." DE CAJA Nro. ".$loan['loan_id']."
                            <br/><label class='small'>Fecha: </label>".$loan['loan_date']."
                            <br/>
                            <br/>".($loan['income']>0 ? 'RECIBIMOS DE:' : 'ENTREGAMOS A:')."
                            <br/><label class='small'>Nro. Doc.: </label>".$loan['document_type']." ".$loan['document_number']."
                            <br/><label class='small'>Nombre: </label>".$loan['requested_by']."
                            <br/><label class='small'>Te&eacute;fono: </label>".$loan['phone']."
                            <br/><label class='small'>C. Costos: </label>".$loan['department_name']."
                            <br/>
                            <br/>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Desc.</th>
                                        <th class='quantity'>Valor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            ".$loan['category_description']."
                                            ".($loan['details']!='' ? '<br/>'.$loan['details'] : '')."
                                        </td>
                                        <td class='quantity'>$ ".number_format($loan['income']>0 ? $loan['income'] : $loan['outcome'], 0, ',', '.')."</td>
                                    </tr>
                                </tbody>
                            </table>
                            <br/>
                            <br/>
                            <table class='data no-line'>
                                <thead>
                                    <tr>
                                        <th class='centered'>Elabor&oacute;</th>
                                        <th class='centered'>".($loan['income']>0 ? 'Entreg&oacute;' : 'Recibi&oacute;')."</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><br/><br/><br/><br/></td>
                                        <td><br/><br/><br/><br/></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
                        <input type='text' name='keyword' size='20' placeholder='Tipo/Motivo...' value='".$filter['keyword']."' />
                        <input type='text' name='worker' size='30' placeholder='Recibi&oacute;/Entreg&oacute;...' value='".$filter['worker']."' />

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
                            <button name='action' value='SEARCH' title='Filter loan'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_loans($path, $loans, $periods, $totals, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Reportó</th>
                                <th>Fecha<br/>Empleado</th>
                                <th>Interés - Periodo<br/>Cuota</th>
                                <th>Último pago</th>
                                <th class='quantity'>Intereses<br/>Mora</th>
                                <th class='quantity'>Cantidad</th>
                                <th class='quantity'>Abonos</th>
                                <th class='quantity'>Saldo</th>
                                <th class='actions'></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($loans!=null) {
            foreach ($loans as $loan) {
                parent::$html .= "
                            <tr class='".$loan['class']."'>
                                <td style='text-align:center;'><h1 class='status ".$loan['class']."' title='".$loan['title']."'><i class='fas ".$loan['icon']."'></i></h1></td>
                                <td class='users'>
                                    <span title='Ingresado: ".$loan['creation_date']."'>".$loan['created_by']."</span>
                                </td>
                                <td>
                                    ".$loan['loan_date']."
                                    <br/>
                                    <span class='md' title='".$loan['name']."'>".$loan['name']."</span>
                                </td>
                                <td>
                                    <span class='quantity'>".$loan['interest']." %</span> - ".$periods[$loan['period']]['period_description']."
                                    <br/>
                                    <span class='quantity'>$ ".number_format($loan['fee'], 0, ',', '.')."</span>
                                </td>
                                <td>
                ";
                if ($loan['received']>0) {
                    parent::$html .= "
                                    ".$loan['payment_date']."
                                    <br/>
                                    <span class='quantity ".($loan['received']<$loan['expected'] ? 'outcome' : 'income')."'>$ ".number_format($loan['received'], 0, ',', '.')."</span>
                                    <span>&nbsp;/&nbsp;</span>
                                    <span class='quantity'>$ ".number_format($loan['expected'], 0, ',', '.')."</span>
                    ";
                }
                parent::$html .= "
                                </td>
                                <td class='quantity'>
                                    $ ".number_format($loan['interests'], 2, ',', '.')."
                                    <br/>
                                    $ ".number_format($loan['penalties'], 2, ',', '.')."
                                </td>
                                <td class='outcome'>$ ".number_format($loan['quantity'], 0, ',', '.')."</td>
                                <td class='income'>$ ".number_format($loan['paid'], 0, ',', '.')."</td>
                                <td class='".($loan['paid']<$loan['quantity'] ? 'outcome' : 'income')."'>$ ".number_format($loan['paid']-$loan['quantity'], 0, ',', '.')."</td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($loan['status'], $action['if_status']) && $action['type']=='table') {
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
                                <td class='totals'>TOTAL</td>
                                <td class='totals'>$ ".number_format($totals['revenue'], 0, ',', '.')."</td>
                                <td class='totals outcome'>$ ".number_format($totals['quantity'], 0, ',', '.')."</td>
                                <td class='totals income'>$ ".number_format($totals['paid'], 0, ',', '.')."</td>
                                <td class='totals ".($totals['paid']<$totals['quantity'] ? 'outcome' : 'income')."'>$ ".number_format($totals['paid']-$totals['quantity'], 0, ',', '.')."</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }
}
?>
