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

    public static function form_payment_record($path, $actions, $epss, $payments) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_payment_record' method='POST' action='$path/payments'>

                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Registrar pago de las EPS
                        </span>

                        <fieldset class='width35 left'>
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

                        <fieldset class='width65 right'>
                            <legend>Labores</legend>

                            <div style='height:calc(100% - 5px); overflow:auto;'>
                                <table class='data' id='payment-records'>
                                    <thead>
                                        <tr>
                                            <th>Empleado</th>
                                            <th>Inicio<br/>Tiempo</th>
                                            <th>EPS<br/>Radicado</th>
                                            <th class='quantity'>Pendiente<br/>Total</th>
                                            <th class='centered'>Pagos</th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        $last_eps = '';
        if ($payments!=null && count($payments)>0) {
            foreach ($payments as $payment) {
                if ($payment['eps']!==$last_eps) {
                    parent::$html .= "
                                        <tr style='border-top:5px solid silver;'>
                    ";
                }
                else {
                    parent::$html .= "
                                        <tr>
                    ";
                }
                $last_eps = $payment['eps'];
                parent::$html .= "
                                            <td>C.C. ".$payment['document_number']."<br/><span>".$payment['name']."</span></td>
                                            <td>".$payment['start_date']."<br/>".$payment['days']." D&iacute;as</td>
                                            <td>".$payment['eps']."<br/>".$payment['tracking_code']."</td>
                                            <td class='quantity'>$ ".number_format($payment['pending'], 0, ',', '.')."<br/>$ ".number_format($payment['value'], 0, ',', '.')."</td>
                                            <td>
                                                <span class='select search' id='payments'>
                                                    <div class='select-title'>
                                                        <input type='hidden' id='payment_id' name='payment_id' value='' />
                                                        <input id='payment_id_visible' type='text' size='50' placeholder='Seleccione pago...' />
                                                    </div>

                                                    <div class='select-content'>
                ";
                if ($payment['eps_payments']!="") {
                    foreach (explode('!', $payment['eps_payments']) as $unassigned_payment) {
                        $unassigned_payment = explode('|', $unassigned_payment);
                        parent::$html .= "
                                                        <span>
                                                            [".$unassigned_payment[1]."]
                                                            ".$unassigned_payment[2]."
                                                            - ".$unassigned_payment[3]."
                                                            <br/>
                        ";
                        if ($unassigned_payment[5]<($payment['pending']-1)) {
                            parent::$html .= "
                                                            $ ".number_format($unassigned_payment[5], 0, ',', '.')."
                                                            de
                                                            $ ".number_format($unassigned_payment[4], 0, ',', '.')."
                            ";
                        }
                        else {
                            parent::$html .= "
                                                            $ ".number_format($unassigned_payment[5], 0, ',', '.')."
                                                            de
                                                            $ ".number_format($unassigned_payment[4], 0, ',', '.')."
                            ";
                        }
                        parent::$html .= "
                                                        </span>
                                                    </div>
                                                </span>
                        ";
                    }
                }
                /*if ($payment['eps_payments']!="") {
                    foreach (explode('!', $payment['eps_payments']) as $unassigned_payment) {
                        $unassigned_payment = explode('|', $unassigned_payment);
                        parent::$html .= "
                                                <div class='payment'>
                                                    <span>
                                                        [".$unassigned_payment[1]."]
                                                        ".$unassigned_payment[2]."
                                                        - ".$unassigned_payment[3]."
                                                        <br/>
                                                        <span style='padding-right:0.25em;'>Disp.: </span>
                        ";
                        if ($unassigned_payment[5]<($payment['pending']-1)) {
                            parent::$html .= "
                                                        <span class='quantity outcome'>$ ".number_format($unassigned_payment[5], 0, ',', '.')."</span>
                            ";
                        }
                        else {
                            parent::$html .= "
                                                        <span class='quantity income'>$ ".number_format($unassigned_payment[5], 0, ',', '.')."</span>
                            ";
                        }
                        parent::$html .= "
                                                        <span style='padding:0 0.25em;'> de </span>
                                                        <span class='quantity'>$ ".number_format($unassigned_payment[4], 0, ',', '.')."</span>
                                                    </span>
                        ";
                        foreach ($actions as $action) {
                            if ($action['type']=='table') {
                                parent::$html .= "
                                                <a href='$path/pay/".$payment['report_id']."/".$unassigned_payment[0]."'>
                                                    <i class='fas fa-money-bill-transfer action big pay'></i>
                                                </a>
                                ";
                            }
                        }
                        parent::$html .= "
                                                </div>
                        ";
                    }
                }*/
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
