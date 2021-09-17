<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class RoutesViews extends View {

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

    public static function list_referrals_and_routes($path, $filter, $referrals, $routes, $actions) {

        parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete'>
                        <form method='POST' action='$path/add'>
                            <span class='card-title'>
                                <input type='date' name='dispatch_date' value='".date('Y-m-d')."' />
                                <input type='text' name='route_name' size='25' placeholder='Nombre de la ruta' />
                            </span>

                            <span class='card-table referrals'>
                                <table class='data small'>
                                    <thead>
                                        <tr>
                                            <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                            <th class='quantity'>#</th>
                                            <th>Remisión - Cliente</th>
                                            <th>Zona</th>
                                            <th>Orden - Subzona</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($referrals!=null) {
            $i=0;
            foreach ($referrals as $referral) {
                $i++;
                parent::$html .= "
                                        <tr>
                                            <td class='centered'><input type='checkbox' name='referrals[]' value='".$referral['referral_id']."' checked/></td>
                                            <td class='quantity'>$i</td>
                                            <td><span style='max-width:480px;' title='".$referral['client_name']."'>".$referral['referral_id']." - ".$referral['client_name']."</span></td>
                                            <td>".$referral['zone_name']."</td>
                                            <td>".$referral['route_order']." - ".$referral['subzone']."</td>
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
                                <button name='action' value='ADD'><i class='fas ".$action['action_icon']." ".$action['action_class']."'></i></button>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </form>
                    </div>

                    <div class='card complete'>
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
                                        <td>".$route['dispatch_date']."</td>
                                        <td>".$route['route_name']."</td>
                                        <td>
                ";
                $clients = explode(';', $route['clients']);
                foreach ($clients as $client) {
                    parent::$html .= "
                                            <div>".$client."</div>
                    ";
                }
                parent::$html .= "
                                        </td>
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