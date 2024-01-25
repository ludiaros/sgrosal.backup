<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class OccupationalTestsModel {

    public static function confirm_test($job_applicant_id, $result, $comment) {
        $status = DB::insert(
            "
                INSERT INTO tests_results(
                    job_applicant_id,
                    comment,
                    result
                )
                VALUES(
                    $job_applicant_id,
                    '". htmlentities(trim($comment)) ." ',
                    '$result'
                )
            "
        );

        if ($status) {
            self::update_is_tested($job_applicant_id);
        }
    }

    public static function get_test($job_applicant_id) {
        return DB::select(
            "
                SELECT
                    comment, result
                FROM tests_results
                WHERE job_applicant_id = $job_applicant_id
            "
        );
    }


    public static function update_is_tested($job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET is_tested = 1, status = 237
                WHERE job_applicant_id = $job_applicant_id
            "
        );
    }
}
?>