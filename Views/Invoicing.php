<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class InvoicingViews extends View {

    public static function form_load_invoices($path, $filter, $colors, $invoices) {

        $loader = new FilesystemLoader(__DIR__ . '/invoicing');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_load_invoices.html',
            [
                'path' => $path,
                'filter' => $filter,
                'colors' => $colors,
                'invoices' => $invoices
            ]
        );
    }

    public static function form_review_invoice($path, $invoice, $invoice_items) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_review_invoice' method='POST' action='$path/review'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Revisar remisi&oacute;n
                        </span>
                        <br/><label>ID Remisi&oacute;n</label>
                        <input type='number' min='1' max='999999' name='referral_id' value='".$invoice['referral_id']."' readonly />
                        <input type='text' size='2' name='zone_id' value='".$invoice['zone_id']."' readonly />
                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$invoice['referral_date']."' readonly />
                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$invoice['client_name']."' readonly />
                        <br/><label>Observaciones</label>
                        <textarea cols='50' readonly>".$invoice['salesman_observations']."</textarea>
                        <br/><label>ID Devoluci&oacute;n</label>
                        <input type='text' name='return_code' size='20' value='".$invoice['return_code']."' />
                        </span>
                        <br/><label>Productos</label>
                        <div style='height:calc(100% - 355px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCI&Oacute;N</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Despachado</th>
                                    <th class='quantity'>Remisionado</th>
                                    <th class='quantity'>Facturado</th>
                                </thead>
                                <tbody>
        ";
        $requested = 0;
        $dispatched = 0;
        $amended = 0;
        $invoiced = 0;
        foreach ($invoice_items as $invoice_item) {
            $requested = $invoice_item['quantity'];
            $dispatched = $invoice_item['ready'];
            $amended = $invoice_item['amended'];
            $invoiced = $invoice_item['invoiced'];
            parent::$html .= "
                                    <tr>
                                        <td>".$invoice_item['product_id']."</td>
                                        <td title='".$invoice_item['product_description']."' style='width:50em;'>
                                            ".$invoice_item['product_description']."<br/>".$invoice_item['details']."
                                        </td>
                                        <td>".$invoice_item['section']."</td>
                                        <td class='quantity'>
                                            <strong>".$invoice_item['ready']."</strong>
                                        </td>
            ";
            if ($invoice_item['amended']==0 || ($invoice_item['amended']!=$invoice_item['quantity'] || $invoice_item['amended']!=$invoice_item['ready'])) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$invoice_item['amended']."</strong>
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$invoice_item['amended']."</strong>
                                        </td>
                ";
            }
            if ($invoice_item['invoiced']==0 || $invoice_item['invoiced']!=$invoice_item['amended']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$invoice_item['invoiced']."</strong>
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$invoice_item['invoiced']."</strong>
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
                        <span class='actions'>
                            <button name='action' value='APPROVE' title='Aprobar remisi&oacute;n'><i class='fas fa-check button approve'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_invoice($path, $invoice, $invoice_items) {

        $loader = new FilesystemLoader(__DIR__ . '/invoicing');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_invoice.html',
            [
                'path' => $path,
                'invoice' => $invoice,
                'invoice_items' => $invoice_items
            ]
        );
        /*parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_invoice' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver remisi&oacute;n
                        </span>

                        <br/><label>ID Remisi&oacute;n</label>
                        <input type='number' min='1' max='999999' name='referral_id' value='".$invoice['referral_id']."' disabled />
                        <input type='text' size='2' name='zone_id' value='".$invoice['zone_id']."' disabled />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$invoice['referral_date']."' disabled />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$invoice['client_name']."' disabled />

                        <br/><label>Productos</label>
                        <div style='height:24em; overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCI&Oacute;N</th>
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
        $invoiced = 0;
        foreach ($invoice_items as $invoice_item) {
            $requested = $invoice_item['quantity'];
            $dispatched = $invoice_item['ready'];
            $amended = $invoice_item['amended'];
            $invoiced = $invoice_item['invoiced'];
            parent::$html .= "
                                    <tr>
                                        <td>".$invoice_item['product_id']."</td>
                                        <td title='".$invoice_item['product_description']."' style='width:50em;'>
                                            ".$invoice_item['product_description']."<br/>".$invoice_item['details']."
                                        </td>
                                        <td>".$invoice_item['section']."</td>
                                        <td class='outcome'>
                                            <strong>".$invoice_item['quantity']."</strong>
                                            <br/>
                                            $ ".number_format($invoice_item['requested_value'], 2, ',' , '.')."
                                        </td>
            ";
            if ($invoice_item['ready']!=$invoice_item['quantity']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$invoice_item['ready']."</strong>
                                            <br/>
                                            $ ".number_format($invoice_item['dispatched_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$invoice_item['ready']."</strong>
                                            <br/>
                                            $ ".number_format($invoice_item['dispatched_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            if ($invoice_item['amended']==0 || ($invoice_item['amended']!=$invoice_item['quantity'] || $invoice_item['amended']!=$invoice_item['ready'])) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$invoice_item['amended']."</strong>
                                            <br/>
                                            $ ".number_format($invoice_item['amended_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$invoice_item['amended']."</strong>
                                            <br/>
                                            $ ".number_format($invoice_item['amended_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            if ($invoice_item['invoiced']==0 || $invoice_item['invoiced']!=$invoice_item['amended']) {
                parent::$html .= "
                                        <td class='outcome'>
                                            <strong>".$invoice_item['invoiced']."</strong>
                                            <br/>
                                            $ ".number_format($invoice_item['invoiced_value'], 2, ',' , '.')."
                                        </td>
                ";
            }
            else {
                parent::$html .= "
                                        <td class='income'>
                                            <strong>".$invoice_item['invoiced']."</strong>
                                            <br/>
                                            $ ".number_format($invoice_item['invoiced_value'], 2, ',' , '.')."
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

        $loader = new FilesystemLoader(__DIR__ . '/invoicing');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_invoices($path, $invoices, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/invoicing');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_invoices.html',
            [
                'path' => $path,
                'invoices' => $invoices,
                'actions' => $actions
            ]
        );
    }
}
?>
