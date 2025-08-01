<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class UsersModel {

    public static function add_user($created_by, $document_type, $document_number, $names, $surnames, $photo, $address, $phone, $email, $with_fund, $user_type) {

        $is_provider = ($user_type=='external' ? 1 : 0);
        $is_employee = ($user_type=='worker' ? 1 : 0);
        DB::insert(
            "
                INSERT INTO user_data (
                    document_type,
                    document_number,
                    name,
                    names,
                    surnames,
                    photo,
                    address,
                    phone,
                    email,
                    user_type,
                    exemployee,
                    is_employee,
                    is_provider,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$document_type',
                    '$document_number',
                    '".htmlentities(trim($names))." ".htmlentities(trim($surnames))."',
                    '".htmlentities(trim($names))."',
                    '".htmlentities(trim($surnames))."',
                    '$photo',
                    '$address',
                    '$phone',
                    '$email',
                    '$user_type',
                    ".($with_fund ? 'TRUE' : 'FALSE').",
                    $is_employee,
                    $is_provider,
                    $created_by,
                    NOW(),
                    2
                )
            "
        );

        DB::update(
            "
                UPDATE IGNORE user_data
                SET user_type='$user_type', is_employee=0, is_provider=1, status=2
                WHERE document_number='$document_number' AND status=1
            "
        );
    }

    public static function add_account($username, $password, $role_id) {

        $password = sha1($password);
        $currentDate = date('Y-m-d');
        DB::insert(
            "
                INSERT INTO user_accounts (username, password, user_data_id, role_id,creation_date,status)
                VALUES(
                    '$username',
                    '$password',
                    0,
                    '$role_id',
                    '$currentDate',
                    2
                )
            "
        );
    }

    public static function add_to_group($department_code, $id) {

        DB::update(
            "
                UPDATE user_accounts
                SET
                    departments=CONCAT(departments, ',$department_code')
                WHERE user_id=$id
            "
        );
    }

    public static function remove_from_group($department_code, $id) {

        DB::update(
            "
                UPDATE user_accounts
                SET
                    departments=REPLACE(departments, ',$department_code', ''),
                    departments=REPLACE(departments, '$department_code,', '')
                WHERE user_id=$id
            "
        );
    }

    public static function edit_user($user_data_id, $names, $surnames, $photo, $address, $phone, $email, $with_fund) {

        DB::update(
            "
                UPDATE
                    user_data
                SET
                    name='".htmlentities(trim($names))." ".htmlentities(trim($surnames))."',
                    names='".htmlentities(trim($names))."',
                    surnames='".htmlentities(trim($surnames))."',
                    photo='$photo',
                    address='$address',
                    phone='$phone',
                    email='$email',
                    exemployee=".($with_fund ? 'TRUE' : 'FALSE')."
                WHERE
                    user_data_id=$user_data_id;
            "
        );
    }

    public static function edit_user_account($user_id, $username, $role_id, $password) {

        $sql = "
        UPDATE
                    user_accounts
                SET
                   username= '".htmlentities(trim($username)) . "',
                   role_id = $role_id
        ";

        if(!empty($password)) {
            $hashed_password = sha1($password);;
            $sql .= ", password = '$hashed_password'";
        }

        $sql .= "
            WHERE
                user_accounts.user_id = $user_id;
        ";
        DB::update(
            $sql
        );

    }

    public static function enable_account($user_id) {

        DB::update(
            "
                UPDATE user_data
                SET user_data.status=2
                WHERE user_data.user_data_id=$user_id;
            "
        );

        DB::update(
            "
                UPDATE user_accounts
                SET user_accounts.status=2
                WHERE user_accounts.user_data_id=$user_id;
            "
        );
    }

    public static function enable_accounts($where) {

        DB::update(
            "
                UPDATE user_accounts
                SET status=2
                WHERE $where
            "
        );
    }

    public static function disable_account($user_id) {

        DB::update(
            "
                UPDATE user_data
                SET user_data.status=1
                WHERE user_data.user_data_id=$user_id;
            "
        );

        DB::update(
            "
                UPDATE user_accounts
                SET user_accounts.status=1
                WHERE user_accounts.user_data_id=$user_id;
            "
        );
    }

    public static function disable_accounts($where) {

        DB::update(
            "
                UPDATE user_accounts
                SET status=1
                WHERE $where
            "
        );
    }

    public static function get_document_types() {

        return [
            'C.C.'=>'C.C.',
            'C.E.'=>'C.E.',
            'P.P.'=>'P.P.',
            'NIT.'=>'NIT.'
        ];
    }

    public static function get_roles($filter=null) {

        $where = 'role_id>1';
        $order = 'role_description';

        if ($filter!=null) {

            if (isset($filter['status']) && $filter['status'] != null) {
                $where .= " AND roles.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT roles.role_id, roles.role_name, roles.role_description, roles.role_icon
                FROM roles
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_user($id) {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.phone, user_data.email,
                    user_accounts.user_id, user_accounts.username, roles.role_id, roles.role_description, roles.role_icon
                FROM user_data
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                LEFT JOIN roles ON roles.role_id=user_accounts.role_id
                WHERE user_accounts.user_id=$id
            "
        );
    }

    public static function get_users($filter=null, $where="1", $order_by='user_data.user_data_id DESC') {

        $order = "user_accounts.username";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.user_data_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                    AND (
                        user_accounts.username LIKE '%".$filter['keyword']."%'
                        OR
                        LOWER(user_data.name) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        document_number LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status'] != null) {
                $where .= " AND user_accounts.status IN (".implode(',', $filter['status']).")";
            }
            if (isset($filter['role']) && $filter['role'] != '*') {
                $where .= " AND user_accounts.role_id IN (".implode(',', $filter['role']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.phone AS phones, user_data.email,
                    user_accounts.user_id, user_accounts.username,
                    roles.role_description, roles.role_icon,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM user_data
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                LEFT JOIN roles ON roles.role_id=user_accounts.role_id
                LEFT JOIN status_descriptions ON user_accounts.status=status_descriptions.status
                WHERE $where AND role_description IS NOT NULL
                ORDER BY $order
            "
        );
    }

    /*public static function get_user_data($where="1", $order_by='user_data.user_data_id DESC') {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phones, user_data.email
                FROM user_data
                WHERE $where AND user_type='user'
                ORDER BY $order_by
            "
        );
    }*/

    public static function get_user_data($filter=null) {

        $where = "1";
        $order = $filter['order'] ?? "user_data.user_type";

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
                        LOWER(user_data.name) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                        OR
                        document_number LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            if (isset($filter['user_data_id']) && $filter['user_data_id']!==0) {
                $where .= " AND user_data.user_data_id=".$filter['user_data_id']."";
            }
            if (isset($filter['user_type']) && $filter['user_type']!=='') {
                $where .= " AND user_data.user_type='".$filter['user_type']."'";
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND user_data.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.address, user_data.phone, user_data.email,
                    user_data.exemployee,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM user_data
                LEFT JOIN status_descriptions ON user_data.status=status_descriptions.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_user_accounts($filter=null) {

        $where = "user_accounts.status IN (0, 2)";
        $order = "user_accounts.username";

        if ($filter!=null) {

            if (isset($filter['user_id'])) {
                $where .= " AND user_accounts.user_id!=".$filter['user_id'];
            }

            if (isset($filter['order']) && $filter['order']!="") {
                $order = $filter['order'];
            }

            if (isset($filter['exclude']) && count($filter['exclude'])>0) {
                $where .= " AND user_accounts.user_id NOT IN (".implode(', ', $filter['exclude']).")";
            }

            if (isset($filter['department']) && $filter['department']!='') {
                $where .= " AND user_accounts.departments LIKE '%".$filter['department']."%'";
            }

            /*if (isset($filter['departments']) && count($filter['departments'])>0) {
                $departments = [];
                foreach ($filter['departments'] as $department) {
                    $departments[] = "user_accounts.departments LIKE '%$department%'";
                }
                $where .= " OR (".implode(' OR ', $departments).")";
            }*/
        }

        DB::set_debug(true);
        return DB::select(
            "
                SELECT
                    user_accounts.user_id, user_accounts.username,
                    user_accounts.departments,
                    user_data.user_data_id, user_data.name, user_data.photo,
                    roles.role_name, roles.role_description, roles.status
                FROM user_accounts
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN roles ON roles.role_id=user_accounts.role_id
                WHERE $where
                ORDER BY $order
            "
        );
    }
}
?>