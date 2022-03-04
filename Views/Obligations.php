<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ObligationsViews extends View {

    public static function form_add_obligation($path, $created_by, $departments, $workers) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_obligation' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar obligación
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='created_by' value='$created_by' />

                        <br /><label class='obligatory'>Descripción</label>
                        <input type='text' name='obligation_description' size='50' placeholder='Descripción...' required />

                        <br /><label class='obligatory'>Tipo</label>
                        <input type='text' name='obligation_type' size='50' placeholder='Tipo...' required />

                        <br /><label class='obligatory'>Área</label>
                        <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label>Trabajador</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' />
                                <input id='worker_id_visible' type='text' size='75' placeholder='Seleccione trabajador...' autocomplete='off' />
                            </div>

                            <div class='select-content'>
                ";
                foreach ($workers as $worker) {
                    parent::$html .= "
                                <option class='worker_ids' value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."] ".$worker['name']."</option>
                    ";
                }
                parent::$html .= "
                            </div>
                        </span>

                        <br /><label>Observaciones</label>
                        <textarea name='observations' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_obligation_payments($path, $obligation, $payments) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_obligation_payments' method='POST' action='$path/payment'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Configurar labores
                        </span>


                        <fieldset style='height:calc(100% - 43px); min-width:calc(40% - 10px);'>
                            <legend>Agregar pago</legend>

                            <br /><label>Periodo</label>
                            <input type='hidden' name='obligation_id' value='".$obligation['obligation_id']."' />
                            <input type='text' value='".$obligation['obligation_description']."' readonly />

                            <br /><label>Periodo</label>
                            <input type='date' name='date_ini' value='".date('Y-m-d', strtotime($obligation['expiration_date'].' +1 DAYS'))."' />
                            <input type='date' name='date_end' value='".date('Y-m-d', strtotime($obligation['expiration_date'].' +1 YEARS'))."' />

                            <br /><label>Observaciones</label>
                            <textarea name='observations' cols='50'></textarea>

                            <br /><label>Soporte</label>
                            <input type='file' name='file' accept='image/*' capture='camera' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset style='height:calc(100% - 43px); float:right; min-width:calc(60% - 10px);'>
                            <legend>Pagos</legend>

                            <div style='height:calc(100% - 5px); overflow:auto;' >
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th>Periodo</th>
                                            <th>Reportó<br/>Fecha</th>
                                            <th>Observaciones</th>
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
                                            <td>".$payment['observations']."</td>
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
                        <input type='date' name='referral_date_ini' value='".$filter['referral_date_ini']."' />
                        <input type='date' name='referral_date_end' value='".$filter['referral_date_end']."' />
                        <input type='text' size='25' name='client' placeholder='Remisión / cliente...' value='".$filter['client']."' />
                        <input type='text' size='25' name='zone' placeholder='Zona...' value='".$filter['zone']."' />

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

    public static function list_obligations($path, $obligations, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Descripción</th>
                                <th>Tipo</th>
                                <th>Área</th>
                                <th>Responsable</th>
                                <th>Vence</th>
                                <th>Observaciones</th>
                                <th>Consecutivo</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($obligations != null) {
            foreach ($obligations as $obligation) {
                parent::$html .= "
                            <tr>
                                <td style='text-align:center;'><h1 class='status ".$obligation['class']."' title='".$obligation['title']."'><i class='fas ".$obligation['icon']."'></i></h1></td>
                                <td>".$obligation['obligation_description']."</td>
                                <td>".$obligation['obligation_type']."</td>
                                <td>".$obligation['department_name']."</td>
                                <td>".$obligation['name']."</td>
                                <td>".$obligation['expiration_date']."</td>

                                <td>
                                    <form method='POST' action='$path/observation'>
                                        <input type='hidden' name='referral_id' value='".$obligation['obligation_id']."'/>
                                        <textarea name='observations'>".$obligation['observations']."</textarea>
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>

                                <td>
                                    <form method='POST' action='$path/register'>
                                        <input type='hidden' name='obligation_id' value='".$obligation['obligation_id']."' />
                                        <input type='text' name='internal_reference' value='".$obligation['internal_reference']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>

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