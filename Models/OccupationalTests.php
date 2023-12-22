<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class OccupationalTestsModel {

    public static function confirm_test($job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET is_tested = 1
                WHERE job_applicant_id = $job_applicant_id
            "
        );
    }
}
?>