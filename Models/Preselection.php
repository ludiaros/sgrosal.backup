<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PreselectionModel {

    public static function add_application($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email, $position,$application_date, $preselected) {

        $status = self::add_candidate($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email);

        if ($status) {
            $request = DB::select("SELECT MAX(user_data_id) as user_data_id from user_data");

            $status = DB::insert(
                "
                    INSERT INTO job_applicants (
                        user_data_id,
                        position_id,
                        application_date,
                        is_preselected,
                        status
                    )
                    VALUES(
                        ". $request[0]['user_data_id'] . ",
                        $position,
                        '$application_date',
                        $preselected,
                        " . $preselected === 0? "231": "233" ."
                    )
                "
            );
        }

        return $status;
    }

    public static function add_candidate($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email) {

        $address = isset($address) ? htmlentities(trim($address)) : NULL;
        $city = isset($city) ? htmlentities(trim($city)) : NULL;
        $status = DB::insert(
            "
                INSERT INTO user_data (
                    document_number,
                    name,
                    names,
                    surnames,
                    address,
                    city,
                    phone,
                    email,
                    user_type,
                    is_employee,
                    created_by,
                    creation_date,
                    status)
                VALUES (
                    '$document_number',
                    '".htmlentities(trim($surnames))." ".htmlentities(trim($names))."',
                    '".htmlentities(trim($names))."',
                    '".htmlentities(trim($surnames))."',
                    '".htmlentities($address)."',
                    '".htmlentities($city)."',
                    '$phone',
                    '$email',
                    'external',
                    0,
                    $created_by,
                    NOW(),
                    2
                )
            "
        );

        return $status;
    }

    public static function get_candidates($filter = null,$mode=null) {
        $where = self::get_filter_query($filter);
        $order = "user_data.name";

        return DB::select(
            "
                SELECT
                    user_data.user_data_id AS candidate_id,
                    user_data.document_type, user_data.document_number, user_data.names, user_data.surnames, user_data.name, user_data.address, user_data.city, user_data.phone as phones, user_data.email,
                    job_applicants.job_applicant_id, job_applicants.application_date, department_positions.position_name,
                    job_applicants.is_preselected, job_applicants.is_interviewed, job_applicants.is_tested, job_applicants.is_inducted, job_applicants.status, status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM job_applicants
                LEFT JOIN user_data ON user_data.user_data_id = job_applicants.user_data_id
                LEFT JOIN department_positions ON department_positions.position_id = job_applicants.position_id
                LEFT JOIN status_descriptions ON status_descriptions.status = job_applicants.status
                WHERE $where
                GROUP BY user_data.user_data_id
                ORDER BY status_descriptions.status, $order
            ",
            $mode
        );
    }

    public static function get_candidate($candidate_id) {

        $where = "user_data.user_data_id = $candidate_id";

        return DB::select(
            "
                SELECT
                    user_data.user_data_id AS candidate_id,
                    user_data.document_type, user_data.document_number, user_data.names, user_data.surnames, user_data.name, user_data.photo,
                    user_data.address, user_data.city, user_data.phone as phones, user_data.email
                FROM user_data
                WHERE $where
            "
        );
    }

    public static function get_filter_query($filter) {
        $where = "1";

        if($filter != null) {

            if (isset($filter['stage'])) {

                switch($filter['stage']) {

                    case 'interview':
                        $where .= " AND job_applicants.is_preselected = 1";
                        break;
    
                    case 'test':
                        $where .= " AND job_applicants.is_preselected = 1 AND job_applicants.is_interviewed = 1";
                        break;
                    
                    case 'induction':
                        $where .= " AND job_applicants.is_preselected = 1 AND job_applicants.is_interviewed = 1 AND job_applicants.is_tested = 1";
                        break;
                    
                    case 'hired':
                        $where .= " AND job_applicants.is_preselected = 1 AND job_applicants.is_interviewed = 1 AND job_applicants.is_tested = 1 AND job_applicants.is_inducted = 1";
                }
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND job_applicants.application_date >= '".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND job_applicants.application_date <= '".$filter['date_end']."'";
            }

            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        LOWER(user_data.document_number) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['status'])) {

                $where .= " AND (";
                $firstCondition = true;
                foreach ($filter['status'] as $status_opt) {
                    switch ($status_opt) {
                        case 230:
                            if (!$firstCondition) {
                                $where .= " OR ";
                            }
                            $where .= "job_applicants.is_preselected = 1";
                            $firstCondition = false;
                            break;
                        case 231:
                            if (!$firstCondition) {
                                $where .= " OR ";
                            }
                            $where .= "job_applicants.is_preselected = 0";
                            $firstCondition = false;
                            break;
                    }
                }

                $where .= ")";
            }
        }

        return $where;
    }
}
?>