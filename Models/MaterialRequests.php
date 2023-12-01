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
                $inserts[] = "
                (
                    ".$request[0]['material_request_id'] .", '".$material['product_id']."', 
                    '".$material['details']."',
                    ".$material['quantity']."
                )
                ";
            }

            if (count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO loaned_materials (material_request_id, product_id, details, quantity)
                        VALUES ".implode(',', $inserts)."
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
                    loaned_materials.material_request_id,loaned_materials.product_id,loaned_materials.details, loaned_materials.quantity, loaned_materials.received, loaned_materials.status,
                    worker.name as worker_name, products.product_description
                FROM loaned_materials
                LEFT JOIN material_requests ON material_requests.material_request_id = loaned_materials.material_request_id
                LEFT JOIN user_data AS worker ON worker.user_data_id = material_requests.solicited_by
                LEFT JOIN products ON products.product_id = loaned_materials.product_id
                WHERE loaned_materials.material_request_id = $material_id_request AND loaned_materials.product_id = $product_id
            "
        );
    }

    public static function edit_loaned_material($material_id_request, $product_id, $quantity, $details, $updated_by) {
        DB::update(
            "
                UPDATE
                    loaned_materials
                SET
                    details = '".htmlentities(trim($details))."',
                    quantity= $quantity,
                    update_date = NOW(),
                    updated_by = $updated_by
                WHERE
                    material_request_id= $material_id_request AND product_id= $product_id
            "
        );
    }

    public static function add_received($material_id_request, $product_id, $received, $updated_by) {
        $status = DB::update(
            "
                UPDATE
                    loaned_materials
                SET
                    received= $received,
                    update_date = NOW(),
                    updated_by = $updated_by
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

    public static function deliver_material($material_id_request, $product_id, $status, $updated_by) {
        DB::update(
            "
                UPDATE
                    loaned_materials
                SET
                    updated_by = $updated_by,
                    update_date = NOW(),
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

        if (isset($filter['worker']) && $filter['worker'] != '') {
            $where .= "
                AND (
                    LOWER(worker.name) LIKE '%".strtolower(htmlentities($filter['worker']))."%'
                    OR
                    worker.document_number LIKE '%".strtolower($filter['worker'])."%'
                )
            ";
        }

        if (isset($filter['material']) && $filter['material'] != '') {
            $where .= "
                AND (
                    LOWER(products.product_description) LIKE '%".strtolower(htmlentities($filter['material']))."%'
                    OR
                    products.product_id LIKE '%".strtolower($filter['material'])."%'
                )
            ";
        }
        return $where;
    }
}

?>