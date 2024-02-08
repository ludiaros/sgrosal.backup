<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class CashboxViews extends View {

    public static function form_add_initial_movement($path, $role, $workers, $accounts, $banks, $departments, $cash_regs, $types, $categories, $resume, $movements) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_initial_movement.html',
            [
                'path' => $path,
                'role' => $role,
                'workers' => $workers,
                'accounts' => $accounts,
                'banks' => $banks,
                'departments' => $departments,
                'cash_regs' => $cash_regs,
                'types' => $types,
                'categories' => $categories,
                'resume' => $resume,
                'movements' => $movements
            ],
        );
    }

    public static function form_transfer($path, $role, $cashboxes, $queries, $cashbox_id, $date_end, $transfers, $balance) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_transfer.html',
            [
                'path' => $path,
                'role' => $role,
                'cashboxes' => $cashboxes,
                'queries' => $queries,
                'cashbox_id' => $cashbox_id,
                'date_end' => $date_end,
                'transfers' => $transfers,
                'balance' => $balance
            ]
        );
    }

    public static function form_report($path, $filter, $cashbox, $balance, $movements) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_report.html',
            [
                'path' => $path,
                'filter' => $filter,
                'cashbox' => $cashbox,
                'balance' => $balance,
                'movements' => $movements
            ]
        );
    }

    public static function form_add_movement($path, $role, $reference, $workers, $accounts, $banks, $departments, $cash_regs, $types, $categories, $resume, $movements) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader, ['debug' => true]);
        $twig->addExtension(new \Twig\Extension\DebugExtension());

        parent::$html .= $twig->render(
            'form_add_movement.html',
            [
                'path' => $path,
                'role' => $role,
                'reference' => $reference,
                'workers' => $workers,
                'accounts' => $accounts,
                'banks' => $banks,
                'departments' => $departments,
                'cash_regs' => $cash_regs,
                'types' => $types,
                'categories' => $categories,
                'resume' => $resume,
                'movements' => $movements
            ]
        );
    }

    public static function form_sync_movements($path, $date_end, $cashbox, $movements) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_sync_movements.html',
            [
                'path' => $path,
                'date_end' => $date_end,
                'cashbox' => $cashbox,
                'movements' => $movements
            ]
        );
    }

    public static function form_edit_movement($path, $movement, $workers, $accounts, $banks, $departments, $cash_regs, $types, $categories) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_movement.html',
            [
                'path' => $path,
                'movement' => $movement,
                'workers' => $workers,
                'accounts' => $accounts,
                'banks' => $banks,
                'departments' => $departments,
                'cash_regs' => $cash_regs,
                'types' => $types,
                'categories' => $categories
            ]
        );
    }

    public static function form_view_movement($path, $movement, $reference, $linked, $invoices) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_movement.html',
            [
                'path' => $path,
                'movement' => $movement,
                'reference' => $reference,
                'linked' => $linked,
                'invoices' => $invoices
            ]
        );
    }

    public static function form_invoice($path, $movement_id, $invoices, $invoice) {
        parent::$html .= "
                <div id='form_add_invoice' class='form-action'>
                    <form method='POST' action='$path/invoice'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Anexar factura
                        </span>
                        <input type='hidden' name='movement_id' value='$movement_id' />

                        <fieldset>
                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='invoice_date' value='".($invoice!=null ? $invoice['invoice_date'] : '')."' required />

                            <br /><label class='small'>N&uacute;mero</label>
                            <input type='text' name='invoice_id' size='15' placeholder='N&uacute;mero de factura...' value='".($invoice!=null ? $invoice['invoice_date'] : '')."' required />

                            <br /><label class='small'>Proveedor</label>
                            <input type='text' name='supplier_id' size='15' placeholder='NIT proveedor...' value='".($invoice!=null ? $invoice['supplier_id'] : '')."' required />
                            <input type='text' name='supplier_name' size='40' placeholder='Nombre proveedor...' value='".($invoice!=null ? $invoice['supplier_name'] : '')."' required />

                            <br /><label class='small'>Contacto</label>
                            <input type='text' name='city' size='15' placeholder='Ciudad...' value='".($invoice!=null ? $invoice['city'] : '')."' />
                            <input type='text' name='phone' size='10' placeholder='Tel&eacute;fono...' value='".($invoice!=null ? $invoice['phone'] : '')."' />
                            <input type='text' name='email' size='20' placeholder='Correo electr&oacute;nico...' value='".($invoice!=null ? $invoice['email'] : '')."' />

                            <br /><label class='small'>Base grabable</label>
                            <input type='number' name='base_value' step='0.01' min='1' max='999999999' placeholder='Valor base...' value='".($invoice!=null ? $invoice['base_value'] : '')."' required />

                            <!--
                            <br /><label class='small'>Observaciones</label>
                            <textarea name='observations' placeholder='Observaciones...' cols='50'></textarea>
                            -->

                            <br /><label class='small top-align'>Impuestos</label>
                            <table class='data inline' id='invoice_taxes'>
                                <thead>
                                    <tr>
                                        <th>Concepto</th>
                                        <th class='quantity'>Valor</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td><input type='text' name='taxes[0][name]' size='20' placeholder='Otro (especificar)...' /></td>
                                        <td class='quantity'><input type='number' name='taxes[0][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[1][name]' size='20' value='IVA' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[1][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[2][name]' size='20' value='Impuesto consumo' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[2][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[3][name]' size='20' value='Retenci&oacute;n en la fuente' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[3][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[4][name]' size='20' value='ICA retenido' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[4][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                    <tr>
                                        <td><input type='text' name='taxes[5][name]' size='20' value='IVA retenido' readonly /></td>
                                        <td class='quantity'><input type='number' name='taxes[5][value]' step='0.01' min='0' max='99999999' value='0' /></td>
                                    </tr>
                                </tbody>
                            </table>

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Nro. Factura<br/>Fecha</th>
                                        <th>Proveedor</th>
                                        <th class='quantity'>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($invoices!=null) {
            foreach ($invoices as $invoice) {
                if ($invoice['invoice_id']!='') {
                    parent::$html .= "
                                        <tr>
                                            <td>".$invoice['invoice_id']."<br/>".$invoice['invoice_date']."</td>
                                            <td title='Tel&eacute;fono: ".$invoice['phone']."\nEmail: ".$invoice['email']."\nCiudad: ".$invoice['city']."'>
                                                NIT. ".$invoice['supplier_id']."<br/>".$invoice['supplier_name']." <i class='fas fa-circle-info'></i>
                                            </td>
                                            <td class='quantity'>
                                                <span class='select'>
                                                    <div class='select-title'>$ ".number_format($invoice['total'], 0, ',', '.')."</div>
                                                    <div class='select-content'>
                                                        <div>
                                                            <span style='width:8em;'>Base grabable</span>$ ".number_format($invoice['base_value'], 2, ',', '.')."
                                                        </div>
                    ";
                    if ($invoice['tax_list']!='') {
                        foreach (explode('!', $invoice['tax_list']) as $tax) {
                            $tax = explode('|', $tax);
                            parent::$html .= "
                                                        <div>
                                                            <span style='width:8em;'>".$tax[0]."</span> $ ".number_format($tax[1], 2, ',', '.')."
                                                        </div>
                            ";
                        }
                    }
                    parent::$html .= "
                                                    </div>
                                                </span>
                                            </td>
                                            <td></td>
                                        </tr>
                    ";
                }
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_add_user($path, $user, $document_types, $users) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_user.html',
            [
                'path' => $path,
                'user' => $user,
                'document_types' => $document_types,
                'users' => $users
            ]
        );
    }

    public static function form_view_ticket($path, $movements) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader, ['debug' => true]);
        $twig->addExtension(new \Twig\Extension\DebugExtension());

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'resume' => $movements[0],
                'movements' => $movements
            ]
        );
        /*parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_ticket' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver ticket
                        </span>
                        <div class='printable printable-sm'>
                            <p class='text-center m-0 p-0'>ARTESANÍAS Y VIVERO EL ROSAL S.A.S</p>
                            <p class='text-center m-0 p-0'>CL 27 3 OESTE 54 VIA RIOFRÍO</p>
                            <p class='text-center m-0 p-0'>TÉL: 2257151</p>
                            <p class='text-center m-0 p-0'>TULUÁ - VALLE</p>
                            <p class='text-center m-0 p-0'>NIT. 900485012</p>
                            <br/>
                            <br/>".($movement['income']>0 ? 'RECIBO DE CAJA' : 'COMPROBANTE DE EGRESO')." Nro. ".$movement['movement_id']."
                            <br/><label class='small'>Fecha: </label>".$movement['movement_date']."
                            <br/>
                            <br/>".($movement['income']>0 ? 'RECIBIMOS DE:' : 'ENTREGAMOS A:')."
                            <br/><label class='small'>Nro. Doc.: </label>".$movement['document_type']." ".$movement['document_number']."
                            <br/><label class='small'>Nombre: </label>".$movement['requested_by']."
                            <br/><label class='small'>Tel&eacute;fono: </label>".$movement['phone']."
                            <br/><label class='small'>C. Costos: </label>".$movement['department_name']."
                            <br/>
                            <br/>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Desc.</th>
                                        <th class='quantity'>Valor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            ".$movement['category_description']."
                                            ".($movement['details']!='' ? '<br/>'.$movement['details'] : '')."
                                        </td>
                                        <td class='quantity'>$ ".number_format($movement['income']>0 ? $movement['income'] : $movement['outcome'], 0, ',', '.')."</td>
                                    </tr>
                                </tbody>
                            </table>
                            <br/>
                            <br/>
                            <br/>
                            <br/>
                            <hr/>
                            Recibi&oacute;

                        </div>
                    </form>
                </div>
        ";*/
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_movements($path, $role, $movements, $totals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/cashbox');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_movements.html',
            [
                'path' => $path,
                'role' => $role,
                'movements' => $movements,
                'totals' => $totals,
                'actions' => $actions
            ]
        );
    }
}
?>