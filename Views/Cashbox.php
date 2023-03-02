<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class CashboxViews extends View {

    public static function form_add_initial_movement($path, $workers, $departments, $types, $categories) {
        parent::$html .= "
                <div id='form_add_movement' class='form-action'>
                    <form method='POST' action='$path/add' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Registrar movimiento de caja
                        </span>

                        <br /><label class='small'>Fecha</label>
                        <input type='date' name='movement_date' value='".date('Y-m-d')."' required />

                        <br /><label class='small'>Tipo/Motivo</label>
                        <select name='type_id'>
        ";
        foreach ($types as $type) {
            parent::$html .= "
                            <option value='".$type['type_id']."'>".$type['type_description']."</option>
            ";
        }
        parent::$html .= "
                        </select>
                        <select name='category_id'>
        ";
        foreach ($categories as $category) {
            parent::$html .= "
                            <option value='".$category['category_id']."'>".$category['category_description']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>&Aacute;rea</label>
                        <select id='department_id' name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                        </select>
                        <select id='cash_reg_id' name='cash_reg_id' style='display:none;'>
                            <option value='0'>GENERAL</option>
                            <option>1</option>
                            <option>2</option>
                            <option>3</option>
                            <option>PECES</option>
                            <option>REDES</option>
                        </select>

                        <br /><label class='small'>Recibe/Entrega</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' value='' />
                                <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' required />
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

                        <br /><label class='small'>Valor</label>
                        <input type='number' name='quantity' min='0' max='999999999' placeholder='Valor...' required />

                        <br /><label class='small'>Detalles</label>
                        <textarea name='details' placeholder='Detalles adicionales...' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Crear'><i class='fas fa-plus button create'></i></button>
                            <button name='action' value='PRINT' title='Imprimir'><i class='fas fa-print button print'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_add_movement($path, $movement, $workers, $departments, $types, $categories) {
        parent::$html .= "
                <div id='form_add_movement' class='form-action'>
                    <form method='POST' action='$path/movement' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Registrar movimiento de caja
                        </span>

                        <fieldset>
                            <legend>Datos</legend>
                            <br /><label class='small'>Referencia</label>
                            <input type='text' size='4' name='reference_id' value='".$movement['movement_id']."' readonly />
                            <input type='text' size='50' value='[".$movement['movement_date']."] ".$movement['category_description']."' readonly />

                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='movement_date' value='".date('Y-m-d')."' required />

                            <br /><label class='small'>Tipo/Motivo</label>
                            <select name='type_id'>
        ";
        foreach ($types as $type) {
            parent::$html .= "
                                <option value='".$type['type_id']."'>".$type['type_description']."</option>
            ";
        }
        parent::$html .= "
                            </select>
                            <select name='category_id'>
        ";
        foreach ($categories as $category) {
            parent::$html .= "
                                <option value='".$category['category_id']."'>".$category['category_description']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small'>&Aacute;rea</label>
                            <select id='department_id' name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                                <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                            </select>
                            <select id='cash_reg_id' name='cash_reg_id' style='display:none;'>
                                <option value='0'>GENERAL</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>PECES</option>
                                <option>REDES</option>
                            </select>

                            <br /><label class='small'>Recibe/Entrega</label>
                            <span class='select search' id='workers'>
                                <div class='select-title'>
                                    <input type='hidden' id='worker_id' name='worker_id' value='' />
                                    <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' required />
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

                            <br /><label class='small'>Valor</label>
                            <input type='number' name='quantity' min='0' max='999999999' placeholder='Valor...' required />

                            <br /><label class='small'>Detalles</label>
                            <textarea name='details' placeholder='Detalles adicionales...' cols='50'></textarea>
                        </fieldset>

                        <fieldset>
                            <legend>Factura (opcional)</legend>
                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='invoice_date' value='".$movement['movement_date']."' />

                            <br /><label class='small'>N&uacute;mero</label>
                            <input type='text' name='invoice_id' size='15' placeholder='N&uacute;mero de factura...' />

                            <br /><label class='small'>Proveedor</label>
                            <input type='text' name='supplier_id' size='15' placeholder='NIT proveedor...' />
                            <input type='text' name='supplier_name' size='40' placeholder='Nombre proveedor...' />

                            <br /><label class='small'>Contacto</label>
                            <input type='text' name='city' size='15' placeholder='Ciudad...' />
                            <input type='text' name='phone' size='10' placeholder='Tel&eacute;fono...' />
                            <input type='text' name='email' size='20' placeholder='Correo electr&oacute;nico...' />

                            <br /><label class='small'>Base grabable</label>
                            <input type='number' name='base_value' step='0.01' min='1' max='999999999' placeholder='Valor base...' />

                            <!--
                            <br /><label class='small'>Observaciones</label>
                            <textarea name='observations' placeholder='Observaciones...' cols='50'></textarea>
                            -->

                            <br /><label class='small top-align'>Impuestos</label>
                            <table class='data inline' id='invoice_taxes'>

                                <tbody>
                                    <tr>
                                        <td><input type='text' name='taxes[0][name]' size='20' placeholder='Otro (especificar)...' /></td>
                                        <td class='quantity'><input type='number' name='taxes[0][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[1][name]' size='20' value='IVA' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[1][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[2][name]' size='20' value='Impuesto consumo' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[2][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[3][name]' size='20' value='Retenci&oacute;n en la fuente' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[3][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[4][name]' size='20' value='ICA retenido' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[4][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[5][name]' size='20' value='IVA retenido' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[5][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Crear'><i class='fas fa-plus button create'></i></button>
                            <button name='action' value='PRINT' title='Imprimir'><i class='fas fa-print button print'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_movement($path, $movement, $reference, $linked, $invoices, $actions) {
        parent::$html .= "
                <div id='form_view_movement' class='form-action'>
                    <form method='POST' action='$path/view' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Ver movimiento de caja
                        </span>

                        <fieldset>
        ";
        if ($reference!=null) {
            parent::$html .= "
                            <br /><label class='small'>Referencia</label>
                            <input type='date' value='".$reference[0]['movement_date']."' readonly />
                            <br /><label class='small'></label>
                            <input type='text' size='45' value='".$reference[0]['category_description']." ($ ".number_format($reference[0]['outcome'], 0, ',', '.').")' readonly />
                            <br /><label class='small'></label>
                            <input type='text' size='45' value='[".$reference[0]['document_number']."] ".$reference[0]['requested_by']."' readonly />
            ";
        }
        parent::$html .= "
                            <br /><label class='small'>Fecha</label>
                            <input type='date' value='".$movement['movement_date']."' readonly />

                            <br /><label class='small'>Tipo/Motivo</label>
                            <input type='text' size='10' value='".$movement['type_description']."' readonly />
                            <input type='text' size='30' value='".$movement['category_description']."' readonly />

                            <br /><label class='small'>&Aacute;rea</label>
                            <input type='text' size='20' value='".$movement['department_name'].($movement['cash_reg_id']!='' ? " [".$movement['cash_reg_id']."]" : '')."' readonly />

                            <br /><label class='small'>Recibe/Entrega</label>
                            <input type='text' size='45' value='[".$movement['document_number']."] ".$movement['requested_by']."' readonly />

                            <br /><label class='small'>Valor</label>
                            <input type='text' size='15' value='$ ".number_format($movement['income']-$movement['outcome'], 2, ',', '.')."' readonly />

                            <br /><label class='small'>Detalles</label>
                            <textarea placeholder='Detalles adicionales...' cols='50' readonly>".$movement['details']."</textarea>
                        </fieldset>

                        <fieldset>
        ";
        if ($linked!=null) {
            $total = 0;
            $income = 0;
            $outcome = 0;
            parent::$html .= "
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>[ID] Descripci&oacute;n</th>
                                        <th>Detalles</th>
                                        <th class='quantity'>Ingreso</th>
                                        <th class='quantity'>Egreso</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
            ";
            foreach ($linked as $movement) {
                $total += abs($movement['income']-$movement['outcome']);
                $income += $movement['income'];
                $outcome += $movement['outcome'];
                parent::$html .= "
                                        <tr>
                                            <td><a href='$path/view/".$movement['movement_id']."'>[".$movement['movement_id']."] ".$movement['category_description']."</td>
                                            <td>".$movement['details']."</a></td>
                                            <td class='quantity income'>$ ".number_format($movement['income'], 2, ',', '.')."</td>
                                            <td class='quantity outcome'>$ ".number_format($movement['outcome'], 2, ',', '.')."</td>
                                            <td></td>
                                        </tr>
                ";
            }
            parent::$html .= "
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td class='right'>SUBTOTAL</td>
                                        <td class='quantity income'>$ ".number_format($income, 2, ',', '.')."</td>
                                        <td class='quantity outcome'>$ ".number_format($outcome, 2, ',', '.')."</td>
                                        <td></td>
                                    </tr>
                                    <tr class='subtotals'>
                                        <td></td>
                                        <td>TOTAL REPORTADO</td>
                                        <td class='centered' colspan='2'>$ ".number_format($total, 2, ',', '.')."</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
            ";
        }
        if ($invoices!=null) {
            parent::$html .= "
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Nro. Factura<br/>Fecha</th>
                                        <th>Proveedor</th>
                                        <th class='quantity'>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
            ";
            foreach ($invoices as $invoice) {
                if ($invoice['invoice_id']!='') {
                    parent::$html .= "
                                        <tr>
                                            <td>".$invoice['invoice_id']."<br/>".$invoice['invoice_date']."</td>
                                            <td title='Tel&eacute;fono: ".$invoice['phone']."\nEmail: ".$invoice['email']."\nCiudad: ".$invoice['city']."'>
                                                NIT. ".$invoice['supplier_id']."<br/>".$invoice['supplier_name']." <i class='fas fa-circle-info'></i>
                                            </td>
                                            <td class='quantity'>
                                                <span class='select'>
                                                    <div class='select-title'>$ ".number_format($invoice['total'], 0, ',', '.')."</div>
                                                    <div class='select-content'>
                                                        <div>
                                                            <span style='width:8em;'>Base grabable</span>$ ".number_format($invoice['base_value'], 2, ',', '.')."
                                                        </div>
                    ";
                    if ($invoice['tax_list']!='') {
                        foreach (explode('!', $invoice['tax_list']) as $tax) {
                            $tax = explode('|', $tax);
                            parent::$html .= "
                                                        <div>
                                                            <span style='width:8em;'>".$tax[0]."</span> $ ".number_format($tax[1], 2, ',', '.')."
                                                        </div>
                            ";
                        }
                    }
                    parent::$html .= "
                                                    </div>
                                                </span>
                                            </td>
                                            <td></td>
                                        </tr>
                    ";
                }
            }
            parent::$html .= "
                                </tbody>
                            </table>
            ";
        }
        parent::$html .= "
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_invoice($path, $movement_id, $invoices, $invoice) {
        parent::$html .= "
                <div id='form_add_invoice' class='form-action'>
                    <form method='POST' action='$path/invoice'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Anexar factura
                        </span>
                        <input type='hidden' name='movement_id' value='$movement_id' />

                        <fieldset>
                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='invoice_date' value='".($invoice!=null ? $invoice['invoice_date'] : '')."' required />

                            <br /><label class='small'>N&uacute;mero</label>
                            <input type='text' name='invoice_id' size='15' placeholder='N&uacute;mero de factura...' value='".($invoice!=null ? $invoice['invoice_date'] : '')."' required />

                            <br /><label class='small'>Proveedor</label>
                            <input type='text' name='supplier_id' size='15' placeholder='NIT proveedor...' value='".($invoice!=null ? $invoice['supplier_id'] : '')."' required />
                            <input type='text' name='supplier_name' size='40' placeholder='Nombre proveedor...' value='".($invoice!=null ? $invoice['supplier_name'] : '')."' required />

                            <br /><label class='small'>Contacto</label>
                            <input type='text' name='city' size='15' placeholder='Ciudad...' value='".($invoice!=null ? $invoice['city'] : '')."' />
                            <input type='text' name='phone' size='10' placeholder='Tel&eacute;fono...' value='".($invoice!=null ? $invoice['phone'] : '')."' />
                            <input type='text' name='email' size='20' placeholder='Correo electr&oacute;nico...' value='".($invoice!=null ? $invoice['email'] : '')."' />

                            <br /><label class='small'>Base grabable</label>
                            <input type='number' name='base_value' step='0.01' min='1' max='999999999' placeholder='Valor base...' value='".($invoice!=null ? $invoice['base_value'] : '')."' required />

                            <!--
                            <br /><label class='small'>Observaciones</label>
                            <textarea name='observations' placeholder='Observaciones...' cols='50'></textarea>
                            -->

                            <br /><label class='small top-align'>Impuestos</label>
                            <table class='data inline' id='invoice_taxes'>
                                <thead>
                                    <tr>
                                        <th>Concepto</th>
                                        <th class='quantity'>Valor</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td><input type='text' name='taxes[0][name]' size='20' placeholder='Otro (especificar)...' /></td>
                                        <td class='quantity'><input type='number' name='taxes[0][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[1][name]' size='20' value='IVA' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[1][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[2][name]' size='20' value='Impuesto consumo' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[2][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[3][name]' size='20' value='Retenci&oacute;n en la fuente' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[3][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[4][name]' size='20' value='ICA retenido' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[4][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[5][name]' size='20' value='IVA retenido' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[5][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                </tbody>
                            </table>

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Nro. Factura<br/>Fecha</th>
                                        <th>Proveedor</th>
                                        <th class='quantity'>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($invoices!=null) {
            foreach ($invoices as $invoice) {
                if ($invoice['invoice_id']!='') {
                    parent::$html .= "
                                        <tr>
                                            <td>".$invoice['invoice_id']."<br/>".$invoice['invoice_date']."</td>
                                            <td title='Tel&eacute;fono: ".$invoice['phone']."\nEmail: ".$invoice['email']."\nCiudad: ".$invoice['city']."'>
                                                NIT. ".$invoice['supplier_id']."<br/>".$invoice['supplier_name']." <i class='fas fa-circle-info'></i>
                                            </td>
                                            <td class='quantity'>
                                                <span class='select'>
                                                    <div class='select-title'>$ ".number_format($invoice['total'], 0, ',', '.')."</div>
                                                    <div class='select-content'>
                                                        <div>
                                                            <span style='width:8em;'>Base grabable</span>$ ".number_format($invoice['base_value'], 2, ',', '.')."
                                                        </div>
                    ";
                    if ($invoice['tax_list']!='') {
                        foreach (explode('!', $invoice['tax_list']) as $tax) {
                            $tax = explode('|', $tax);
                            parent::$html .= "
                                                        <div>
                                                            <span style='width:8em;'>".$tax[0]."</span> $ ".number_format($tax[1], 2, ',', '.')."
                                                        </div>
                            ";
                        }
                    }
                    parent::$html .= "
                                                    </div>
                                                </span>
                                            </td>
                                            <td></td>
                                        </tr>
                    ";
                }
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_add_user($path, $users, $user) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_settings' method='POST' action='$path/users'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Configurar usuarios
                        </span>

                        <fieldset id='job'>
        ";
        if ($user!=null) {
            parent::$html .= "
                            <legend>Actualizar usuario</legend>
            ";
        }
        else {
            parent::$html .= "
                            <legend>Nuevo usuario</legend>
            ";
        }
        parent::$html .= "
                            <br /><label class='small'>ID</label>
                            <input type='hidden' name='user_type' value='external' />
                            <input type='number' name='user_data_id' min='0' max='999999' value='".($user!=null ? $user['user_data_id'] : '0')."' readonly />
                            <a href='$path/users'><i class='fas fa-eraser action table clear'></i></a>

                            <br /><label class='small'>Foto</label>
                            <input type='file' name='photo' accept='image/*' capture='camera' />

                            <br /><label class='small obligatory'>Identif.</label>
                            <select name='document_type'>
                                ".($user!=null ? "<option value='".$user['document_type']."'>".$user['document_type']."</option>" : '')."
                                <option value='C.C.'>C.C.</option>
                                <option value='C.E.'>C.E.</option>
                                <option value='P.P.'>P.P.</option>
                                <option value='NIT.'>NIT.</option>
                            </select>
                            <input type='text' name='document_number' size='20' placeholder='Número de documento...'  value='".($user!=null ? $user['document_number'] : '')."' required />

                            <br /><label class='small obligatory'>Nombres</label>
                            <input type='text' name='names' size='20' placeholder='Nombres completos...' value='".($user!=null ? $user['names'] : '')."' required />

                            <br /><label class='small obligatory'>Apellidos</label>
                            <input type='text' name='surnames' size='20' placeholder='Apellidos completos...' value='".($user!=null ? $user['surnames'] : '')."' required />

                            <br /><label class='small'>Direcci&oacute;n</label>
                            <input type='text' name='address' size='40' placeholder='Direcci&oacute;n...' value='".($user!=null ? $user['address'] : '')."' />

                            <br /><label class='small'>Teléfono</label>
                            <input type='number' name='phone' size='15' placeholder='Teléfono' value='".($user!=null ? $user['phone'] : '')."' />

                            <br /><label class='small'>E-mail</label>
                            <input type='text' name='email' size='40' placeholder='Correo electr&oacute;nico...' value='".($user!=null ? $user['email'] : '')."' />

                            <span class='actions'>
        ";
        if ($user!=null) {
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
                            <legend>Usuarios</legend>
                            <div>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombres<br/>Apellidos</th>
                                            <th>Direcci&oacute;n<br/>Te&eacute;fono</th>
                                            <th>E-mail</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($users!=null && count($users)>0) {
            foreach ($users as $user) {
                parent::$html .= "
                                        <tr>
                                            <td>".$user['user_data_id']."</td>
                                            <td>".$user['names']."<br/>".$user['surnames']."</td>
                                            <td>".$user['address']."<br/>".$user['phone']."</td>
                                            <td>".$user['email']."</td>
                                            <td>

                ";
                if ($user['status']=='2') {
                    parent::$html .= "
                                                <a href='$path/users/edit/".$user['user_data_id']."'><i class='fas fa-edit action table edit'></i></a>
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

    public static function form_view_ticket($path, $movement) {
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
                            <br/>".($movement['income']>0 ? 'INGRESO' : 'EGRESO')." DE CAJA Nro. ".$movement['movement_id']."
                            <br/><label class='small'>Fecha: </label>".$movement['movement_date']."
                            <br/>
                            <br/>".($movement['income']>0 ? 'RECIBIMOS DE:' : 'ENTREGAMOS A:')."
                            <br/><label class='small'>Nro. Doc.: </label>".$movement['document_type']." ".$movement['document_number']."
                            <br/><label class='small'>Nombre: </label>".$movement['requested_by']."
                            <br/><label class='small'>Te&eacute;fono: </label>".$movement['phone']."
                            <br/><label class='small'>C. Costos: </label>".$movement['department_name']."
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
                                            ".$movement['category_description']."
                                            ".($movement['details']!='' ? '<br/>'.$movement['details'] : '')."
                                        </td>
                                        <td class='quantity'>$ ".number_format($movement['income']>0 ? $movement['income'] : $movement['outcome'], 0, ',', '.')."</td>
                                    </tr>
                                </tbody>
                            </table>
                            <br/>
                            <br/>
                            <table class='data no-line'>
                                <thead>
                                    <tr>
                                        <th class='centered'>Elabor&oacute;</th>
                                        <th class='centered'>".($movement['income']>0 ? 'Entreg&oacute;' : 'Recibi&oacute;')."</th>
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
                        <input type='text' name='linked_id' size='2' placeholder='Ref..' value='".$filter['linked_id']."' />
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
                            <button name='action' value='SEARCH' title='Filter movement'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_movements($path, $movements, $totals, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>ID</th>
                                <th>
                                    Report&oacute;
                                </th>
                                <th>Fecha</th>
                                <th>Tipo - Motivo<br/>Detalles</th>
                                <th>&Aacute;rea<br/>Recibi&oacute;/Entreg&oacute;</th>
                                <th class='quantity'>Ingreso</th>
                                <th class='quantity'>Egreso</th>
                                <th class='quantity'>Saldo</th>
                                <th class='actions'></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        $income=0;
        $outcome=0;
        if ($movements!=null) {
            foreach ($movements as $movement) {
                $income += ($movement['status']!=120 ? $movement['income'] : 0);
                $outcome += ($movement['status']!=120 ? $movement['outcome'] : 0);
                parent::$html .= "
                            <tr class='".($movement['income']-$movement['outcome']!=0 ? $movement['class'] : '')."'>
                                <td style='text-align:center;'><h1 class='status ".$movement['class']."' title='".$movement['title']."'><i class='fas ".$movement['icon']."'></i></h1></td>
                                <td>
                                    ".$movement['movement_id'].($movement['reference_id']!='' ? "<br/><a href='$path/view/".$movement['reference_id']."'>[Ref: ".$movement['reference_id']."]</a>" : '')."
                                </td>
                                <td class='users'>
                                    <span title='Ingresado: ".$movement['creation_date']."'>".$movement['created_by']."</span>
                                    <br/>
                                    <span title='Actualizado: ".$movement['update_date']."'>".$movement['updated_by']."</span>
                                </td>
                                <td>".$movement['movement_date']."</td>
                                <td>
                                    ".$movement['type_description']." - ".$movement['category_description']."
                                    <br/>
                                    ".$movement['details']."
                                </td>
                                <td>
                                    ".$movement['department_name'].($movement['cash_reg_id']!='' ? ' CAJA '.$movement['cash_reg_id'] : '')."
                                    <br/>
                                    ".$movement['requested_by']."
                                </td>
                                <td class='income'>$ ".number_format($movement['income'], 0, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($movement['outcome'], 0, ',', '.')."</td>
                                <td class='".($movement['income']-$movement['outcome']>=0 ? 'income' : 'outcome')."'>
                ";
                if ($movement['category_description']=='Reintegros' && $movement['reference_id']!='') {
                    parent::$html .= "
                                    <span style='text-align:right;float:right;text-decoration:line-through;color:silver;'>
                                    $ ".number_format($movement['income']-$movement['outcome'], 0, ',', '.')."
                                    </span>
                    ";
                }
                else {
                    parent::$html .= "
                                    $ ".number_format($movement['income']-$movement['outcome'], 0, ',', '.')."
                    ";
                }
                parent::$html .= "
                                </td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($movement['status'], $action['if_status']) && $action['type']=='table') {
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
                            <!--
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>SUBTOTAL</td>
                                <td class='income'>$ ".number_format($income, 0, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($outcome, 0, ',', '.')."</td>
                                <td class='".($income-$outcome>=0 ? 'income' : 'outcome')."'>
                                    $ ".number_format($income-$outcome, 0, ',', '.')."
                                </td>
                                <td></td>
                            </tr>
                            -->

                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>TOTAL</td>
                                <td class='income'>$ ".number_format($totals['income'], 0, ',', '.')."</td>
                                <td class='outcome'>$ ".number_format($totals['outcome'], 0, ',', '.')."</td>
                                <td class='".($totals['income']-$totals['outcome']>=0 ? 'income' : 'outcome')."'>
                                    $ ".number_format($totals['income']-$totals['outcome'], 0, ',', '.')."
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }
}
?>
