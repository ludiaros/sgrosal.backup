<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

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
                    WHERE (day>='$date_ini' AND day<='$date_end')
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
                    (day>='$date_ini' AND day<='$date_end')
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
                    (day>='$date_ini' AND day<='$date_end')
                    AND
                    tasks.status=4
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

    public static function get_liquidation_resume($date_ini, $date_end) {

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
                    WHERE (day>='$date_ini' AND day<='$date_end')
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

                WHERE tasks.status=4 AND (day>='$date_ini' AND day<='$date_end')
                GROUP BY user_data.user_data_id
            "
        );
    }

    public static function get_shifts($filter=null, $where="1", $order_by='shifts.shift_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {

                case 'collector':
                    $where .= "
                        AND shifts.collector_id=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') { $where .= " AND shifts.day >= '".$filter['date_ini']."'"; }
            if (isset($filter['date_end']) && $filter['date_end'] != '') { $where .= " AND shifts.day <= '".$filter['date_end']."'"; }

            if (isset($filter['keyword']) && $filter['keyword'] != '') { $where .= " AND shifts.shift_id=".$filter['keyword']; }
            if (isset($filter['status']) && $filter['status'] != '*') { $where .= " AND shifts.status=".$filter['status']; }
        }

        return DB::select(
            "
                SELECT
                    shifts.shift_id, shifts.day,
                    shifts.seccion, shifts.lote, shifts.mesa,
                    shifts.quantity, shifts.inserted_quantity, shifts.observations, shifts.total,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.alias,
                    jobs.internal_code, jobs.job_description
                FROM shifts
                LEFT JOIN user_data ON user_data.user_data_id=shifts.worker_id
                LEFT JOIN jobs ON jobs.job_id=shifts.job_id
                WHERE $where
                ORDER BY $order_by
            "
        );
    }
}
?>
