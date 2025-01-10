<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class PayrollModel {

    public static function add_liquidation($filter, $created_by, $date_ini, $date_end, $worker_ids) {

        $creation_date = date('Y-m-d H:i:s');

        $where = "
            tasks.status=4
            AND
            (day BETWEEN '$date_ini' AND '$date_end')
            AND
            tasks.worker_id IN (".implode(',', ($worker_ids!==null ? $worker_ids : array(-1))).")
            AND
            tasks.precio_unidad>1
        ";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'SP01':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                break;

                case 'AX01':
                    $where .= "
                        AND jobs.department_id IN (3, 6)
                    ";
                break;

                case 'HR01':
                    $where .= "
                    ";
                break;

                case 'TR02':
                    $where .= "
                        AND jobs.department_id=3
                    ";
                break;

                default:
                    $where .= " AND false";
            }
        }

        DB::insert(
            "
                INSERT INTO payroll (date_ini, date_end, created_by, creation_date, status)
                VALUES ('$date_ini', '$date_end', $created_by, '$creation_date', 2)
            "
        );

        $payroll_id = DB::select(
            "
                SELECT payroll_id
                FROM payroll
                WHERE date_ini='$date_ini' AND date_end='$date_end' AND created_by=$created_by AND creation_date='$creation_date' AND status=2
            "
        )[0]['payroll_id'];

        DB::insert(
            "
                INSERT INTO payroll_resume(
                    payroll_id,
                    worker_id,
                    date_from,
                    date_to,
                    earnings,
                    other_earnings,
                    deductions,
                    net_total,
                    status
                )
                SELECT
                    $payroll_id AS payroll_id,
                    tasks.worker_id,
                    MIN(tasks.day) AS date_from, MAX(tasks.day) AS date_to,
                    task_payment.total AS earnings, other_payments.total AS other_earnings,
                    base_deductions.total AS deductions,
                    (task_payment.total+base_deductions.total) AS net_total,
                    1 AS status
                FROM tasks
                INNER JOIN jobs ON jobs.job_id=tasks.job_id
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
                WHERE $where
                GROUP BY tasks.worker_id
            "
        );

        /*DB::insert(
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
                    tasks.worker_id,
                    DATE(NOW()),
                    'Reajuste',
                    ABS(task_payment.total+base_deductions.total) AS net_total,
                    ABS(task_payment.total+base_deductions.total)/(task_payment.total+base_deductions.total),
                    1,
                    NOW(),
                    7
                FROM tasks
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
                WHERE $where
                GROUP BY tasks.worker_id
                HAVING net_total!=0
            "
        );*/

        DB::update(
            "
                UPDATE tasks
                SET
                    updated_by=$created_by,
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

    public static function export_liquidation($payroll) {

        $payroll_resume = self::get_payroll_resume($payroll['payroll_id']);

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

        for ($i=0; $i<count($payroll_resume); $i++) {

            $sheet->setCellValue('A'.($i+2), $payroll_resume[$i]['date_from']);
            $sheet->setCellValue('B'.($i+2), $payroll_resume[$i]['date_to']);
            $sheet->setCellValue('C'.($i+2), $payroll_resume[$i]['document_number']);
            $sheet->setCellValue('D'.($i+2), $payroll_resume[$i]['name']);
            $sheet->setCellValue('E'.($i+2), $payroll_resume[$i]['earnings']);
            $sheet->setCellValue('F'.($i+2), $payroll_resume[$i]['deductions']);
            $sheet->setCellValue('G'.($i+2), $payroll_resume[$i]['other_earnings']);
            $sheet->setCellValue('H'.($i+2), $payroll_resume[$i]['net_total']);
        }

        foreach(range('A','H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $export_file = "files/REPORTE-".$payroll['payroll_id']."_".$payroll['date_ini']."_".$payroll['date_end'].".xls";

        $writer = new Xls($spreadsheet);
        $writer->save($export_file);

        DB::update(
            "
                UPDATE payroll
                SET export_file='$export_file'
                WHERE payroll_id=".$payroll['payroll_id']."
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

    public static function get_liquidation_resume($filter, $date_ini, $date_end) {

        $where = "
            tasks.status=4
            AND
            (day BETWEEN '$date_ini' AND '$date_end')
            AND
            tasks.precio_unidad>1
        ";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'SP01':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                break;

                case 'AX01':
                    $where .= "
                        AND jobs.department_id IN (3, 6)
                    ";
                break;

                case 'HR01':
                    $where .= "
                    ";
                break;

                case 'TR02':
                    $where .= "
                        AND jobs.department_id=3
                    ";
                break;

                default:
                    $where .= " AND false";
            }
        }

        return DB::select(
            "
                SELECT
                    tasks.worker_id,
                    MIN(tasks.day) AS date_from, MAX(tasks.day) AS date_to,
                    task_payment.total AS earnings, other_payments.total AS other_earnings,
                    base_deductions.total AS deductions,
                    (task_payment.total+base_deductions.total) AS net_total,
                    user_data.document_type, user_data.document_number, user_data.name,
                    1 AS status
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                INNER JOIN jobs ON jobs.job_id=tasks.job_id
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
                WHERE $where
                GROUP BY tasks.worker_id
            "
        );
    }

    public static function get_payroll_resume($payroll_id, $order="user_data.name") {

        if (is_array($payroll_id)) {
            $where = "payroll_resume.payroll_id IN (".implode(',', $payroll_id).")";
        }
        else {
            $where = "payroll_resume.payroll_id=$payroll_id";
        }

        return DB::select(
            "
                SELECT
                    payroll_resume.worker_id,
                    payroll_resume.date_from, payroll_resume.date_to,
                    payroll_resume.earnings, payroll_resume.other_earnings, payroll_resume.deductions, payroll_resume.net_total,
                    user_data.document_type, user_data.document_number, user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM payroll_resume
                LEFT JOIN user_data ON user_data.user_data_id=payroll_resume.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=payroll_resume.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_payroll($payroll_id) {

        $where = "payroll_id=$payroll_id";

        return DB::select(
            "
                SELECT
                    payroll.payroll_id,
                    payroll.date_ini, payroll.date_end, payroll.creation_date, payroll.export_file
                FROM payroll
                WHERE $where
            "
        );
    }

    public static function get_payrolls($filter=null) {

        $where = "1";
        $order = "payroll_id DESC";

        if ($filter!=null) {
            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'SP01':
                    $where .= "
                        AND payroll.created_by=".$filter['user_id']."
                    ";
                break;

                case 'AX01':
                    $where .= "
                        AND payroll.created_by=".$filter['user_id']."
                    ";
                break;

                case 'HR01':
                    $where .= "
                    ";
                break;

                case 'TR02':
                    $where .= "
                        AND payroll.created_by=".$filter['user_id']."
                    ";
                break;

                default:
                    $where .= " AND false";
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') { $where .= " AND shifts.shift_id=".$filter['keyword']; }
        }

        return DB::select(
            "
                SELECT
                    payroll.payroll_id,
                    payroll.date_ini, payroll.date_end, payroll.creation_date,
                    COUNT(payroll_resume.worker_id) AS workers, SUM(payroll_resume.earnings) AS total,
                    user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM payroll
                LEFT JOIN payroll_resume ON payroll_resume.payroll_id=payroll.payroll_id
                LEFT JOIN user_accounts ON user_accounts.user_id=payroll.created_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN status_descriptions ON status_descriptions.status=payroll.status
                WHERE $where
                GROUP BY payroll.payroll_id
                ORDER BY $order
            "
        );
    }
}
?>