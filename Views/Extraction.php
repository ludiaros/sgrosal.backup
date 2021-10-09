<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ExtractionViews extends View {

    public static function form_view_ticket($path, $sections, $extraction_products, $workers) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_ticket' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver ticket
                        </span>

                        <div class='printable'>
                            <br/><label>Fecha: </label>
                            <span>".date('Y-m-d')."</span>

                            <br/><label>Hora inicio: </label>
                            <span>".date('h:i:s A')."</span>

                            <br/><label>Seccion(es): </label>
                            <span>".implode(', ', $sections)."</span>

                            <br/><label>Responsables: </label>
                            <span style='display:inline-block;'>
        ";
        if ($workers!=null) {
            foreach ($workers as $worker) {
                parent::$html .= "
                                <span class='item'>".$worker['name']."</span>
                ";
            }
        }
        parent::$html .= "
                            </span>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Secc.</th>
                                        <th>Producto.</th>
                                        <th class='quantity'>Cant.</th>
                                    </tr>
                                </thead>
        ";
        if ($extraction_products!=null) {
            parent::$html .= "
                                <tbody>
            ";
            foreach ($extraction_products as $item) {
                parent::$html .= "
                                    <tr>
                                        <td>".$item['section']."</td>
                                        <td>
                                            ".$item['product_description']."
                ";
                if ($item['details']!="") {
                     parent::$html .= "
                                            <br/>(".$item['details'].")
                    ";
                }
                parent::$html .= "
                                        </td>
                                        <td class='quantity'>".number_format(($item['quantity']-$item['extracting']), 0, ',', '.')."</td>
                                    </tr>
                ";
            }
            parent::$html .= "
                                </tbody>
            ";
        }
        parent::$html .= "
                            </table>
                        </div>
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

    public static function list_extraction_products($path, $extraction_products, $filter, $workers, $workers_assigned, $sections, $extractions, $actions) {
        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete sections'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Sección</legend>
        ";
        if ($filter['checkall']) {
            parent::$html .= "
                                <button class='section enabled' name='uncheckall' value='".($sections==null?'':implode(',', $sections))."'><i class='fas fa-check-square'></i> *</button>
            ";
        }
        else {
            parent::$html .= "
                                <button class='section disabled' name='checkall' value='".($sections==null?'':implode(',', $sections))."'><i class='fas fa-square'></i> *</button>
            ";
        }
        if ($sections!=null) {
            foreach ($sections as $section) {
                if ($filter['sections']!==null && in_array($section, $filter['sections'], true)) {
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

                            <form id='form_assign_worker' method='POST' action='$path/filter' autocomplete='off'>
                                <fieldset>
                                    <legend>Empleados asignados</legend>

                                    <span class='select workers' id='workers'>
                                        <div class='select-title'>
                                            <input type='hidden' id='worker_id' name='worker_id' />
                                            <input id='worker_id_visible' type='text' size='45' placeholder='Seleccione trabajador...' />
                                        </div>
                                        <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                            <option class='worker_ids' value='".$worker['user_data_id']."'>".$worker['name']."</option>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>

                                    <button name='action' value='ADD' title='Filter'><i class='fas fa-plus action filter add'></i></button>
                                    <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                                    <br/>
        ";
        if ($workers_assigned!=null) {
            foreach ($workers_assigned as $worker) {
                parent::$html .= "
                                    <span class='item'>
                                        <button name='delete' value='".$worker['user_data_id']."' title='Clear filter'><i class='fas fa-times-circle'></i></button>
                                        ".$worker['name']."
                                    </span>
                ";
            }
        }
        parent::$html .= "
                                </fieldset>
                            </form>
                        </span>

                        <span class='card-table sections'>
                            <table class='data small'>
                                <thead>
                                    <tr>
                                        <th>Sec.</th>
                                        <th>Producto<br/>(Detalles)</th>
                                        <th class='quantity'>Extr.</th>
                                        <th class='quantity'>Prep.</th>
                                        <th></th>
                                    </tr>
                                </thead>
        ";
        if ($extraction_products!=null) {
            parent::$html .= "
                                <tbody>
            ";
            foreach ($extraction_products as $item) {
                parent::$html .= "
                                    <tr>
                                        <td>".$item['section']."</td>
                                        <td>
                                            <span style='max-width:17.5em;' title='".$item['product_description']."'>".$item['product_description']."</span>
                ";
                if ($item['details']!="") {
                    parent::$html .= "
                                            <br/><span class='warning'>(".$item['details'].")</span>
                    ";
                }
                parent::$html .= "
                                        </td>
                ";
                if (intval($item['extracting'])<intval($item['quantity'])) {
                    parent::$html .= "
                                        <td class='outcome'>".number_format(($item['quantity']-$item['extracting']), 0, ',', '.')."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                        <td class='income'>".number_format(($item['quantity']-$item['extracting']), 0, ',', '.')."</td>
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
            ";
        }
        parent::$html .= "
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
                    </div>

                    <div class='card complete extractions'>
                        <span class='card-title'>
                            <form class='filter' method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Tareas asignadas</legend>
                                    <input type='text' name='keyword' size='50' placeholder='Buscar por producto/sección' value='".$filter['keyword']."' />
                                    <button name='action' value='SEARCH TASKS' title='Filter'><i class='fas fa-search action filter search'></i></button>
                                    <button name='action' value='CLEAR TASKS' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                                </fieldset>
                            </form>
                        </span>

                        <span class='card-table extractions'>
                            <table class='data small' id='extraction_tasks'>
                                <thead>
                                    <tr>
                                        <th>Sección</th>
                                        <th>Productos</th>
                                        <th>Responsables</th>
                                        <th>Hora inicio<br/>Hora fin</th>
                                        <th></th>
                                    </tr>
                                </thead>
        ";
        if ($extractions!=null) {
            parent::$html .= "
                                <tbody>
            ";
            foreach ($extractions as $extraction) {
                parent::$html .= "
                                    <tr>
                                        <td>".$extraction['section_id']."</td>
                                        <td class='product-description'>
                                            <span class='select'>
                                                <div class='select-title'><i class='fas fa-caret-down'></i>".$extraction['total']." items</div>
                                                <div class='select-content'>
                ";
                foreach (explode(';', $extraction['products']) as $product) {
                    parent::$html .= "
                                                    <span title='$product'>$product</span>
                    ";
                }
                parent::$html .= "
                                                </div>
                                            </span>
                                        </td>

                                        <td>
                ";
                $workers = explode(';', $extraction['workers']);
                if (count($workers)<2) {
                    parent::$html .= "
                                                <span>".$workers[0]."</span>
                    ";
                }
                else {
                    parent::$html .= "
                                            <span class='select'>
                                                <div class='select-title'>".$workers[0]." [+ ".(count($workers)-1)."]</div>
                                                <div class='select-content'>
                    ";
                    for ($i=1; $i<count($workers); $i++) {
                        parent::$html .= "
                                                    <span>".$workers[$i]."</span>
                        ";
                    }
                    parent::$html .= "
                                                </div>
                                            </span>
                    ";
                }

                parent::$html .= "
                                        </td>
                                        <td>".$extraction['start_time']."<br/>".$extraction['end_time']."</td>
                                        <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($extraction['status'], $action['if_status']) && $action['type']=='table') {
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
            parent::$html .= "
                                </tbody>
            ";
        }
        parent::$html .= "
                            </table>
                        </span>
                    </div>
                </div>
        ";
    }
}
?>