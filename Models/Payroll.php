<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class PayrollModel {

    public static function add_liquidation($created_by, $date_ini, $date_end, $worker_ids) {

        DB::insert(
            "
                INSERT INTO payroll_others(
                    worker_id,
                    day,
                    parameter_description,
                    value,
                    modifier,
                    created_by,
                    creation_date,
                    status
                )
                SELECT
                    user_data.user_data_id,
                    DATE(NOW()),
                    'Reajuste',
                    ABS(task_payment.total+base_deductions.total) AS net_total,
                    ABS(task_payment.total+base_deductions.total)/(task_payment.total+base_deductions.total),
                    1,
                    NOW(),
                    7
                FROM tasks

                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id

                LEFT JOIN (
                    SELECT tasks.worker_id, SUM(tasks.cantidad_unidades*tasks.precio_unidad) AS total
                    FROM tasks
                    WHERE (day>='$date_ini' AND day<='$date_end') AND status=4
                    GROUP BY tasks.worker_id
                ) AS task_payment ON task_payment.worker_id=tasks.worker_id

                CROSS JOIN (
                    SELECT SUM(value*modifier) AS total, status
                    FROM payroll_parameters
                    WHERE status=7
                ) AS base_deductions

                WHERE
                    tasks.worker_id IN (".implode(',', $worker_ids).")
                    AND
                    (day BETWEEN '$date_ini' AND '$date_end')
                    AND
                    tasks.status=4
                GROUP BY user_data.user_data_id
                HAVING net_total!=0
            "
        );

        DB::update(
            "
                UPDATE tasks
                SET
                    update_date='".date('Y-m-d H:i:s')."',
                    status=5
                WHERE
                    worker_id IN (".implode(',', $worker_ids).")
                    AND
                    (day BETWEEN '$date_ini' AND '$date_end')
                    AND
                    tasks.status=4
            "
        );
    }

    public static function export_liquidation($date_ini, $date_end, $worker_ids) {

        $liquidation_resume = self::get_liquidation_resume($date_ini, $date_end, $worker_ids);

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

        for ($i=0; $i<count($liquidation_resume); $i++) {

            $sheet->setCellValue('A'.($i+2), $liquidation_resume[$i]['date_from']);
            $sheet->setCellValue('B'.($i+2), $liquidation_resume[$i]['date_to']);
            $sheet->setCellValue('C'.($i+2), $liquidation_resume[$i]['document_number']);
            $sheet->setCellValue('D'.($i+2), $liquidation_resume[$i]['name']);
            $sheet->setCellValue('E'.($i+2), $liquidation_resume[$i]['earnings']);
            $sheet->setCellValue('F'.($i+2), $liquidation_resume[$i]['deductions']);
            $sheet->setCellValue('G'.($i+2), $liquidation_resume[$i]['other_earnings']);
            $sheet->setCellValue('H'.($i+2), $liquidation_resume[$i]['net_total']);
        }

        foreach(range('A','H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xls($spreadsheet);
        $writer->save("files/REPORTE_".$date_ini."_".$date_end.".xls");


        DB::insert(
            "
                INSERT INTO payroll (date_ini, date_end, export_file, status)
                VALUES ('$date_ini', '$date_end', 'files/REPORTE_".$date_ini."_".$date_end.".xls', 2)
            "
        );
    }

    public static function add_parameters($parameter_description, $modifier, $value) {

        DB::insert(
            "
                INSERT INTO payroll_parameters (parameter_description, modifier, value, status)
                VALUES ('$parameter_description', $modifier, $value, 7)
            "
        );
    }

    public static function get_period() {

        return DB::select(
            "
                SELECT MIN(tasks.day) AS date_ini, '".date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'))."' AS date_end
                FROM tasks
                WHERE tasks.status=4
            "
        );
    }

    public static function get_parameters() {

        return DB::select(
            "
                SELECT parameter_id, parameter_description, modifier, value
                FROM payroll_parameters
            "
        );
    }

    public static function get_liquidation_resume($date_ini, $date_end, $worker_ids=null) {

        if ($worker_ids!=null) { $worker_ids = " tasks.worker_id IN (".implode(',', $worker_ids).")"; }
        else { $worker_ids = " 1"; }

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    MIN(tasks.day) AS date_from, MAX(tasks.day) AS date_to,
                    task_payment.total AS earnings, other_payments.total AS other_earnings,
                    base_deductions.total AS deductions,
                    (task_payment.total+base_deductions.total) AS net_total,
                    user_data.document_type, user_data.document_number, user_data.name,
                    1 AS status
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id

                LEFT JOIN (
                    SELECT tasks.worker_id, SUM(tasks.cantidad_unidades*tasks.precio_unidad) AS total
                    FROM tasks
                    WHERE (day BETWEEN '$date_ini' AND '$date_end') AND status=4
                    GROUP BY tasks.worker_id
                ) AS task_payment ON task_payment.worker_id=tasks.worker_id

                CROSS JOIN (
                    SELECT SUM(value*modifier) AS total, status
                    FROM payroll_parameters
                    WHERE status=7
                ) AS base_deductions

                LEFT JOIN (
                    SELECT worker_id, SUM(value*modifier) AS total
                    FROM payroll_others
                    WHERE status=7
                    GROUP BY worker_id
                ) AS other_payments ON other_payments.worker_id=tasks.worker_id

                WHERE tasks.status=4 AND (tasks.day BETWEEN '$date_ini' AND '$date_end') AND $worker_ids
                GROUP BY user_data.user_data_id
            "
        );
    }

    public static function get_payrolls($filter=null) {

        $where = "1";
        $order_by = 'date_ini DESC, date_end DESC';

        if ($filter!=null) {
            switch ($filter['user_role']) {

                /*case 'collector':
                    $where .= "
                        AND shifts.collector_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') { $where .= " AND shifts.shift_id=".$filter['keyword']; }
        }

        return DB::select(
            "
                SELECT date_ini, date_end, export_file, status
                FROM payroll
                WHERE $where
                ORDER BY $order_by
            "
        );
    }
}
?>