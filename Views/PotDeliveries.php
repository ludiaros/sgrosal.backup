<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PotDeliveriesViews extends View {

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

    public static function list_deliveries($path, $deliveries, $delivery, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete' style='width:calc(45% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>Solicitar producto</h1>
                        </span>

                        <span class='card-block'>
                            <div class='form-action'>
        ";
        if ($delivery!=null) {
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
                                    <input type='number' name='request_id' min='0' max='999999' value='".($delivery!=null ? $delivery['request_id'] : '0')."' readonly />
                                    <a href='$path'><i class='fas fa-eraser action table clear'></i></a>

                                    <br /><label class='small'>Cantidad</label>
                                    <input type='number' name='previous' min='0' max='9999' value='".($delivery!=null ? $delivery['quantity'] : '0')."' readonly />
                                    +
                                    <input type='number' name='quantity' min='1' max='9999' value='1' />

                                    <br /><label class='small'>Observaciones</label>
                                    <textarea name='observations' cols='50' placeholder='Observaciones...'>".($delivery!=null ? $delivery['observations'] : '')."</textarea>

        ";
        if (isset($actions['add'])) {
            parent::$html .= "
                                    <span class='actions'>
            ";
            if ($delivery!=null) {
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
                                        <th>Zona</th>
                                        <th>C&oacute;digo<br/>Descripci&oacute;n</th>
                                        <th class='quantity'>Entregado</th>
                                        <th class='actions'></th>
                                    </thead>

                                    <tbody>
        ";
        if ($deliveries!==null) {
            foreach ($deliveries as $delivery) {
                parent::$html .= "
                                        <tr class='"./*$delivery['class'].*/"'>
                                            <td>".$delivery['zone_name']."</td>
                                            <td>
                                                <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                                    ".$delivery['product_id']."<br/>".$delivery['product_description']."
                                                </span>
                                            </td>
                                            <td class='".($delivery['delivered']<$delivery['quantity'] ? 'outcome' : 'income')."'>".(int) $delivery['delivered']." de ".$delivery['quantity']."</td>
                                            <td class='actions'>
                ";
                /*foreach ($actions as $action) {
                    if (in_array($delivery['status'], $action['if_status']) && $action['type']=='table') {
                        parent::$html .= "
                                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                                    </a>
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
                                </table>
                            </div>
                        </span>
                    </div>
                </div>
        ";
    }
}
?>