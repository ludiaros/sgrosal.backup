<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ClientsViews extends View {

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/clients');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_client_debts($path, $clients) {

        $loader = new FilesystemLoader(__DIR__ . '/clients');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_client_debts.html',
            [
                'path' => $path,
                'clients' => $clients
            ]
        );
    }

    public static function list_clients($path, $clients, $zones, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/clients');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_clients.html',
            [
                'path' => $path,
                'clients' => $clients,
                'zones' => $zones,
                'actions' => $actions
            ]
        );
        /*parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>NIT</th>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Zona</th>
                                <th><i class='fas fa-route'></i> Sub-zona [Orden]</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($clients!=null) {
            foreach ($clients as $client) {
                parent::$html .= "
                            <tr>
                                <td><h1 class='status ".$client['class']."' title='".$client['title']."'><i class='fas ".$client['icon']."'></i></h1></td>
                                <td>".$client['client_id']."</td>
                                <td>".$client['client_name']."</td>
                                <td>".$client['address']."</td>
                                <td>".$client['phone']."</td>
                                <td>".$client['zone_name']." - ".$client['zone_id']."</td>
                                <td>
                                    <form method='POST' action='$path/order'>
                                        <i class='fas fa-route'></i>
                                        <input type='hidden' name='client_id' value='".$client['client_id']."' />
                                        <input type='hidden' name='zone_id' value='".$client['zone_id']."' />
                                        <input style='width:auto;' type='text' name='subzone' size='20' value='".$client['subzone']."' />
                                        [<input type='number' min='0' max='999' step='0.1' name='route_order' value='".$client['route_order']."' />]
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <td>
                ";
                foreach ($actions as $action) {
                    if (in_array($client['status'], $action['if_status']) && $action['type']=='card') {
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
        ";*/
    }
}
?>