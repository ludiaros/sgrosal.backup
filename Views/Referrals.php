<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ReferralsViews extends View {

    public static function form_load_referrals($path, $root, $referrals) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_view_referral' method='POST' action='$path/upload'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Sincronizar remisiones
                        </span>
                        <label>Fecha de despacho</label>
                        <input type='date' name='dispatch_date' min='".date('Y-m-d')."' value='".date('Y-m-d')."' />

                        <div style='height:calc(100% - 125px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                        <th class='quantity'>Remisión</th>
                                        <th class='quantity'>C.V.</th>
                                        <th class='quantity'>Fecha</th>
                                        <th class='quantity'>Nit</th>
                                        <th>Cliente</th>
                                        <th>Archivo</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if (count($referrals)>0) {
            foreach ($referrals as $referral) {
                parent::$html .= "
                                    <tr>
                                        <td class='centered'><input type='checkbox' name='referrals[]' value='".htmlentities(json_encode($referral))."' checked/></td>
                                        <td class='quantity'>".$referral['referral_id']."</td>
                                        <td class='quantity'>".$referral['zone_id']."</td>
                                        <td class='quantity'>".$referral['sale_date']->format('Y-m-d')."</td>
                                        <td class='quantity'>".$referral['client_id']."</td>
                                        <td>".$referral['client_name']."</td>
                                        <td>".$referral['file']."</td>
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

    public static function form_add_item($path, $referral, $products) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar item
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='referral_id' value='".$referral['referral_id']."' />
                        <input type='hidden' name='zone_id' value='".$referral['zone_id']."' />

                        <br /><label>ID producto</label>
                        <input type='text' name='product_id' id='product_id' size='20' placeholder='ID producto...' readonly />

                        <br /><label>Item</label>
                        <span class='select search' id='products'>
                            <div class='select-title'>
                                <input id='product_id_visible' type='text' size='55' placeholder='Seleccione item...' autocomplete='off' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                <option class='product_ids' value='".$product['product_id']."'>".$product['product_description']." [".$product['section']."] (V.U $ ".$product['price'].")</option>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label>Cantidad</label>
                        <input type='number' name='quantity' step='0.1' value='1' />

                        <br /><label>Detalles</label>
                        <input type='text' name='details' size='50' placeholder='Detalles...' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_referral($path, $role, $referral, $comments) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:calc(100% - 48px);' id='form_view_referral' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar remisión
                        </span>

                        <fieldset style='height:calc(100% - 43px); min-width:calc(65% - 10px);'>
                            <legend>Remisión</legend>

                            <br/><label>ID Remisión</label>
                            <input type='number' name='referral_id' min='1' max='999999' value='".$referral['referral_id']."' readonly />
                            <input type='text' name='zone_id' size='6' value='".$referral['zone_id']."' readonly />
                            <input type='text' size='20' value='".$referral['zone_name']."' readonly />

                            <br/><label>Fecha</label>
                            <input type='text' size='15' value='".$referral['creation_date']."' readonly />

                            <br/><label>Cliente</label>
                            <input type='text' size='75' value='".$referral['client_name']."' readonly />

                            <br/><label>Observaciones cliente</label>
                ";

                if ($role=='client') {
                    parent::$html .= "
                            <textarea cols='50'>".$referral['client_observations']."</textarea>
                    ";
                }
                else {
                    parent::$html .= "
                            <textarea cols='50' readonly>".$referral['client_observations']."</textarea>
                    ";
                }

                parent::$html .= "
                            <br/><label>Respuesta</label>
                ";

                if ($role=='practicante') {
                    parent::$html .= "
                            <textarea cols='50'>".$referral['salesman_observations']."</textarea>
                    ";
                }
                else {
                    parent::$html .= "
                            <textarea cols='50' readonly>".$referral['salesman_observations']."</textarea>
                    ";
                }

                parent::$html .= "

                            <br/><label>Productos</label>
                            <div style='max-height:calc(100% - 272px); overflow:auto;' >
                                <table class='data'>
                                    <thead>
                                        <th>COD.</th>
                                        <th>DESCRIPCIÓN</th>
                                        <th>SECC.</th>
                                        <th class='quantity'>Ext.</th>
                                        <th class='quantity'>Prep.</th>
                                        <th class='quantity'>Valor</th>
                                    </thead>

                                    <tbody>
                ";
                foreach (explode(';', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                        <tr>
                                            <td>".$referral_items[0]."</td>
                                            <td title='".$referral_items[1]."'>
                    ";
                    if (isset($referral_items[9]) && $referral_items[9]=='21') {
                        parent::$html .= "
                                                <span class='enabled'>
                        ";
                    }
                    if (isset($referral_items[9]) && $referral_items[9]=='20') {
                        parent::$html .= "
                                                <span class='disabled'>
                        ";
                    }
                    parent::$html .= "
                                                ".$referral_items[1]."
                    ";
                    if ($referral_items[3]!="") {
                        parent::$html .= "
                                                <br/>(".$referral_items[3].")
                        ";
                    }
                    parent::$html .= "
                                                </span>
                                            </td>
                                            <td>".$referral_items[2]."</td>
                    ";
                    if ($referral_items[5]<$referral_items[4]) {
                        parent::$html .= "
                                            <td class='outcome'>".$referral_items[5]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <td class='income'>".$referral_items[5]."</td>
                        ";
                    }
                    if ($referral_items[6]<$referral_items[4]) {
                        parent::$html .= "
                                            <td class='outcome'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <td class='income'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    parent::$html .= "
                                            <td class='quantity'>$ ".number_format($referral_items[8], 0, ',', '.')."</td>
                    ";
                    /*if ($referral_items[7]>0) {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-check-circle status enabled'></i></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-times-circle status disabled'></i></td>
                        ";
                    }*/
                    parent::$html .= "
                                        </tr>
                    ";
                }
                parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>

                        <fieldset style='height:calc(100% - 43px); float:right; min-width:calc(35% - 10px);'>
                            <legend>Comentarios</legend>

                            <input type='text' name='comment' size='50' placeholder='Comentario...' />
                            <button name='action' value='SEND' title='Enviar'><i class='fas fa-paper-plane button send'></i></button>

                            <hr/>
                ";
                if ($comments!=null) {
                    foreach ($comments as $comment) {
                        parent::$html .= "
                            <span class='comment'>
                                ".substr($comment['creation_date'], 0, 16)." ".$comment['username']."<br/>".$comment['comment']."
                            </span>
                        ";
                    }
                }
                parent::$html .= "
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_delete_referral($path, $referral) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_referral' method='POST' action='$path/delete'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Borrar remisión
                        </span>

                        <br/><label>ID Remisión</label>
                        <input type='number' name='referral_id' min='1' max='999999' value='".$referral['referral_id']."' readonly />
                        <input type='text' name='zone_id' size='6' value='".$referral['zone_id']."' readonly />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$referral['creation_date']."' readonly />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$referral['client_name']."' readonly />

                        <br/><label>Posición en ruta</label>
                        <input type='text' size='20' value='".$referral['zone_name']."' readonly />
                        <input type='number' min='0' max='999' value='".$referral['route_order']."' readonly />
                        </span>

                        <br/><label>Productos</label>
                        <div style='max-height:480px; overflow:auto;' >
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Ext.</th>
                                    <th class='quantity'>Prep.</th>
                                    <th class='quantity'>Valor</th>
                                </thead>

                                <tbody>
                ";
                foreach (explode(';', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                    <tr>
                                        <td>".$referral_items[0]."</td>
                                        <td title='".$referral_items[1]."'>
                    ";
                    if (isset($referral_items[9]) && $referral_items[9]=='21') {
                        parent::$html .= "
                                            <span class='enabled'>
                        ";
                    }
                    if (isset($referral_items[9]) && $referral_items[9]=='20') {
                        parent::$html .= "
                                            <span class='disabled'>
                        ";
                    }
                    parent::$html .= "
                                            ".$referral_items[1]."
                    ";
                    if ($referral_items[3]!="") {
                        parent::$html .= "
                                            <br/>(".$referral_items[3].")
                        ";
                    }
                    parent::$html .= "
                                            </span>
                                        </td>
                                        <td>".$referral_items[2]."</td>
                    ";
                    if ($referral_items[5]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[5]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[5]."</td>
                        ";
                    }
                    if ($referral_items[6]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    parent::$html .= "
                                        <td class='quantity'>$ ".number_format($referral_items[8], 0, ',', '.')."</td>
                    ";
                    /*if ($referral_items[7]>0) {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-check-circle status enabled'></i></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-times-circle status disabled'></i></td>
                        ";
                    }*/
                    parent::$html .= "
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='DELETE' title='Borrar remisión'><i class='fas fa-trash button delete'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $totals, $filter) {
        parent::$html .= "
                <div class='form-filter' style='display:flex; float:left; clear:none;'>
                    Total del día:&nbsp;
        ";
        if ($totals['value_ready']<$totals['value_requested']) {
            parent::$html .= "
                    <span style='color:#800000; font-weight:bold;'>$ ".number_format($totals['value_ready'], 0, ',', '.')."</span>
                    &nbsp;de&nbsp;
                    <span style='font-weight:bold;'>$ ".number_format($totals['value_requested'], 0, ',', '.')."</span>
            ";
        }
        else {
            parent::$html .= "
                    <span style='color:#008000; font-weight:bold;'>$ ".number_format($totals['value_ready'], 0, ',', '.')."</span>
                    &nbsp;de&nbsp;
                    <span style='font-weight:bold;'>$ ".number_format($totals['value_requested'], 0, ',', '.')."</span>
            ";
        }
        parent::$html .= "
                </div>

                <div class='form-filter' style='clear:none;'>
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

    public static function list_referrals($path, $referrals, $actions) {
        parent::$html .= "
                <div class='card-list'>
        ";
        if ($referrals != null) {
            foreach ($referrals as $referral) {
                parent::$html .= "
                    <div class='card big'>
                        <span class='card-title'>
                            <h1 class='status ".$referral['class']."' title='".$referral['title']."'><i class='fas ".$referral['icon']."'></i> ".$referral['referral_id']." - ".$referral['client_name']."</h1>
                            <i class='fas fa-file-excel'></i> ".$referral['filename']." [".$referral['creation_date']."]<br/>
                            <!--<i class='fas fa-route'></i> ".$referral['zone_name']." [".$referral['route_order']."]<br/>-->
                            <i class='fas fa-dollar-sign'></i> $ ".number_format($referral['value_ready'], 0, ',', '.')." de $ ".number_format($referral['value_total'], 0, ',', '.')."
                        </span>

                        <span class='card-table'>
                            <table class='data small' id='referral_items'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Valor</th>
                                    <th class='quantity'>Ext.</th>
                                    <th class='quantity'>Prep.</th>
                                </thead>

                                <tbody>
                ";
                foreach (explode(';', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                    <tr>
                                        <td><span style='width:8em;'>".$referral_items[0]."</span></td>
                                        <td title='".$referral_items[1]." (".$referral_items[3].")'>
                                            <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>

                    ";
                    if ($referral_items[9]=='21') {
                        if ($referral_items[6]==0) {
                            parent::$html .= "
                                                <a class='empty'>
                            ";
                        }
                        else if ($referral_items[4]!=$referral_items[6]) {
                            parent::$html .= "
                                                <a class='warning'>
                            ";
                        }
                        else {
                            parent::$html .= "
                                                <a class='enabled'>
                            ";
                        }
                    }
                    elseif ($referral_items[9]=='20') {
                        parent::$html .= "
                                                <a class='disabled'>
                        ";
                    }
                    else {
                        parent::$html .= "
                                                <a>
                        ";
                    }
                    parent::$html .= "
                                                        ".$referral_items[1]."
                    ";
                    if ($referral_items[3]!="") {
                        parent::$html .= "
                                                    (".$referral_items[3].")
                        ";
                    }
                    parent::$html .= "
                                                </a>
                                            </span>
                                        </td>
                                        <td>".$referral_items[2]."</td>
                                        <td class='quantity'>$ ".number_format($referral_items[8], 0, ',', '.')."</td>
                    ";
                    if ($referral_items[5]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[5]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[5]."</td>
                        ";
                    }
                    if ($referral_items[6]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    parent::$html .= "
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </span>

                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($referral['status'], $action['if_status']) && $action['type']=='card') {
                        parent::$html .= "
                            <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                            </a>
                        ";
                    }
                }
                parent::$html .= "
                        </span>
                    </div>
                ";
            }
        }
        parent::$html .= "
                </div>
        ";
    }
}
?>