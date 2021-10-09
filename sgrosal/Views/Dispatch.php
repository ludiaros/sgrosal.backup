<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class DispatchViews extends View {

    public static function list_dispatch_resume($path, $dispatch_resumes, $sections, $actions) {
        parent::$html .= "
                <div class='modules'>
                <div class='card-list'>
        ";
        $i=-1;
        foreach ($dispatch_resumes as $dispatch_resume) {
            if ($dispatch_resume['data']!=null && count($dispatch_resume['data'])>0) {
                $i++;
                parent::$html .= "
                    <div class='card complete'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
                                <input type='hidden' name='index' value='$i' />
                                <input type='text' name='product' size='25' value='".$dispatch_resume['filter']['product']."' placeholder='Producto' />
                                <button name='action' value='SEARCH' title='Filter'><i class='fas fa-search action filter search'></i></button>
                                <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                                <br/>
                ";
                if ($sections!=null) {
                    foreach ($sections as $section) {
                        if (in_array($section, $dispatch_resume['filter']['sections'], true)) {
                            parent::$html .= "
                                        <button class='section enabled' name='uncheck' value='".$section."'><i class='fas fa-check-circle'></i> ".$section."</button>
                            ";
                        }
                        else {
                            parent::$html .= "
                                        <button class='section disabled' name='check' value='".$section."'><i class='fas fa-circle'></i> ".$section."</button>
                            ";
                        }
                    }
                }
                parent::$html .= "
                            </form>
                        </span>

                        <form>
                        <span class='card-table'>
                            <table class='data small'>
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Sección</th>
                                        <th>Orden dist.</th>
                                        <th style='width:48px; text-align:right;' title='Total'>TTL</th>
                                        <th style='width:48px; text-align:right;' title='Preparado'>PRP</th>
                                        <th style='width:48px; text-align:right;' title='Cargado'>CRG</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                ";
                foreach ($dispatch_resume['data'] as $item) {
                    parent::$html .= "
                                    <tr>
                                        <td style='max-width:256px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>".$item['product_description']."</td>
                                        <td>".$item['section']."</td>
                                        <td>".$item['zone_name']." [".$item['route_order']."]</td>
                                        <td class='income'>".number_format($item['quantity'], 0, ',', '.')."</td>
                    ";
                    if (intval($item['ready'])<intval($item['quantity'])) {
                        parent::$html .= "
                                        <td class='outcome'>".number_format($item['ready'], 0, ',', '.')."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".number_format($item['ready'], 0, ',', '.')."</td>
                        ";
                    }

                    if (intval($item['loaded'])<intval($item['quantity'])) {
                        parent::$html .= "
                                        <td class='outcome'>".number_format($item['loaded'], 0, ',', '.')."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".number_format($item['loaded'], 0, ',', '.')."</td>
                        ";
                    }
                    parent::$html .= "
                                        <td class='actions'>
                    ";
                    /*foreach ($actions as $action) {
                        if (in_array($item['status'], $action['if_status']) && $action['type']=='card') {
                            parent::$html .= "
                                <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                    <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                                </a>
                            ";
                        }
                    }*/
                    parent::$html .= "
                                        </td>
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </span>

                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (/*in_array($item['status'], $action['if_status']) && */$action['type']=='card') {
                        parent::$html .= "
                            <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                            </a>
                        ";
                    }
                }
                parent::$html .= "
                        </span>
                        </form>
                    </div>
                ";
            }
        }
        parent::$html .= "
                </div>
                </div>
        ";
    }
}
?>