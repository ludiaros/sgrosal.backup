<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PreselectionModel {

    public static function add_application($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email, $position,$application_date, $preselected) {

        $status = self::add_candidate($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email);

        if ($status) {
            $request = DB::select("SELECT MAX(user_data_id) as user_data_id from user_data");

            $status = DB::insert(
                "
                    INSERT INTO application (
                        user_data_id,
                        position_id,
                        application_date,
                        is_preselected
                    )
                    VALUES(
                        ". $request[0]['user_data_id'] . ",
                        $position,
                        '$application_date',
                        $preselected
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

    public static function get_candidates($mode=null) {

        $where = "user_data.is_employee = 0 AND user_data.is_client = 0 AND user_data.is_provider = 0";
        $order = "user_data.name";

        return DB::select(
            "
                SELECT
                    user_data.user_data_id AS candidate_id,
                    user_data.document_type, user_data.document_number, user_data.names, user_data.surnames, user_data.name, user_data.photo,
                    user_data.address, user_data.city, user_data.phone as phones, user_data.email
                FROM user_data
                WHERE $where
                GROUP BY user_data.user_data_id
                ORDER BY $order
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
}
?>