<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class OrdersModel {

    public static function add_order($filter, $created_by, $date_ini, $date_end, $worker_ids) {

        /*DB::insert(
            "
                INSERT INTO order_others(
                    worker_id,
                    day,
                    parameter_description,
                    value,
                    modifier,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $worker_id,
                    $day,
                    $parameter_description,
                    $value,
                    $modifier,
                    $created_by,
                    $creation_date,
                    $status
                )
            "
        );*/
    }

    public static function export_liquidation($order) {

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
                    order.order_id,
                    order.date_ini, order.date_end, order.creation_date, order.export_file
                FROM order
                WHERE $where
            "
        );
    }

    public static function get_orders($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "obligations.status DESC";

        return DB::select(
            "
                SELECT
                    order.order_id,
                    order.date_ini, order.date_end, order.creation_date,
                    COUNT(order_resume.worker_id) AS workers, SUM(order_resume.earnings) AS total,
                    user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM order
                LEFT JOIN order_resume ON order_resume.order_id=order.order_id
                LEFT JOIN user_accounts ON user_accounts.user_id=order.created_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN status_descriptions ON status_descriptions.status=order.status
                WHERE $where
                GROUP BY order.order_id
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

                default:
                    $where .= "
                        AND orders.created_by=".$filter['user_id']."
                    ";

            }

            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND orders.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }
}
?>