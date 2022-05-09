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

    public static function list_requests($path, $products, $requests, $request, $actions) {
        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete' style='width:calc(45% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>Solicitar producto</h1>
                        </span>

                        <span class='card-block'>
                            <div class='form-action'>
        ";
        if ($request!=null) {
            parent::$html .= "
                                <form method='POST' action='$path/requests/editrequest' style='margin:0 auto;'>
            ";
        }
        else {
            parent::$html .= "
                                <form method='POST' action='$path/requests/addrequest' style='margin:0 auto;'>
            ";
        }
        parent::$html .= "
                                    <br /><label>ID</label>
                                    <input type='number' name='request_id' min='0' max='999999' value='".($request!=null ? $request['request_id'] : '0')."' readonly />
                                    <a href='$path/requests'><i class='fas fa-eraser action table clear'></i></a>

                                    <br /><label>Producto</label>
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

                                    <br /><label>Cantidad</label>
                                    <input type='number' name='quantity' min='".($request!=null ? $request['quantity'] : '1')."' max='999999' value='".($request!=null ? $request['quantity'] : '1')."' />

                                    <br /><label>Observaciones</label>
                                    <textarea name='observations' cols='50' placeholder='Observaciones...'>".($request!=null ? $request['observations'] : '')."</textarea>

        ";
        if (isset($actions['addrequest'])) {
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
                                <table class='data small' id='referral_items'>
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
                            </div>
                        </span>
                    </div>
                </div>
        ";
    }

    public static function list_production_orders($path, $filter, $products, $categories, $orders, $casts, $workers, $actions) {
        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete pot-sections'>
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

                        <span class='card-table pot-sections'>
                            <table class='data small' id='production-items'>
                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th class='quantity'>Cant.</th>
                                        <th>[Fecha] - ID<br/>Producto (Detalles)</th>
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
                                        <td class='quantity'>".($product['quantity']-$product['making']-$product['completed'])."</td>
                                        <td>[".$product['request_date']."] - ".$product['request_id']."<br/>".$product['product_description']." (".$product['observations'].")</td>
                                        <td class='actions'>
                                            <form id='assign_cast' method='POST' action='$path/production/addorder' style='margin:0 auto;'>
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
                    foreach (explode(';', $casts[$id][3]) as $cast) {
                        $cast = explode('|', $cast);
                        if ($cast[0]!='' && $cast[1]>0) {
                            parent::$html .= "
                                                        <div>
                                                            <input type='hidden' name='casts[$i][request_id]' value='".$product['request_id']."' />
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

                    <div class='card complete extractions'>
                        <span class='card-title'>
                            <h1 class='title'>&Oacute;rdenes en producci&oacute;n</h1>
                        </span>

                        <span class='card-table extractions'>
                            <table class='data small' id='extraction_tasks'>
                                <thead>
                                    <tr>
                                        <th class='quantity'>Cant.</th>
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
}
?>