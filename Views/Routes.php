<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ExtractionViews extends View {

    public static function form_view_ticket($path, $section, $route_products, $workers) {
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

                            <br/><label>Sección: </label>
                            <span>".$section."</span>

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
                                        <th>PROD.</th>
                                        <th class='quantity'>CANT.</th>
                                    </tr>
                                </thead>
        ";
        if ($route_products!=null) {
            parent::$html .= "
                                <tbody>
            ";
            foreach ($route_products as $item) {
                parent::$html .= "
                                    <tr>
                                        <td>".$item['product_description']."</td>
                                        <td class='quantity'>".number_format(($item['quantity']-$item['ready']), 0, ',', '.')."</td>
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

    public static function list_clients_and_routes($path, $filter, $clients, $zones, $routes, $actions) {

        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete sections'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
        ";
        /*if ($zones!=null) {
            foreach ($zones as $zone) {
                if ($zone['zone_id']>0) {
                    if (in_array($zone['zone_id'], $filter['zones'])) {
                        parent::$html .= "
                                <button class='radio enabled' name='zone' value='".$zone['zone_id']."'><i class='fas fa-check-circle'></i> ".$zone['zone_name']."</button>
                        ";
                    }
                    else {
                        parent::$html .= "
                                <button class='radio disabled' name='zone' value='".$zone['zone_id']."'><i class='fas fa-check-circle'></i> ".$zone['zone_name']."</button>
                        ";
                    }
                }
            }
        }*/
        parent::$html .= "
                                <input type='text' name='subzone' size='40' placeholder='Sub-zona' />

                                <button name='action' value='ADD' title='Filter'><i class='fas fa-plus action filter add'></i></button>
                                <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                            </form>
                        </span>

                        <span class='card-table sections'>
                            <table class='data small'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input type='checkbox' selected/></th>
                                        <th class='quantity'>#</th>
                                        <th>Cliente</th>
                                        <th>Subzona</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($clients!=null) {
            $i=0;
            foreach ($clients as $client) {
                $i++;
                parent::$html .= "
                                    <tr>
                                        <td class='centered'><input type='checkbox' selected/></td>
                                        <td class='quantity'>$i</td>
                                        <td><span title='".$client['client_name']."'>".$client['client_name']."</span></td>
                                        <td>".$client['subzone']."</td>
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
            ";
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </span>

                        <span class='card-actions'>
        ";
        foreach ($actions as $action) {
            //if (in_array($item['status'], $action['if_status']) && $action['type']=='card') {
            if ($action['type']=='card') {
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

                    <div class='card complete routes'>
                        <span class='card-title'>
                            <!--
                            <form class='filter' method='POST' action='$path/filter'>
                                    <button name='action' value='SEARCH TASKS' title='Filter'><i class='fas fa-search action filter search'></i></button>
                                    <button name='action' value='CLEAR TASKS' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                            </form>
                            -->
                        </span>

                        <span class='card-table routes'>
                            <table class='data small' id='route_tasks'>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Nombre</th>
                                        <th>Clientes</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($routes!=null) {
            foreach ($routes as $route) {
                parent::$html .= "
                                    <tr>
                                        <td>".$route['section_id']."</td>
                                        <td></td>
                                        <td>".$route['start_time']."<br/>".$route['end_time']."</td>
                                        <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($route['status'], $action['if_status']) && $action['type']=='table') {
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
                        </span>
                    </div>
                </div>
        ";
    }
}
?>