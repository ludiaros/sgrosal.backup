<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PreselectionModel {

    public static function add_application($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email, $position,$application_date, $preselected) {

        $status = self::add_candidate($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email);

        if ($status) {
            $request = DB::select("SELECT MAX(applicant_id) as applicant_id from applicants");

            $status = DB::insert(
                "
                    INSERT INTO job_applicants (
                        applicant_id,
                        position_id,
                        application_date,
                        is_preselected,
                        status
                    )
                    VALUES(
                        ". $request[0]['applicant_id'] . ",
                        $position,
                        '$application_date',
                        $preselected,
                        " . ($preselected === '0' ? '231' : '230') . "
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
                INSERT INTO applicants (
                    document_number,
                    name,
                    names,
                    surnames,
                    address,
                    city,
                    phone,
                    email
                )
                VALUES (
                    '$document_number',
                    '".htmlentities(trim($surnames))." ".htmlentities(trim($names))."',
                    '".htmlentities(trim($names))."',
                    '".htmlentities(trim($surnames))."',
                    '".htmlentities($address)."',
                    '".htmlentities($city)."',
                    '$phone',
                    '$email'
                )
            "
        );

        return $status;
    }
}
?>