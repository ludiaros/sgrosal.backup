<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ProductsViews extends View {

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='30' name='keyword' placeholder='ID/Nombre producto/Categoría...' value='".$filter['keyword']."' />

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_products($path, $products, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Código</th>
                                <th>Descripción</th>
                                <th>Empaque</th>
                                <th>Categoría</th>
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
                                <td>".$product['packing']."</td>
                                <td>".$product['category_name']."</td>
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