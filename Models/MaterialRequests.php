<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class MaterialRequestsModel {

    public static function add_material_request($solicited_by, $observations, $created_by, $materials) {

        $status = DB::insert(
            "
            INSERT INTO material_requests (
                solicited_by,
                observations,
                created_by,
                creation_date
            )
            VALUES (
                $solicited_by,
                '".htmlentities(trim($observations))."',
                $created_by,
                NOW()
            )
            "
        );

        if ($status == true) {

            $request = DB::select("SELECT MAX(material_request_id) as material_request_id from material_requests");

            $inserts = [];

            foreach ($materials as $material) {
                $inserts[] = "(" .$request[0]['material_request_id'] .", '". $material['product_id'] ."' , '" . $material['details'] . "' ," . $material['quantity'] . ")";
            }

            if (count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO loaned_items (material_request_id, product_id, details, quantity)
                        VALUES ". implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
    }

    public static function get_loaned_materials($filter = null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order'])? $filter['order'] : "material_requests.creation_date ASC");
        return DB::select(
            "
                SELECT 
                    material_requests.material_request_id, material_requests.solicited_by, material_requests.observations, material_requests.creation_date,
                    worker.name as worker_name, products.product_description,loaned_items.details, loaned_items.quantity, loaned_items.received,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM loaned_items
                LEFT JOIN material_requests ON material_requests.material_request_id = loaned_items.material_request_id
                LEFT JOIN user_data AS worker ON worker.user_data_id = material_requests.solicited_by
                LEFT JOIN products ON products.product_id = loaned_items.product_id
                LEFT JOIN status_descriptions ON status_descriptions.status = loaned_items.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        return $where;
    }
}

?>