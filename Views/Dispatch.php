<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class DispatchViews extends View {

    public static function form_view_item($path, $item) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_item' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del usuario
                        </span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($item['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$item['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$item['document_type']." ".$item['document_number']." - ".$item['name']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$item['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$item['email']."
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Anotaciones</legend>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Reportó</th>
                                        <th>Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2021-07-25</td>
                                        <td>ludiaros</td>
                                        <td>Testing...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='client' placeholder='Remisión / cliente...' value='".$filter['client']."' />
                        <input type='text' size='25' name='zone' placeholder='Zona...' value='".$filter['zone']."' />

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
                foreach ($sections as $section) {
                    if (in_array('"'.$section['section'].'"', $dispatch_resume['filter']['sections'])) {
                        parent::$html .= "
                                <span style='width:48px;'><input type='checkbox' name='sections[]' value='\"".$section['section']."\"' checked /> ".$section['section']."</span>
                        ";
                    }
                    else {
                        parent::$html .= "
                                <span style='width:48px;'><input type='checkbox' name='sections[]' value='\"".$section['section']."\"' /> ".$section['section']."</span>
                        ";
                    }
                }
                parent::$html .= "
                            </form>
                        </span>

                        <form>
                        <span class='card-table'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th style='vertical-align:middle; text-align:center;'><input type='checkbox' checked /></th>
                                        <th>Producto</th>
                                        <th>Sección</th>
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
                                        <th style='vertical-align:middle; text-align:center;'><input type='checkbox' checked /></th>
                                        <td style='max-width:256px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>".$item['product_description']."</td>
                                        <td>".$item['section']."</td>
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