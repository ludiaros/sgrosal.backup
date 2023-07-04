<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ObligationsViews extends View {

    public static function form_add_obligation($path, $departments, $workers, $types, $categories, $periods) {

        $loader = new FilesystemLoader(__DIR__ . '/obligations');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_obligation.html',
            [
                'path' => $path,
                'departments' => $departments,
                'workers' => $workers,
                'types' => $types,
                'categories' => $categories,
                'periods' => $periods
            ]
        );
    }

    public static function form_edit_obligation($path, $obligation, $departments, $workers, $types, $categories, $periods) {

        $loader = new FilesystemLoader(__DIR__ . '/obligations');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_obligation.html',
            [
                'path' => $path,
                'obligation' => $obligation,
                'departments' => $departments,
                'workers' => $workers,
                'types' => $types,
                'categories' => $categories,
                'periods' => $periods
            ]
        );
    }

    public static function form_obligation_payments($path, $obligation, $payments) {

        $loader = new FilesystemLoader(__DIR__ . '/obligations');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_obligation_payments.html',
            [
                'path' => $path,
                'obligation' => $obligation,
                'payments' => $payments
            ]
        );
    }

    public static function form_view_obligation($path, $obligation, $periods, $payments) {

        $loader = new FilesystemLoader(__DIR__ . '/obligations');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_obligation.html',
            [
                'path' => $path,
                'obligation' => $obligation,
                'periods' => $periods,
                'payments' => $payments
            ]
        );
        /*parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_obligation' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver remisión
                        </span>

                        <br/><label>ID Remisión</label>
                        <input type='number' min='1' max='999999' name='referral_id' value='".$obligation['referral_id']."' disabled />
                        <input type='text' size='2' name='zone_id' value='".$obligation['zone_id']."' disabled />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$obligation['referral_date']."' disabled />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$obligation['client_name']."' disabled />

                        <br/><label>Posición en ruta</label>
                        <input type='text' size='20' value='".$obligation['zone_name']."' disabled />
                        <input type='number' min='0' max='999' value='".$obligation['route_order']."' disabled />
                        </span>

                        <br/><label>Productos</label>
                        <div style='height:440px; overflow:auto;' >
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Inic.</th>
                                    <th class='quantity'>Desp.</th>
                                    <th class='quantity'>Corr.</th>
                                    <th class='quantity'>Fact.</th>
                                </thead>

                                <tbody>
        ";
        $requested = 0;
        $dispatched = 0;
        $amended = 0;
        $obligationd = 0;
        foreach ($obligation_items as $obligation_item) {
            $requested = $obligation_item['quantity'];
            $dispatched = $obligation_item['ready'];
            $amended = $obligation_item['amended'];
            $obligationd = $obligation_item['obligationd'];
            parent::$html .= "
                                    <tr>
                                        <td>".$obligation_item['product_id']."</td>
                                        <td title='".$obligation_item['product_description']."' style='width:50em;'>
                                            ".$obligation_item['product_description']."<br/>".$obligation_item['details']."
                                        </td>
                                        <td>".$obligation_item['section']."</td>
                                        <td class='outcome'>
                                            <strong>".$obligation_item['quantity']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['requested_value'], 2, ',' , '.')."
                                        </td>
            ";
            if ($obligation_item['ready']!=$obligation_item['quantity']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['ready']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['dispatched_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['ready']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['dispatched_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            if ($obligation_item['amended']==0 || ($obligation_item['amended']!=$obligation_item['quantity'] || $obligation_item['amended']!=$obligation_item['ready'])) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['amended']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['amended_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['amended']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['amended_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            if ($obligation_item['obligationd']==0 || $obligation_item['obligationd']!=$obligation_item['amended']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$obligation_item['obligationd']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['obligationd_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$obligation_item['obligationd']."</strong>
                                            <br/>
                                            $ ".number_format($obligation_item['obligationd_value'], 2, ',' , '.')."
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
                        </div>
                    </form>
                </div>
        ";*/
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/obligations');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_obligations($path, $obligations, $periods, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/obligations');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_obligations.html',
            [
                'path' => $path,
                'obligations' => $obligations,
                'periods' => $periods,
                'actions' => $actions
            ]
        );
    }
}
?>
