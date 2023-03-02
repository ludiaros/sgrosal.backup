<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PlantsModel {

    /*public static function add_plant($created_by, $category, $scientific_name, $common_name, $photo, $substratum, $irrigation, $sunlight, $comments) {

        DB::insert(
            "
                INSERT INTO plants (
                    category,
                    scientific_name,
                    common_name,
                    photo,
                    substratum,
                    irrigation,
                    sunlight,
                    comments,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$category',
                    '$scientific_name',
                    '$common_name',
                    '$photo',
                    '$substratum',
                    '$irrigation',
                    $sunlight,
                    '$comments',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }*/

    /*public static function edit_plant($plant_id, $category, $scientific_name, $common_name, $photo, $substratum, $irrigation, $sunlight, $comments) {

        DB::update(
            "
                UPDATE
                    plants
                SET
                    category='$category',
                    scientific_name='$scientific_name',
                    common_name='$common_name',
                    photo='$photo',
                    substratum='$substratum',
                    irrigation='$irrigation',
                    sunlight=$sunlight,
                    comments='$comments',
                WHERE
                    plant_id=$plant_id
            "
        );
    }*/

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
                WHERE plant_id=$plant_id
            "
        );
    }

    public static function disable_plant($plant_id) {

        DB::update(
            "
                UPDATE plants
                SET status=1
                WHERE plant_id=$plant_id
            "
        );
    }

    public static function get_tags($category_id) {

        return [
            ["tag_id"=>1, "tag_name"=>"Etiqueta 1"],
            ["tag_id"=>2, "tag_name"=>"Etiqueta 2"],
            ["tag_id"=>3, "tag_name"=>"Etiqueta 3"],
            ["tag_id"=>4, "tag_name"=>"Etiqueta 4"],
            ["tag_id"=>5, "tag_name"=>"Etiqueta 5"],
            ["tag_id"=>6, "tag_name"=>"Etiqueta 6"]
        ];

        return DB::select(
            "
                SELECT
                FROM
                WHERE
            "
        );
    }

    public static function get_plant_tags($plant_id) {

        return [
            ["tag_id"=>1, "tag_name"=>"Etiqueta 1"],
            ["tag_id"=>2, "tag_name"=>"Etiqueta 2"],
            ["tag_id"=>3, "tag_name"=>"Etiqueta 3"],
            ["tag_id"=>4, "tag_name"=>"Etiqueta 4"]
        ];

        return DB::select(
            "
                SELECT
                FROM
                WHERE
            "
        );
    }

    public static function get_plant($id) {

        return DB::select(
            "
                SELECT
                    plants.plant_id,
                    plants.category, plants.scientific_name, plants.common_name, plants.comments, plants.warning,
                    plants.photo,
                    plants.height, plants.substratum, plants.irrigation, plants.sunlight,
                    plants.photo
                FROM plants
                WHERE plants.plant_id=$id
            "
        );
    }

    public static function get_plants($filter=null, $mode=null) {

        $where = "1";
        $order = isset($filter['order']) ? $filter['order'] : "plants.plant_id ASC";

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
                    plants.category, plants.scientific_name, plants.common_name, plants.comments, plants.warning,
                    plants.photo,
                    plants.height, plants.substratum, plants.irrigation, plants.sunlight,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM plants
                LEFT JOIN status_descriptions ON status_descriptions.status=plants.status
                WHERE $where
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function get_products($filter=null, $mode=null) {

        $where = "products.plant_id!=0";
        $order = "plants.common_name ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'product':
                    $where .= "
                        AND product_accounts.product_data_id=".$filter['product_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        products.product_id LIKE '%".strtoupper($filter['keyword'])."%'
                        OR
                        LOWER(products.product_description) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND products.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.packing,
                    plants.plant_id, plants.common_name,
                    plants.substratum, plants.irrigation, plants.sunlight,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM products
                LEFT JOIN plants ON plants.plant_id=products.plant_id
                LEFT JOIN status_descriptions ON status_descriptions.status=products.status
                WHERE $where
                ORDER BY $order
            ",
            $mode
        );

    }
}
?>
