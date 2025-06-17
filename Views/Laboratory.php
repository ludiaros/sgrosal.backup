<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class LaboratoryViews extends View {

    public static function form_add_product($path, $lines, $plants) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_product.html',
            [
                'path' => $path,
                'lines' => $lines,
                'plants' => $plants
            ]
        );
    }

    public static function form_edit_product($path, $product, $prices, $existences, $images) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_product.html',
            [
                'path' => $path,
                'product' => $product,
                'prices' => $prices,
                'existences' => $existences,
                'images' => $images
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

    public static function list_products($path, $products, $plants, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/products');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_products.html',
            [
                'path' => $path,
                'products' => $products,
                'plants' => $plants,
                'actions' => $actions
            ]
        );
    }
}
?>
