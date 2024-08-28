<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PhoneModel
{

    public static function add_phone($worker_name, $role, $department_id, $phone, $email, $extension) {

        return DB::insert(
            "
                INSERT INTO address_book(
                    worker_name,
                    role,
                    department_id,
                    phone,
                    email,
                    extension,
                    status
                )
                VALUES (
                    '$worker_name',
                    '".htmlentities($role)."',
                    '$department_id',
                    '$phone',
                    '$email',
                    ".($extension!='' ? $extension : 'NULL').",
                    '2'
                )
            "
        );
    }

    public static function update_phone($line_id, $role, $department_id, $phone, $extension, $email) {

       return DB::update(
            "
                UPDATE address_book
                SET
                    role='".htmlentities($role)."',
                    department_id=$department_id,
                    phone='$phone',
                    email='$email',
                    extension=".($extension!='' ? $extension : 'NULL')."
                WHERE line_id=$line_id
            "
        );
    }

    public static function update_status($line_id, $status) {

        return DB::update(
            "
                UPDATE address_book
                SET status=$status
                WHERE line_id=$line_id
            "
        );
    }

    public static function get_phone_by_id($line_id) {

        return DB::select(
            "
                SELECT
                    address_book.line_id, address_book.worker_name, address_book.role, address_book.phone,
                    address_book.email, address_book.extension, address_book.department_id, departments.department_name,
                    status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM address_book
                LEFT JOIN status_descriptions ON status_descriptions.status = address_book.status
                LEFT JOIN departments ON departments.department_id = address_book.department_id
                WHERE address_book.line_id = $line_id
            "
        );
    }

    public static function get_phones($filter = null) {

        $where = self::get_filter_query($filter);
        $order = $filter['order'] ?? "status_descriptions.status DESC, address_book.worker_name";

        return DB::select(
            "
                SELECT
                    address_book.line_id, address_book.worker_name,
                    address_book.role, address_book.phone,
                    address_book.email, address_book.status, address_book.department_id, departments.department_name,
                    address_book.extension, status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM address_book
                LEFT JOIN status_descriptions ON status_descriptions.status = address_book.status
                LEFT JOIN departments ON departments.department_id = address_book.department_id
                WHERE $where
                GROUP BY address_book.line_id
                ORDER BY $order
                "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter != null) {

            if (isset($filter['worker_name']) && $filter['worker_name'] !== '') {
                $where .= "
                    AND (
                        LOWER(address_book.worker_name) LIKE '%" . strtolower($filter['worker_name']) . "%'
                        OR
                        LOWER(address_book.worker_name) LIKE '%" . strtolower($filter['worker_name']) . "%'
                    )
                ";
            }

            if (isset($filter['phone']) && $filter['phone'] !== '') {
                $where .= "
                    AND (
                        LOWER(address_book.role) LIKE '%" . strtolower($filter['phone']) . "%'
                        OR
                        LOWER(address_book.phone) LIKE '%" . strtolower($filter['phone']) . "%'
                        OR
                        LOWER(address_book.extension) LIKE '%" . strtolower($filter['phone']) . "%'
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status']) > 0) {

                $where .= " AND address_book.status IN (" . implode(',', $filter['status']) . ")";
            }
        }

        return $where;
    }
}