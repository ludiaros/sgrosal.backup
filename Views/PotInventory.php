<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PotInventoryViews extends View {

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <!--
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />
                        -->
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_inventory($path, $inventory, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data' id='inventory'>
                        <thead>
                            <th>Zona</th>
                            <th>Categor&iacute;a</th>
                            <th>[C&oacute;digo]<br/>Descripci&oacute;n</th>
                            <th class='quantity'>Disponible</th>
                            <th>En producci&oacute;n</th>
                            <th>Pedidos</th>
                            <th>Entregas</th>
                            <th class='actions'></th>
                        </thead>

                        <tbody>
        ";
        if ($inventory!==null) {
            foreach ($inventory as $item) {
                parent::$html .= "
                            <tr class='"./*$item['class'].*/"'>
                                <td>".$item['zone_name']."</td>
                                <td>".$item['category_name']."</td>
                                <td>
                                    <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                        [".$item['product_id']."]<br/>".$item['product_description']."
                                    </span>
                                </td>
                                <td class='quantity'>
                                    <span class='quantity big ".($item['available']>0 ? 'income bold' : 'outcome')."'>
                                        ".(int)$item['available']."
                                    </span>
                                </td>
                                <td>
                                    <span class='select orders'>
                                        <div class='select-title'>
                                            <span class='quantity ".($item['making']>0 ? 'income bold' : 'outcome')."'>
                                                ".(int)$item['making']."
                                            </span>
                                            <i class='fas fa-caret-down'></i>
                                        </div>";
                if ($item['production_list']!='') {
                    parent::$html .= "
                                        <div class='select-content'>
                    ";
                    foreach (explode('!', $item['production_list']) as $orders) {
                        $order = explode('|', $orders);
                        parent::$html .= "
                                            <span>
                                                <b>".$order[4]."</b>
                                                <br/>
                                                ".$order[2]."
                                                <br/>
                                                MOLDE: ".$order[1]."
                                                <br/>
                                                <b>".$order[3]." unidades</b>
                                            </span>
                        ";
                    }parent::$html .= "
                                        </div>
                    ";
                }
                parent::$html .= "
                                    </span>
                                </td>
                                <td>
                                    <span class='select requests'>
                                        <div class='select-title'>
                                            <span class='quantity'>
                                                ".(int)$item['quantity']."
                                            </span>
                                            <i class='fas fa-caret-down'></i>
                                        </div>";
                if ($item['request_list']!='') {
                    parent::$html .= "
                                        <div class='select-content'>
                    ";
                    foreach (explode('!', $item['request_list']) as $requests) {
                        $request = explode('|', $requests);
                        parent::$html .= "
                                                        <span>
                                                            <b>[".$request[1]."]</b>
                                                            <br/>
                                                            ".$request[2]."
                                                            <br/>
                                                            <b>".$request[5]." Unidades</b>
                                                        </span>
                        ";
                    }parent::$html .= "
                                        </div>
                    ";
                }
                parent::$html .= "
                                    </span>
                                </td>
                                <td>
                                    <span class='select deliveries'>
                                        <div class='select-title'>
                                            <span class='quantity ".($item['delivered']<$item['completed'] ? 'outcome' : 'income')."'>
                                                ".(int) $item['delivered']." de ".$item['completed']."
                                            </span>
                                            <i class='fas fa-caret-down'></i>
                                        </div>";
                if ($item['delivery_list']!='') {
                    parent::$html .= "
                                        <div class='select-content'>
                    ";
                    foreach (explode('!', $item['delivery_list']) as $deliveries) {
                        $delivery = explode('|', $deliveries);
                        parent::$html .= "
                                                        <span>
                                                            [".$delivery[2]."]
                                                            <br/>
                                                            ".$delivery[0]."
                                                            <br/>
                                                            <b>".$delivery[1]." Unidades</b> para <b>".$delivery[3]."</b>
                                                        </span>
                        ";
                    }parent::$html .= "
                                        </div>
                    ";
                }
                parent::$html .= "
                                    </span>
                                </td>
                                <td class='actions'>
                ";
                /*foreach ($actions as $action) {
                    if (in_array($item['status'], $action['if_status']) && $action['type']=='table') {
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
        ";
    }
}
?>