<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class OrdersModel {

    public static function add_order($created_by, $order_date, $department_id, $provider_id, $observations, $items) {

        $creation_date = date('Y-m-d H:i:s');

        $status = DB::insert(
            "
                INSERT INTO purchase_orders (
                    order_date,
                    department_id,
                    provider_id,
                    observations,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$order_date',
                    $department_id,
                    '$provider_id',
                    '".htmlentities($observations)."',
                    $created_by,
                    '$creation_date',
                    190
                )
            "
        );

        if ($status===true) {

            $order = DB::select(
                "
                    SELECT order_id
                    FROM purchase_orders
                    WHERE order_date='$order_date' AND provider_id='$provider_id' AND created_by=$created_by AND creation_date='$creation_date'
                    ORDER BY creation_date DESC
                "
            );

            if (is_array($order) && count($order)>0) {

                $order_id = $order[0]['order_id'];

                $inserts = [];
                foreach ($items as $item) {
                    $inserts[] = "($order_id, '".$item['item_id']."', '".$item['details']."', '".$item['quantity']."', 195)";
                }
                if (count($inserts)>0) {
                    return DB::insert(
                        "
                            INSERT INTO purchase_order_items (order_id, product_id, details, requested, status)
                            VALUES ".implode(',', $inserts)."
                        "
                    );
                }
            }
        }

        return false;
    }

    public static function add_product_quote($order_id, $product_id, $details, $provider_name, $price, $observations) {

        return DB::insert(
            "
                INSERT INTO purchase_order_quotes (
                    order_id,
                    product_id,
                    details,
                    provider_name,
                    price,
                    observations,
                    status
                    )
                VALUES (
                    $order_id,
                    '$product_id',
                    '".htmlentities($details)."',
                    '".htmlentities($provider_name)."',
                    $price,
                    '".htmlentities($observations)."',
                    2
                )
            "
        );
    }

    public static function approve_item($order_id, $product_id, $details, $approved) {

        return DB::update(
            "
                UPDATE purchase_order_items
                SET approved=$approved, status=196
                WHERE order_id=$order_id AND product_id='$product_id' AND details='".htmlentities($details)."'
            "
        );
    }

    public static function export_quote_format($order, $items) {

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->getProtection()->setSheet(true);

        $sheet->setCellValue('A1', "VIVERO EL ROSAL S.A.S");
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A2', "FORMATO DE COTIZACIÓN");
        $sheet->mergeCells('A2:G2');

        $sheet->setCellValue('A4', "FECHA: ");
        $sheet->getStyle('B4')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
        $sheet->getStyle('B4')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->setCellValue('B4', $order['order_date']);

        $sheet->setCellValue('C4', "ID PEDIDO");
        $sheet->setCellValue('D4', $order['order_id']);
        $sheet->getStyle('C4:D4')->getFont()->getColor()->setARGB('FFFFFFFF');

        $sheet->setCellValue('A5', "NIT: ");
        $sheet->getStyle('B5')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
        $sheet->getStyle('B5')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        $sheet->setCellValue('A6', "NOMBRE PROVEEDOR: ");
        $sheet->getStyle('B6')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);
        $sheet->getStyle('B6:G6')->getBorders()->getBottom()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        $sheet->mergeCells('B6:G6');


        $sheet->setCellValue('A8', "CÓDIGO");
        $sheet->setCellValue('B8', "DESCRIPCIÓN");
        $sheet->setCellValue('C8', "DETALLES");
        $sheet->setCellValue('D8', "REQUERIDO");
        $sheet->setCellValue('E8', "DISPONIBLE");
        $sheet->setCellValue('F8', "PRECIO/U");
        $sheet->setCellValue('G8', "TOTAL");
        $sheet->setCellValue('H8', "OBSERVACIONES POR EL PROVEEDOR");

        for ($i=0; $i<count($items); $i++) {
            $sheet->setCellValue('A'.($i+9), $items[$i]['product_id']);
            $sheet->setCellValue('B'.($i+9), $items[$i]['product_description']);
            $sheet->setCellValue('C'.($i+9), $items[$i]['details']);
            $sheet->setCellValue('D'.($i+9), $items[$i]['approved']);
        }

        $sheet->getStyle('A1:G2')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:G2')->getFont()->setBold(true);

        $sheet->getStyle('B6')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER);
        $sheet->getStyle('A4:A6')->getFont()->setBold(true);

        $sheet->getStyle('A8:G8')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A8:G8')->getFont()->setBold(true);

        $sheet->getStyle('A9:D'.count($items)+8)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A9:D'.count($items)+8)->getFill()->getStartColor()->setARGB('F0F0F0');

        $sheet->getStyle('E9:H'.count($items)+8)->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);

        $sheet->getStyle('D:E')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER);
        $sheet->getStyle('F:G')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

        $borders = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ]
            ]
        ];

        $sheet->getStyle('A8:H'.count($items)+8)->applyFromArray($borders);

        foreach(range('A','H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $filepath = "files/COTIZACION_".$order['order_id']."_".$order['order_date'].".xls";

        $writer = new Xls($spreadsheet);
        $writer->save($filepath);

        return $filepath;
    }

    public static function import_quote_format($file) {

        $inserts = [];

        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');
        $spreadsheet = $reader->load("$file");
        $worksheet = $spreadsheet->getActiveSheet();
        $highestRow = $worksheet->getHighestRow();

        $order_id = $worksheet->getCellByColumnAndRow(4, 4)->getValue();
        $provider_id = $worksheet->getCellByColumnAndRow(2, 5)->getValue();
        $provider_name = $worksheet->getCellByColumnAndRow(2, 6)->getValue();

        for ($row=9; $row<=$highestRow; ++$row) {
            $product_id = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
            $details = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
            $available = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
            $price = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
            $total = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
            $observations = $worksheet->getCellByColumnAndRow(8, $row)->getValue();

            $inserts[] = "
                (
                    $order_id,
                    '$product_id',
                    '".htmlentities($details)."',
                    '$provider_id',
                    '$provider_name',
                    $available,
                    $price,
                    $total,
                    '".htmlentities($observations)."',
                    2
                )
            ";
        }

        return $inserts;
    }

    public static function get_order($order_id) {

        $where = "order_id=$order_id";

        return DB::select(
            "
                SELECT
                    purchase_orders.order_id,
                    purchase_orders.order_date, purchase_orders.observations,
                    departments.department_id, departments.department_name,
                    user_data.document_number, user_data.name AS provider_name,
                    created.username AS created_by, purchase_orders.creation_date,
                    updated.username AS updated_by, purchase_orders.update_date,
                    requested.name AS requested_by
                FROM purchase_orders
                LEFT JOIN departments ON departments.department_id=purchase_orders.department_id
                LEFT JOIN user_data ON user_data.document_number=purchase_orders.provider_id
                LEFT JOIN user_accounts AS created ON created.user_id=purchase_orders.created_by
                LEFT JOIN user_data AS requested ON requested.user_data_id=created.user_data_id
                LEFT JOIN user_accounts AS updated ON updated.user_id=purchase_orders.updated_by
                WHERE $where
            "
        );
    }

    public static function get_order_items($order_id) {

        $where = "purchase_order_items.order_id=$order_id";

        return DB::select(
            "
                SELECT
                    purchase_order_items.order_id,
                    products.product_id, products.product_description, purchase_order_items.details,
                    purchase_order_items.requested, purchase_order_items.approved, purchase_order_items.received, purchase_order_items.invoiced,
                    purchase_order_items.invoiced*purchase_order_items.final_price AS value,
                    GROUP_CONCAT(
                        CONCAT(
                            purchase_order_quotes.provider_name, '|',
                            purchase_order_quotes.price, '|',
                            purchase_order_quotes.observations, '|',
                            purchase_order_quotes.status
                        )
                        ORDER BY purchase_order_quotes.provider_name
                        SEPARATOR '!'
                    ) AS quotes,
                    MIN(purchase_order_quotes.price) AS min_price,
                    purchase_order_items.status
                FROM purchase_order_items
                LEFT JOIN products ON products.product_id=purchase_order_items.product_id
                LEFT JOIN purchase_order_quotes ON (purchase_order_quotes.order_id, purchase_order_quotes.product_id, purchase_order_quotes.details)=(purchase_order_items.order_id, purchase_order_items.product_id, purchase_order_items.details)
                WHERE $where
                GROUP BY purchase_order_items.order_id, purchase_order_items.product_id, purchase_order_items.details
            "
        );
    }

    public static function get_orders($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "purchase_orders.status DESC, purchase_orders.order_id";

        return DB::select(
            "
                SELECT
                    purchase_orders.order_id,
                    purchase_orders.order_date, purchase_orders.observations,
                    departments.department_id, departments.department_name,
                    user_data.document_number, user_data.name AS provider_name,
                    created.username AS created_by, purchase_orders.creation_date,
                    updated.username AS updated_by, purchase_orders.update_date,
                    requested.name AS requested_by,
                    SUM(IFNULL(purchase_order_items.invoiced, 0)) AS ready,
                    SUM(IFNULL(purchase_order_items.approved, 0)) AS total,
                    GROUP_CONCAT(
                        CONCAT(
                            purchase_order_items.product_id, '|',
                            products.product_description, '|',
                            purchase_order_items.details, '|',
                            purchase_order_items.requested, '|',
                            IFNULL(purchase_order_items.approved, 0), '|',
                            IFNULL(purchase_order_items.received, 0), '|',
                            IFNULL(purchase_order_items.invoiced, 0), '|',
                            IFNULL(purchase_order_items.invoiced*purchase_order_items.final_price, 0), '|',
                            purchase_order_items.status
                        )
                        SEPARATOR '!'
                    ) AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM purchase_orders
                LEFT JOIN departments ON departments.department_id=purchase_orders.department_id
                LEFT JOIN user_data ON user_data.document_number=purchase_orders.provider_id
                LEFT JOIN user_accounts AS created ON created.user_id=purchase_orders.created_by
                LEFT JOIN user_data AS requested ON requested.user_data_id=created.user_data_id
                LEFT JOIN user_accounts AS updated ON updated.user_id=purchase_orders.updated_by
                LEFT JOIN purchase_order_items ON purchase_order_items.order_id=purchase_orders.order_id
                LEFT JOIN products ON products.product_id=purchase_order_items.product_id
                LEFT JOIN status_descriptions ON purchase_orders.status=status_descriptions.status
                WHERE $where
                GROUP BY purchase_orders.order_id
                ORDER BY $order
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                    break;

                case 'AD01':
                    $where .= "
                    ";
                    break;

                case 'AX01':
                    $where .= "
                    ";
                    break;

                case 'TR02':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND orders.created_by=".$filter['user_id']."
                    ";

            }

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND purchase_orders.order_date>='".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND purchase_orders.order_date<='".$filter['date_end']."'";
            }

            if (isset($filter['department']) && $filter['department']!==null) {
                $where .= " AND purchase_orders.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND purchase_orders.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }
}
?>