<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PhoneModel
{

    public static function add_phone($worker_name, $role, $department_id, $phone, $email, $extension) {

        return DB::insert(
            "
                INSERT INTO telephone_lines(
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
                    '$role',
                    '$department_id',
                    '$phone',
                    '$email',
                    '$extension',
                    '2'
                )
            "
        );
    }

    public static function get_phones($filter = null) {
        $where = self::get_filter_query($filter);
        return DB::select(
            "
                SELECT
                    telephone_lines.line_id, telephone_lines.worker_name,
                    telephone_lines.role, telephone_lines.phone,
                    telephone_lines.email, telephone_lines.status, telephone_lines.department_id, departments.department_name,
                    telephone_lines.extension, status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM telephone_lines
                LEFT JOIN status_descriptions ON status_descriptions.status = telephone_lines.status
                LEFT JOIN departments ON departments.department_id = telephone_lines.department_id
                WHERE $where
                GROUP BY telephone_lines.line_id
                ORDER BY status_descriptions.status DESC
                "
        );
    }

    public static function get_phone_by_id($line_id) {
        return DB::select(
            "
                SELECT
                    telephone_lines.line_id, telephone_lines.worker_name, telephone_lines.role, telephone_lines.phone,
                    telephone_lines.email, telephone_lines.extension, telephone_lines.department_id, departments.department_name,
                    status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM telephone_lines
                LEFT JOIN status_descriptions ON status_descriptions.status = telephone_lines.status
                LEFT JOIN departments ON departments.department_id = telephone_lines.department_id
                WHERE telephone_lines.line_id = $line_id
            "
        );
    }

    public static function update_phone($phone, $email, $extension, $line_id) {
       return DB::update(
            "
                UPDATE telephone_lines
                SET
                    phone = '$phone',
                    email = '$email',
                    extension = '$extension'
                WHERE line_id = $line_id
            "
        );
    }

    public static function edit_status($new_status, $line_id) {
        DB::update(
            "
                UPDATE telephone_lines
                    SET status = $new_status
                WHERE line_id = $line_id
            "
        );
    }

    public static function get_filter_query($filter) {
        $where = "1";
        if ($filter != null) {

            if (isset($filter['worker_name']) && $filter['worker_name'] !== '') {
                $where .= "
                    AND (
                        LOWER(telephone_lines.worker_name) LIKE '%" . strtolower($filter['worker_name']) . "%'
                        OR
                        LOWER(telephone_lines.worker_name) LIKE '%" . strtolower($filter['worker_name']) . "%'
                    )
                ";
            }

            if (isset($filter['phone']) && $filter['phone'] !== '') {
                $where .= "
                    AND (
                        LOWER(telephone_lines.role) LIKE '%" . strtolower($filter['phone']) . "%'
                        OR
                        LOWER(telephone_lines.phone) LIKE '%" . strtolower($filter['phone']) . "%'
                        OR
                        LOWER(telephone_lines.extension) LIKE '%" . strtolower($filter['phone']) . "%'
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status']) > 0) {

                $where .= " AND telephone_lines.status IN (" . implode(',', $filter['status']) . ")";
            }
        }

        return $where;
    }
}