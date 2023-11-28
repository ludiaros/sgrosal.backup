<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PreselectionModel {

    public static function add_candidate($created_by, $document_number, $names, $surnames, $address, $city, $phone, $email) {

        DB::insert(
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
                    is_employee,
                    created_by,
                    creation_date,
                    status)
                VALUES (
                    '$document_number',
                    '".htmlentities(trim($surnames))." ".htmlentities(trim($names))."',
                    '".htmlentities(trim($names))."',
                    '".htmlentities($address)."',
                    '".htmlentities($city)."',
                    '$phone',
                    '$email',
                    0,
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function get_candidates($mode=null) {

        $where = "user_data.is_employee = 0 AND user_data.is_client = 0 AND user_data.is_provider = 0";
        $order = "user_data.name";

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.address, user_data.city, user_data.phone as phones, user_data.email, user_data.driver_license
                FROM user_data
                WHERE $where
                GROUP BY user_data.user_data_id
                ORDER BY $order
            ",
            $mode
        );
    }
}
?>