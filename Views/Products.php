<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

class ProductsViews extends View {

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

    public static function list_products($path, $products, $categories, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Código</th>
                                <th>Descripción</th>
                                <!--<th>Precio</th>-->
                                <th>Sección</th>
                                <th>Categoría</th>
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
                                        <input type='text' name='section' size='5' value='".$product['section']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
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
                                        <div class='select-title'><i class='fas fa-caret-down'></i>5600 unidades</div>
                                        <div class='select-content'>
                                            <span title=''>Producción: 5000</span>
                                            <span title=''>Despacho: 500</span>
                                            <span title=''>Punto de venta: 100</span>
                ";
                /*foreach (explode(';', $extraction['products']) as $product) {
                    parent::$html .= "
                                            <span title='$product'>$product</span>
                    ";
                }*/
                parent::$html .= "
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