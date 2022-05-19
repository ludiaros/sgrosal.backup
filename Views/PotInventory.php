<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PotInventoryViews extends View {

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

    public static function list_inventory($path, $inventory, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data' id='inventory'>
                        <thead>
                            <th>Zona</th>
                            <th>[C&oacute;digo]<br/>Descripci&oacute;n</th>
                            <th>Categor&iacute;a</th>
                            <th class='quantity'>Pedido</th>
                            <th class='quantity'>En producci&oacute;n</th>
                            <th class='quantity'>Disponible</th>
                            <th class='quantity'>Entregado</th>
                            <th class='actions'></th>
                        </thead>

                        <tbody>
        ";
        if ($inventory!==null) {
            foreach ($inventory as $item) {
                parent::$html .= "
                            <tr class='"./*$item['class'].*/"'>
                                <td>".$item['zone_name']."</td>
                                <td>
                                    <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                        [".$item['product_id']."]<br/>".$item['product_description']."
                                    </span>
                                </td>
                                <td>".$item['category_name']."</td>
                                <td class='quantity'>".(int)$item['requested']."</td>
                                <td class='".($item['making']>0 ? 'income bold' : 'outcome')."'>".(int)$item['making']."</td>
                                <td class='".($item['available']>0 ? 'income bold' : 'outcome')."'>".(int)$item['available']."</td>
                                <td class='".($item['delivered']>=$item['completed'] ? 'income' : 'outcome')."'>".(int)$item['delivered']." de ".$item['completed']."</td>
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