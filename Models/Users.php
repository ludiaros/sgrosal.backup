<?php
error_reporting(-1);

if(!@include_once("Config/DBManager.php")) {
    include_once("../Config/DBManager.php");
}

class UsersModel {

    public function _construct() {
    }

    function add_user($created_by, $document_type, $document_number, $name, $gender, $birth_date, $phones, $email, $address, $country, $state, $location, $photo, $username=null, $password1=null, $password2=null) {

        $db = new DBManager();

        $result = $db->insert(
            "
                INSERT INTO user_data (photo, document_type, document_number, name, gender, birth_date, phones, email, address, country, state, city, created_by, user_type, status)
                VALUES ('$photo', '$document_type', '$document_number', '$name', $gender, '$birth_date', '$phones', '$email', '$address', '$country', '$state', '$location', $created_by, 'user', 2)
            "
        );

        if ($result==true) {
            if ($username!=null) {
                if ($password1==$password2) {
                    $user = $db->select(
                        "
                            SELECT user_data_id
                            FROM user_data
                            WHERE document_type='$document_type' AND document_number='$document_number'
                        "
                    );
                    $db->insert(
                        "
                            INSERT INTO user_accounts (username, password, user_data_id, role_id, status)
                            VALUES ('$username', SHA1('$password1'), ".$user[0]['user_data_id'].", 4, 2)
                        "
                    );
                }
            }
        }
    }

    function add_account($username, $password, $user_data_id, $role_id, $referrer_id='', $cashbox_id='', $cashbox_type_id, $created_by, $organization_id) {

        $db = new DBManager();

        if ($cashbox_id==0) {
            $db->insert(
                "
                    INSERT INTO cashbox (cashbox_name, cashbox_type_id, balance, created_by, status)
                    VALUES ('".htmlentities($username)."', $cashbox_type_id, 0, $created_by, 2);
                "
            );

            $data = $db->select(
                "
                    SELECT cashbox_id
                    FROM cashbox
                    WHERE cashbox_name='$username';
                "
            );

            $cashbox_id = $data[0]['cashbox_id'];
        }

        $db->insert(
            "
                INSERT INTO user_accounts (username, password, user_data_id, role_id, referrer_id, organization_id, cashbox_id, status)
                VALUES ('$username', '".sha1($password)."', $user_data_id, $role_id, '$referrer_id', '$organization_id', '$cashbox_id', 2)
            "
        );
    }

    function edit_user($user_data_id, $name, $gender, $birth_date, $phones, $email, $address, $country, $state, $location) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE user_data
                SET name='$name', gender=$gender, birth_date='$birth_date', phones='$phones', email='$email', address='$address', country='$country', state='$state', city='$location'
                WHERE user_data_id=$user_data_id;
            "
        );
    }

    function enable_account($user_id) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE user_data
                SET user_data.status=2
                WHERE user_data.user_data_id=$user_id;
            "
        );

        $db->update(
            "
                UPDATE user_accounts
                SET user_accounts.status=2
                WHERE user_accounts.user_data_id=$user_id;
            "
        );
    }

    function enable_accounts($where) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE user_accounts
                SET status=2
                WHERE $where
            "
        );
    }

    function disable_account($user_id) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE user_data
                SET user_data.status=1
                WHERE user_data.user_data_id=$user_id;
            "
        );

        $db->update(
            "
                UPDATE user_accounts
                SET user_accounts.status=1
                WHERE user_accounts.user_data_id=$user_id;
            "
        );
    }

    function disable_accounts($where) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE user_accounts
                SET status=1
                WHERE $where
            "
        );
    }

    function get_roles() {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT role_id, role_name, role_description, role_icon
                FROM roles
                WHERE status=2
            "
        );

        return $data;
    }

    function get_user($id) {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    user_data.user_data_id, user_data.birth_date,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.address, user_data.phones, user_data.email,
                    user_data.country, user_data.state, user_data.city,
                    gender.gender_id, gender.gender_description,
                    roles.role_description, roles.role_icon,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM user_data
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                LEFT JOIN gender ON gender.gender_id=user_data.gender
                LEFT JOIN roles ON roles.role_id=user_accounts.role_id
                LEFT JOIN status_descriptions ON user_data.status=status_descriptions.status
                WHERE user_data.user_data_id=$id
            "
        );

        return $data;
    }

    function get_users($filter=null, $where="1", $order_by='user_data.user_data_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                        AND user_accounts.user_data_id=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        user_accounts.username='".$filter['keyword']."'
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

        $db = new DBManager();

        $data = $db->select(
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
                WHERE role_description IS NOT NULL AND $where
                ORDER BY $order_by
            "
        );

        return $data;
    }

    function get_user_data($where="1", $order_by='user_data.user_data_id DESC') {

        $db = new DBManager();

        $data = $db->select(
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

        return $data;
    }

    function get_user_accounts() {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    user_accounts.user_id, user_accounts.username,
                    user_data.user_data_id, user_data.name,
                    roles.role_description, roles.status
                FROM user_accounts
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN roles ON roles.role_id=user_accounts.role_id
                WHERE roles.status=2
            "
        );

        return $data;
    }
}
?>