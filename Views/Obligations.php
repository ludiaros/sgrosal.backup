<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ObligationsViews extends View {

    public static function form_load_obligations($path, $date_ini, $date_end, $root, $obligations, $reviewed_by) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_load_obligations' method='POST' action='$path/upload'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Sincronizar remisiones
                        </span>
                        <input type='hidden' name='reviewed_by' value='$reviewed_by' />

                        <br /><label>Periodo</label>
                        <input type='date' id='date_ini' name='date_ini' value='".$date_ini."' />
                        <input type='date' id='date_end' name='date_end' max='$date_end' value='".$date_end."' />
                        <button name='action' value='SEARCH' title='Buscar planillas'><i class='fas fa-search button search'></i></button>

                        <div style='height:calc(100% - 120px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                        <th class='quantity'>Remisión - C.V.</th>
                                        <th class='quantity'>Factura</th>
                                        <th class='quantity'>Fecha</th>
                                        <th class='quantity'>Nit</th>
                                        <th>Cliente</th>
                                        <th>Items</th>
                                        <th>Archivo</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if (count($obligations)>0) {
            foreach ($obligations as $obligation) {
                parent::$html .= "
                                <tr>
                                    <td class='centered'><input type='checkbox' name='obligations[]' value='".htmlentities(json_encode($obligation))."' checked/></td>
                                    <td class='quantity'>".$obligation['referral_id']." - ".$obligation['zone_id']."</td>
                                    <td class='quantity'>".$obligation['obligation_type']." ".$obligation['obligation_number']."</td>
                                    <td class='quantity'>".$obligation['obligation_date']->format('Y-m-d')."</td>
                                    <td class='quantity'>".$obligation['client_id']."</td>
                                    <td>".$obligation['client_name']."</td>
                                    <td>".$obligation['total_obligationd_items']."</td>
                                    <td>".$obligation['file']."</td>
                                </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='UPLOAD' title='Guardar cambios'><i class='fas fa-upload button upload'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_review_obligation($path, $obligation, $obligation_items) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_review_obligation' method='POST' action='$path/review'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Revisar remisión
                        </span>

                        <br/><label>ID Remisión</label>
                        <input type='number' min='1' max='999999' name='referral_id' value='".$obligation['referral_id']."' readonly />
                        <input type='text' size='2' name='zone_id' value='".$obligation['zone_id']."' readonly />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$obligation['referral_date']."' readonly />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$obligation['client_name']."' readonly />

                        <br/><label>Observaciones</label>
                        <textarea cols='50' readonly>".$obligation['salesman_observations']."</textarea>

                        <br/><label>ID Devolución</label>
                        <input type='text' name='return_code' size='20' value='".$obligation['return_code']."' />
                        </span>

                        <br/><label>Productos</label>
                        <div style='height:calc(100% - 355px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Despachado</th>
                                    <th class='quantity'>Remisionado</th>
                                    <th class='quantity'>Facturado</th>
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
                                        <td class='quantity'>
                                            <strong>".$obligation_item['ready']."</strong>
                                        </td>
            ";
            if ($obligation_item['amended']==0 || ($obligation_item['amended']!=$obligation_item['quantity'] || $obligation_item['amended']!=$obligation_item['ready'])) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['amended']."</strong>
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['amended']."</strong>
                                        </td>
                ";
            }
            if ($obligation_item['obligationd']==0 || $obligation_item['obligationd']!=$obligation_item['amended']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['obligationd']."</strong>
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['obligationd']."</strong>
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

                        <span class='actions'>
                            <button name='action' value='APPROVE' title='Aprobar remisión'><i class='fas fa-check button approve'></i></button>
                        </span>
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
                                <th>Reportó<br/>Fecha</th>
                                <th>Remisión (Zona)<br/>Factura</th>
                                <th>NIT.<br/>Cliente</th>
                                <th>Revisó<br/>Fecha</th>
                                <th class='quantity' style='width:3em;'>Desp.</th>
                                <th class='quantity' style='width:3em;'>Remi.</th>
                                <th class='quantity' style='width:3em;'>Fact.</th>
                                <th>ID Devol.</th>
                                <th>Observaciones</th>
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
                                <td>".$obligation['reported_by_username']."<br/>".$obligation['referral_date']."</td>
                                <td>
                                    ".$obligation['referral_id']." (".$obligation['zone_id']." - ".$obligation['zone_name'].")
                                    <br/>
                                    ".$obligation['obligation_type']." ".$obligation['obligation_id']."</td>
                                <td>NIT. ".$obligation['client_id']."<br/>".$obligation['client_name']."</td>
                                <td>".$obligation['reviewed_by_username']."<br/>".$obligation['review_date']."</td>
                                <td class='quantity'>".$obligation['ready']."</td>
                ";
                if ($obligation['amended']<$obligation['ready']) {
                    parent::$html .= "
                                <td class='outcome'>".$obligation['amended']."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>".$obligation['amended']."</td>
                    ";
                }
                if ($obligation['obligationd']<$obligation['amended']) {
                    parent::$html .= "
                                <td class='outcome'>".$obligation['obligationd']."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>".$obligation['obligationd']."</td>
                    ";
                }
                parent::$html .= "
                                <td>".$obligation['return_code']."</td>

                                <td>
                ";
                if (true) {
                    parent::$html .= "
                                    <form method='POST' action='$path/observation'>
                                        <input type='hidden' name='referral_id' value='".$obligation['referral_id']."'/>
                                        <input type='hidden' name='zone_id' value='".$obligation['zone_id']."'/>
                                        <textarea name='observations'>".$obligation['salesman_observations']."</textarea>
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                    ";
                }
                else {
                    parent::$html .= "
                                    <textarea name='observations' disabled>".$obligation['salesman_observations']."</textarea>
                    ";
                }
                parent::$html .= "
                                </td>

                                <td class='actions'>
                ";
                if ($obligation['ready']==$obligation['amended'] && $obligation['amended']==$obligation['obligationd']&& $obligation['obligationd']>0 && $obligation['status']<24) {
                    $obligation['status'] = 24;
                }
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