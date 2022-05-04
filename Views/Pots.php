<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PotsViews extends View {

    public static function menu_steps($path, $actions, $current) {
        parent::$html .= "
                <div class='global-actions steps-menu'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='step') {
                if ($action['action']==$current) {
                    parent::$html .= "
                        <a class='step selected' href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                            <span>
                                <i class='fas ".$action['action_icon']." icon'></i>
                                <br/>
                                ".$action['action_title']."
                            </span>
                            <i class='fas fa-angles-right arrow selected'></i>
                        </a>
                    ";
                }
                else {
                    parent::$html .= "
                        <a class='step' href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                            <span>
                                <i class='fas ".$action['action_icon']." icon'></i>
                                <br/>
                                ".$action['action_title']."
                            </span>
                            <i class='fas fa-angles-right arrow'></i>
                        </a>
                    ";
                }
            }
        }
        parent::$html .= "
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='referral_date_ini' value='' />
                        <input type='date' name='referral_date_end' value='' />
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_requests($path, $products, $requests, $actions) {
        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete' style='width:calc(45% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>Solicitar producto</h1>
                        </span>

                        <span class='card-block'>
                            <div class='form-action'>
                                <form method='POST' action='$path/requests/add' style='margin:0 auto;'>
                                    <br /><label>Producto</label>
                                    <span class='select search' id='products'>
                                        <div class='select-title'>
                                            <input type='hidden' id='product_id' name='product_id' />
                                            <input id='product_id_visible' type='text' size='50' placeholder='Seleccione producto...' autocomplete='off' />
                                        </div>

                                        <div class='select-content'>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                            <div class='product_ids' value='".$product['product_id']."'>
                                                <span>".$product['product_id']."</span>
                                                <span>".$product['product_description']."</span>
                                            </div>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>

                                    <br /><label>Cantidad</label>
                                    <input type='number' name='quantity' min='1' max='999999' value='1' />

                                    <br /><label>Observaciones</label>
                                    <textarea name='observations' cols='50'></textarea>

                                    <span class='actions'>
                                        <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                                    </span>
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
                                <table class='data small' id='referral_items'>
                                    <thead>
                                        <th>Fecha<br/>Solicitó</th>
                                        <th>C&oacute;digo<br/>Descripci&oacute;n</th>
                                        <th class='quantity'>Valor</th>
                                        <th class='quantity'>Prod.</th>
                                        <th class='quantity'>Comp.</th>
                                    </thead>

                                    <tbody>
        ";
        if ($requests!==null) {
            foreach ($requests as $request) {
                parent::$html .= "
                                        <tr>
                                            <td>
                                                ".$request['creation_date']."
                                                <br/>
                                                ".$request['names']." ".$request['surnames']."
                                            </td>
                                            <td>
                                                <span style='width:30em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                                    <a class='".$request['class']."'>
                                                        ".$request['product_id']."<br/>".$request['product_description']." (".$request['observations'].")
                                                    </a>
                                                </span>
                                            </td>
                                            <td class='quantity'>$ ".number_format($request['price'], 2, ',', '.')."</td>
                                            <td class='".($request['making']==0 ? 'outcome' : 'income')."'>".$request['making']."</td>
                                            <td class='".($request['completed']<$request['quantity'] ? 'outcome' : 'income')."'>".$request['completed']." de ".$request['quantity']."</td>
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

    public static function list_production_orders($path, $filter, $products, $orders, $actions) {
        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete pot-sections'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Tipo</legend>
                                    <button class='section pots enabled' name='uncheck' value='JARD'><i class='fas fa-check-square'></i> Jardineras</button>
                                    <button class='section pots enabled' name='uncheck' value='BOMB'><i class='fas fa-check-square'></i> Bomboneras</button>
                                    <button class='section pots enabled' name='uncheck' value='PEDE'><i class='fas fa-check-square'></i> Pedestales</button>
                                    <button class='section pots enabled' name='uncheck' value='MATE'><i class='fas fa-check-square'></i> Materas</button>
                                </fieldset>
                            </form>
                        </span>

                        <span class='card-table pot-sections'>
                            <table class='data small' id='production-items'>
                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Producto<br/>(Detalles)</th>
                                        <th class='quantity'>Cant.</th>
                                        <th class='actions'>Asignado</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($products!==null) {
            foreach ($products as $product) {
                parent::$html .= "
                                    <tr>
                                        <td></td>
                                        <td>".$product['product_description']." (".$product['observations'].")</td>
                                        <td class='quantity'>".($product['quantity']-$product['making'])."</td>
                                        <td class='actions'>
                                            <form id='assign_cast' method='POST' action='$path/production/add' style='margin:0 auto;'>
                                                <span class='select'>
                                                    <div class='select-title'><i class='fas fa-caret-down'></i> ".($product['assigned']-$product['available'])." de ".$product['assigned']." moldes asignados</div>
                                                    <div class='select-content'>
                ";
                $i=0;
                foreach (explode(';', $product['casts']) as $cast) {
                    $cast = explode('|', $cast);
                    if ($cast[1]>0) {
                        parent::$html .= "
                                                    <div>
                                                        <span id='worker'>".$cast[0]."</span>
                                                        <input type='hidden' name='casts[$i][request_id]' value='".$product['request_id']."' />
                                                        <input type='hidden' name='casts[$i][worker_id]' value='".$cast[3]."' />
                                                        <input type='hidden' name='casts[$i][cast_id]' value='".$cast[4]."' />
                                                        <input type='number' name='casts[$i][value]' min='0' max='".$cast[1]."' value='0' />
                                                        de ".$cast[1]."
                                                    </div>
                        ";
                        $i++;
                    }
                }
                parent::$html .= "
                                                    <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save'></i></button>
                                                    </div>
                                                </span>
                                            </form>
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
        foreach ($actions as $action) {
            if (/*in_array($item['status'], $action['if_status']) && */$action['type']=='card') {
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
                    <div class='card complete extractions'>
                        <span class='card-table extractions'>
                            <table class='data small' id='extraction_tasks'>
                                <thead>
                                    <tr>
                                        <th class='quantity'>Cantidad</th>
                                        <th>Producto (Anotaciones)<br/>Molde</th>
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
                                            ".$order['product_description']." (".$order['observations'].")
                                            <br/>
                                            MOLDE: ".$order['cast_description']."
                                        </td>
                                        <td>".$order['name']."</td>
                                        <td>".$order['start_date']."<br/>".$order['end_date']."</td>
                                        <td class='actions'>
                ";
                if ($order['status']==2) {
                    parent::$html .= "
                                            <a href='$path/production/finalize/".$order['order_id']."' title='Finalizar tarea'>
                                                <i class='fas fa-stopwatch action table stop'></i>
                                            </a>
                    ";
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
                    </div>
                </div>
        ";
    }
}
?>