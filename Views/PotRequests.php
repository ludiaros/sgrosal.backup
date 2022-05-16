<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PotRequestsViews extends View {

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_requests($path, $products, $requests, $request, $zones, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete' style='width:calc(45% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>Solicitar producto</h1>
                        </span>

                        <span class='card-block'>
                            <div class='form-action'>
        ";
        if ($request!=null) {
            parent::$html .= "
                                <form method='POST' action='$path/edit' style='margin:0 auto;'>
            ";
        }
        else {
            parent::$html .= "
                                <form method='POST' action='$path/add' style='margin:0 auto;'>
            ";
        }
        parent::$html .= "
                                    <br /><label class='small'>ID</label>
                                    <input type='number' name='request_id' min='0' max='999999' value='".($request!=null ? $request['request_id'] : '0')."' readonly />
                                    <a href='$path'><i class='fas fa-eraser action table clear'></i></a>

                                    <br /><label class='small'>Zona</label>
                                    <select name='zone_id'>
        ";
        if ($zones!=null) {
            foreach ($zones as $id=>$zone) {
                if ($request!=null && $request['zone_id']==$id) {
                    parent::$html .= "
                                        <option value='$id' selected>$zone</option>
                    ";
                }
                else {
                    parent::$html .= "
                                        <option value='$id'>$zone</option>
                    ";
                }
            }
        }
        parent::$html .= "
                                    </select>

                                    <br /><label class='small'>Producto</label>
                                    <span class='select search' id='products'>
                                        <div class='select-title'>
                                            <input type='hidden' id='product_id' name='product_id' value='".($request!=null ? $request['product_id'] : '')."' />
                                            <input id='product_id_visible' type='text' size='50' placeholder='Seleccione producto...' value='".($request!=null ? $request['product_description'] : '')."' ".($request!=null ? 'readonly' : '')." autocomplete='off' />
                                        </div>

                                        <div class='select-content'>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                            <div class='product_ids' value='".$product['product_id']."'>
                                                <span>".$product['product_id']."</span>
                                                <br/>
                                                <span style='width:22.5em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>".$product['product_description']."</span>
                                            </div>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>

                                    <br /><label class='small'>Cantidad</label>
                                    <input type='number' name='previous' min='0' max='9999' value='".($request!=null ? $request['quantity'] : '0')."' readonly />
                                    +
                                    <input type='number' name='quantity' min='1' max='9999' value='1' />

                                    <br /><label class='small'>Observaciones</label>
                                    <textarea name='observations' cols='50' placeholder='Observaciones...'>".($request!=null ? $request['observations'] : '')."</textarea>

        ";
        if (isset($actions['add'])) {
            parent::$html .= "
                                    <span class='actions'>
            ";
            if ($request!=null) {
                parent::$html .= "
                                        <button name='action' value='UPDATE' title='Actualizar registro'><i class='fas fa-redo button update'></i></button>
                    ";
                }
                else {
                    parent::$html .= "
                                        <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                ";
            }
            parent::$html .= "
                                    </span>
            ";
        }
        parent::$html .= "
                                </form>
                            </div>
                        </span>
                    </div>

                    <div class='card complete' style='width:calc(55% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>Solicitudes</h1>
                        </span>

                        <span class='card-table'>
                            <div>
                                <table class='data small' id='referral-items'>
                                    <thead>
                                        <th>Fecha<br/>Solicitó</th>
                                        <th>C&oacute;digo<br/>Descripci&oacute;n</th>
                                        <th class='quantity'>Valor</th>
                                        <th class='quantity'>Prod.</th>
                                        <th class='quantity'>Comp.</th>
                                        <th class='actions'></th>
                                    </thead>

                                    <tbody>
        ";
        if ($requests!==null) {
            foreach ($requests as $request) {
                parent::$html .= "
                                        <tr class='".$request['class']."'>
                                            <td>
                                                ".$request['creation_date']."
                                                <br/>
                                                ".$request['names']." ".$request['surnames']."
                                                <br/>
                                                [".$request['zone_name']."]
                                            </td>
                                            <td>
                                                <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                                    ".$request['product_id']."<br/>".$request['product_description']." (".$request['observations'].")
                                                </span>
                                            </td>
                                            <td class='quantity'>$ ".number_format($request['price'], 2, ',', '.')."</td>
                                            <td class='".($request['making']==0 ? 'outcome' : 'income')."'>".$request['making']."</td>
                                            <td class='".($request['completed']<$request['quantity'] ? 'outcome' : 'income')."'>".$request['completed']." de ".$request['quantity']."</td>
                                            <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($request['status'], $action['if_status']) && $action['type']=='table') {
                        if ($action['action']=='edit' && in_array($request['zone_id'], array_flip($zones))) {
                            parent::$html .= "
                                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                                    </a>
                            ";
                        }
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
                        </span>
                    </div>
                </div>
        ";
    }
}
?>