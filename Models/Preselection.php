<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PreselectionModel {

    public static function add_application($document_number, $names, $surnames, $address, $city, $phone, $email, $position, $gender, $application_date, $preselected, $no_preselected_reason) {

        $status = false;

        $applicant = self::get_applicant_created($document_number);

        if (!empty($applicant)) {

            $status = self::create_application($applicant[0]['applicant_id'], $position, $application_date, $preselected, $no_preselected_reason);

        } else {

            $status = self::add_applicant($document_number, $names, $surnames, $address, $city, $phone, $email, $gender);

            if ($status) {

                $request = DB::select("SELECT MAX(applicant_id) as applicant_id from applicants");
                $status = self::create_application($request[0]['applicant_id'], $position, $application_date, $preselected, $no_preselected_reason);
            }
        }

        return $status;
    }

    public static function add_applicant($document_number, $names, $surnames, $address, $city, $phone, $email, $gender) {

        $address = isset($address) ? htmlentities(trim($address)) : NULL;
        $city = isset($city) ? htmlentities(trim($city)) : NULL;
        $status = DB::insert(
            "
                INSERT INTO applicants (
                    document_number,
                    name,
                    names,
                    surnames,
                    address,
                    city,
                    phone,
                    email,
                    gender
                )
                VALUES (
                    '$document_number',
                    '".htmlentities(trim($surnames))." ".htmlentities(trim($names))."',
                    '".htmlentities(trim($names))."',
                    '".htmlentities(trim($surnames))."',
                    '".htmlentities($address)."',
                    '".htmlentities($city)."',
                    '$phone',
                    '$email',
                    '$gender'
                )
            "
        );

        return $status;
    }

    private static function get_applicant_created($document_number) {

        return DB::select(
            "
                SELECT applicant_id
                FROM applicants
                WHERE document_number = $document_number
            "
        );

    }

    private static function create_application($applicant_id, $position, $application_date, $preselected, $no_preselected_reason) {
        
        $status = DB::insert(
            "
                INSERT INTO job_applicants (
                    applicant_id,
                    position_id,
                    application_date,
                    is_preselected,
                    no_preselected_reason,
                    status
                )
                VALUES(
                    $applicant_id,
                    $position,
                    '$application_date',
                    $preselected,
                    '$no_preselected_reason',
                    " . ($preselected === '0' ? '231' : '230') . "
                )
            "
        );

        return $status;
    }

}
?>