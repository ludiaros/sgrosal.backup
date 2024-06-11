<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PersonsModel {

    public static function get_person($id) {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.phone, user_data.email
                FROM user_data
                WHERE user_data.user_data_id=$id
            "
        );
    }
}
?>