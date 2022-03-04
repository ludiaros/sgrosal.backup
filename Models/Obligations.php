<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ObligationsModel {

    public static function add_obligation($obligation_description, $obligation_type, $department_id, $worker_id, $observations) {

        DB::insert(
            "
                INSERT INTO obligations (obligation_description, obligation_type, department_id, department_head, observations, status)
                VALUES ('$obligation_description', '$obligation_type', $department_id, $worker_id, '$observations', 2)
            "
        );
    }

    public static function add_payment($created_by, $obligation_id, $date_ini, $date_end, $observations, $file) {

        DB::insert(
            "
                INSERT INTO obligation_payments (obligation_id, date_ini, date_end, observations, file, created_by, creation_date, status)
                VALUES ($obligation_id, '$date_ini', '$date_end', '$observations', '$file', $created_by, NOW(), 2)
            "
        );

        DB::update(
            "
                UPDATE obligations
                SET expiration_date='$date_end'
                WHERE  obligation_id=$obligation_id
            "
        );
    }

    public static function add_observation($obligation_id, $observations) {

        DB::update(
            "
                UPDATE
                    obligations
                SET
                    observations='$observations'
                WHERE
                    obligation_id=$obligation_id
            "
        );
    }

    public static function add_internal_reference($obligation_id, $internal_reference) {

        DB::update(
            "
                UPDATE
                    obligations
                SET
                    internal_reference='$internal_reference'
                WHERE
                    obligation_id=$obligation_id
            "
        );
    }

    public static function get_obligation($obligation_id) {

        return DB::select(
            "
                SELECT
                    obligations.obligation_id, obligations.obligation_description, obligations.obligation_type,
                    obligations.expiration_date, obligations.observations, obligations.internal_reference,
                    departments.department_name,
                    user_data.name
                FROM obligations
                LEFT JOIN departments ON departments.department_id=obligations.department_id
                LEFT JOIN user_data ON user_data.user_data_id=obligations.department_head
                WHERE obligations.obligation_id=$obligation_id
            "
        );
    }

    public static function get_obligations($filter=null) {

        $where = "1";
        $order = "obligations.status ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'salesman':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND obligations.status IN (".implode(',', $filter['status']).")";
            }
            if (isset($filter['order_by']) && $filter['order_by']!==null) {
                $order = $filter['order_by'];
            }
        }

        return DB::select(
            "
                SELECT
                    obligations.obligation_id, obligations.obligation_description, obligations.obligation_type,
                    obligations.expiration_date, obligations.observations, obligations.internal_reference,
                    departments.department_name,
                    user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM obligations
                LEFT JOIN departments ON departments.department_id=obligations.department_id
                LEFT JOIN user_data ON user_data.user_data_id=obligations.department_head
                LEFT JOIN status_descriptions ON obligations.status=status_descriptions.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_obligation_payments($obligation_id) {

        $order_by = "obligation_payments.obligation_id";

        return DB::select(
            "
                SELECT
                    obligation_payments.obligation_id,
                    obligation_payments.date_ini, obligation_payments.date_end, obligation_payments.observations, obligation_payments.file,
                    obligation_payments.creation_date,
                    user_accounts.username,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM obligation_payments
                LEFT JOIN user_accounts ON user_accounts.user_id=obligation_payments.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=obligation_payments.status
                WHERE obligation_id=$obligation_id
                ORDER BY $order_by
            "
        );
    }
}
?>