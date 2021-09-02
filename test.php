<?php
require "vendor/autoload.php";
require "Config/DB.php";

$reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');

$spreadsheet = $reader->load('G:/_htdocs/sgrosal/files/files/remision.xls');

$worksheet = $spreadsheet->getActiveSheet();

$highestRow = $worksheet->getHighestRow();
$highestColumn = $worksheet->getHighestColumn();
$highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

for ($row=2; $row<=$highestRow; ++$row) {

    $numero = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();
    $fecha = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToTimestamp($worksheet->getCellByColumnAndRow(4, $row)->getValue());
    $nit = $worksheet->getCellByColumnAndRow(5, $row)->getFormattedValue();
    $cliente = $worksheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
    $codigo = $worksheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
    $nombre = $worksheet->getCellByColumnAndRow(10, $row)->getFormattedValue();
    $total = $worksheet->getCellByColumnAndRow(11, $row)->getFormattedValue();
    $fecha_r = $worksheet->getCellByColumnAndRow(19, $row)->getFormattedValue();
    $seccion = $worksheet->getCellByColumnAndRow(20, $row)->getFormattedValue();

    //echo "$numero $fecha $nit $cliente $codigo $nombre $total $fecha_r $seccion<br/>";

    DB::insert(
        "
            INSERT IGNORE INTO clients (client_id, client_name, address, phone, zone_id, route_order)
            VALUES ($nit, '$cliente', '', '', 0, '0')
        "
    );

    DB::insert(
        "
            INSERT IGNORE INTO products (product_id, product_description, status)
            VALUES ('$codigo', '$nombre', 2)
        "
    );

    DB::insert(
        "
            INSERT IGNORE INTO referrals(referral_id, client_id, referral_date, created_by, creation_date, status)
            VALUES ('$numero', '$nit', '".date('Y-m-d', $fecha)."', 0, '$fecha_r', 14)
        "
    );

    DB::insert(
        "
            INSERT IGNORE INTO referral_items(referral_id, product_id, section, quantity, ready, loaded, status)
            VALUES ('$numero', '$codigo', '$seccion', $total, 0, 0, 17)
        "
    );
    /*for ($col = 1; $col <= $highestColumnIndex; ++$col) {
        $value = $worksheet->getCellByColumnAndRow($col, $row)->getFormattedValue();
    }*/
}
?>