<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class DispatchViews extends View {

    public static function list_dispatch_resume($path, $dispatch_resumes, $sections, $actions) {
        parent::$html .= "
                <div class='card-list complete screen-divide-".count($dispatch_resumes)."'>
        ";
        $i=-1;
        foreach ($dispatch_resumes as $dispatch_resume) {
            $i++;
            parent::$html .= "
                    <div class='card complete'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Secciones</legend>
                                    <input type='hidden' name='index' value='$i' />
            ";
            if ($sections!=null) {
                foreach ($sections as $section) {
                    if ($dispatch_resume['filter']['sections']!==null && in_array($section, $dispatch_resume['filter']['sections'], true)) {
                        parent::$html .= "
                                    <button class='section enabled' name='uncheck' value='".$section."'><i class='fas fa-check-square'></i> ".$section."</button>
                        ";
                    }
                    else {
                        parent::$html .= "
                                    <button class='section disabled' name='check' value='".$section."'><i class='fas fa-square'></i> ".$section."</button>
                        ";
                    }
                }
            }
            parent::$html .= "
                                </fieldset>
                            </form>

                            <form method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Buscar item</legend>
                                    <input type='hidden' name='index' value='$i' />
                                    <input type='text' name='zone' size='15' value='".$dispatch_resume['filter']['zone']."' placeholder='Zona' />
                                    <input type='text' name='product' size='25' value='".$dispatch_resume['filter']['product']."' placeholder='Producto' />
                                    <button name='action' value='SEARCH' title='Filter'><i class='fas fa-search action filter search'></i></button>
                                    <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                                </fieldset>
                            </form>
                        </span>
            ";
            if ($dispatch_resume['data']!=null) {
                parent::$html .= "
                        <span class='card-table'>
                            <table id='dispatch_resume' class='data small'>
                                <thead>
                                    <tr>
                                        <th>Secc.</th>
                                        <th>Producto</th>
                                        <th>Orden dist.</th>
                                        <th style='width:48px; text-align:right;' title='Total'>PRP/TTL</th>
                                        <th style='width:48px; text-align:center;' title='Preparado'>PRP</th>
                                        <th style='width:48px; text-align:center;' title='Cargado'>CRG</th>
                                    </tr>
                                </thead>

                                <tbody>
                ";
                foreach ($dispatch_resume['data'] as $item) {
                    parent::$html .= "
                                    <tr>
                                        <td>".$item['section']."</td>
                                        <td title='".$item['product_description']."'>".$item['product_description']."</td>
                                        <td>".$item['zone_name']." [".$item['route_order']."]</td>
                    ";
                    if (intval($item['ready'])<intval($item['quantity'])) {
                        parent::$html .= "
                                        <td class='outcome'>".number_format($item['ready'], 0, ',', '.')." / ".number_format($item['quantity'], 0, ',', '.')."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".number_format($item['ready'], 0, ',', '.')." / ".number_format($item['quantity'], 0, ',', '.')."</td>
                        ";
                    }
                    parent::$html .= "
                                        <td class='quantity'>
                                            <form method='POST' action='$path/add'>
                                                <input type='hidden' name='product_id' value='".$item['product_id']."' />
                                                <input type='hidden' name='referral_id' value='".$item['referral_id']."' />
                                                <input type='hidden' name='insert_date' value='".$item['insert_date']."' />
                                                <input type='number' name='ready' min='-".($item['ready'])."' max='".($item['quantity']-$item['ready'])."' value='".($item['quantity']-$item['ready'])."' />
                                                <button><i class='fas fa-plus action table plus'></i></button>
                                            </form>
                                        </td>
                    ";
                    if (intval($item['loaded'])>0) {
                        parent::$html .= "
                                        <td class='actions'><button><i class='fas fa-toggle-on action toggle on'></i></button></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='actions'>
                                            <form method='POST' action='$path/load'>
                                                <input type='hidden' name='product_id' value='".$item['product_id']."' />
                                                <button><i class='fas fa-toggle-off action toggle off'></i></button>
                                            </form>
                                        </td>
                        ";
                    }
                    parent::$html .= "
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </span>
                ";
            }
            parent::$html .= "
                    </div>
            ";
        }
        parent::$html .= "
                </div>
        ";
    }
}
?>