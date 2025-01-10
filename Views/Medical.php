<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class MedicalViews extends View {

    public static function form_add_medical_report($path, $workers, $event_types) {

        $loader = new FilesystemLoader(__DIR__ . '/medical');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_medical_report.html',
            [
                'path' => $path,
                'workers' => $workers,
                'event_types' => $event_types
            ]
        );
    }

    public static function form_edit_medical_report($path, $report, $event_types) {

        $loader = new FilesystemLoader(__DIR__ . '/medical');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_medical_report.html',
            [
                'path' => $path,
                'report' => $report,
                'event_types' => $event_types
            ]
        );
    }

    public static function form_view_medical_report($path, $report, $event_types) {

        $loader = new FilesystemLoader(__DIR__ . '/medical');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_medical_report.html',
            [
                'path' => $path,
                'report' => $report,
                'event_types' => $event_types
            ]
        );
    }

    public static function form_payments($path, $payments) {

        $loader = new FilesystemLoader(__DIR__ . '/medical');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_payments.html',
            [
                'path' => $path,
                'payments' => $payments
            ]
        );
    }
/*
    public static function form_payment_record($path, $actions, $epss, $payments) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_payment_record' method='POST' action='$path/payments'>

                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Registrar pago de las EPS
                        </span>

                        <fieldset style='height:calc(100% - 43px); min-width:calc(30% - 10px);'>
                            <legend>Nueva pago</legend>

                            <br /><label>Fecha</label>
                            <input type='date' name='date' value='".date('Y-m-d')."' />

                            <br /><label>EPS</label>
                            <select name='eps'>
        ";
        foreach ($epss as $eps) {
            parent::$html .= "
                                <option>".$eps['eps']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label>C&oacute;digo seguimiento</label>
                            <input type='text' name='tracking_code' size='20' />

                            <br /><label>Valor pagado</label>
                            <input type='number' name='payment' step='0.1' min='0.1' max='99999999' value='0' />

                            <br /><label>Observaciones</label>
                            <textarea name='observations' cols='25'></textarea>

                            <span class='actions'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='form') {
                parent::$html .= "
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset style='height:calc(100% - 43px); float:right; min-width:calc(70% - 10px);'>
                            <legend>Labores</legend>

                            <div style='height:calc(100% - 5px); overflow:auto;'>
                                <table class='data' id='payment-records'>
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>EPS<br/>Referencia</th>
                                            <th class='quantity'>Pago<br/>Sin asignar</th>
                                            <th class='centered'>Pendientes</th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($payments!=null && count($payments)>0) {
            foreach ($payments as $payment) {
                parent::$html .= "
                                        <tr>
                                            <td>".$payment['date']."</td>
                                            <td>".$payment['eps']."<br/>".$payment['tracking_code']."</td>
                                            <td class='quantity'>
                                                $ ".number_format($payment['payment'], 0, ',', '.')."
                                                <br/>
                                                $ ".number_format($payment['unassigned'], 0, ',', '.')."
                                            </td>
                                            <td class='centered'>
                ";
                if ($payment['pending']!="") {
                    foreach (explode('!', $payment['pending']) as $pending_payment) {
                        $pending_payment = explode('|', $pending_payment);
                        parent::$html .= "
                                                <div style='float:left; width:100%; clear:both; border-bottom:1px solid silver;'>
                                                    <span style='width:6em; padding:0.25em;'>[".$pending_payment[1]."]</span>
                                                    <span style='width:15em; padding:0.25em; text-align:left;'>".$pending_payment[2]."</span>
                                                    <span style='width:7.5em; padding:5px; text-align:right;'>$ ".number_format($pending_payment[3], 2, ',', '.')."</span>
                        ";
                        foreach ($actions as $action) {
                            if ($action['type']=='table') {
                                if (in_array($pending_payment[4], $action['if_status'])) {
                                    parent::$html .= "
                                                        <a href='$path/pay/".$payment['payment_id']."/".$pending_payment[0]."'>
                                                            <i class='fas fa-money-check-alt action toggle on'></i>
                                                        </a>
                                                    <br/>
                                    ";
                                }
                                else {
                                    parent::$html .= "
                                                        <a>
                                                            <i class='fas fa-money-check-alt action toggle off'></i>
                                                        </a>
                                                    <br/>
                                    ";
                                }
                            }
                        }
                        parent::$html .= "
                                                </div>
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
                                    </tfoot>
                                </table>
                            </div>
                        </fieldset>

                        <!--
                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                        -->
                    </form>
                </div>
        ";
    }
*/
    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/medical');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_medical_reports($path, $role, $medical_reports, $totals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/medical');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_medical_reports.html',
            [
                'path' => $path,
                'role' => $role,
                'medical_reports' => $medical_reports,
                'totals' => $totals,
                'actions' => $actions
            ]
        );
    }
}
?>
