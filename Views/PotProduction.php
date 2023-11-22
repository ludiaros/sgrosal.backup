<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;
class PotProductionViews extends View {

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='date_ini' value='".$filter['order_date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['order_date_end']."' />
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_add_production($path, $casts, $products, $requests, $workers, $ds_products, $ds_requests, $items, $resume) {
        $loader = new FilesystemLoader(__DIR__ . '/pot_production');
        $twig = new Environment($loader);
        parent::$html .= $twig->render(
            'form_add_production.html',
            [
                'path' => $path,
                'casts' => $casts,
                'products' => $products,
                'requests' => $requests,
                'workers' => $workers,
                'ds_products' => $ds_products,
                'ds_requests' => $ds_requests,
                'items' => $items,
                'resume' => $resume
            ]
        );
    }

    public static function list_production_orders($path, $filter,$orders, $actions) {

    }

    /*
    public static function list_production_orders($path, $filter, $casts, $products, $workers, $requests, $orders, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete form'>
                        <span class='card-title'>
                            <h1 class='title'>Nueva orden de producci&oacute;n</h1>
                        </span>

                        <span class='card-block'>
                            <div class='form-action'>
                                <form id='add-production-order' method='POST' action='$path/add' style='margin:0 auto;'>
                                    <br /><label class='small'>Molde</label>
                                    <span class='select search' id='casts'>
                                        <div class='select-title'>
                                            <input type='hidden' id='cast_id' name='cast_id' />
                                            <input id='cast_id_visible' type='text' size='50' placeholder='Seleccione molde...' autocomplete='off' required />
                                        </div>
                                        <div class='select-content'>
        ";
        foreach ($casts as $cast) {
            $ds_products = (isset($products[$cast['cast_id']]) ? "data-products='".json_encode($products[$cast['cast_id']])."'" : '');
            $ds_requests = (isset($requests[$cast['cast_id']]) ? "data-requests='".json_encode($requests[$cast['cast_id']])."'" : '');
            parent::$html .= "
                                            <span class='item-description cast_ids' data-value='".$cast['cast_id']."' data-available='".$cast['available']."' $ds_products $ds_requests>".$cast['cast_description']."</span>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>

                                    <br /><label class='small'>Producto</label>
                                    <span class='select search' id='products'>
                                        <div class='select-title'>
                                            <input type='hidden' id='product_id' name='product_id' />
                                            <input id='product_id_visible' type='text' size='50' placeholder='Seleccione producto...' autocomplete='off' required />
                                        </div>
                                        <div class='select-content'>
                                        </div>
                                    </span>

                                    <br /><label class='small'>Trabajador</label>
                                    <span class='select search' id='workers'>
                                        <div class='select-title'>
                                            <input type='hidden' id='worker_id' name='worker_id' />
                                            <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' autocomplete='off' required />
                                        </div>
                                        <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                            <span class='item-description worker_ids' data-value='".$worker['worker_id']."'>".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>

                                    <br /><label class='small'>Pedido</label>
                                    <span class='select search' id='requests'>
                                        <div class='select-title'>
                                            <input type='hidden' id='request_id' name='request_id' />
                                            <input id='request_id_visible' type='text' size='50' placeholder='Seleccione pedido...' autocomplete='off' />
                                        </div>
                                        <div class='select-content'>
                                        </div>
                                    </span>


                                    <br /><label class='small'>Cantidad</label>
                                    <input type='number' id='available' name='quantity' min='1' max='9999' required />

                                    <span class='actions'>
                                        <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                                    </span>
                                </form>
                            </div>
                        </span>
                    </div>

                    <div class='card complete list'>
                        <span class='card-title'>
                            <h1 class='title'>&Oacute;rdenes en producci&oacute;n</h1>
                        </span>

                        <span class='card-table orders'>
                            <table class='data small' id='orders'>
                                <thead>
                                    <tr>
                                        <th class='quantity'>Cant.</th>
                                        <th>Producto<br/>Molde</th>
                                        <th>Responsable</th>
                                        <th>Hora inicio<br/>Hora fin</th>
                                        <th class='actions'></th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($orders!==null) {
            foreach ($orders as $order) {
                parent::$html .= "
                                    <tr>
                                        <td class='quantity'>".$order['quantity']."</td>
                                        <td>
                                            ".$order['product_description']."
                                            <br/>
                                            MOLDE: ".$order['cast_description']."
                                        </td>
                                        <td>".$order['name']."</td>
                                        <td>
                                            ".substr($order['start_date'], 0, 16)."
                                            <br/>
                                            ".substr($order['end_date'], 0, 16)."
                                        </td>
                                        <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($order['status'], $action['if_status']) && $action['type']=='table') {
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
                        </span>
                        <span class='card-actions'>
        ";
        if (isset($actions['print'])) {
            parent::$html .= "
                            <a href='$path/print' title='Imprimir &oacute;rdenes de producci&oacute;n'><i class='fas fa-print action card print'></i></a>
            ";
        }
        parent::$html .= "
                        </span>
                    </div>
                </div>
        ";
    }

    */
}
?>