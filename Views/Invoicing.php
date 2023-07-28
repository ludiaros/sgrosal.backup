<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class InvoicingViews extends View {

    public static function form_load_invoices($path, $filter, $colors, $invoices) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_load_invoices' method='POST' action='$path/upload'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Sincronizar remisiones
                        </span>

                        <!--
                        <label>Fecha de despacho</label>
                        <input type='date' name='dispatch_date' min='".date('Y-m-d')."' value='".date('Y-m-d')."' />
                        -->

                        <label class='small'>Fecha rem.</label>
                        <input type='hidden' name='dispatch_date' value='".date('Y-m-d')."' />

                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />

                        <span style='border:1px solid gray; color:gray; font-weight:bold; padding:1px 3px;'>
                            <input id='check_zones' type='checkbox' checked /> TODO
                        </span>
        ";
        foreach ($colors as $color) {
            parent::$html .= "
                        <span style='border:1px solid ".$color['color']."; color:".$color['color']."; font-weight:bold; padding:1px 3px;'>
                            <input type='checkbox' name='zones[]'  value='".$color['zone']."' ".(in_array($color['zone'], $filter['zones']) || count($filter['zones'])==0 ? 'checked' : '')." /> ".$color['zone']." ".$color['abbr']."
                        </span>
            ";
        }
        parent::$html .= "
                        <button name='action' value='SEARCH' title='Buscar remisiones'><i class='fas fa-search button search'></i></button>

                        <div style='height:30em; overflow-y:scroll;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_invoices' type='checkbox' checked /></th>
                                        <th class='quantity'>Remisi&oacute;n</th>
                                        <th class='quantity'>Factura</th>
                                        <th class='quantity'>C.V.</th>
                                        <th class='quantity'>Fecha</th>
                                        <th class='quantity'>Nit</th>
                                        <th>Cliente</th>
                                        <th class='quantity'>Items</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if (count($invoices)>0) {
            foreach ($invoices as $invoice) {
                parent::$html .= "
                                    <tr>
                                        <td class='centered'><input type='checkbox' name='invoices[]' value='".htmlentities(json_encode($invoice))."' checked/></td>
                                        <td class='quantity'>".$invoice['referral_type']." - <strong>".$invoice['referral_id']."</strong></td>
                                        <td class='quantity'>".$invoice['invoice_type']." - <strong>".$invoice['invoice_id']."</strong></td>
                                        <td class='quantity'>".$invoice['zone_id']."</td>
                                        <td class='quantity'>".$invoice['sale_date']."</td>
                                        <td class='quantity'>".$invoice['client_id']."</td>
                                        <td>".$invoice['client_name']."</td>
                                        <td class='quantity'>".$invoice['total_invoiced_items']."</td>
                                    </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='UPLOAD' title='Guardar cambios'><i class='fas fa-upload button upload'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    /*public static function form_load_invoices($path, $date_ini, $date_end, $root, $invoices, $reviewed_by) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_load_invoices' method='POST' action='$path/upload'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Sincronizar remisiones
                        </span>
                        <input type='hidden' name='reviewed_by' value='$reviewed_by' />
                        <br /><label>Periodo</label>
                        <input type='date' id='date_ini' name='date_ini' value='".$date_ini."' />
                        <input type='date' id='date_end' name='date_end' max='$date_end' value='".$date_end."' />
                        <button name='action' value='SEARCH' title='Buscar planillas'><i class='fas fa-search button search'></i></button>
                        <div style='height:30.95em; overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                        <th class='quantity'>Remisi&oacute;n - C.V.</th>
                                        <th class='quantity'>Factura</th>
                                        <th class='quantity'>Fecha</th>
                                        <th class='quantity'>Nit</th>
                                        <th>Cliente</th>
                                        <th>Items</th>
                                        <th>Archivo</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if (count($invoices)>0) {
            foreach ($invoices as $invoice) {
                parent::$html .= "
                                <tr>
                                    <td class='centered'><input type='checkbox' name='invoices[]' value='".htmlentities(json_encode($invoice))."' checked/></td>
                                    <td class='quantity'>".$invoice['referral_id']." - ".$invoice['zone_id']."</td>
                                    <td class='quantity'>".$invoice['invoice_type']." ".$invoice['invoice_number']."</td>
                                    <td class='quantity'>".$invoice['invoice_date']->format('Y-m-d')."</td>
                                    <td class='quantity'>".$invoice['client_id']."</td>
                                    <td>".$invoice['client_name']."</td>
                                    <td>".$invoice['total_invoiced_items']."</td>
                                    <td>".$invoice['file']."</td>
                                </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>
                        <span class='actions'>
                            <button name='action' value='UPLOAD' title='Guardar cambios'><i class='fas fa-upload button upload'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }*/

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
        parent::$html .= "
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
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='referral_date_ini' value='".$filter['referral_date_ini']."' />
                        <input type='date' name='referral_date_end' value='".$filter['referral_date_end']."' />
                        <input type='text' size='25' name='client' placeholder='Remisi&oacute;n / cliente...' value='".$filter['client']."' />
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

    public static function list_invoices($path, $invoices, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Report&oacute;<br/>Fecha</th>
                                <th>Remisi&oacute;n (Zona)<br/>Factura</th>
                                <th>NIT.<br/>Cliente</th>
                                <th>Revis&oacute;<br/>Fecha</th>
                                <!--<th class='quantity' style='width:3em;'>Desp.</th>-->
                                <th class='quantity' style='width:3em;'>Remi.</th>
                                <th class='quantity' style='width:3em;'>Fact.</th>
                                <th>ID Devol.</th>
                                <th>Observaciones</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
        ";
        if ($invoices != null) {
            foreach ($invoices as $invoice) {
                parent::$html .= "
                            <tr class='".($invoice['status']>16 ? $invoice['class'] : '')."'>
                                <td style='text-align:center;'><h1 class='status ".$invoice['class']."' title='".$invoice['title']."'><i class='fas ".$invoice['icon']."'></i></h1></td>
                                <td>".$invoice['reported_by_username']."<br/>".$invoice['referral_date']."</td>
                                <td>
                                    ".$invoice['referral_id']." (".$invoice['zone_id']." - ".$invoice['zone_name'].")
                                    <br/>
                                    ".$invoice['invoice_type']." ".$invoice['invoice_id']."</td>
                                <td>
                                    NIT. ".$invoice['client_id']."
                                    <br/>
                                    <span class='md' title='".$invoice['client_name']."'>".$invoice['client_name']."</span>
                                </td>
                                <td>".$invoice['reviewed_by_username']."<br/>".$invoice['review_date']."</td>
                                <!--<td class='quantity'>".$invoice['ready']."</td>-->
                ";
                if ($invoice['amended']!=$invoice['ready']) {
                    parent::$html .= "
                                <td class='outcome'>".$invoice['amended']."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>".$invoice['amended']."</td>
                    ";
                }
                if ($invoice['invoiced']<$invoice['amended']) {
                    parent::$html .= "
                                <td class='outcome'>".$invoice['invoiced']."</td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td class='income'>".$invoice['invoiced']."</td>
                    ";
                }
                parent::$html .= "
                                <td>
                                    <form method='POST' action='$path/return'>
                                        <input type='hidden' name='referral_id' value='".$invoice['referral_id']."' />
                                        <input type='hidden' name='zone_id' value='".$invoice['zone_id']."' />
                                        <input type='text' name='return_code' size='5' placeholder='ID Devol.' value='".$invoice['return_code']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>

                                <td>
                                    <form method='POST' action='$path/observation'>
                                        <input type='hidden' name='referral_id' value='".$invoice['referral_id']."'/>
                                        <input type='hidden' name='zone_id' value='".$invoice['zone_id']."'/>
                                        <textarea name='observations' rows='2' cols='25'>".$invoice['salesman_observations']."</textarea>
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <td class='actions'>
                ";
                if ($invoice['ready']==$invoice['amended'] && $invoice['amended']==$invoice['invoiced']&& $invoice['invoiced']>0 && $invoice['status']<24) {
                    $invoice['status'] = 24;
                }
                foreach ($actions as $action) {
                    if (in_array($invoice['status'], $action['if_status']) && $action['type']=='card') {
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
        ";
    }
}
?>
