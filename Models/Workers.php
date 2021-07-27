<?php
error_reporting(-1);

if(!@include_once("Config/DB.php")) {
    include_once("../Config/DB.php");
}

class WorkersModel {

    public static function add_worker($created_by, $document_type, $document_number, $name, $phones, $email, $photo) {

        DB::insert(
            "
                INSERT INTO user_data (document_type, document_number, name, photo, phones, email, created_by, creation_date, status)
                VALUES ('$document_type', '$document_number', '$name', '$photo', '$phones', '$email', $created_by, NOW(), 2)
            "
        );
    }

    public static function edit_worker($user_data_id, $name, $phones, $email, $photo='') {

        DB::update(
            "
                UPDATE user_data
                SET name='$name', photo='$photo', phones='$phones', email='$email'
                WHERE user_data_id=$user_data_id;
            "
        );
    }

    public static function enable_worker($worker_id) {

        DB::update(
            "
                UPDATE user_data
                SET status=2
                WHERE user_data_id=$worker_id;
            "
        );
    }

    public static function disable_worker($worker_id) {

        DB::update(
            "
                UPDATE user_data
                SET status=1
                WHERE user_data_id=$worker_id;
            "
        );
    }

    public static function get_worker($worker_id) {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.phones, user_data.email,
                    user_accounts.user_id, user_accounts.username,
                    roles.role_description, roles.role_icon
                FROM user_data
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                LEFT JOIN roles ON roles.role_id=user_accounts.role_id
                WHERE user_data.user_data_id=$worker_id
            "
        );
    }

    public static function get_workers($filter=null, $where="1", $order_by='user_data.name') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                        AND user_data.user_data_id=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        document_number LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status'] != null) {
                $where .= " AND user_data.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.phones, user_data.email,
                    user_accounts.user_id, user_accounts.username,
                    roles.role_description, roles.role_icon,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM user_data
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                LEFT JOIN roles ON roles.role_id=user_accounts.role_id
                LEFT JOIN status_descriptions ON user_data.status=status_descriptions.status
                WHERE $where AND (role_description IS NULL OR role_name='worker')
                ORDER BY $order_by
            "
        );
    }
}
?>