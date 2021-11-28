<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class LicensesModel {

    public static function add_license($created_by, $worker_id, $start_date, $end_date, $type, $motive, $internal_reference, $observations) {

        DB::insert(
            "
                INSERT INTO licenses (worker_id, start_date, end_date, type, motive, internal_reference, observations, created_by, creation_date, status)
                VALUES ($worker_id, '$start_date', '$end_date', '$type', '$motive', '$internal_reference', '$observations', $created_by, NOW(), 29)
            "
        );
    }

    public static function liquidate_licenses($updated_by, $license_ids) {

        DB::update(
            "
                UPDATE licenses
                SET
                    licenses.updated_by=$updated_by,
                    licenses.update_date='".date('Y-m-d H:i:s')."',
                    licenses.status=31
                WHERE
                    licenses.license_id IN (".implode(',', $license_ids).")
                    AND
                    licenses.status=29 OR licenses.status=30
            "
        );
        DB::log_query();
    }

    public static function add_motive($internal_code, $job_description, $price) {

        DB::insert(
            "
                INSERT INTO jobs (internal_code, job_description, price, status)
                VALUES ('$internal_code', '$job_description', $price, 2)
            "
        );
    }

    public static function get_jobs($status="(2)", $order="status DESC, internal_code ASC", $mode=null) {

        return DB::select(
            "
                SELECT job_id, internal_code, job_description, price, status
                FROM jobs
                WHERE status IN $status
                ORDER BY $order
            ",
            $mode
        );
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
                WHERE status=29
            "
        );
    }

    public static function get_license($license_id) {

        return DB::select(
            "
                SELECT
                    licenses.license_id,
                    licenses.start_date, licenses.end_date, DATEDIFF(licenses.end_date, licenses.start_date) AS days, TIMEDIFF(licenses.end_date, licenses.start_date) AS time,
                    licenses.type, licenses.motive, licenses.internal_reference, licenses.observations,
                    licenses.creation_date,
                    licenses.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_accounts.username
                FROM licenses
                LEFT JOIN user_data ON user_data.user_data_id=licenses.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=licenses.created_by
                WHERE licenses.license_id=$license_id
            "
        );
    }

    public static function get_licenses($filter=null) {

        $where = "1";
        $order = "licenses.license_id DESC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where .= "
                        AND licenses.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND licenses.start_date>='".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND licenses.end_date<='".$filter['date_end']."'";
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

        return DB::select(
            "
                SELECT
                    licenses.license_id,
                    licenses.start_date, licenses.end_date, DATEDIFF(licenses.end_date, licenses.start_date) AS days, TIMEDIFF(licenses.end_date, licenses.start_date) AS time,
                    licenses.type, licenses.motive, licenses.internal_reference, licenses.observations,
                    licenses.creation_date,
                    licenses.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_accounts.username,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM licenses
                LEFT JOIN user_data ON user_data.user_data_id=licenses.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=licenses.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=licenses.status
                WHERE $where
                ORDER BY $order
            "
        );
    }
}
?>