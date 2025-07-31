<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class LicensesModel {

    public static function add_license($created_by, $worker_id, $start_date, $end_date, $exclude, $type, $motive, $spreadsheet_id, $observations) {

        DB::insert(
            "
                INSERT INTO licenses (worker_id, start_date, end_date, exclude, type, motive, spreadsheet_id, observations, created_by, creation_date, status)
                VALUES ($worker_id, '$start_date', ".($end_date!='' ? "'$end_date'" : "NULL").", $exclude, '".htmlentities($type)."', '".htmlentities($motive)."', '$spreadsheet_id', '".htmlentities($observations)."', $created_by, NOW(), 29)
            "
        );
    }

    public static function cancel_license($license_id) {

        DB::update(
            "
                UPDATE licenses
                SET status=28
                WHERE license_id=$license_id
            "
        );
    }

    public static function liquidate_licenses($updated_by, $license_ids, $internal_references) {

        $updates = array();
        foreach ($license_ids as $i=>$license_id) {
            $updates[] = "
                UPDATE licenses
                SET
                    licenses.internal_reference='".(isset($internal_references[$i]) ? $internal_references[$i] : '')."',
                    licenses.updated_by=$updated_by,
                    licenses.update_date='".date('Y-m-d H:i:s')."',
                    licenses.status=31
                WHERE
                    licenses.license_id=".$license_id."
                    AND
                    licenses.status=30
            ";
        }

        DB::update(implode(';', $updates));
    }

    public static function add_motive($internal_code, $job_description, $price) {

        DB::insert(
            "
                INSERT INTO jobs (internal_code, job_description, price, status)
                VALUES ('$internal_code', '$job_description', $price, 2)
            "
        );
    }

    public static function add_observations($license_id, $observations) {

        DB::update(
            "
                UPDATE
                    licenses
                SET
                    observations='".htmlentities($observations)."'
                WHERE
                    license_id=$license_id
            "
        );
    }

    public static function add_spreadsheet_reference($license_id, $spreadsheet_id) {

        DB::update(
            "
                UPDATE
                    licenses
                SET
                    spreadsheet_id='$spreadsheet_id'
                WHERE
                    license_id=$license_id
            "
        );
    }

    public static function add_internal_reference($license_id, $internal_reference) {

        DB::update(
            "
                UPDATE
                    licenses
                SET
                    internal_reference='$internal_reference'
                WHERE
                    license_id=$license_id
            "
        );
    }

    public static function add_end_time($user_id, $license_id, $start_date, $start_hour, $end_hour) {

        if ($end_hour=="") {
            DB::update(
                "
                    UPDATE
                        licenses
                    SET
                        start_date='$start_date $start_hour'
                    WHERE
                        license_id=$license_id AND start_date!='$start_date $start_hour'
                "
            );
        }
        else {
            DB::update(
                "
                    UPDATE
                        licenses
                    SET
                        start_date='$start_date $start_hour',
                        end_date='$start_date $end_hour'
                    WHERE
                        license_id=$license_id  AND TIMEDIFF('$start_date $end_hour', start_date)>'00:00:00'
                "
            );
            DB::update(
                "
                    UPDATE
                        licenses
                    SET
                        approved_by=$user_id,
                        approval_date=NOW(),
                        status=30
                    WHERE
                        license_id=$license_id AND spreadsheet_id!=''
                "
            );
        }
    }

    public static function edit_type($license_id, $type) {

        DB::update(
            "
                UPDATE
                    licenses
                SET
                    type='$type'
                WHERE
                    license_id=$license_id
            "
        );
    }

    public static function approve_license($user_id, $license_id, $spreadsheet_id) {

        DB::update(
            "
                UPDATE
                    licenses
                SET
                    spreadsheet_id='$spreadsheet_id'
                WHERE
                    license_id=$license_id
            "
        );
        DB::update(
            "
                UPDATE
                    licenses
                SET
                    approved_by=$user_id,
                    approval_date=NOW(),
                    status=30
                WHERE
                    license_id=$license_id AND end_date IS NOT NULL AND spreadsheet_id!=''
            "
        );
    }

    public static function get_license_types() {

        return ["Permiso", "Permiso pagado", "Licencia", "Licencia remunerada"];
    }

    public static function get_license_motives($class) {

        if ($class == 'license') {
            return [
                "Asuntos personales",
                "Asuntos familiares",
                "Inasistencia no justificada",
                "Otros"
            ];
        }
        if ($class == 'permit') {
            return [
                "Llega tarde",
                "Asuntos m&eacute;dicos",
                "Asuntos personales",
                "Inasistencia no justificada",
                "Tiempo compensado",
                "Tr&aacute;mites empresa",
                "Tr&aacute;mites personales",
                "Otros"
            ];
        }
    }

    public static function enable_job($job_id) {

        DB::update(
            "
                UPDATE jobs
                SET status=2
                WHERE job_id=$job_id
            "
        );
    }

    public static function disable_job($job_id) {

        DB::update(
            "
                UPDATE jobs
                SET status=1
                WHERE job_id=$job_id
            "
        );
    }

    public static function get_period() {

        return DB::select(
            "
                SELECT MIN(DATE(start_date)) AS date_ini, '".date('Y-m-d', strtotime(date('Y-m-d').' -1 DAYS'))."' AS date_end
                FROM licenses
                WHERE status=30
            "
        );
    }

    public static function get_license($license_id) {

        return DB::select(
            "
                SELECT
                    licenses.license_id,
                    licenses.start_date, licenses.end_date, DATEDIFF(licenses.end_date, licenses.start_date) AS days, TIMEDIFF(licenses.end_date, licenses.start_date) AS time,
                    licenses.type, licenses.motive, licenses.spreadsheet_id, licenses.internal_reference, licenses.observations,
                    licenses.creation_date,
                    licenses.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    created.username AS created_by,
                    approved.username AS approved_by
                FROM licenses
                LEFT JOIN user_data ON user_data.user_data_id=licenses.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=licenses.created_by
                LEFT JOIN user_accounts AS approved ON approved.user_id=licenses.approved_by
                WHERE licenses.license_id=$license_id
            "
        );
    }

    public static function get_licenses($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "licenses.status ASC, licenses.start_date DESC";

        return DB::select(
            "
                SELECT
                    licenses.license_id,
                    licenses.start_date, licenses.end_date,
                    DATEDIFF(licenses.end_date, licenses.start_date)+1 AS days,
                    SEC_TO_TIME(TIME_TO_SEC(TIMEDIFF(licenses.end_date, licenses.start_date)) - licenses.exclude*3600) AS time,
                    IFNULL(
                        IF(
                            licenses.type='Permiso',
                            (TIME_TO_SEC(TIMEDIFF(licenses.end_date, licenses.start_date))  - (licenses.exclude * 3600))/60/60*IFNULL(contract_information.wage, 1400000)/30/8,
                            IF (
                                licenses.type='Licencia',
                                (DATEDIFF(licenses.end_date, licenses.start_date)+1)*IFNULL(contract_information.wage, 1400000)/30,
                                0
                            )
                        ),
                        0
                    )AS value,
                    licenses.type, licenses.motive, licenses.spreadsheet_id, licenses.internal_reference, licenses.observations,
                    licenses.creation_date,
                    licenses.update_date,
                    licenses.approval_date,
                    licenses.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    created.username AS created_by,
                    updated.username AS updated_by,
                    approved.username AS approved_by,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM licenses
                LEFT JOIN user_data ON user_data.user_data_id=licenses.worker_id
                LEFT JOIN contract_information ON user_data.user_data_id=contract_information.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=licenses.created_by
                LEFT JOIN user_accounts AS updated ON created.user_id=licenses.updated_by
                LEFT JOIN user_accounts AS approved ON approved.user_id=licenses.approved_by
                LEFT JOIN roles ON roles.role_id=created.role_id
                LEFT JOIN status_descriptions ON status_descriptions.status=licenses.status
                WHERE $where
                GROUP BY licenses.license_id
                ORDER BY $order
            "
        );
    }

    public static function get_liquidation_resume($filter=null) {

        $where = "1";
        $order = "licenses.status DESC, value DESC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                case 'HR01':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND false
                    ";
                    break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND licenses.end_date>='".$filter['date_ini']." 00:00:00'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND licenses.end_date<='".$filter['date_end']." 23:59:59'";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND licenses.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    licenses.license_id,
                    licenses.start_date, licenses.end_date,
                    DATEDIFF(licenses.end_date, licenses.start_date)+1 AS days,
                    SEC_TO_TIME(TIME_TO_SEC(TIMEDIFF(licenses.end_date, licenses.start_date)) - licenses.exclude*3600) AS time,
                    IFNULL(
                        IF(
                            licenses.type='Permiso',
                            (TIME_TO_SEC(TIMEDIFF(licenses.end_date, licenses.start_date))  - (licenses.exclude * 3600))/60/60*IFNULL(contract_information.wage, 1400000)/30/8,
                            IF (
                                licenses.type='Licencia',
                                (DATEDIFF(licenses.end_date, licenses.start_date)+1)*IFNULL(contract_information.wage, 1400000)/30,
                                0
                            )
                        ),
                        0
                    )AS value,
                    licenses.type, licenses.motive, licenses.spreadsheet_id, licenses.internal_reference, licenses.observations,
                    licenses.creation_date,
                    licenses.approval_date,
                    licenses.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    created.username AS created_by,
                    approved.username AS approved_by,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM licenses
                LEFT JOIN user_data ON user_data.user_data_id=licenses.worker_id
                LEFT JOIN contract_information ON user_data.user_data_id=contract_information.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=licenses.created_by
                LEFT JOIN user_accounts AS approved ON approved.user_id=licenses.approved_by
                LEFT JOIN roles ON roles.role_id=created.role_id
                LEFT JOIN status_descriptions ON status_descriptions.status=licenses.status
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
                            licenses.type LIKE 'Licencia%' AND licenses.end_date IS NOT NULL,
                            DATEDIFF(licenses.end_date, licenses.start_date)+1,
                            0
                        )
                    ) AS days,
                    SEC_TO_TIME(
                        SUM(
                            IF(
                                licenses.type LIKE 'Permiso%' AND licenses.end_date IS NOT NULL,
                                TIME_TO_SEC(TIMEDIFF(licenses.end_date, licenses.start_date)) - (licenses.exclude * 3600),
                                0
                            )
                        )
                    ) AS hours,
                    SUM(
                        IFNULL(
                            IF(
                                licenses.type LIKE 'Permiso pagado%',
                                (TIME_TO_SEC(TIMEDIFF(licenses.end_date, licenses.start_date)) - (licenses.exclude * 3600))/60/60*IFNULL(contract_information.wage, 1400000)/30/8,
                                IF (
                                    licenses.type LIKE 'Licencia remunerada%',
                                    (DATEDIFF(licenses.end_date, licenses.start_date)+1)*IFNULL(contract_information.wage, 1400000)/30,
                                    0
                                )
                            ),
                            0
                        )
                    ) AS value
                FROM licenses
                LEFT JOIN user_data ON user_data.user_data_id=licenses.worker_id
                LEFT JOIN contract_information ON user_data.user_data_id=contract_information.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=licenses.created_by
                LEFT JOIN user_accounts AS approved ON approved.user_id=licenses.approved_by
                LEFT JOIN roles ON roles.role_id=created.role_id
                LEFT JOIN status_descriptions ON status_descriptions.status=licenses.status
                WHERE $where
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

                case 'AX02':
                    $where .= "
                    ";
                break;

                case 'HR01':
                    $where .= "
                    ";
                break;

                case 'GC01':
                    $where .= "
                    ";
                break;

                case 'ssgt':
                    $where .= "
                    ";
                break;

                case 'SP01':
                    $where .= "
                        AND (roles.role_name='SP01' OR roles.role_name='IA02')
                    ";
                break;

                case 'IA02':
                    $where .= "
                        AND (roles.role_name='SP01' OR roles.role_name='IA02')
                    ";
                break;

                default:
                    $where .= "
                        AND (licenses.worker_id=".$filter['user_id']." OR licenses.created_by=".$filter['user_id'].")
                    ";
                break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND licenses.start_date>='".$filter['date_ini']." 00:00:00'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND licenses.start_date<='".$filter['date_end']." 23:59:59'";
            }

            if (isset($filter['motive']) && $filter['motive'] != '') {
                $where .= "
                    AND (
                        LOWER(licenses.type) LIKE '%".strtolower(htmlentities($filter['motive']))."%'
                        OR
                        LOWER(licenses.motive) LIKE '%".strtolower(htmlentities($filter['motive']))."%'
                    )
                ";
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

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND licenses.status IN (".implode(',', $filter['status']).")";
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
                    COUNT(DISTINCT(licenses.license_id)) AS quantity
                FROM licenses
                LEFT JOIN user_data ON user_data.user_data_id=licenses.worker_id
                LEFT JOIN contract_information ON user_data.user_data_id=contract_information.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=licenses.created_by
                LEFT JOIN user_accounts AS updated ON created.user_id=licenses.updated_by
                LEFT JOIN user_accounts AS approved ON approved.user_id=licenses.approved_by
                LEFT JOIN roles ON roles.role_id=created.role_id
                LEFT JOIN status_descriptions ON status_descriptions.status=licenses.status
                WHERE $where
                GROUP BY licenses.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
        $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';
        $filter['motive']   = isset($session[$path]['filter']['motive'])    ? $session[$path]['filter']['motive']   : '';
        $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
        $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : array(29,30);

        return $filter;
    }
}
?>
