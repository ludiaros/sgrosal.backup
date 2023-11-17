<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
class PotRequestsViews extends View {

    public static function form_add_request($path, $products, $zones, $items) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_requests');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_request.html',
            [
                'path' => $path,
                'products' => $products,
                'zones' => $zones,
                'items' => $items
            ]
        );
    }

    public static function list_requests() {

    }
    /*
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
    */
    public static function form_filter($path, $filter) {
    }
    /*
    public static function list_requests($path, $products, $requests, $request, $zones, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete form'>
                        <span class='card-title'>
                            <h1 class='title'>Solicitar producto</h1>
                        </span>

                        <span class='card-block'>
                            <div id='form_add_pot_request' class='form-action'>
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
                                    <input type='text' name='product_id' size='15' value='".($request!=null ? $request['product_id'] : '')."' readonly />
                                    <input type='text' name='zone_id' size='4' value='".($request!=null ? $request['zone_id'] : '')."' readonly />
                                    <a href='$path'><i class='fas fa-eraser action table clear'></i></a>

                                    <br /><label class='small'>Producto</label>
                                    <span class='select search' id='products'>
                                        <div class='select-title'>
                                            <input type='hidden' id='product_id' name='product_id' value='".($request!=null ? $request['product_id'] : '')."' />
                                            <input id='product_id_visible' type='text' size='50' placeholder='Seleccione producto...' value='".($request!=null ? $request['product_description'] : '')."' ".($request!=null ? 'readonly' : '')." autocomplete='off' required />
                                        </div>

                                        <div class='select-content'>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                            <span class='product_ids' data-value='".$product['product_id']."' data-visible='".$product['product_description']."'>
                                                <span>".$product['product_id']."</span>
                                                <br/>
                                                <span style='width:22.5em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>".$product['product_description']."</span>
                                            </span>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>

                                    <br /><label class='small'>Zona</label>
        ";
        if ($request!=null) {
                    parent::$html .= "
                                    <input type='hidden' name='zone_id' value='".$request['zone_id']."'/>
                                    <input type='text' size='15' value='".$request['zone_name']."' readonly />
                    ";
        }
        else {
            parent::$html .= "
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
            ";
        }
        parent::$html .= "
                                    <br /><label class='small'>Cantidad</label>
                                    <input type='number' name='previous' min='0' max='9999' value='".($request!=null ? $request['quantity'] : '0')."' readonly />
                                    +
                                    <input type='number' name='quantity' min='1' max='9999' value='1' />

                                    <br /><label class='small'>Observaciones</label>
                                    <textarea name='observations' cols='50' placeholder='Observaciones...'></textarea>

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

                    <div class='card complete list'>
                        <span class='card-title'>
                            <h1 class='title'>Solicitudes</h1>
                        </span>

                        <span class='card-table'>
                            <div>
                                <table class='data small' id='pots-requests'>
                                    <thead>
                                        <th>Zona</th>
                                        <th>C&oacute;digo<br/>Descripci&oacute;n</th>
                                        <th class='quantity'>Disp.</th>
                                        <th>Pedidos</th>
                                        <th class='actions'></th>
                                    </thead>

                                    <tbody>
        ";
        if ($requests!==null) {
            foreach ($requests as $request) {
                $request['status'] = 100;
                $request['class'] = 'disabled';
                if ($request['making']>0 || $request['completed']>0) {
                    $request['status'] = 101;
                    $request['class'] = 'warning';
                }
                if ($request['completed']>=$request['quantity']) {
                    $request['status'] = 102;
                    $request['class'] = 'enabled';
                }
                parent::$html .= "
                                        <tr class='".$request['class']."'>
                                            <td>".$request['zone_name']."</td>
                                            <td>
                                                <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                                    ".$request['product_id']."<br/>".$request['product_description']."
                                                </span>
                                            </td>
                                            <td class='quantity'>
                                                <span class='quantity big ".($request['available']<=0 ? 'outcome' : 'income')."'>
                                                    ".(int)$request['available']."
                                                </span>
                                            </td>
                                            <td>
                                                <span class='select requests'>
                                                    <div class='select-title'>
                                                        <i class='fas fa-caret-down'></i>
                                                        <span class='quantity'>
                                                            ".(int)$request['quantity']."
                                                        </span>
                                                        <span>(</span>
                                                        <span class='quantity ".($request['making']==0 ? 'outcome' : 'income')."'>
                                                            ".(int)$request['making']."
                                                        </span>
                                                        <span>en fabr.&nbsp;&nbsp;</span>
                                                        <span class='quantity ".($request['completed']<$request['quantity'] ? 'outcome' : 'income')."'>
                                                            ".(int)$request['completed']."
                                                        </span>
                                                        <span>comp.&nbsp;&nbsp;</span>
                                                        <span class='quantity ".($request['delivered']<$request['completed'] ? 'outcome' : 'income')."'>
                                                            ".(int)$request['delivered']."
                                                        </span>
                                                        <span>entr.)</span>
                                                    </div>
                                                    <div class='select-content'>
                ";
                foreach (explode('!', $request['requests']) as $list) {
                    if ($list!='') {
                        $data = explode('|', $list);
                        parent::$html .= "
                                                        <span>
                                                            <b>[".$data[1]."]</b>
                                                            <br/>
                                                            <span class='quantity'>".$data[5]." Unidades (".$data[3]." en fabr. ".$data[4]." comp.)</span>
                                                            <br/>
                                                            ".$data[2]."
                                                        </span>
                        ";
                    }
                }
                parent::$html .= "
                                                    </div>
                                                </span>
                                            </td>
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
    */
}
?>