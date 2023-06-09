<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class LoansViews extends View {

    public static function form_add_loan($path, $workers, $periods) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_loan.html',
            [
                'path' => $path,
                'workers' => $workers,
                'periods' => $periods
            ]
        );
    }

    public static function form_view_loan($path, $loan, $periods, $payments) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_loan.html',
            [
                'path' => $path,
                'loan' => $loan,
                'periods' => $periods,
                'payments' => $payments
            ]
        );
    }

    public static function form_view_ticket($path, $loan, $periods, $payments) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_ticket.html',
            [
                'path' => $path,
                'loan' => $loan,
                'periods' => $periods,
                'payments' => $payments
            ]
        );
    }

    public static function form_update_payment($path, $loan, $payments) {

        $payment = $payments[0];
        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_update_payment.html',
            [
                'path' => $path,
                'loan' => $loan,
                'payment' => $payments[0],
                'payments' => $payments
            ]
        );
    }

    public static function form_share_revenue($path, $period, $total, $nettotal, $collected, $investments, $distributions) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_share_revenue.html',
            [
                'path' => $path,
                'period' => $period,
                'total' => $total,
                'nettotal' => $nettotal,
                'collected' => $collected['total'],
                'insurance' => $collected['insurance'],
                'investments' => $investments,
                'distributions' => $distributions
            ]
        );
    }

    public static function form_add_investment($path, $workers, $categories, $group, $investments) {

        $loader = new FilesystemLoader(__DIR__ . '/loans');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_investments.html',
            [
                'path' => $path,
                'workers' => $workers,
                'categories' => $categories,
                'group' => $group,
                'investments' => $investments
            ]
        );
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />
                        <input type='text' name='keyword' size='20' placeholder='Tipo/Motivo...' value='".$filter['keyword']."' />
                        <input type='text' name='worker' size='30' placeholder='Recibi&oacute;/Entreg&oacute;...' value='".$filter['worker']."' />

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
                            <button name='action' value='SEARCH' title='Filter loan'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_loans($path, $loans, $periods, $totals, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Reportó</th>
                                <th>Fecha<br/>Empleado</th>
                                <th>Interés - Periodo<br/>Cuota</th>
                                <th>Último pago</th>
                                <th class='quantity'>Intereses<br/>Mora</th>
                                <th class='quantity'>Cantidad</th>
                                <th class='quantity'>Abonos</th>
                                <th class='quantity'>Saldo</th>
                                <th class='actions'></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($loans!=null) {
            foreach ($loans as $loan) {
                parent::$html .= "
                            <tr class='".$loan['class']."'>
                                <td style='text-align:center;'><h1 class='status ".$loan['class']."' title='".$loan['title']."'><i class='fas ".$loan['icon']."'></i></h1></td>
                                <td class='users'>
                                    <span title='Ingresado: ".$loan['creation_date']."'>".$loan['created_by']."</span>
                                </td>
                                <td>
                                    ".$loan['loan_date']."
                                    <br/>
                                    <span class='md' title='".$loan['name']."'>".$loan['name']."</span>
                                </td>
                                <td>
                                    <span class='quantity'>".$loan['interest']." %</span> - ".$periods[$loan['period']]['period_description']."
                                    <br/>
                                    <span class='quantity'>$ ".number_format($loan['fee'], 0, ',', '.')."</span>
                                </td>
                                <td>
                ";
                if ($loan['received']>0) {
                    parent::$html .= "
                                    ".$loan['payment_date']."
                                    <br/>
                                    <span class='quantity ".($loan['received']<$loan['expected'] ? 'outcome' : 'income')."'>$ ".number_format($loan['received'], 0, ',', '.')."</span>
                                    <span>&nbsp;/&nbsp;</span>
                                    <span class='quantity'>$ ".number_format($loan['expected'], 0, ',', '.')."</span>
                    ";
                }
                parent::$html .= "
                                </td>
                                <td class='quantity'>
                                    $ ".number_format($loan['interests'], 2, ',', '.')."
                                    <br/>
                                    $ ".number_format($loan['penalties'], 2, ',', '.')."
                                </td>
                                <td class='outcome'>$ ".number_format($loan['quantity'], 0, ',', '.')."</td>
                                <td class='income'>$ ".number_format($loan['paid'], 0, ',', '.')."</td>
                                <td class='".($loan['paid']<$loan['quantity'] ? 'outcome' : 'income')."'>$ ".number_format($loan['paid']-$loan['quantity'], 0, ',', '.')."</td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($loan['status'], $action['if_status']) && $action['type']=='table') {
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

                        <tfoot>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class='totals'>TOTAL</td>
                                <td class='totals'>$ ".number_format(floatval($totals['revenue']), 0, ',', '.')."</td>
                                <td class='totals outcome'>$ ".number_format(floatval($totals['quantity']), 0, ',', '.')."</td>
                                <td class='totals income'>$ ".number_format(floatval($totals['paid']), 0, ',', '.')."</td>
                                <td class='totals ".($totals['paid']<$totals['quantity'] ? 'outcome' : 'income')."'>$ ".number_format(floatval($totals['paid']-$totals['quantity']), 0, ',', '.')."</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }
}
?>
