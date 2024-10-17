<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ObligationsModel {

    public static function add_obligation($created_by, $obligation_description, $type_id, $category_id, $quantity, $period, $alert_time, $department_id, $observations) {

        return DB::insert(
            "
                INSERT INTO obligations (obligation_description, type_id, category_id, quantity, period, alert_time, department_id, created_by, observations, status)
                VALUES ('".htmlentities($obligation_description)."', $type_id, $category_id, $quantity, '$period', $alert_time, $department_id, $created_by, '".htmlentities($observations)."', 35)
            "
        );
    }

    public static function add_payment($created_by, $obligation_id, $date_ini, $date_end, $paid, $provider, $contact_name, $contact_phone, $observations, $internal_reference) {

        $status = DB::insert(
            "
                INSERT INTO obligation_payments (
                    obligation_id,
                    date_ini,
                    date_end,
                    paid,
                    provider,
                    contact_name,
                    contact_phone,
                    observations,
                    internal_reference,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $obligation_id,
                    '$date_ini',
                    ".($date_end!='' ? "'$date_end'" : "NULL").",
                    $paid,
                    ".($provider!=null ? "'$provider'" : "NULL").",
                    ".($contact_name!=null ? "'$contact_name'" : "NULL").",
                    ".($contact_phone!=null ? "'$contact_phone'" : "NULL").",
                    '".htmlentities($observations)."',
                    '$internal_reference',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );

        $status &= DB::update(
            "
                UPDATE obligations
                SET expiration_date='".($date_end!='' ? "$date_end" : date('Y-m-d'))."', last_payment=$paid, status=IF(period!='UNDEFINED', 33, status)
                WHERE obligation_id=$obligation_id
            "
        );
        return $status;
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

    public static function add_reference($created_by, $obligation_id, $server, $date_ini, $date_end, $reference) {

        $schemas = [
            'JAZMIN'=>'mng_jazmin_1',
            'SISANT'=>'mng_jazmin_1',
            'SJYBT'=>'manager_sanjoaquin',
            'ROSAL'=>'manager_rosal'
        ];
        $schema = $schemas[$server];

        require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

        $payment = PG::query(
            "
                SELECT
                    mcntipodoc, mcnnumedoc::INTEGER,
                    vincedula, vinnombre,
                    mcnvaldebi, mcnvalcred,
                    docdetalle
                FROM $schema.mngmcn
                LEFT JOIN $schema.vinculado ON vincedula=mcnvincula
                LEFT JOIN $schema.mngdoc ON (mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)=(docempresa, docclase, docvinkey, doctipo, docnumero)
                WHERE mcntipodoc IN ('CEN.', 'CECN', 'CNJC', 'ESC') AND mcnnumedoc=$reference AND mcnvalcred>0
            ",
            $server
        );

        if ($payment!=null) {
            $status = DB::insert(
                "
                    INSERT INTO obligation_payments (
                        obligation_id,
                        date_ini,
                        date_end,
                        paid,
                        provider,
                        observations,
                        internal_reference,
                        created_by,
                        creation_date,
                        status
                    )
                    VALUES (
                        $obligation_id,
                        '$date_ini',
                        '$date_end',
                        ".$payment[0]['mcnvalcred'].",
                        '".trim($payment[0]['vinnombre'])."',
                        '".trim($payment[0]['docdetalle'])."',
                        '".trim($payment[0]['mcntipodoc'])." ".trim($payment[0]['mcnnumedoc'])."',
                        $created_by,
                        NOW(),
                        2
                    )
                "
            );
            if ($status==true) {
                DB::update(
                    "
                        UPDATE obligations
                        SET expiration_date='$date_end', last_payment=".$payment[0]['mcnvalcred']."
                        WHERE obligation_id=$obligation_id
                    "
                );
            }
        }
    }

    public static function approve_obligation($obligation_id, $user_id) {

        return DB::update(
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

    public static function delete_obligation($obligation_id, $user_id) {

        return DB::update(
            "
                UPDATE
                    obligations
                SET
                    status=32,
                    reviewed_by=$user_id,
                    review_date=NOW()
                WHERE
                    obligation_id=$obligation_id
            "
        );
    }

    public static function update_obligation($obligation_id, $obligation_description, $type_id, $category_id, $quantity, $period, $alert_time, $department_id, $observations) {

        return DB::update(
            "
                UPDATE
                    obligations
                SET
                    obligation_description='".htmlentities($obligation_description)."',
                    type_id=$type_id,
                    category_id=$category_id,
                    quantity=$quantity,
                    period='$period',
                    alert_time=$alert_time,
                    department_id=$department_id,
                    observations='".htmlentities($observations)."'
                WHERE obligation_id=$obligation_id
            "
        );
    }

    public static function get_periods() {

        return array(
            'UNDEFINED' =>'Sin definir',
            'DAY'       =>'Día(s)',
            'WEEK'      =>'Semana(s)',
            'MONTH'     =>'Mes(es)',
            'YEAR'      =>'Año(s)'
        );
    }

    public static function update_obligation_status($filter) {

        $where = "1";

        if ($filter!=null) {

            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND obligations.status IN (".implode(', ', $filter['status']).")";
            }
        }

        DB::update(
            "
                UPDATE obligations
                SET status=33
                WHERE
                    $where AND
                    obligations.status>32 AND
                    obligations.status!=33 AND
                    CURDATE()<DATE_SUB(obligations.expiration_date, INTERVAL obligations.alert_time DAY)
            "
        );

        DB::update(
            "
                UPDATE
                    obligations
                SET
                    status=35,
                    reviewed_by=NULL,
                    review_date=NULL
                WHERE
                    $where AND
                    obligations.status>32 AND
                    obligations.status!=35 AND
                    obligations.period!='UNDEFINED' AND
                    CURDATE()>DATE_SUB(obligations.expiration_date, INTERVAL obligations.alert_time DAY)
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
                    $where AND
                    obligations.status>32 AND
                    obligations.status!=36 AND
                    obligations.period!='UNDEFINED' AND
                    obligations.expiration_date<CURDATE()
            "
        );
    }

    public static function get_movement_types() {

        return DB::select(
            "
                SELECT type_id, type_description
                FROM movement_types
                WHERE status=2
            "
        );
    }

    public static function get_obligation($obligation_id) {

        return DB::select(
            "
                SELECT
                    obligations.obligation_id, obligations.obligation_description,
                    obligations.quantity, obligations.period, obligations.alert_time,
                    obligations.expiration_date, obligations.last_payment, obligations.observations, obligations.internal_reference,
                    obligations.review_date,
                    movement_types.type_id, movement_types.type_description,
                    movement_categories.category_id, movement_categories.category_description, movement_categories.modifier,
                    departments.department_id, departments.department_name,
                    user_data.name,
                    user_accounts.username
                FROM obligations
                LEFT JOIN movement_types ON movement_types.type_id=obligations.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=obligations.category_id
                LEFT JOIN departments ON departments.department_id=obligations.department_id
                LEFT JOIN user_accounts ca ON ca.user_id=obligations.created_by
                LEFT JOIN user_data ON user_data.user_data_id=ca.user_data_id
                LEFT JOIN user_accounts ON user_accounts.user_id=obligations.reviewed_by
                WHERE obligations.obligation_id=$obligation_id
            "
        );
    }

    public static function get_obligations($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "obligations.status DESC";

        self::update_obligation_status($filter);

        return DB::select(
            "
                SELECT
                    obligations.obligation_id, obligations.obligation_description,
                    obligations.quantity, obligations.period, obligations.alert_time,
                    obligations.server,
                    obligations.expiration_date, obligations.last_payment, obligations.observations, obligations.internal_reference,
                    obligations.review_date,
                    movement_types.type_id, movement_types.type_description,
                    movement_categories.category_id, movement_categories.category_description, movement_categories.modifier,
                    departments.department_name,
                    user_data.name,
                    user_accounts.username,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM obligations
                LEFT JOIN movement_types ON movement_types.type_id=obligations.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=obligations.category_id
                LEFT JOIN departments ON departments.department_id=obligations.department_id
                LEFT JOIN user_accounts ca ON ca.user_id=obligations.created_by
                LEFT JOIN user_data ON user_data.user_data_id=ca.user_data_id
                LEFT JOIN user_accounts ON user_accounts.user_id=obligations.reviewed_by
                LEFT JOIN status_descriptions ON obligations.status=status_descriptions.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_obligation_payments($obligation_id) {

        $order_by = "obligation_payments.date_ini DESC";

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

                case 'TR01':
                    $where .= "
                        AND (
                            movement_categories.modifier!=0
                            OR
                            obligations.created_by=".$filter['user_id']."
                        )
                    ";
                    break;

                case 'IV01':
                    $where .= "
                        AND (
                            movement_categories.modifier!=0
                            OR
                            obligations.created_by=".$filter['user_id']."
                        )
                    ";
                    break;

                case 'AX02':
                    $where .= "
                        AND (
                            movement_categories.modifier!=0
                            OR
                            obligations.created_by=".$filter['user_id']."
                        )
                    ";
                    break;

                default:
                    $where .= "
                        AND obligations.created_by=".$filter['user_id']."
                    ";

            }

            if (isset($filter['type']) && $filter['type']!=null && count($filter['type'])>0) {
                $where .= " AND movement_types.type_id IN (".implode(',', $filter['type']).")";
            }

            if (isset($filter['department']) && $filter['department']!=null && count($filter['department'])>0) {
                $where .= " AND obligations.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['keyword']) && $filter['keyword']!="") {
                $where .= "
                    AND (
                        LOWER(obligations.obligation_description) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                        OR
                        LOWER(movement_categories.category_description) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND obligations.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['order_by']) && $filter['order_by']!==null) {
                $order = $filter['order_by'];
            }
        }

        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(obligations.obligation_id)) AS quantity
                FROM obligations
                LEFT JOIN movement_types ON movement_types.type_id=obligations.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=obligations.category_id
                LEFT JOIN departments ON departments.department_id=obligations.department_id
                LEFT JOIN user_accounts ca ON ca.user_id=obligations.created_by
                LEFT JOIN user_data ON user_data.user_data_id=ca.user_data_id
                LEFT JOIN user_accounts ON user_accounts.user_id=obligations.reviewed_by
                LEFT JOIN status_descriptions ON obligations.status=status_descriptions.status
                WHERE $where
                GROUP BY obligations.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['type']         = isset($session[$path]['filter']['type'])          ? $session[$path]['filter']['type']         : array(1,2,3);
        $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : array();
        $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
        $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(33,34,35,36);

        return $filter;
    }
}
?>
