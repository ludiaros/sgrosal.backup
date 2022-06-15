<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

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

    public static function list_production_orders($path, $filter, $casts, $products, $workers, $requests, $orders, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete'>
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
                                            <span class='item-description cast_ids' data-value='".$cast['cast_id']."' $ds_products $ds_requests>".$cast['cast_description']."</span>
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
        ";
        /*foreach ($products as $product) {
            parent::$html .= "
                                            <span class='item-description product_ids' data-value='".$product['product_id']."'>".$product['product_description']."</span>
            ";
        }*/
        parent::$html .= "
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
                                            <input id='request_id_visible' type='text' size='50' placeholder='Seleccione pedido...' autocomplete='off' required />
                                        </div>
                                        <div class='select-content'>
        ";
        /*foreach ($requests as $request) {
            if ($request['quantity']-($request['completed']+$request['making'])>0) {
                parent::$html .= "
                                            <span class='item-description request_ids' data-value='".$request['request_id']."'>
                                                ".$request['zone_name']." - [".$request['quantity']-($request['completed']+$request['making'])."] ".$request['product_description']."
                                            </span>
                ";
            }
        }*/
        parent::$html .= "
                                        </div>
                                    </span>


                                    <br /><label class='small'>Cantidad</label>
                                    <input type='number' name='quantity' min='1' max='9999' required />

                                    <span class='actions'>
                                        <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                                    </span>
                                </form>
                            </div>
                        </span>
                    </div>

                    <div class='card complete orders'>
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

    /*public static function list_production_orders($path, $filter, $categories, $casts, $workers, $products, $requests, $orders, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete' style='width:calc(50% - 20px);'>
                        <span class='card-title'>
                            <h1>Pendientes</h1>
                            <form method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Sección</legend>
        ";
        if ($filter['checkall']) {
            parent::$html .= "
                                <button class='category enabled' name='uncheckall' value='".($categories==null?'':implode(',', $categories))."'><i class='fas fa-check-square'></i> *</button>
            ";
        }
        else {
            parent::$html .= "
                                <button class='category disabled' name='checkall' value='".($categories==null?'':implode(',', $categories))."'><i class='fas fa-square'></i> *</button>
            ";
        }
        if ($categories!=null) {
            foreach ($categories as $category) {
                if ($filter['sections']!==null && in_array($category, $filter['sections'], true)) {
                    parent::$html .= "
                                    <button class='category enabled' name='uncheck' value='".$category."'><i class='fas fa-check-square'></i> ".$category."</button>
                    ";
                }
                else {
                    parent::$html .= "
                                    <button class='category disabled' name='check' value='".$category."'><i class='fas fa-square'></i> ".$category."</button>
                    ";
                }
            }
        }
        parent::$html .= "
                                </fieldset>
                            </form>
                        </span>

                        <span class='card-table production'>
                            <table class='data small' id='production-items'>
                                <thead>
                                    <tr>
                                        <th class='quantity'>Dsp.</th>
                                        <th>Molde</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($casts!==null) {
            foreach ($casts as $cast) {
                $id = $cast['cast_id'];
                parent::$html .= "
                                    <tr>
                                        <td class='quantity'>".$cast['available']."</td>
                                        <td>".$cast['cast_description']."</td>
                                        <td class='actions'>
                                            <form id='assign_cast' method='POST' action='$path/add' style='margin:0 auto;'>
                                                <select id='worker' required>
                                                    <option></option>
                ";
                if ($workers!==null) {
                    foreach ($workers as $worker) {
                        parent::$html .= "
                                                    <option value='".$worker['worker_id']."'>".$worker['name']."</option>
                        ";
                    }
                }
                parent::$html .= "
                                                </select>
                                                <br/>
                                                <select id='product' required>
                                                    <option></option>
                ";
                if (isset($products[$id])) {
                    foreach (explode('!', $products[$id][1]) as $list) {
                        $product = explode('|', $list);
                        if ($product[0]!='') {
                            parent::$html .= "
                                                    <option value='".$product[0]."'>".$product[1]."</option>
                            ";
                        }
                    }
                }
                parent::$html .= "
                                                </select>
                                                <br/>
                                                <select id='product' required>
                                                    <option></option>
                ";
                if (isset($requests[$id])) {
                    foreach (explode('!', $requests[$id][1]) as $list) {
                        $request = explode('|', $list);
                        if ($product[0]!='') {
                            parent::$html .= "
                                                    <option value='".$request[0]."'>".$request[5]." (".($request[1]-$request[2]-$request[3]).")</option>
                            ";
                        }
                    }
                }
                parent::$html .= "
                                                </select>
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
                    </div>

                    <div class='card complete orders'>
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
    }*/

    /*public static function list_production_orders($path, $filter, $products, $categories, $orders, $casts, $workers, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete' style='width:calc(50% - 20px);'>
                        <span class='card-title'>
                            <h1>Pendientes</h1>
                            <form method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Sección</legend>
        ";
        if ($filter['checkall']) {
            parent::$html .= "
                                <button class='category enabled' name='uncheckall' value='".($categories==null?'':implode(',', $categories))."'><i class='fas fa-check-square'></i> *</button>
            ";
        }
        else {
            parent::$html .= "
                                <button class='category disabled' name='checkall' value='".($categories==null?'':implode(',', $categories))."'><i class='fas fa-square'></i> *</button>
            ";
        }
        if ($categories!=null) {
            foreach ($categories as $category) {
                if ($filter['sections']!==null && in_array($category, $filter['sections'], true)) {
                    parent::$html .= "
                                    <button class='category enabled' name='uncheck' value='".$category."'><i class='fas fa-check-square'></i> ".$category."</button>
                    ";
                }
                else {
                    parent::$html .= "
                                    <button class='category disabled' name='check' value='".$category."'><i class='fas fa-square'></i> ".$category."</button>
                    ";
                }
            }
        }
        parent::$html .= "
                                </fieldset>
                            </form>
                        </span>

                        <span class='card-table production'>
                            <table class='data small' id='production-items'>
                                <thead>
                                    <tr>
                                        <th class='quantity'>Cnt.</th>
                                        <th>[Fecha] - Zona<br/>Producto</th>
                                        <th class='actions'>Asignado</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($products!==null) {
            foreach ($products as $product) {
                parent::$html .= "
                                    <tr>
                                        <td class='quantity'>".($product['quantity']-$product['making']-$product['completed'])."</td>
                                        <td>
                                            <span style='font-weight:bold;color:".$product['color'].";'>[".$product['request_date']."] - ".$product['zone_name']."</span>
                                            <br/>
                                            ".$product['product_description']."
                                        </td>
                                        <td class='actions'>
                                            <form id='assign_cast' method='POST' action='$path/add' style='margin:0 auto;'>
                                                <span class='select'>
                ";
                $id = $product['product_id'];
                if (!isset($casts[$id])) {
                    parent::$html .= "
                                                    <div class='select-title'><a class='empty'>Sin moldes disponibles</a></div>
                    ";
                }
                else {
                    parent::$html .= "
                                                    <div class='select-title'><i class='fas fa-caret-down'></i> ".($casts[$id][2]-$casts[$id][1])." de ".$casts[$id][2]." moldes asignados</div>
                                                    <div class='select-content'>
                    ";
                    $i=0;
                    foreach (explode('!', $casts[$id][3]) as $cast) {
                        $cast = explode('|', $cast);
                        if ($cast[0]!='' && $cast[0]>0 && $cast[1]>0) {
                            parent::$html .= "
                                                        <div>
                                                            <input type='hidden' name='casts[$i][request_id]' value='".$product['request_id']."' />
                                                            <input type='hidden' name='casts[$i][assigned_to]' value='".$cast[2]."' />
                                                            <input type='hidden' name='casts[$i][cast_id]' value='".$cast[3]."' />
                                                            <span>MOLDE: ".$cast[4]."</span>
                                                            <input type='number' name='casts[$i][value]' min='0' max='".$cast[0]."' value='".$cast[0]."' />
                                                            de ".$cast[0]."
                                                            <br/>
                                                            <select id='worker' name='casts[$i][worker_id]'>
                            ";
                            if ($workers!==null) {
                                foreach ($workers as $worker) {
                                    if ($cast[2]==$worker['worker_id']) {
                                        parent::$html .= "
                                                                <option value='".$worker['worker_id']."' selected>".$worker['name']."</option>
                                        ";
                                    }
                                    else {
                                        parent::$html .= "
                                                                <option value='".$worker['worker_id']."'>".$worker['name']."</option>
                                        ";
                                    }
                                }
                            }
                            parent::$html .= "
                                                            </select>
                                                        </div>
                            ";
                            $i++;
                        }
                    }
                    parent::$html .= "
                                                        <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save'></i></button>
                                                    </div>
                    ";
                }
                parent::$html .= "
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
                    </div>

                    <div class='card complete orders'>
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
    }*/
}
?>