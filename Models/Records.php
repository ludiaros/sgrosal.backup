<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class RecordModel
{

    public static function add_record($creation_date, $worker_id, $department_id, $observations, $equipments) {
        $status = DB::insert(

            "
            INSERT INTO equipment_records(
                creation_date,
                worker_id,
                department_id,
                observations
            )
            VALUES (
                '$creation_date',
                $worker_id,
                $department_id,
                '" . htmlentities(trim($observations)) . "'
            )
            "
        );
        if ($status) {
            $request = DB::select("SELECT MAX(equipment_record_id) as equipment_record_id from equipment_records");

            $inserts = [];
            foreach ($equipments as $equipment) {
                $inserts[] = "(" . $request[0]['equipment_record_id'] . ", '" . $equipment["brand"] . "', '" . $equipment["model"] . "', '" . $equipment["serial"] . "', '" . $equipment["details"] . "')";
            }

            if (count($inserts) > 0) {
                $status = DB::insert(
                    "
                        INSERT INTO equipments (equipment_record_id, brand, model, serial, details)
                        VALUES " . implode(',', $inserts) . "
                    "
                );
            }
        }
    }

    public static function get_records($filter = null) {
        $where = self::get_filter_query($filter);
        return DB::select(
            "
                SELECT 
                    equipment_records.equipment_record_id,equipment_records.creation_date,
                    equipment_records.worker_id, user_data.name, user_data.document_number,
                    equipment_records.department_id,departments.department_name,
                    equipment_records.observations,
                    GROUP_CONCAT(
                        CONCAT(
                            equipments.equipment_id, '|',
                            equipments.equipment_record_id, '|',
                            equipments.brand, '|',
                            equipments.model, '|',
                            equipments.serial, '|',
                            equipments.details, '|'
                        )
                        ORDER BY equipments.brand
                        SEPARATOR '!'
                    ) As equipments,
                    equipment_records.delivery_date, equipment_records.status,
                    status_descriptions.class, status_descriptions.title, status_descriptions.icon
                FROM equipment_records 
                LEFT JOIN user_data ON user_data.user_data_id = equipment_records.worker_id
                LEFT JOIN departments ON departments.department_id = equipment_records.department_id
                LEFT JOIN equipments ON equipments.equipment_record_id = equipment_records.equipment_record_id
                LEFT JOIN status_descriptions ON status_descriptions.status = equipment_records.status
                WHERE $where
                GROUP BY equipments.equipment_record_id
                ORDER BY status_descriptions.status
                "
        );
    }

    public static function get_record($equipment_record_id) {
        return DB::select(
            "
                SELECT 
                    equipment_records.equipment_record_id,equipment_records.creation_date,
                    equipment_records.worker_id, user_data.name, user_data.document_number,
                    equipment_records.department_id,departments.department_name,
                    equipment_records.observations,
                    GROUP_CONCAT(
                        CONCAT(
                            equipments.equipment_id, '|',
                            equipments.equipment_record_id, '|',
                            equipments.brand, '|',
                            equipments.model, '|',
                            equipments.serial, '|',
                            equipments.details, '|'
                        )
                        ORDER BY equipments.brand
                        SEPARATOR '!'
                    ) As equipments,
                    equipment_records.delivery_date
                FROM equipment_records 
                LEFT JOIN user_data ON user_data.user_data_id = equipment_records.worker_id
                LEFT JOIN departments ON departments.department_id = equipment_records.department_id
                LEFT JOIN equipments ON equipments.equipment_record_id = equipment_records.equipment_record_id
                WHERE equipment_records.equipment_record_id = $equipment_record_id
            "
        );
    }

    public static function get_equipments_by_record($equipment_record_id, $mode) {
        return DB::select(
            "
                SELECT 
                    equipments.equipment_id, equipments.brand, equipments.model, equipments.serial, equipments.details
                FROM equipments
                WHERE equipments.equipment_record_id = $equipment_record_id
                ORDER BY equipments.brand
            "
            ,
            $mode
        );
    }

    public static function update_equipments_details($equipments) {
        
        $status = false;
        $updates = [];

        foreach($equipments as $equipment) {
            
            $updates[] = 
                "
                    UPDATE equipments
                    SET 
                        details =  '" . htmlentities(trim($equipment[4])) . "'
                    WHERE equipment_id = '" . $equipment[0] . "'
                ";
        }

        if (count($updates) > 0) {
           $status = DB::update(implode(';', $updates), $multi=true);
        }
        return $status;
    }


    public static function edit_status($new_status, $equipment_record_id) {
        DB::update(
            "
                UPDATE equipment_records
                    SET status = $new_status
                WHERE equipment_record_id = $equipment_record_id
            "
        );
    }

    public static function set_return_date($equipment_record_id)
    {
        DB::update(
            "
                UPDATE equipment_records
                    SET delivery_date = NOW()
                WHERE equipment_record_id = $equipment_record_id
            "
        );
    }

    public static function get_filter_query($filter) {
        $where = "1";
        if ($filter != null) {

            if (isset($filter['employee']) && $filter['employee'] !== '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%" . strtolower($filter['employee']) . "%'
                        OR
                        LOWER(user_data.document_number) LIKE '%" . strtolower($filter['employee']) . "%'
                    )
                ";
            }

            if (isset($filter['equipment']) && $filter['equipment'] !== '') {
                $where .= "
                    AND (
                        LOWER(equipment_records.model) LIKE '%" . strtolower($filter['equipment']) . "%'
                        OR
                        LOWER(equipment_records.serial) LIKE '%" . strtolower($filter['equipment']) . "%'
                        OR
                        LOWER(equipment_records.brand) LIKE '%" . strtolower($filter['equipment']) . "%'
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status']) > 0) {

                $where .= " AND equipment_records.status IN (" . implode(',', $filter['status']) . ")";
            }
        }

        return $where;
    }
}
