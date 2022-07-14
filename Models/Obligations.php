<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ObligationsModel {

    public static function add_obligation($created_by, $obligation_description, $alert_time, $obligation_type, $department_id, $observations) {

        DB::insert(
            "
                INSERT INTO obligations (obligation_description, alert_time, obligation_type, department_id, created_by, observations, status)
                VALUES ('$obligation_description', $alert_time, '$obligation_type', $department_id, $created_by, '$observations', 35)
            "
        );
    }

    public static function add_payment($created_by, $obligation_id, $date_ini, $date_end, $paid, $provider, $contact_name, $contact_phone, $observations, $internal_reference) {

        DB::insert(
            "
                INSERT INTO obligation_payments (obligation_id, date_ini, date_end, paid, provider, contact_name, contact_phone, observations, internal_reference, created_by, creation_date, status)
                VALUES ($obligation_id, '$date_ini', '$date_end', $paid, '$provider', '$contact_name', '$contact_phone', '$observations', '$internal_reference', $created_by, NOW(), 2)
            "
        );

        DB::update(
            "
                UPDATE obligations
                SET expiration_date='$date_end', status=33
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

    public static function approve_obligation($obligation_id, $user_id) {

        DB::update(
            "
                UPDATE
                    obligations
                SET
                    status=34,
                    reviewed_by=$user_id,
                    review_date=NOW()
                WHERE
                    obligation_id=$obligation_id
            "
        );
    }

    public static function update_obligation_status($filter) {

        $where = 1;

        if ($filter!=null) {

            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND obligations.status IN (".implode(', ', $filter['status']).")";
            }
        }

        /*DB::update(
            "
                UPDATE obligations
                SET status=33
                WHERE $where AND obligations.status>32 AND obligations.status!=33 AND CURDATE()<DATE_SUB(obligations.expiration_date, INTERVAL obligations.alert_time DAY)
            "
        );*/

        DB::update(
            "
                UPDATE 
                    obligations
                SET 
                    status=35,
                    reviewed_by=NULL,
                    review_date=NULL
                WHERE 
                    $where AND obligations.status>32 AND obligations.status!=35 AND CURDATE()>DATE_SUB(obligations.expiration_date, INTERVAL obligations.alert_time DAY)
            "
        );

        DB::update(
            "
                UPDATE 
                    obligations
                SET 
                    status=36,
                    reviewed_by=NULL,
                    review_date=NULL
                WHERE 
                    $where AND obligations.status>32 AND obligations.status!=36 AND obligations.expiration_date<CURDATE()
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
                    user_accounts.username
                FROM obligations
                LEFT JOIN departments ON departments.department_id=obligations.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id=obligations.created_by
                WHERE obligations.obligation_id=$obligation_id
            "
        );
    }

    public static function get_obligations($filter=null) {

        $where = "1";
        $order = "obligations.status DESC";

        self::update_obligation_status($filter);

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                break;

                default:
                    $where .= "
                        AND obligations.created_by=".$filter['user_id']."
                    ";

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
                    obligations.review_date,
                    departments.department_name,
                    user_data.name,
                    user_accounts.username,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM obligations
                LEFT JOIN departments ON departments.department_id=obligations.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id=obligations.reviewed_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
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
                    obligation_payments.date_ini, obligation_payments.date_end,
                    obligation_payments.provider, obligation_payments.paid, obligation_payments.contact_name, obligation_payments.contact_phone,
                    obligation_payments.observations, obligation_payments.internal_reference,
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