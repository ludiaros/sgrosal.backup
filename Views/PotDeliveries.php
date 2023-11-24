<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
class PotDeliveriesViews extends View {

    public static function list_deliveries($path, $workers, $zones, $deliveries, $delivery, $actions) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_deliveries');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'list_deliveries.html',
            [
                'path' => $path,
                'workers' => $workers,
                'zones' => $zones,
                'deliveries' => $deliveries,
                'delivery' => $delivery,
                'actions' => $actions
            ]
        );
    }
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

    public static function list_deliveries1($path, $workers, $zones, $deliveries, $delivery, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete' style='width:calc(45% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>Entregar items</h1>
                        </span>

                        <span class='card-block'>
                            <div class='form-action'>
                                <form id='form_add_pot_delivery' method='POST' action='".($delivery!=null ? $path.'/deliver' : '')."' style='margin:0 auto;'>

                                    <br /><label class='small'>ID</label>
                                    <input type='text' name='product_id' size='15' value='".($delivery!=null ? $delivery['product_id'] : '')."' readonly />
                                    <input type='text' name='zone_id' size='4' value='".($delivery!=null ? $delivery['zone_id'] : '')."' readonly />
                                    <a href='$path'><i class='fas fa-eraser action table clear'></i></a>

                                    <br /><label class='small'>Descripci&oacute;n</label>
                                    <input type='text' size='50' value='".($delivery!=null ? $delivery['product_description'] : '')."' readonly />

                                    <br /><label class='small'>Zona</label>
                                    <input type='text' size='15' value='".($delivery!=null ? $delivery['zone_name'] : '')."' readonly />

                                    <br /><label class='small'>Destino</label>
                                    <select name='destination_zone'>
        ";
        if ($zones!=null) {
            foreach ($zones as $id=>$zone) {
                parent::$html .= "
                                        <option value='$id'>$zone</option>
                ";
            }
        }
        parent::$html .= "
                                    </select>

                                    <br /><label class='small'>Recibi&oacute;</label>
                                    <span class='select workers' id='workers' style='margin:8px 0 0 8px;'>
                                        <div class='select-title'>
                                            <input type='hidden' id='worker_id' name='worker_id' />
                                            <input id='worker_id_visible' type='text' size='45' placeholder='Seleccione trabajador...' required autocomplete='off' />
                                        </div>
                                        <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                            <span class='worker_ids' data-value='".$worker['user_data_id']."'>".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>

                                    <br /><label class='small'>Entregado</label>
                                    <input type='number' name='delivered' min='1' max='".($delivery!=null ? $delivery['completed']-$delivery['delivered'] : '9999')."' value='".($delivery!=null ? $delivery['completed']-$delivery['delivered'] : '0')."' required />

                                    <br /><label class='small'>Observaciones</label>
                                    <textarea name='observations' cols='50' placeholder='Observaciones...'></textarea>

        ";
        if (isset($actions['add'])) {
            if ($delivery!=null) {
                parent::$html .= "
                                    <span class='actions'>
                                        <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                                    </span>
                ";
            }
        }
        parent::$html .= "
                                </form>
                            </div>
                        </span>
                    </div>

                    <div class='card complete' style='width:calc(55% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>Entregas</h1>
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
                                                    [".$delivery['product_id']."]<br/>".$delivery['product_description']."
                                                </span>
                                            </td>
                                            <td>
                                                <span class='select deliveries'>
                                                    <div class='select-title'>
                                                        <i class='fas fa-caret-down'></i>
                                                        <span class='quantity ".($delivery['delivered']<$delivery['quantity'] ? 'outcome' : 'income')."'>
                                                            ".(int) $delivery['delivered']." de ".$delivery['quantity']."
                                                        </span>
                                                    </div>
                                                    <div class='select-content'>
                ";
                foreach (explode('!', $delivery['list']) as $list) {
                    if ($list!='') {
                        $data = explode('|', $list);
                        parent::$html .= "
                                                        <span>[".$data[2]."]<br/>".$data[0]."<br/><b>".$data[1]." Unidades</b> para <b>".$data[3]."</b></span>
                        ";
                    }
                }
                parent::$html .= "
                                                    </div>
                                                </span>
                                            </td>
                                            <td class='actions'>
                ";
                if (isset($actions['deliver'])) {
                    if ($delivery['delivered']<$delivery['quantity']) {
                        parent::$html .= "
                                                <a href='$path/deliver/".$delivery['product_id']."/".urlencode(strval($delivery['zone_id']))."' title='Reportar entrega'>
                                                    <i class='fas fa-truck-ramp-box action table deliver'></i>
                                                </a>
                        ";
                    }
                }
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