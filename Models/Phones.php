<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PhoneModel
{

    public static function add_phone($worker_name, $role, $phone, $extension) {
        $status = DB::insert(

            "
            INSERT INTO telephone_lines(
                worker_name,
                role,
                phone,
                extension
            )
            VALUES (
                '$worker_name',
                '$role',
                '$phone',
                '$extension'
            )
            "
        );

        return $status;
    }

    public static function get_phones($filter = null) {
        $where = self::get_filter_query($filter);
        return DB::select(
            "
                SELECT 
                    telephone_lines.line_id, telephone_lines.worker_name,
                    telephone_lines.role, roles.role_description, telephone_lines.phone, telephone_lines.status,
                    telephone_lines.extension, status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM telephone_lines
                LEFT JOIN roles ON roles.role_id = telephone_lines.role
                LEFT JOIN status_descriptions ON status_descriptions.status = telephone_lines.status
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
                    telephone_lines.line_id, telephone_lines.worker_name, telephone_lines.role, roles.role_description, 
                    telephone_lines.phone, telephone_lines.extension,
                    status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM telephone_lines
                LEFT JOIN roles ON roles.role_id = telephone_lines.role
                LEFT JOIN status_descriptions ON status_descriptions.status = telephone_lines.status
                WHERE telephone_lines.line_id = $line_id
            "
        );
    }

    public static function update_phone($phone, $extension, $line_id) {
        DB::set_debug(true);
        DB::update(
            "
                UPDATE telephone_lines
                SET 
                    phone = '$phone',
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
