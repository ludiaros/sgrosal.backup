<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class RoutesViews extends View {

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/routes');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_referrals_and_routes($path, $filter, $referrals, $routes, $vehicles, $workers, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/routes');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_referrals_and_routes.html',
            [
                'path' => $path,
                'filter' => $filter,
                'referrals' => $referrals,
                'routes' => $routes,
                'vehicles' => $vehicles,
                'workers' => $workers,
                'actions' => $actions
            ]
        );
        /*parent::$html .= "
                <div class='card-list complete'>
                    <div class='card complete referrals'>
                        <form method='POST' action='$path/add'>
                            <span class='card-title'>
                                <input type='date' name='dispatch_date' value='".$filter['dispatch_date']."' readonly />
                                <input type='text' name='route_name' size='25' placeholder='Nombre de la ruta' />
                            </span>

                            <span class='card-table referrals'>
                                <table class='data small'>
                                    <thead>
                                        <tr>
                                            <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                            <th class='centered'>#</th>
                                            <th>
                                                Remisión - Zona
                                                <br />
                                                Cliente
                                            </th>
                                            <!--<th>Orden - Subzona</th>-->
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
                                            <td class='centered'><input style='width:2em;' type='text' size='2' name='positions[".$referral['referral_id']."]' value='$i' /></td>
                                            <!--<td class='quantity'>$i</td>-->
                                            <td>
                                                <span style='max-width:480px;' title='".$referral['client_name']."'>".$referral['referral_id']." - ".$referral['zone_name']."</span>
                                                <br />
                                                ".$referral['client_name']."
                                            </td>
                                            <!--<td>".$referral['route_order']." - ".$referral['subzone']."</td>-->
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
                            <table class='data small' id='routes'>
                                <thead>
                                    <tr>
                                        <th>Fecha<br/>Nombre</th>
                                        <th>[#] Remisión - Cliente</th>
                                        <th>Vehículo<br/>Conductor</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($routes!=null) {
            foreach ($routes as $route) {
                parent::$html .= "
                                    <tr>
                                        <td>".$route['dispatch_date']."<br/>".$route['route_name']."</td>
                                        <td>
                ";
                $clients = explode('!', $route['clients']);
                foreach ($clients as $client) {
                    parent::$html .= "
                                            <div title='".$client."'>".$client."</div>
                    ";
                }
                parent::$html .= "
                                        </td>
                                        <td>
                                            <form method='POST' action='$path/driver'>
                                                <input type='hidden' name='route_id' value='".$route['route_id']."' />
                                                <select name='plate'>
                                                    <option title=''>- Seleccione -</option>
                ";
                foreach ($vehicles as $vehicle) {
                    if ($vehicle['plate']===$route['plate']) {
                        parent::$html .= "
                                                    <option value='".$vehicle['plate']."' selected>".$vehicle['plate']." (".$vehicle['description'].")</option>
                        ";
                    }
                    else {
                        parent::$html .= "
                                                    <option value='".$vehicle['plate']."'>".$vehicle['plate']." (".$vehicle['description'].")</option>
                        ";
                    }
                }
                parent::$html .= "
                                                </select>
                                                <br/>
                                                <select name='driver'>
                                                    <option title=''>- Seleccione -</option>
                ";
                foreach ($workers as $worker) {
                    if (trim(strval($worker['name']))==trim(strval($route['driver']))) {
                        parent::$html .= "
                                                    <option title='".$worker['user_data_id']."' selected>".$worker['name']."</option>
                        ";
                    }
                    else {
                        parent::$html .= "
                                                    <option title='".$worker['user_data_id']."'>".$worker['name']."</option>
                        ";
                    }
                }
                parent::$html .= "
                                                </select>
                                                <br/>
                                                <!--<input type='text' name='driver' size='20' placeholder='Conductor' value='".$route['driver']."' />-->
                                                <button><i class='fas fa-save action table plus'></i></button>
                                            </form>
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
        ";*/
    }
}
?>
