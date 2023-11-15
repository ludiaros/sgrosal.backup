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
                        INSERT INTO loaned_materials (material_request_id, product_id, details, quantity)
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
                    worker.name as worker_name, products.product_description,loaned_materials.product_id,loaned_materials.details, loaned_materials.quantity, loaned_materials.received,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM loaned_materials
                LEFT JOIN material_requests ON material_requests.material_request_id = loaned_materials.material_request_id
                LEFT JOIN user_data AS worker ON worker.user_data_id = material_requests.solicited_by
                LEFT JOIN products ON products.product_id = loaned_materials.product_id
                LEFT JOIN status_descriptions ON status_descriptions.status = loaned_materials.status
                WHERE $where
                ORDER BY status_descriptions.status,$order
            "
        );
    }

    public static function get_loaned_material($material_id_request, $product_id) {
        return DB::select(
            "
                SELECT
                    loaned_materials.details, loaned_materials.quantity, loaned_materials.received, loaned_materials.status
                FROM loaned_materials
                WHERE loaned_materials.material_request_id = $material_id_request AND loaned_materials.product_id = $product_id
            "
        );
    }

    public static function add_received($material_id_request, $product_id, $received) {
        $status = DB::update(
            "
                UPDATE
                    loaned_materials
                SET
                    received= $received
                WHERE
                    material_request_id= $material_id_request AND product_id= $product_id
            "
        );

        if($status) {
            DB::update(
                "
                    UPDATE
                        material_requests
                    SET 
                        returned_date = NOW()
                    WHERE 
                        material_request_id= $material_id_request
                "
            );
        }
    }

    public static function deliver_material($material_id_request, $product_id, $status) {
        DB::update(
            "
                UPDATE
                    loaned_materials
                SET
                    status= $status
                WHERE
                    material_request_id= $material_id_request AND product_id= $product_id
            "
        );
    }


    public static function get_filter_query($filter) {

        $where = "1";

        if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
            $where .= " AND loaned_materials.status IN (".implode(',', $filter['status']).")";
        }
        return $where;
    }
}

?>