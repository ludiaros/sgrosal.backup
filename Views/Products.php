<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

class ProductsViews extends View {

    public static function form_edit_product($path, $product) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_product' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar datos del producto
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos del producto</legend>

                            <br /><label>C&oacute;digo</label>
                            <input type='text' name='product_id' size='20' readonly='readonly' value='".$product['product_id']."' />
                            <br /><label>Descripci&oacute;n</label>
                            <input type='text' size='50' readonly='readonly' value='".$product['product_description']."' />
                            <br /><label>Secci&oacute;n</label>
                            <input type='text' name='section' size='4' value='".$product['section']."' />
                            <br /><label>Categoría</label>
                            <select name='category'>
                            </select>
                            <br /><label>Empaque</label>
                            <input type='text' name='packing' size='6' value='".$product['packing']."' />
                            <br /><label>Unidades en stock</label>
                            <input type='text' name='stock' min='0' max='999999999' value='999999999' />
                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Detalles</legend>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_add_inventory_control($path, $warehouses, $workers, $products, $resume, $items, $status, $controls) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_inventory_control' method='POST' action='$path/control'>
                        <div class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Control de inventarios
                        </div>

                        <fieldset class=''>
                            <legend>Resumen</legend>

                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='control_date' value='".(isset($resume['control_date']) ? $resume['control_date'] : date('Y-m-d', strtotime(date('Y-m-d').' +1 DAYS')))."' />

                            <br /><label class='small'>&Aacute;rea</label>
                            <select name='warehouse_id'>
        ";
        foreach ($warehouses as $warehouse) {
            if (isset($resume['warehouse_id']) && $resume['warehouse_id']==$warehouse['warehouse_id']) {
                parent::$html .= "
                                <option value='".$warehouse['warehouse_id']."' selected>".$warehouse['warehouse_reference']." - ".$warehouse['warehouse_name']."</option>
                ";
            }
            else {
                parent::$html .= "
                                <option value='".$warehouse['warehouse_id']."'>".$warehouse['warehouse_reference']." - ".$warehouse['warehouse_name']."</option>
                ";
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small'>Responsable</label>
                            <span class='select search' id='workers'>
                                <div class='select-title'>
                                    <input type='hidden' id='worker_id' name='worker_id' value='".(isset($resume['worker_id']) ? $resume['worker_id'] : '')."' />
                                    <input id='worker_id_visible' name='worker_name' type='text' size='45' placeholder='Seleccione trabajador...' value='".(isset($resume['worker_name']) ? $resume['worker_name'] : '')."' />
                                </div>

                                <div class='select-content'>
            ";
            foreach ($workers as $worker) {
                parent::$html .= "
                                    <span class='worker_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."]<br/>".$worker['name']."</span>
                ";
            }
            parent::$html .= "
                                </div>
                            </span>

                            <br /><label class='small'>Observaciones</label>
                            <textarea name ='observations' placeholder='Observaciones...' rows='2' cols='40'>".(isset($resume['observations']) ? $resume['observations'] : '')."</textarea>

                            <br /><label class='small'>&Iacute;tem</label>
                            <span class='select search' id='products'>
                                <div class='select-title'>
                                    <input type='hidden' id='product_id' name='product_id' value='' />
                                    <input id='product_id_visible' type='text' size='45' placeholder='Seleccione &iacute;tem...' autocomplete='off' />
                                </div>

                                <div class='select-content'>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                    <span class='product_ids' data-value='".$product['product_id']."'>[".$product['product_id']."]<br/>".$product['product_description']."</span>
            ";
        }
        parent::$html .= "
                                </div>
                            </span>

                            <div class='item-container'>
                                <table class='data small'>
                                    <tbody>
        ";
        if ($items!=null) {
            foreach ($items as $item) {
                parent::$html .= "
                                        <tr>
                                            <td>".$item['product_id']."</td>
                                            <td><span class='bg'>".$item['product_description']."<span></td>
                                            <td class='actions'><button class='delete' name='delete' value='".$item['product_id']."'><i class='fas fa-times'></i></button></td>
                                        </tr>
                ";
            }
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>

                            <span class='actions'>
                                <button name='action' value='CLEAR' title='Limpiar'><i class='fas fa-eraser button clear'></i></button>
                                <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                            </span>
                        </fieldset>

                        <fieldset class=''>
                            <legend>Tareas asignadas</legend>

                            <label class='small'>Mostrar</label>
                            <a class='toggle ".($status==2 ? 'inactive' : '')."' href='$path/control/filter/3'><i class='fas fa-exclamation-triangle'></i> Pendientes</a>
                            &nbsp;&nbsp;
                            <a class='toggle ".($status==3 ? 'inactive' : '')."' href='$path/control/filter/2'><i class='fas fa-check-circle'></i> Revisados</a>

                            <div class='task-container'>
                                <table class='data small'>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Solicit&oacute;<br/>Report&oacute;</th>
                                            <th>Fecha<br/>Bodega</th>
                                            <th>Responsable<br/>Observaciones</th>
                                            <th class='quantity'>Reportado</th>
                                            <th class='actions'></th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($controls!=null) {
            foreach ($controls as $control) {
                parent::$html .= "
                                        <tr>
                                            <td style='text-align:center;'><h1 class='status ".$control['class']."' title='".$control['title']."'><i class='fas ".$control['icon']."'></i></h1></td>
                                            <td class='users'>
                                                <span title='Ingresado: ".$control['creation_date']."'>".$control['created_by']."</span>
                                                <br/>
                                                <span title='Aprobado: ".$control['update_date']."'>".$control['updated_by']."</span>
                                            </td>
                                            <td><em>".$control['control_date']."</em><br/>".$control['warehouse_name']."</td>
                                            <td>
                                                ".$control['assigned_to']."
                                                <br/>
                                                <span style='display:inline-block; min-width:10em;'>".$control['control_observations']."</span>
                                            </td>
                                            <td class='bold quantity'>
                                                ".$control['reported']." / ".$control['expected']."
                                                <i class='fas fa-".($control['difference']>0 ? 'exclamation-circle err' : 'check-circle ok')." flag' title='".$control['errors']." Errores'></i>
                                            </td>
                                            <td class='actions'>
                                                <a href='$path/control/view/".$control['control_id']."'><i class='fas fa-eye action table view'></i></a>
                                                <a href='$path/control/print/".$control['control_id']."'><i class='fas fa-print action table print'></i></a>
                                                <a href='$path/control/copy/".$control['control_id']."'><i class='fas fa-clone action table view'></i></a>
                                                <a href='$path/control/review/".$control['control_id']."'><i class='fas fa-folder-open action table edit'></i></a>
                                            </td>
                                        </tr>
                ";
            }
        }
        parent::$html .= "
                                    </tbody>

                                    <tfoot>
                                    </tfoot>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_update_inventory_control($path, $control_items) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_update_inventory_control' method='POST' action='$path/control/update'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Control de inventarios
                        </span>

                        <div style='height:34.75em; max-height:34.75em; overflow-y: auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Solicit&oacute;<br/>Report&oacute;</th>
                                        <th>Fecha<br/>Bodega</th>
                                        <th>Observaciones</th>
                                        <th>Item</th>
                                        <th>Reportado</th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($control_items!=null) {
            $i=-1;
            foreach ($control_items as $item) {
                $i++;
                parent::$html .= "
                                    <tr>
                                        <td style='text-align:center;'><h1 class='status ".$item['class']."' title='".$item['title']."'><i class='fas ".$item['icon']."'></i></h1></td>
                                        <td class='users'>
                                            <span title='Ingresado: ".$item['creation_date']."'>".$item['created_by']."</span>
                                            <br/>
                                            <span title='Reportado: ".$item['review_date']."'>".$item['reviewed_by']."</span>
                                        </td>
                                        <td><em>".$item['control_date']."</em><br/>".$item['warehouse_name']."</td>
                                        <td><span style='display:inline-block; min-width:10em;'>".$item['control_observations']."</span></td>
                                        <td><em>".$item['product_id']."</em><br/>".$item['product_description']."</td>
                                        <td>
                                            <input type='hidden' name='items[$i][control_id]' value='".$item['control_id']."' />
                                            <input type='hidden' name='items[$i][product_id]' value='".$item['product_id']."' />
                                            <input class='x-big' type='text' name='items[$i][details]' size='30' placeholder='Detalles...' value='".$item['details']."' />
                                            <br/><input class='big' type='number' name='items[$i][reported]' min='0' max='99999' placeholder='Cant.' value='".$item['reported']."' />
                                            <button class='action save' name='index' value='$i'><i class='fas fa-save'></i></button>
                                        </td>
                                    </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
        ";
    }

    public static function form_view_inventory_control($path, $control_items) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_update_inventory_control' method='POST' action='$path/control/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Control de inventarios
                        </span>

                        <div style='height:34.75em; max-height:34.75em; overflow-y: auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Solicit&oacute;<br/>Report&oacute;</th>
                                        <th>Fecha<br/>Bodega</th>
                                        <th>Observaciones</th>
                                        <th>Item</th>
                                        <th class='quantity'>Reportado<br/>Detalles</th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($control_items!=null) {
            $i=-1;
            foreach ($control_items as $item) {
                $i++;
                parent::$html .= "
                                    <tr class='".($item['status']==151? '' : ($item['reported']!=$item['expected'] ? 'disabled' : 'enabled'))."'>
                                        <td style='text-align:center;'><h1 class='status ".$item['class']."' title='".$item['title']."'><i class='fas ".$item['icon']."'></i></h1></td>
                                        <td class='users'>
                                            <span title='Ingresado: ".$item['creation_date']."'>".$item['created_by']."</span>
                                            <br/>
                                            <span title='Reportado: ".$item['review_date']."'>".$item['reviewed_by']."</span>
                                        </td>
                                        <td>
                                            <em>".$item['control_date']."</em>
                                            <br/>
                                            ".$item['warehouse_name']." <i class='fas fa-circle-info info' title='".$item['control_observations']."'></i>
                                        </td>
                                        <td>
                                            <input type='hidden' name='items[$i][control_id]' value='".$item['control_id']."' />
                                            <input type='hidden' name='items[$i][product_id]' value='".$item['product_id']."' />
                                            <input class='x-big' type='text' name='items[$i][observations]' size='30' placeholder='Observaciones...' value='".$item['observations']."' />
                                            <button class='action save' name='index' value='$i'><i class='fas fa-save'></i></button>
                                        </td>
                                        <td><em>".$item['product_id']."</em><br/>".$item['product_description']."</td>
                                        <td class='quantity bold ".($item['reported']<$item['expected'] ? 'outcome' : 'income')."'>
                                            ".$item['reported']." / ".$item['expected']."
                                            <br/>
                                            <span style='float:right;font-weight:normal;color:black;'>".$item['details']."</span>
                                        </td>
                                    </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
        ";
    }

    public static function form_print_inventory_control($path, $control_items) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_print_inventory_control' method='POST' action='$path/control/update'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Control de inventarios
                        </span>

                        <div class='printable'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Item<br/>Observaciones</th>
                                        <th>Cantidad</th>
                                        <th>Anotaciones</th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($control_items!=null) {
            $i=-1;
            foreach ($control_items as $item) {
                $i++;
                parent::$html .= "
                                    <tr>
                                        <td>
                                            <em>".$item['product_id']."</em>
                                            <br/>
                                            ".$item['product_description']."
                                            ".($item['control_observations']!="" ? "<br/>".$item['control_observations'] : "")."
                                        </td>
                                        <td>
                                        </td>
                                        <td>
                                            <span style='display:inline-block; min-width:25em;'></span>
                                        </td>
                                    </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
        ";
    }

    public static function form_inventory_transfer($path, $products) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_inventory_transfer' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Transferir inventario
                        </span>
                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>
                        <br /><label class='obligatory'>Producto</label>

                        <span class='select search' id='products'>
                            <div class='select-title'>
                                <input type='hidden' id='product_id' name='product_id' value='1' />
                                <input id='product_id_visible' type='text' size='75' />
                            </div>
                            <div class='select-content'>
        ";
        foreach ($products as $products) {
            parent::$html .= "
                                <option class='product_ids' value='".$products['product_id']."'>[".$products['product_id']."] ".$products['product_description']."</option>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label class='obligatory'>Área de origen</label>
                        <select>
                            <option>Compra</option>
                            <option>Producci&oacute;n</option>
                            <option>Despacho</option>
                            <option>Punto de venta</option>
                        </select>

                        <br /><label class='obligatory'>Área destino</label>
                        <select>
                            <option>Salida</option>
                            <option>Producci&oacute;n</option>
                            <option>Despacho</option>
                            <option>Punto de venta</option>
                        </select>
                        <br /><label class='obligatory'>Cantidad</label>
                        <input type='number' name='quantity' placeholder='Cantidad transferida...' />
                        <br /><label>Observaciones</label>
                        <textarea name='observations' cols='50' placeholder='Observaciones...'></textarea>
                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='30' name='keyword' placeholder='ID/Nombre...' value='".$filter['keyword']."' />
                        <input type='text' size='5' name='section' placeholder='Secc...' value='".$filter['section']."' />

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> L&iacute;nea...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['line_options'] as $line) {
            if (in_array($line['line_id'], $filter['lines'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='lines[]' value='".$line['line_id']."' checked='checked' />
                                    ".$line['line_name']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='lines[]' value='".$line['line_id']."' />
                                    ".$line['line_name']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Estado...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['status_options'] as $option) {
            if (in_array($option['status'], $filter['status'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='status[]' value='".$option['status']."' checked='checked' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='status[]' value='".$option['status']."' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_products($path, $products, $categories, $plants, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data' id='inventory'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>C&oacute;digo<br/>Descripci&oacute;n</th>
                                <!--<th>Precio</th>-->
                                <th>Secci&oacute;n</th>
                                <th>Empaque</th>
                                <th>Unidades</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
        ";
        if ($products!=null) {
            foreach ($products as $product) {
                parent::$html .= "
                            <tr>
                                <td><h1 class='status ".$product['class']."' title='".$product['title']."'><i class='fas ".$product['icon']."'></i></h1></td>
                                <td>".$product['product_id']."<br/>".$product['product_description']."</td>
                                <!--<td>$ ".number_format($product['price'], 0, ',', '.')."</td>-->
                                <td>
                                    <form method='POST' action='$path/section'>
                                        <i class='fas fa-layer-group'></i>
                                        <input type='hidden' name='product_id' value='".$product['product_id']."' />
                                        <input type='text' name='section' size='3' value='".$product['section']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <td>
                                    <form method='POST' action='$path/packing'>
                                        <i class='fas fa-box-open'></i>
                                        <input type='hidden' name='product_id' value='".$product['product_id']."' />
                                        <input type='text' name='packing' size='5' value='".$product['packing']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <td>
                                    <span class='select'>
                                        <div class='select-title'><i class='fas fa-caret-down'></i>".$product['total']." unidades</div>
                                        <div class='select-content'>
                                            <span><span>Stock: </span><span>".$product['stock']."</span></span>
                                            <span><span>Plantado: </span><span>".$product['planted']."</span></span>
                                            <span><span>Usado: </span><span>".$product['used']."</span></span>
                                            <span><span>Vendido: </span><span>".$product['invoiced']."</span></span>
                                        </div>
                                    </span>
                                </td>
                                <td>
                ";
                foreach ($actions as $action) {
                    if (in_array($product['status'], $action['if_status']) && $action['type']=='card') {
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
        ";
    }
}
?>
