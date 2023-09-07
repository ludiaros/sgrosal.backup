<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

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

    public static function form_add_inventory_control($path, $warehouses, $workers, $products, $lines, $resume, $items, $status, $controls) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_inventory_control.html',
            [
                'path' => $path,
                'warehouses' => $warehouses,
                'workers' => $workers,
                'products' => $products,
                'lines' => $lines,
                'resume' => $resume,
                'items' => $items,
                'status' => $status,
                'controls' => $controls
            ]
        );
    }

    public static function form_update_inventory_control($path, $control_items) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_update_inventory_control.html',
            [
                'path' => $path,
                'control_items' => $control_items
            ]
        );
    }

    public static function form_view_inventory_control($path, $control_items) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_inventory_control.html',
            [
                'path' => $path,
                'control_items' => $control_items
            ]
        );
    }

    public static function form_print_inventory_control($path, $control_items, $full) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_print_inventory_control.html',
            [
                'path' => $path,
                'control_items' => $control_items,
                'full' => $full
            ]
        );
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

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_products($path, $products, $categories, $plants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_products.html',
            [
                'path' => $path,
                'products' => $products,
                'categories' => $categories,
                'plants' => $plants,
                'actions' => $actions
            ]
        );
    }
}
?>
