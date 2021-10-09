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
            if ($dispatch_resume['filter']['checkall']) {
                parent::$html .= "
                                    <button class='section enabled' name='uncheckall' value='".implode(',', $sections)."'><i class='fas fa-check-square'></i> *</button>
                ";
            }
            else {
                parent::$html .= "
                                    <button class='section disabled' name='checkall' value='".implode(',', $sections)."'><i class='fas fa-square'></i> *</button>
                ";
            }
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
                        <span class='card-table dispatch'>
                            <table id='dispatch_resume' class='data small'>
                                <thead>
                                    <tr>
                ";

                $order_by = $dispatch_resume['filter']['order_by'];
                $order_asc = $dispatch_resume['filter']['order_asc'];
                $sort_arrow = $dispatch_resume['filter']['order_asc']=='ASC' ? 'up' : 'down';

                if ($order_by=="section") {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/section/$order_asc/$i'><i class='fas fa-sort-$sort_arrow'></i> Secc.</a></th>
                    ";
                }
                else {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/section/$order_asc/$i'><i class='fas fa-sort'></i> Secc.</a></th>
                    ";
                }

                if ($order_by=="product") {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/product/$order_asc/$i'><i class='fas fa-sort-$sort_arrow'></i> Producto</a></th>
                    ";
                }
                else {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/product/$order_asc/$i'><i class='fas fa-sort'></i> Producto</a></th>
                    ";
                }

                if ($order_by=="route") {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/route/$order_asc/$i'><i class='fas fa-sort-$sort_arrow'></i> Pos.</a></th>
                    ";
                }
                else {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/route/$order_asc/$i'><i class='fas fa-sort'></i> Pos.</a></th>
                    ";
                }

                parent::$html .= "
                                        <th class='quantity' title='Extrayendo'>Ext.</th>
                                        <th class='quantity' title='Preparado / Total'>Prep./Cant.</th>
                ";
                if (isset($actions['load'])) {
                    parent::$html .= "
                                        <th class='centered' title='Preparado'>Prep.</th>
                    ";
                }
                parent::$html .= "
                                        <th class='centered' title='Cargado'>Carg.</th>
                                    </tr>
                                </thead>

                                <tbody>
                ";
                foreach ($dispatch_resume['data'] as $item) {
                    parent::$html .= "
                                    <tr>
                                        <td>".$item['section']."</td>
                                        <td title='".$item['product_description']."'>
                    ";
                    if ($item['status']=='21') {
                        parent::$html .= "
                                            <a class='enabled' href='$path/delete/".$item['referral_id']."/".$item['product_id']."'>".$item['product_description']."</a>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <a class='disabled' href='$path/restore/".$item['referral_id']."/".$item['product_id']."'>".$item['product_description']."</a>
                        ";
                    }
                    if ($item['details']!='') {
                        parent::$html .= "
                                            <br/><span class='warning'>(".$item['details'].")</span>
                        ";
                    }
                    parent::$html .= "
                                        </td>
                                        <td title='".$item['referral_id']." - ".$item['client_name']."'>".$item['route_name']." [".$item['route_order']."]</td>
                    ";
                    if (intval($item['extracting'])<intval($item['quantity'])) {
                        parent::$html .= "
                                        <td class='outcome'>".number_format($item['extracting'], 0, ',', '.')."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".number_format($item['extracting'], 0, ',', '.')."</td>
                        ";
                    }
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
                    if (isset($actions['add'])) {
                        parent::$html .= "
                                        <td class='quantity'>
                                            <form method='POST' action='$path/add'>
                                                <input type='hidden' name='referral_id' value='".$item['referral_id']."' />
                                                <input type='hidden' name='product_id' value='".$item['product_id']."' />
                                                <input type='hidden' name='insert_date' value='".$item['insert_date']."' />
                                                <input style='width:4em;' type='number' name='ready' min='-".($item['ready'])."' max='".($item['quantity']-$item['ready'])."' value='".($item['quantity']-$item['ready'])."' />
                                                <button><i class='fas fa-plus action table plus'></i></button>
                                            </form>
                                        </td>
                        ";
                    }
                    parent::$html .= "
                                        <td class='actions'>
                    ";
                    if (isset($actions['load'])) {
                        if (intval($item['loaded'])>0) {
                            parent::$html .= "
                                            <form method='POST' action='$path/unload'>
                                                <input type='hidden' name='referral_id' value='".$item['referral_id']."' />
                                                <input type='hidden' name='product_id' value='".$item['product_id']."' />
                                                <input type='hidden' name='insert_date' value='".$item['insert_date']."' />
                                                <button><i class='fas fa-toggle-on action toggle on'></i></button>
                                            </form>
                            ";
                        }
                        else {
                            parent::$html .= "
                                            <form method='POST' action='$path/load'>
                                                <input type='hidden' name='referral_id' value='".$item['referral_id']."' />
                                                <input type='hidden' name='product_id' value='".$item['product_id']."' />
                                                <input type='hidden' name='insert_date' value='".$item['insert_date']."' />
                                                <button><i class='fas fa-toggle-off action toggle off'></i></button>
                                            </form>
                            ";
                        }
                    }
                    else {
                        if (intval($item['loaded'])>0) {
                            parent::$html .= "
                                            <i class='fas fa-check-circle status enabled'></i>
                            ";
                        }
                        else {
                            parent::$html .= "
                                            <i class='fas fa-times-circle status disabled'></i>
                            ";
                        }
                    }
                    parent::$html .= "
                                        </td>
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