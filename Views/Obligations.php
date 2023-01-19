<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ObligationsViews extends View {

    public static function form_add_obligation($path, $created_by, $departments, $workers, $types, $categories, $periods) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_obligation' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar obligación
                        </span>

                        <input type='hidden' name='created_by' value='$created_by' />

                        <br /><label class='small'>Descripci&oacute;n</label>
                        <input type='text' name='obligation_description' size='50' placeholder='Descripción...' required />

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

                        <br /><label class='small'>Periodo</label>
                        <span class='form-field'>Cada</span>
                        <input type='number' name='quantity' min='1' max='365' value='1' />
                        <select name='period' required>
        ";
        foreach ($periods as $key=>$value) {
            parent::$html .= "
                            <option value='".$key."'>".$value."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>Alerta</label>
                        <input type='number' name='alert_time' min='0' max='30' value='15' placeholder='Alerta...' required />
                        &nbsp;días previos

                        <br /><label class='small'>Área</label>
                        <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>Observaciones</label>
                        <textarea name='observations' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_obligation($path, $obligation, $departments, $workers, $types, $categories, $periods) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_obligation' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar obligación
                        </span>

                        <br /><label class='small'>ID</label>
                        <input type='text' name='obligation_id' size='10' value='".$obligation['obligation_id']."' readonly />

                        <br /><label class='small'>Descripci&oacute;n</label>
                        <input type='text' name='obligation_description' size='50' value='".$obligation['obligation_description']."' required />

                        <br /><label class='small'>Tipo/Motivo</label>
                        <select name='type_id'>
        ";
        foreach ($types as $type) {
            if ($type['type_id']==$obligation['type_id']) {
                parent::$html .= "
                            <option value='".$type['type_id']."' selected>".$type['type_description']."</option>
                ";
            }
            else {
                parent::$html .= "
                            <option value='".$type['type_id']."'>".$type['type_description']."</option>
                ";
            }
        }
        parent::$html .= "
                        </select>
                        <select name='category_id'>
        ";
        foreach ($categories as $category) {
            if ($category['category_id']==$obligation['category_id']) {
                parent::$html .= "
                            <option value='".$category['category_id']."' selected>".$category['category_description']."</option>
                ";
            }
            else {
                parent::$html .= "
                            <option value='".$category['category_id']."'>".$category['category_description']."</option>
                ";
            }
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>Periodo</label>
                        <input type='number' name='quantity' min='1' max='365' value='".$obligation['quantity']."' />
                        <select name='period' required>
        ";
        foreach ($periods as $key=>$value) {
            if ($key==$obligation['period']) {
                parent::$html .= "
                            <option value='".$key."' selected>".$value."</option>
                ";
            }
            else {
                parent::$html .= "
                            <option value='".$key."'>".$value."</option>
                ";
            }
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>Alerta</label>
                        <input type='number' name='alert_time' min='1' max='30' value='".$obligation['alert_time']."' required />
                        &nbsp;días previos

                        <br /><label class='small'>Área</label>
                        <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
            ";
            if ($department['department_id']==$obligation['department_id']) {
                parent::$html .= "
                            <option value='".$department['department_id']."' selected>".$department['department_name']."</option>
                ";
            }
            else {
                parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
                ";
            }
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>Observaciones</label>
                        <textarea name='observations' cols='50'>".$obligation['observations']."</textarea>

                        <span class='actions'>
                            <button name='action' value='UPDATE' title='Actualizar'><i class='fas fa-rotate button update'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_obligation_payments($path, $obligation, $payments) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_obligation_payments' method='POST' action='$path/report'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar ".($obligation['modifier']!=0 ? "pago" : "reporte")."
                        </span>

                        <fieldset style='height:calc(100% - 43px); width:calc(40% - 10px);'>
                            <legend>Agregar ".($obligation['modifier']!=0 ? "pago" : "reporte")."</legend>

                            <br /><label class='small'>Descripción</label>
                            <input type='hidden' name='obligation_id' value='".$obligation['obligation_id']."' />
                            <input type='text' size='40' value='".$obligation['obligation_description']."' readonly />

                            <br /><label class='small'>Desde</label>
                            <input type='date' name='date_ini' value='".date('Y-m-d', strtotime($obligation['expiration_date']." +1 DAYS"))."' required />
        ";
        if ($obligation['period']!='UNDEFINED') {
            parent::$html .= "
                            <br /><label class='small'>Hasta</label>
                            <input type='date' name='date_end' value='".date('Y-m-d', strtotime($obligation['expiration_date']." +".$obligation['quantity']." ".$obligation['period']."S"))."' required />
            ";
        }
        else {
            parent::$html .= "
                            <input type='date' name='date_end' />
            ";
        }

        if ($obligation['modifier']!=0) {
            parent::$html .= "

                            <br /><label class='small'>Valor</label>
                            <input type='number' name='paid' step='0.01' min='0.01' max='9999999999' value='".$obligation['last_payment']."' placeholder='Valor...' required />

                            <br /><label class='small'>Proveedor</label>
                            <input type='text' name='provider' size='40' placeholder='Nombre empresa...' />

                            <br /><label class='small'>Contacto</label>
                            <input type='text' name='contact_name' size='25' placeholder='Nombre...' />
                            <input type='text' name='contact_phone' size='10' placeholder='Teléfono...' />
            ";
        }
        parent::$html .= "
                            <br /><label class='small'>Observaciones</label>
                            <textarea name='observations' cols='40'></textarea>

                            <br /><label class='small'>Consecutivo</label>
                            <input type='text' name='internal_reference' size='15' placeholder='ID...' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset style='height:calc(100% - 43px); float:right; width:calc(60% - 10px);'>
                            <legend>".($obligation['modifier']!=0 ? "Pagos" : "Reportes")." anteriores</legend>

                            <div style='height:calc(100% - 5px); overflow:auto;' >
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th>Periodo</th>
                                            <th>Reportó<br/>Fecha</th>
        ";
        if ($obligation['modifier']!=0) {
            parent::$html .= "
                                            <th>Proveedor<br/>Valor</th>
                                            <th>Contacto</th>
            ";
        }
        parent::$html .= "
                                            <th>Observaciones</th>
                                            <th>Referencia</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($payments!=null && count($payments)>0) {
            foreach ($payments as $payment) {
                parent::$html .= "
                                        <tr>
                                            <td>".$payment['date_ini']."<br/>".$payment['date_end']."</td>
                                            <td>".$payment['username']."<br/>".$payment['creation_date']."</td>
                ";
                if ($obligation['modifier']!=0) {
                    parent::$html .= "
                                            <td>".$payment['provider']."<br/>$ ".number_format($payment['paid'], 0, ',', '.')."</td>
                                            <td>".$payment['contact_name']."<br/>".$payment['contact_phone']."</td>
                    ";
                }
                parent::$html .= "
                                            <td>".$payment['observations']."</td>
                                            <td>".$payment['internal_reference']."</td>
                                            <td></td>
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

    public static function form_view_obligation($path, $obligation, $obligation_items) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_obligation' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver remisión
                        </span>

                        <br/><label>ID Remisión</label>
                        <input type='number' min='1' max='999999' name='referral_id' value='".$obligation['referral_id']."' disabled />
                        <input type='text' size='2' name='zone_id' value='".$obligation['zone_id']."' disabled />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$obligation['referral_date']."' disabled />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$obligation['client_name']."' disabled />

                        <br/><label>Posición en ruta</label>
                        <input type='text' size='20' value='".$obligation['zone_name']."' disabled />
                        <input type='number' min='0' max='999' value='".$obligation['route_order']."' disabled />
                        </span>

                        <br/><label>Productos</label>
                        <div style='height:440px; overflow:auto;' >
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Inic.</th>
                                    <th class='quantity'>Desp.</th>
                                    <th class='quantity'>Corr.</th>
                                    <th class='quantity'>Fact.</th>
                                </thead>

                                <tbody>
        ";
        $requested = 0;
        $dispatched = 0;
        $amended = 0;
        $obligationd = 0;
        foreach ($obligation_items as $obligation_item) {
            $requested = $obligation_item['quantity'];
            $dispatched = $obligation_item['ready'];
            $amended = $obligation_item['amended'];
            $obligationd = $obligation_item['obligationd'];
            parent::$html .= "
                                    <tr>
                                        <td>".$obligation_item['product_id']."</td>
                                        <td title='".$obligation_item['product_description']."' style='width:50em;'>
                                            ".$obligation_item['product_description']."<br/>".$obligation_item['details']."
                                        </td>
                                        <td>".$obligation_item['section']."</td>
                                        <td class='outcome'>
                                            <strong>".$obligation_item['quantity']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['requested_value'], 2, ',' , '.')."
                                        </td>
            ";
            if ($obligation_item['ready']!=$obligation_item['quantity']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['ready']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['dispatched_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['ready']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['dispatched_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            if ($obligation_item['amended']==0 || ($obligation_item['amended']!=$obligation_item['quantity'] || $obligation_item['amended']!=$obligation_item['ready'])) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['amended']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['amended_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['amended']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['amended_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            if ($obligation_item['obligationd']==0 || $obligation_item['obligationd']!=$obligation_item['amended']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['obligationd']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['obligationd_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['obligationd']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['obligationd_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            parent::$html .= "
                                    </tr>
                ";
        }
        parent::$html .= "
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
                        <input type='text' size='25' name='keyword' placeholder='Descripci&oacute;n...' value='".$filter['keyword']."' />

                        <span class='select big'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Tipo...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['types'] as $type) {
            if (in_array($type['type_id'], $filter['type'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='type[]' value='".$type['type_id']."' checked='checked' />
                                    ".$type['type_description']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='type[]' value='".$type['type_id']."' />
                                    ".$type['type_description']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='select big'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> &Aacute;rea...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['departments'] as $department) {
            if (in_array($department['department_id'], $filter['department'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='department[]' value='".$department['department_id']."' checked='checked' />
                                    ".$department['department_name']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='department[]' value='".$department['department_id']."' />
                                    ".$department['department_name']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter'><i class='fas fa-search'></i></button>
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
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_obligations($path, $obligations, $periods, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>ID</th>
                                <th>Tipo - Motivo<br/>Descripción</th>
                                <th>Área<br/>Periodo [Alerta]</th>
                                <th>Vence<br/>&Uacute;ltimo reporte</th>
                                <th>Observaciones</th>
                                <th>Revisó</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($obligations != null) {
            foreach ($obligations as $obligation) {
                parent::$html .= "
                            <tr class='".$obligation['class']."'>
                                <td style='text-align:center;'><h1 class='status ".$obligation['class']."' title='".$obligation['title']."'><i class='fas ".$obligation['icon']."'></i></h1></td>
                                <td>".$obligation['obligation_id']."</td>
                                <td>
                                    ".$obligation['type_description']." - ".$obligation['category_description']."
                                    <br/>
                                    ".$obligation['obligation_description']."
                                </td>
                                <td>
                                    ".$obligation['department_name']."
                                    <br/>
                                    ".($obligation['period']!='UNDEFINED' ? 'Cada '.$obligation['quantity'].' '.$periods[$obligation['period']] : $periods[$obligation['period']])." [".$obligation['alert_time']." d&iacute;as antes]
                                </td>
                                <td>
                                    ".$obligation['expiration_date']."
                                    <br/>
                                    ".($obligation['last_payment']!='' ? "$ ".number_format($obligation['last_payment'], 2, ',', '.') : '')."
                                </td>

                                <td>
                                    <form method='POST' action='$path/observation'>
                                        <input type='hidden' name='referral_id' value='".$obligation['obligation_id']."'/>
                                        <textarea name='observations'>".$obligation['observations']."</textarea>
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <td title='".$obligation['review_date']."'>".$obligation['username']."</td>

                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($obligation['status'], $action['if_status']) && $action['type']=='card') {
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
