<?php
if(!@include_once("Config/DB.php")) {
    include_once("../Config/DB.php");
}

class PayrollModel {

    public static function get_period() {

        return DB::select(
            "
                SELECT MIN(tasks.day) AS date_ini, MAX(tasks.day) AS date_end
                FROM tasks
                WHERE tasks.status=4
            "
        );
    }

    public static function get_liquidation_resume() {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    MIN(tasks.day) AS date_from, MAX(tasks.day) AS date_to,
                    task_payment.total AS earnings, base_bonuses.total AS other_earnings,
                    base_deductions.total AS deductions,
                    (task_payment.total+base_deductions.total+base_bonuses.total) AS net_total,
                    user_data.document_type, user_data.document_number, user_data.name,
                    0 AS status
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id

                LEFT JOIN (
                    SELECT tasks.worker_id, SUM(tasks.cantidad_unidades*tasks.precio_unidad) AS total
                    FROM tasks
                    GROUP BY tasks.worker_id
                ) AS task_payment ON task_payment.worker_id=tasks.worker_id

                CROSS JOIN (
                    SELECT SUM(value*modifier) AS total, status
                    FROM payroll_parameters
                    WHERE status=7
                ) AS base_deductions

                CROSS JOIN (
                    SELECT SUM(value*modifier) AS total, status
                    FROM payroll_parameters
                    WHERE status=8
                ) AS base_bonuses

                WHERE tasks.status=4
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
