<?php
session_start();
require_once __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

if ($_GET['type']=='pdf') {
    $mpdf = new \Mpdf\Mpdf(['mode'=>'utf-8', 'format'=>'A4-L', 'setAutoTopMargin'=>'stretch']);
    //$mpdf = new mPDF('utf-8', 'A4-L');
    //$mpdf->setAutoTopMargin='stretch';

    $stylesheet = file_get_contents('../Resources/styles/export.css');
    $mpdf->WriteHTML($stylesheet, \Mpdf\HTMLParserMode::HEADER_CSS);
    //$mpdf->WriteHTML($stylesheet, 1);

    $mpdf->SetHTMLHeader(
        "
            <div style='text-align:left; font-weight:bold;'>
                Reporte de movimientos
            </div>
            <div style='text-align:left;'>
                Desde: ".$_SESSION['export']['from']."
            </div>
            <div style='text-align:left;'>
                Hasta: ".$_SESSION['export']['to']."
            </div>
            <hr/>
        "
    );


    $movements = $_SESSION['export']['data'];
    $html = "";

    $html.= "
    <table class='data'>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Descripcion</th>
                <th>Solicitó</th>
                <th>Aprobó</th>
                <th>Caja</th>
                <th>Desde/hacia caja</th>
                <th>Ingreso</th>
                <th>Gasto</th>
            </tr>
        </thead>

        <tbody>
    ";
    $income = 0;
    $outcome = 0;
    foreach ($movements as $movement) {
    $income += $movement['income'];
    $outcome += $movement['outcome'];
    $html .= "
            <tr>
                <td>".$movement['date']."</td>
                <td class='align-right'>".$movement['description']."</td>
                <td>".$movement['requested_by_name']."</td>
                <td>".$movement['approved_by_name']."</td>
                <td>".$movement['this_cashbox_name']."</td>
                <td>".$movement['from_to_cashbox_name']."</td>
                <td class='income'>$ ".number_format($movement['income'], 0, ',', '.')."</td>
                <td class='outcome'>$ ".number_format($movement['outcome'], 0, ',', '.')."</td>
            </tr>
    ";
    }
    $html .= "
        </tbody>

        <tfoot>
            <tr class='totals'>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>TOTAL</td>
                <td class='income'>$ ".number_format($income, 0, ',', '.')."</td>
                <td class='outcome'>$ ".number_format($outcome, 0, ',', '.')."</td>
            </tr>
        </tfoot>
    </table>
    ";

    $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);
    //$mpdf->WriteHTML($html, 2);

    $mpdf->SetHTMLFooter(
        "
            <table width='100%'>
                <tr>
                    <td width='33%' style='text-align:left;'>Reporte de movimientos</td>
                    <td width='33%' align='center'>{PAGENO}/{nbpg}</td>
                    <td width='33%' style='text-align:right;'>{DATE Y-m-d H:i:s}</td>
                </tr>
            </table>
        "
    );
    $mpdf->Output();
}
if ($_GET['type']=='xls') {

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $movements = $_SESSION['export']['data'];

    $sheet->setCellValue('A1', 'FECHA');
    $sheet->setCellValue('B1', 'DESCRIPCION');
    $sheet->setCellValue('C1', 'SOLICITÓ');
    $sheet->setCellValue('D1', 'APROBÓ');
    $sheet->setCellValue('E1', 'CAJA');
    $sheet->setCellValue('F1', 'DESDE/HACIA CAJA');
    $sheet->setCellValue('G1', 'INGRESÓ');
    $sheet->setCellValue('H1', 'EGRESÓ');

    $income = 0;
    $outcome = 0;
    $sheet->getStyle('A1:H1')->getAlignment()->setHorizontal('center');
    $sheet->getStyle('A1:H1')->getFont()->setBold(true);
    $sheet->getStyle('G:H')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

    for ($i=0; $i<count($movements); $i++) {

        $income += $movements[$i]['income'];
        $outcome += $movements[$i]['outcome'];

        $sheet->setCellValue('A'.($i+2), $movements[$i]['date']);
        $sheet->setCellValue('B'.($i+2), html_entity_decode($movements[$i]['description']));
        $sheet->setCellValue('C'.($i+2), $movements[$i]['requested_by_name']);
        $sheet->setCellValue('D'.($i+2), $movements[$i]['approved_by_name']);
        $sheet->setCellValue('E'.($i+2), $movements[$i]['this_cashbox_name']);
        $sheet->setCellValue('F'.($i+2), $movements[$i]['from_to_cashbox_name']);
        $sheet->setCellValue('G'.($i+2), $movements[$i]['income']);
        $sheet->setCellValue('H'.($i+2), $movements[$i]['outcome']);
    }
    $i = count($movements)+3;
    $sheet->getStyle('A'.$i.':H'.$i)->getFont()->setBold(true);
    $sheet->setCellValue('F'.$i, 'TOTAL');
    $sheet->setCellValue('G'.$i, $income);
    $sheet->setCellValue('H'.$i, $outcome);

    foreach(range('A','H') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    $writer = new Xls($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="REPORTE_'.date("Ymd_His").'.xls"');
    $writer->save("php://output");
    echo "<script>window.history.go(-1);</script>";
}
?>