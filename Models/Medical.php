<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class MedicalModel {

    public static function add_medical_report($created_by, $worker_id, $event_type, $start_date, $days, $diagnosis_code, $diagnosis_description, $observations, $document_code, $ips, $medic_name, $extended) {

        $smmlv = 1423500;
        $smdlv = $smmlv/30;

        $contract = DB::select(
            "
                SELECT wage, eps, arl
                FROM contract_information
                WHERE worker_id=$worker_id
            "
        );

        if ($event_type=='A.T.') {
            $days_debt = $days;
            $payment = ($contract[0]['wage'] ?? $smmlv)/30;
            $payroll = 0;
            $eps = $contract[0]['arl'] ?? 'SURA';
        }
        else {
            $days_debt = ($days>2 ? $days-2: 0);
            $payment = (($contract[0]['wage'] ?? $smmlv)*2/3/30>$smdlv ? ($contract[0]['wage'] ?? $smmlv)*2/3/30 : $smdlv);
            $payroll = ($days>2 ? 2 : $days);
            $eps = $contract[0]['eps'] ?? '';
        }

        DB::insert(
            "
                INSERT INTO medical_reports (
                    worker_id,
                    event_type,
                    start_date,
                    end_date,
                    diagnosis_code,
                    diagnosis_description,
                    observations,
                    document_code,
                    ips,
                    medic_name,
                    extended,
                    eps,
                    tracking_code,
                    value,
                    payroll,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $worker_id,
                    '$event_type',
                    '$start_date',
                    DATE_ADD('$start_date', INTERVAL ".($days-1)." DAY),
                    '$diagnosis_code',
                    '".htmlentities($diagnosis_description)."',
                    '".htmlentities($observations)."',
                    '$document_code',
                    '".htmlentities($ips)."',
                    '".htmlentities($medic_name)."',
                    $extended,
                    '$eps',
                    '',
                    $days_debt*$payment,
                    $payroll*$payment,
                    $created_by,
                    NOW(),
                    40
                )
            "
        );
    }

    public static function edit_medical_report($report_id, $event_type, $start_date, $days, $diagnosis_code, $diagnosis_description, $observations, $tracking_code, $document_code, $ips, $medic_name, $extended) {

        DB::update(
            "
                UPDATE medical_reports
                SET
                    event_type='$event_type',
                    start_date='$start_date',
                    end_date=DATE_ADD('$start_date', INTERVAL ".($days-1)." DAY),
                    diagnosis_code='$diagnosis_code',
                    diagnosis_description='".htmlentities($diagnosis_description)."',
                    observations='$observations',
                    tracking_code=".($tracking_code!='' ? "'$tracking_code'" : "NULL").",
                    document_code=".($document_code!='' ? "'$document_code'" : "NULL").",
                    medic_name=".($medic_name!='' ? "'".htmlentities($medic_name)."'" : "NULL").",
                    ips=".($ips!='' ? "'".htmlentities($ips)."'" : "NULL").",
                    extended=$extended,
                    status=".($tracking_code!='' ? '41' : '40')."
                WHERE report_id=$report_id AND status=40
            "
        );
    }

    public static function delete_medical_report($report_id) {

        DB::update(
            "
                UPDATE medical_reports
                SET status=44
                WHERE report_id=$report_id
            "
        );
    }

    public static function add_document($report_id, $document_code, $medic_name) {

        DB::update(
            "
                UPDATE medical_reports
                SET document_code='$document_code', medic_name='$medic_name'
                WHERE report_id=$report_id
            "
        );
    }

    public static function add_internal_reference($report_id, $internal_reference) {

        DB::update(
            "
                UPDATE
                    medical_reports
                SET
                    internal_reference='$internal_reference',
                    status=42
                WHERE
                    report_id=$report_id
            "
        );
    }

    public static function add_tracking_code($report_id, $tracking_code) {

        DB::update(
            "
                UPDATE
                    medical_reports
                SET
                    tracking_code='$tracking_code',
                    status=41
                WHERE
                    report_id=$report_id
            "
        );
    }

    public static function add_payment($created_by, $date, $eps, $tracking_code, $payment, $observations) {

        DB::insert(
            "
                INSERT INTO eps_payment_records (date, eps, tracking_code, payment, unassigned, observations, created_by, creation_date, status)
                VALUES ('$date', '$eps', '$tracking_code', $payment, $payment, '$observations', $created_by, NOW(), 2)
            "
        );
    }

    public static function assign_payment($report_id, $payment_id) {

        $values = DB::select(
            "
                SELECT medical_reports.value, medical_reports.payment, eps_payment_records.unassigned
                FROM medical_reports
                INNER JOIN eps_payment_records ON eps_payment_records.payment_id=$payment_id
                WHERE medical_reports.report_id=$report_id
            "
        );

        DB::update(
            "
                UPDATE medical_reports
                INNER JOIN eps_payment_records ON eps_payment_records.payment_id=$payment_id
                SET
                    eps_payment_records.unassigned=".$values[0]['unassigned']."-LEAST(".$values[0]['value']."-".$values[0]['payment'].", ".$values[0]['unassigned']."),
                    medical_reports.payment=".$values[0]['payment']."+LEAST(".$values[0]['value']."-".$values[0]['payment'].", ".$values[0]['unassigned']."),
                    medical_reports.status=IF(ABS(medical_reports.payment-medical_reports.value)<1, 43, 42)
                WHERE medical_reports.report_id=$report_id
            "
        );
    }

    public static function pg_sync_incapacities($user_id) {

        $incapacities = PG::query(
            "
                SELECT
                    nnvtipo, nnvnumero, nnvfecini, nnvfecfin, nnvdias,
                    vincedula, vinnombre,
                    ncpcodigo, ncpnombre,
                    ncscodigo, ncsnombre,
                    nnvcanti, nnvvalor, nnvdetalle, nnvprorrog,
                    nnvmoduser, nnvmodfec, nnvestado
                FROM manager_rosal.nmnovedad
                LEFT JOIN manager_rosal.vinculado ON vincedula=nnvvincula
                LEFT JOIN manager_rosal.nmconcepto ON ncpcodigo=nnvcpto
                LEFT JOIN manager_rosal.nmcausanv ON ncscodigo=nnvcausa
                WHERE (ncpcodigo>='200' AND ncpcodigo<='207')
                ORDER BY nnvfecini DESC
            "
        );

        $inserts = [];
        foreach ($incapacities as $incapacity) {
            $inserts[] = "
                (
                    '".$incapacity['mcntipodoc']."',
                    ".$incapacity['mcnnumedoc'].",
                    '".$incapacity['mcnfecha']."',
                    ".$incapacity['ctacodigo'].",
                    '".$incapacity['vincedula']."',
                    ".$incapacity['mcnvalcred'].",
                    '".htmlentities($incapacity['docdetalle'])."',
                    $user_id,
                    NOW(),
                    2
                )
            ";
        }
        if (count($inserts)>0) {
            DB::insert(
                "
                    INSERT IGNORE INTO medical_report_payments (
                        reference_type,
                        reference_number,
                        payment_date,
                        account_id,
                        provider_id,
                        quantity,
                        details,
                        created_by,
                        creation_date,
                        status
                    )
                    VALUES ".implode(',', $inserts)
            );
        }
    }

    public static function pg_sync_payments($user_id) {

        $payments = PG::query(
            "
                SELECT
                    mcnfecha,
                    TRIM(ctacodigo) AS ctacodigo, ctanombre,
                    mcntipodoc, mcnnumedoc::INTEGER AS mcnnumedoc,
                    TRIM(vincedula) AS vincedula, vinnombre,
                    mcnvaldebi, mcnvalcred,
                    mcnmoduser, mcnmodfec, docdetalle
                FROM manager_rosal.mngmcn
                LEFT JOIN manager_rosal.vinculado ON vincedula=mcnvincula
                LEFT JOIN manager_rosal.mngcta ON ctacodigo=mcncuenta
                LEFT JOIN manager_rosal.mngdoc ON (docempresa, docclase, docvinkey, doctipo, docnumero)=(mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
                WHERE mcncuenta='425540' AND mcnvalcred>0
                ORDER BY mcnfecha, vinnombre, mcnnumedoc
            "
        );

        $inserts = [];
        foreach ($payments as $payment) {
            $inserts[] = "
                (
                    '".$payment['mcntipodoc']."',
                    ".$payment['mcnnumedoc'].",
                    '".$payment['mcnfecha']."',
                    ".$payment['ctacodigo'].",
                    '".$payment['vincedula']."',
                    ".$payment['mcnvalcred'].",
                    '".htmlentities($payment['docdetalle'])."',
                    $user_id,
                    NOW(),
                    2
                )
            ";
        }
        if (count($inserts)>0) {
            DB::insert(
                "
                    INSERT IGNORE INTO medical_report_payments (
                        reference_type,
                        reference_number,
                        payment_date,
                        account_id,
                        provider_id,
                        quantity,
                        details,
                        created_by,
                        creation_date,
                        status
                    )
                    VALUES ".implode(',', $inserts)
            );
        }
    }

    public static function get_eps() {

        return DB::select(
            "
                SELECT DISTINCT(eps)
                FROM contract_information
                ORDER BY eps
            "
        );
    }

    public static function get_event_types() {

        return [
            'E.G.'=>'Enfermedad general',
            'E.L.'=>'Enfermedad laboral',
            'A.T.'=>'Accidente de trabajo',
            'L.M.'=>'Licencia de maternidad',
            'L.P.'=>'Licencia de paternidad (Ley María)',
            'A.V.'=>'Accidente de tránsito (SOAT)'
        ];
    }

    public static function get_medical_report_payments() {

        return DB::select(
            "
                SELECT
                    medical_report_payments.reference_type, medical_report_payments.reference_number,
                    medical_report_payments.account_id,
                    medical_report_payments.payment_date, medical_report_payments.quantity, medical_report_payments.details,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_accounts.username AS created_by, medical_report_payments.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM medical_report_payments
                LEFT JOIN user_data ON user_data.document_number=medical_report_payments.provider_id
                LEFT JOIN user_accounts ON user_accounts.user_id=medical_report_payments.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=medical_report_payments.status
                WHERE medical_report_payments.status=2
                ORDER BY medical_report_payments.payment_date DESC
            "
        );
    }
    public static function get_pending_payments() {

        return DB::select(
            "
                SELECT
                    medical_reports.report_id,
                    user_data.document_number, user_data.name,
                    medical_reports.start_date, DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1 AS days,
                    medical_reports.eps, medical_reports.tracking_code,
                    medical_reports.value-medical_reports.payment AS pending, medical_reports.value,
                    GROUP_CONCAT(
                        CONCAT(
                            eps_payment_records.payment_id, '|',
                            eps_payment_records.date, '|',
                            eps_payment_records.eps, '|',
                            eps_payment_records.tracking_code, '|',
                            eps_payment_records.payment, '|',
                            eps_payment_records.unassigned, '|',
                            eps_payment_records.observations
                        )
                        SEPARATOR '!'
                    ) AS eps_payments,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM medical_reports
                LEFT JOIN user_data ON user_data.user_data_id=medical_reports.worker_id
                LEFT JOIN eps_payment_records ON eps_payment_records.eps=medical_reports.eps AND eps_payment_records.unassigned>1
                LEFT JOIN status_descriptions ON status_descriptions.status=eps_payment_records.status
                WHERE medical_reports.status=42 AND medical_reports.value>0
                GROUP BY medical_reports.report_id
                ORDER BY medical_reports.eps, eps_payments DESC, pending DESC
            "
        );
    }

    public static function get_medical_report($report_id) {

        return DB::select(
            "
                SELECT
                    medical_reports.report_id, medical_reports.event_type,
                    medical_reports.start_date, medical_reports.end_date,
                    DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1 AS days,
                    medical_reports.diagnosis_code, medical_reports.diagnosis_description,
                    medical_reports.observations,
                    medical_reports.document_code, medical_reports.ips, medical_reports.medic_name, medical_reports.extended,
                    medical_reports.eps, medical_reports.tracking_code,
                    medical_reports.value, medical_reports.payment,
                    user_data.document_type, user_data.document_number, user_data.name,
                    medical_reports.status
                FROM medical_reports
                LEFT JOIN user_data ON user_data.user_data_id=medical_reports.worker_id
                WHERE medical_reports.report_id=$report_id
            "
        );
    }

    public static function get_medical_reports($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "medical_reports.status ASC, medical_reports.start_date DESC";

        return DB::select(
            "
                SELECT
                    medical_reports.report_id, medical_reports.event_type,
                    medical_reports.start_date, medical_reports.end_date,
                    DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1 AS days,
                    IF(event_type='E.G.', GREATEST(DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1-2, 0), DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1) AS eps_days,
                    IF(event_type='E.G.', LEAST(DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1, 2), 0) AS payroll_days,
                    medical_reports.diagnosis_code, medical_reports.diagnosis_description,
                    medical_reports.document_code, medical_reports.ips, medical_reports.medic_name, medical_reports.extended,
                    medical_reports.observations,
                    medical_reports.eps, medical_reports.tracking_code,
                    medical_reports.value, medical_reports.payroll, medical_reports.payment, medical_reports.internal_reference,
                    medical_reports.created_by, medical_reports.creation_date,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_accounts.username,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM medical_reports
                LEFT JOIN user_data ON user_data.user_data_id=medical_reports.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=medical_reports.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=medical_reports.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_totals($filter) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    SUM(
                        IF(
                            event_type='E.G.',
                            GREATEST(DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1-2, 0),
                            DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1
                        )
                    ) AS eps_days,
                    SUM(medical_reports.value) AS eps_value,
                    SUM(
                        IF(
                            event_type='E.G.',
                            LEAST(DATEDIFF(medical_reports.end_date, medical_reports.start_date)+1, 2),
                            0
                        )
                    ) AS payroll_days,
                    SUM(medical_reports.payroll) AS payroll_value,
                    SUM(medical_reports.value) AS value
                FROM medical_reports
                LEFT JOIN user_data ON user_data.user_data_id=medical_reports.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=medical_reports.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=medical_reports.status
                WHERE $where
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where .= "
                        AND medical_reports.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND medical_reports.start_date>='".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND medical_reports.start_date<='".$filter['date_end']."'";
            }

            if (isset($filter['worker']) && $filter['worker'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower($filter['worker'])."%'
                        OR
                        user_data.document_number LIKE '%".strtolower($filter['worker'])."%'
                    )
                ";
            }

            if (isset($filter['eps_arl']) && $filter['eps_arl'] != '') {
                $where .= "
                    AND (
                        LOWER(medical_reports.eps) LIKE '%".strtolower($filter['eps_arl'])."%'
                    )
                ";
            }

            if (isset($filter['event_type']) && count($filter['event_type'])>0) {
                $where .= "
                    AND (
                        medical_reports.event_type IN ('".implode("', '", $filter['event_type'])."')
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND medical_reports.status IN (".implode(',', $filter['status']).")";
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
                    COUNT(DISTINCT(medical_reports.report_id)) AS quantity
                FROM medical_reports
                LEFT JOIN user_data ON user_data.user_data_id=medical_reports.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=medical_reports.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=medical_reports.status
                WHERE $where
                GROUP BY medical_reports.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
        $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
        $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
        $filter['eps_arl']      = isset($session[$path]['filter']['eps_arl'])       ? $session[$path]['filter']['eps_arl']      : '';
        $filter['event_type']   = isset($session[$path]['filter']['event_type'])    ? $session[$path]['filter']['event_type']   : [];
        $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [40,41,42,43];

        return $filter;
    }

}
?>