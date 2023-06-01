<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ExtractionViews extends View {

    public static function form_view_ticket($path, $sections, $items, $workers) {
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
        if ($items!=null) {
            parent::$html .= "
                                <tbody>
            ";
            foreach ($items as $item) {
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

    public static function form_view_workers($path, $date_ini, $date_end, $workers, $packings) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_view_referral' method='POST' action='$path/workers'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Empleados por d&iacute;a
                        </span>

                        <label>Fecha de labores</label>
                        <input type='date' id='date_ini' name='date_ini' value='".$date_ini."' />
                        <input type='date' id='date_end' name='date_end' value='".$date_end."' />
                        <button name='action' value='SEARCH' title='Buscar planillas'><i class='fas fa-search button search'></i></button>
                        <br/>
                        <fieldset class='width50'>
                            <div style='height:35.9em; overflow-y:auto'>
                                <table class='data' id='extraction-workers'>
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Empleado</th>
                                            <th>Tareas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
        ";
        if ($workers!=null) {
            $last_date = null;
            foreach ($workers as $worker) {
                if ($worker['task_date']!=$last_date) {
                    $last_date = $worker['task_date'];
                    parent::$html .= "
                                        <tr style='border-top:5px solid silver;' class='".(strpos($worker['tasks'], 'JDT')!==false ? 'enabled' : '')."'>
                                            <td>".$worker['task_date']."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                        <tr class='".(strpos($worker['tasks'], 'JDT')!==false ? 'enabled' : '')."'>
                                            <td></td>
                    ";
                }
                parent::$html .= "
                                            <td>".$worker['name']."</td>
                                            <td>
                                                <span class='select tasks'>
                                                    <div class='select-title'><i class='fas fa-caret-down'></i> ".count(explode('!', $worker['tasks']))." Tareas reportadas<!--(".$worker['work_time'].")--></div>
                                                    <div class='select-content'>
                ";
                foreach (explode('!', $worker['tasks']) as $tasks) {
                    $task = explode('|', $tasks);
                    if (count($task)>1 && $task[3]!=='0000-00-00 00:00:00' && $task[1]!='JDT') {
                        parent::$html .= "
                                                        <span>Seccion(es): ".$task[1]."<br/>Tiempo: ".$task[4]." Horas (".substr($task[2], 11, 5)." a ".substr($task[3], 11, 5).")</span>
                        ";
                    }
                    if ($task[1]=='JDT') {
                        parent::$html .= "
                                                        <span>JEFE DE TURNO<br/>Tiempo: ".substr($task[2], 11, 5)." a ".substr($task[3], 11, 5)."</span>
                        ";
                    }
                }
                parent::$html .= "
                                                    </div>
                                                </span>
                                            </td>
                                        </tr>
                ";
            }
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>

                        <fieldset class='width50'>
                            <div style='height:35.9em; overflow-y:auto'>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th>Empleado</th>
                                            <th>Tipo bolsa</th>
                                            <th>Cantidad</th>
                                        </tr>
                                    </thead>
                                    <tbody>
        ";
        if ($packings!=null) {
            $last_name = null;
            foreach ($packings as $packing) {
                if ($packing['name']!=$last_name) {
                    $last_name = $packing['name'];
                    parent::$html .= "
                                        <tr style='border-top:5px solid silver;'>
                                            <td>".$packing['name']."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                        <tr>
                                            <td></td>
                    ";
                }
                parent::$html .= "
                                            <td>".$packing['packing']."</td>
                                            <td>".$packing['quantity']."</td>
                                        </tr>
                ";
            }
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='referral_date_ini' value='".$filter['referral_date_ini']."' />
                        <input type='date' name='referral_date_end' value='".$filter['referral_date_end']."' />
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_extraction_products($path, $items, $filter, $workers, $workers_assigned, $sections, $extractions, $extraction_products, $actions) {
        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete sections'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
                                <fieldset class='full-width'>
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
                                <fieldset class='full-width'>
                                    <legend>Empleados asignados</legend>
                                    <span class='select search workers' id='workers'>
                                        <div class='select-title'>
                                            <input type='hidden' id='worker_id' name='worker_id' />
                                            <input id='worker_id_visible' type='text' size='45' placeholder='Seleccione trabajador...' />
                                        </div>
                                        <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                            <span class='worker_ids' data-value='".$worker['user_data_id']."'>".$worker['name']."</span>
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
                            <table class='data small' id='extraction_items'>
                                <thead>
                                    <tr>
                                        <th>Sec</th>
                                        <th>Producto<br/>(Detalles)</th>
                                        <th class='quantity'>Extr.</th>
                                        <th class='quantity'>Prep.</th>
                                        <th></th>
                                    </tr>
                                </thead>
        ";
        if ($items!=null) {
            parent::$html .= "
                                <tbody>
            ";
            foreach ($items as $item) {
                parent::$html .= "
                                    <tr>
                                        <td>".$item['section']."</td>
                                        <td>
                                            <span class='product-description' title='".$item['product_description']."'>".$item['product_description']."</span>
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
                                <fieldset class='full-width'>
                                    <legend>Tareas asignadas</legend>
                                    <input type='text' name='section' size='4' placeholder='Sección' value='".$filter['section']."' />
                                    <input type='text' name='product' size='25' placeholder='Producto' value='".$filter['product']."' />
                                    <input type='text' name='worker' size='25' placeholder='Empleado' value='".$filter['worker']."' />
                                    <button name='action' value='SEARCH TASKS' title='Filter'><i class='fas fa-search action filter search'></i></button>
                                    <button name='action' value='CLEAR TASKS' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                                </fieldset>
                            </form>
                        </span>
                        <span class='card-table extractions'>
                            <table class='data small' id='extraction_tasks'>
                                <thead>
                                    <tr>
                                        <th>Sección<br/>Items</th>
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
                                    <tr class='".$extraction['class']."'>
                                        <td>
                                            ".$extraction['section_id']."
                                            <br/>
                                            <span class='select products'>
                                                <div class='select-title'>
                                                    <i class='fas fa-caret-down'></i>
                                                    ".(isset($extraction_products[$extraction['extraction_id']][1]) ? $extraction_products[$extraction['extraction_id']][1]." items" : "")."
                                                </div>
                ";
                if (isset($extraction_products[$extraction['extraction_id']][2])) {
                    parent::$html .= "
                                                <div class='select-content'>
                    ";
                    foreach (explode('!', $extraction_products[$extraction['extraction_id']][2]) as $product) {
                        parent::$html .= "
                                                    <span title='$product'>$product</span>
                        ";
                    }
                    parent::$html .= "
                                                </div>
                    ";
                }
                parent::$html .= "
                                            </span>
                                        </td>
                                        <td>
                ";
                $workers = explode('!', $extraction['workers']);
                if (count($workers)<2) {
                    parent::$html .= "
                                                <span>".$workers[0]."</span>
                    ";
                }
                else {
                    parent::$html .= "
                                            <span class='select workers'>
                                                <div class='select-title'>".$workers[0]." [+".(count($workers)-1)."]</div>
                                                <div class='select-content'>
                    ";
                    for ($i=1; $i<count($workers); $i++) {
                        parent::$html .= "
                                                    <div>".$workers[$i]."</div>
                        ";
                    }
                    parent::$html .= "
                                                </div>
                                            </span>
                    ";
                }

                parent::$html .= "
                                        </td>
                                        <td>
                                            ".substr($extraction['start_time'], 0, 16)."
                                            <br/>
                                            ".($extraction['end_time']!='0000-00-00 00:00:00' ? substr(strval($extraction['end_time']), 0, 16) : '')."
                                        </td>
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