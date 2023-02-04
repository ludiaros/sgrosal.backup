<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

class ProductsViews extends View {

    public static function form_edit_product($path, $product, $products) {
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

                            <br /><label>Código</label>
                            <input type='text' name='product_id' size='20' readonly='readonly' value='".$product['product_id']."' />
                            <br /><label>Descripción</label>
                            <input type='text' size='50' readonly='readonly' value='".$product['product_description']."' />
                            <br /><label>Sección</label>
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
                            <legend>Insumos</legend>
                            <br /><label class='obligatory'>Producto</label>
                            <span class='select search' id='products'>
                                <div class='select-title'>
                                    <input type='hidden' id='product_id' name='product_id' value='1' />
                                    <input id='product_id_visible' type='text' size='50' />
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

                            <br /><label>Usa / Genera</label>
                            <input type='number' name='observation' min='0' max='9999' step='0.1' placeholder='Cantidad usada...' />
                            <input type='number' name='observation' min='0' max='9999' step='0.1' placeholder='Cantidad generada...' />

                            <br /><label>Anotaciones</label>
                            <textarea name='observation' cols='50' placeholder='Anotaciones...'></textarea>
                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Código<br/>Descripción</th>
                                        <th>Empaque<br/>Anotaciones</th>
                                        <th class='quantity'>Usa<br/>Genera</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>10000000000<br/>PLANTA X VARIANTE Y ANOTACIONES Z B00</td>
                                        <td>B00<br/>Notas u observaciones adicionales</td>
                                        <td class='quantity'>99<br/>99</td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_inventory_control($path, $departments, $products, $resume, $items) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_inventory_control' method='POST' action='$path/control'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Control de inventarios
                        </span>

                        <fieldset style='width:calc(45% - 10px);'>
                            <legend>Resumen</legend>

                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='control_date' value='".(isset($resume['control_date']) ? $resume['control_date'] : date('Y-m-d', strtotime(date('Y-m-d').' +1 DAYS')))."' />

                            <br /><label class='small'>&Aacute;rea</label>
                            <select name='department_id'>
        ";
        foreach ($departments as $department) {
            if (isset($resume['department_id']) && $resume['department_id']==$department['department_id']) {
                parent::$html .= "
                                <option value='".$department['department_id']."' selected>".$department['department_name']."</option>
                ";
            }
            else {
                parent::$html .= "
                                <option value='".$department['department_id']."'>".$department['department_name']."</option>
                ";
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small'>Observaciones</label>
                            <textarea name ='observations' placeholder='Observaciones...' cols='45'>".(isset($resume['observations']) ? $resume['observations'] : '')."</textarea>

                            <br /><label class='small'>&Iacute;tem</label>
                            <span class='select search' id='products'>
                                <div class='select-title'>
                                    <input type='hidden' id='product_id' name='product_id' value='' />
                                    <input id='product_id_visible' type='text' size='50' placeholder='Seleccione &iacute;tem...' autocomplete='off' />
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

                            <br /><table class='data small'>
                                <thead>
                                    <tr>
                                        <th>&Iacute;tem</th>
                                        <th class='quantity'>Cant.</th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($items!=null) {
            foreach ($items as $item) {
                parent::$html .= "
                                    <tr>
                                        <td>[".$item['product_id']."] ".$item['product_description']."</td>
                                        <td class='quantity'>".$item['quantity']."</td>
                                    </tr>
                ";
            }
        }
        parent::$html .= "

                                </tbody>

                                <tfoot>
                                </tfoot>
                            </table>

                            <span class='actions'>
                                <button name='action' value='CLEAR' title='Limpiar'><i class='fas fa-eraser button clear'></i></button>
                                <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                            </span>
                        </fieldset>

                        <fieldset style='width:calc(55% - 10px);'>
                            <legend>Tareas asignadas</legend>
                            <div>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Fecha<br/>Tiempo est.</th>
                                            <th>Responsable<br/>&Aacute;rea</th>
                                            <th>Descripci&oacute;n<br/>Observaciones</th>
                                            <th>Prio<br/>Puntaje</th>
                                        </tr>
                                    </thead>

                                    <tbody>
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
                            <option>Producción</option>
                            <option>Despacho</option>
                            <option>Punto de venta</option>
                        </select>

                        <br /><label class='obligatory'>Área destino</label>
                        <select>
                            <option>Salida</option>
                            <option>Producción</option>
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
                        <input type='text' size='30' name='keyword' placeholder='ID/Nombre/Sección/Categoría...' value='".$filter['keyword']."' />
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
                                <th>Código</th>
                                <th>Descripción</th>
                                <!--<th>Precio</th>-->
                                <th>Sección</th>
                                <!--<th>Categor&iacute;a</th>-->
                                <th>Planta</th>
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
                                <td>".$product['product_id']."</td>
                                <td>".$product['product_description']."</td>
                                <!--<td>$ ".number_format($product['price'], 0, ',', '.')."</td>-->
                                <td>
                                    <form method='POST' action='$path/section'>
                                        <i class='fas fa-layer-group'></i>
                                        <input type='hidden' name='product_id' value='".$product['product_id']."' />
                                        <input type='text' name='section' size='3' value='".$product['section']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <!--
                                <td>
                                    <form method='POST' action='$path/category'>
                                        <i class='fas fa-box-open'></i>
                                        <input type='hidden' name='product_id' value='".$product['product_id']."' />
                                        <select name='category_id'>
                ";
                foreach ($categories as $category) {
                    if ($product['category_id']==$category['category_id']) {
                        parent::$html .= "
                                            <option value='".$category['category_id']."' selected>".$category['category_name']."</option>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <option value='".$category['category_id']."'>".$category['category_name']."</option>
                        ";
                    }
                }
                parent::$html .= "
                                        </select>
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                -->
                                <td>
                                    <form method='POST' action='$path/plant'>
                                        <i class='fas fa-box-open'></i>
                                        <input type='hidden' name='product_id' value='".$product['product_id']."' />
                                        <select name='plant_id'>
                ";
                foreach ($plants as $plant) {
                    if ($product['plant_id']==$plant['plant_id']) {
                        parent::$html .= "
                                            <option value='".$plant['plant_id']."' selected>".$plant['common_name']."</option>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <option value='".$plant['plant_id']."'>".$plant['common_name']."</option>
                        ";
                    }
                }
                parent::$html .= "
                                        </select>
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
                                    <!--
                                    <span class='select'>
                                        <div class='select-title'><i class='fas fa-caret-down'></i>5600 unidades</div>
                                        <div class='select-content'>
                                            <span><span>Producción: </span><span>5000</span></span>
                                            <span><span>Despacho: </span><span>500</span></span>
                                            <span><span>Punto de venta: </span><span>100</span></span>
                ";
                /*foreach (explode('!', $extraction['products']) as $product) {
                    parent::$html .= "
                                            <span title='$product'>$product</span>
                    ";
                }*/
                parent::$html .= "
                                        </div>
                                    </span>
                                    -->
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