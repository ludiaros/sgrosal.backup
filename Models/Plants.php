<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PlantsModel {

    public static function add_plant($created_by, $category, $common_name, $scientific_name, $comments, $photo) {

        DB::insert(
            "
                INSERT INTO plants (category, common_name, scientific_name, comments, photo, created_by, creation_date, status)
                VALUES ('$category', '$common_name', '$scientific_name', '$comments', '$photo', $created_by, NOW(), 2)
            "
        );
    }

    public static function enable_plant($plant_id) {

        DB::update(
            "
                UPDATE plants
                SET status=2
                WHERE plant_id=$plant_id;
            "
        );
    }

    public static function disable_plant($plant_id) {

        DB::update(
            "
                UPDATE plants
                SET status=1
                WHERE plant_id=$plant_id;
            "
        );
    }

    public static function get_plant($id) {

        return DB::select(
            "
                SELECT
                    plants.plant_id,
                    plants.category, plants.scientific_name, plants.common_name, plants.comments,
                    plants.photo
                FROM plants
                WHERE plants.plant_id=$id
            "
        );
    }

    public static function get_plants($filter=null, $where="1", $order_by='plants.plant_id ASC', $mode=null) {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'plant':
                    $where .= "
                        AND plant_accounts.plant_data_id=".$filter['plant_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        LOWER(plants.scientific_name) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                        OR
                        LOWER(plants.common_name) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status'] != null) {
                $where .= " AND plants.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    plants.plant_id,
                    plants.category, plants.scientific_name, plants.common_name, plants.comments,
                    plants.photo,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM plants
                LEFT JOIN status_descriptions ON status_descriptions.status=plants.status
                WHERE $where
                ORDER BY $order_by
            ",
            $mode
        );
    }
}
?>