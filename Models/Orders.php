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

    public static function add_product_quote($order_id, $product_id, $details, $provider, $price, $observations) {

        return DB::insert(
            "
                INSERT INTO purchase_order_quotes (
                    order_id,
                    product_id,
                    details,
                    provider,
                    price,
                    observations,
                    status
                    )
                VALUES (
                    $order_id,
                    '$product_id',
                    '".htmlentities($details)."',
                    '".htmlentities($provider)."',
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

    public static function export_quote_format() {

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        for ($i=1; $i<=5; $i++) {
            $sheet->setCellValue('A' . $i, 'Hello A' . $i . ' !');
        }

        $sheet->getProtection()->setSheet(true);
        $sheet->getStyle('A1:A5')->getProtection()->setLocked(\PhpOffice\PhpSpreadsheet\Style\Protection::PROTECTION_UNPROTECTED);

        $export_file = "files/TestLockCell.xls";

        $writer = new Xls($spreadsheet);
        $writer->save($export_file);

        /*$order_resume = self::get_order_resume($order['order_id']);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'DESDE');
        $sheet->setCellValue('B1', 'HASTA');
        $sheet->setCellValue('C1', '# DOC');
        $sheet->setCellValue('D1', 'NOMBRE');
        $sheet->setCellValue('E1', 'DESTAJO');
        $sheet->setCellValue('F1', 'PRESTACIONES');
        $sheet->setCellValue('G1', 'OTROS');
        $sheet->setCellValue('H1', 'BALANCE');

        $sheet->getStyle('A1:H1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('C')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER);
        $sheet->getStyle('E:H')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

        for ($i=0; $i<count($order_resume); $i++) {

            $sheet->setCellValue('A'.($i+2), $order_resume[$i]['date_from']);
            $sheet->setCellValue('B'.($i+2), $order_resume[$i]['date_to']);
            $sheet->setCellValue('C'.($i+2), $order_resume[$i]['document_number']);
            $sheet->setCellValue('D'.($i+2), $order_resume[$i]['name']);
            $sheet->setCellValue('E'.($i+2), $order_resume[$i]['earnings']);
            $sheet->setCellValue('F'.($i+2), $order_resume[$i]['deductions']);
            $sheet->setCellValue('G'.($i+2), $order_resume[$i]['other_earnings']);
            $sheet->setCellValue('H'.($i+2), $order_resume[$i]['net_total']);
        }

        foreach(range('A','H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $export_file = "files/REPORTE-".$order['order_id']."_".$order['date_ini']."_".$order['date_end'].".xls";

        $writer = new Xls($spreadsheet);
        $writer->save($export_file);

        DB::update(
            "
                UPDATE order
                SET export_file='$export_file'
                WHERE order_id=".$order['order_id']."
            "
        );*/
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
                            purchase_order_quotes.provider, '|',
                            purchase_order_quotes.price, '|',
                            purchase_order_quotes.observations, '|',
                            purchase_order_quotes.status
                        )
                        ORDER BY purchase_order_quotes.provider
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