<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class JobApplicantsModel {

    public static function get_applicants($filter = null,$mode=null) {
        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    applicants.applicant_id,
                    applicants.document_number, applicants.names, applicants.surnames, applicants.name, applicants.address, applicants.city, applicants.phone as phones, applicants.email, applicants.gender,
                    job_applicants.job_applicant_id, job_applicants.application_date, department_positions.position_name,
                    job_applicants.is_preselected, job_applicants.no_preselected_reason,
                    job_applicants.is_interviewed, job_applicants.observations, job_applicants.is_tested, job_applicants.is_inducted, job_applicants.status, status_descriptions.class, status_descriptions.title, status_descriptions.icon,
                    CASE
                        WHEN job_applicants.status BETWEEN 230 AND 231 THEN 'Preselección'
                        WHEN job_applicants.status BETWEEN 232 AND 233 THEN 'Entrevista'
                        WHEN job_applicants.status BETWEEN 234 AND 235 THEN 'Exámenes'
                        WHEN job_applicants.status BETWEEN 239 AND 244 THEN 'Inducción'
                    END AS application_stage
                FROM job_applicants
                LEFT JOIN applicants ON applicants.applicant_id = job_applicants.applicant_id
                LEFT JOIN department_positions ON department_positions.position_id = job_applicants.position_id
                LEFT JOIN status_descriptions ON status_descriptions.status = job_applicants.status
                WHERE $where
                ORDER BY status_descriptions.status
            ",
            $mode
        );
    }

    public static function get_applicant($applicant_id) {

        return DB::select(
            "
                SELECT
                    applicants.applicant_id,
                    applicants.document_number, applicants.names, applicants.surnames, applicants.name,
                    applicants.address, applicants.city, applicants.phone, applicants.email, applicants.gender
                FROM applicants
                WHERE applicants.applicant_id = $applicant_id
            "
        );
    }

    public static function get_job_applicant_status($job_applicant_id) {
        return DB::select(
            "
                SELECT
                    job_applicants.status
                FROM job_applicants
                WHERE job_applicants.job_applicant_id = $job_applicant_id
            "
        );
    }

    public static function edit_status($new_status, $job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET
                    status = $new_status
                WHERE job_applicant_id = $job_applicant_id
            "
        );
    }

    public static function edit_observations($observations, $job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET
                    observations = '$observations'
                WHERE job_applicant_id = $job_applicant_id
            "
        );
    }

    public static function get_filter_query($filter) {
        $where = "1";
        if($filter != null) {

            if (isset($filter['stage'])) {

                switch($filter['stage']) {

                    case 'preselection':
                        $where .= " AND (job_applicants.is_preselected = 1 OR job_applicants.is_preselected = 0)";
                        break;

                    case 'interview':
                        $where .= " AND job_applicants.is_preselected = 1";
                        break;
                    
                    case 'occupational-tests':
                        $where .= " AND (job_applicants.is_preselected = 1 AND job_applicants.is_interviewed = 1 AND job_applicants.is_tested = 0) ";
                        break;

                    case 'induction':
                        $where .= " AND (job_applicants.is_preselected = 1 AND job_applicants.is_interviewed = 1 AND job_applicants.is_tested = 1)";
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
                        LOWER(applicants.name) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        LOWER(applicants.document_number) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            
            if (isset($filter['gender']) && $filter['gender'] !== null && count($filter['gender'])>0) {
                $where .= " AND applicants.gender IN ('".implode("','", $filter['gender'])."')";
            }
        
            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND job_applicants.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }
}

?>