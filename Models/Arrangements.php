<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ArrangementsModel {

    public static function add_arrangement($created_by, $product_id, $arrangement_description, $tag_id, $substratum, $irrigation, $sunlight, $photo) {

        $creation_date = date('Y-m-d H:i:s');
        $status = DB::insert(
            "
                INSERT INTO plant_arrangements (
                    product_id,
                    photo,
                    arrangement_description,
                    substratum,
                    irrigation,
                    sunlight,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$product_id',
                    ".(substr($photo, 0, 8)=="uploads/" ? "'$photo'" : "NULL").",
                    '".htmlentities($arrangement_description)."',
                    '".htmlentities($substratum)."',
                    '".htmlentities($irrigation)."',
                    $sunlight,
                    $created_by,
                    '$creation_date',
                    2
                )
            "
        );

        if ($status===true) {
            DB::insert(
                "
                    INSERT INTO product_categories (product_id, tag_id, created_by, creation_date, status)
                    VALUES ('$product_id', $tag_id, 1, NOW(), 2)
                "
            );
        }
    }

    public static function edit_arrangement($product_id, $arrangement_description, $tag_id, $substratum, $irrigation, $sunlight, $photo) {

        $status = DB::update(
            "
                UPDATE
                    plant_arrangements
                SET
                    ".(substr($photo, 0, 8)=="uploads/" ? "photo='$photo'," : "")."
                    arrangement_description='".htmlentities($arrangement_description)."',
                    substratum='".htmlentities($substratum)."',
                    irrigation='".htmlentities($irrigation)."',
                    sunlight=$sunlight,
                    has_datasheet=1
                WHERE
                    product_id='$product_id'
            "
        );

        if ($status===true) {

            DB::delete(
                "
                    DELETE FROM product_categories
                    WHERE product_id='$product_id'
                "
            );

            DB::insert(
                "
                    INSERT INTO product_categories (product_id, tag_id, created_by, creation_date, status)
                    VALUES ('$product_id', $tag_id, 1, NOW(), 2)
                "
            );
        }
    }

    public static function enable_arrangement($product_id) {

        DB::update(
            "
                UPDATE plant_arrangements
                SET status=2
                WHERE product_id='$product_id'
            "
        );
    }

    public static function disable_arrangement($product_id) {

        DB::update(
            "
                UPDATE plant_arrangements
                SET status=1
                WHERE product_id='$product_id'
            "
        );
    }

    public static function add_variant($product_id, $variant_id, $variant_description, $photo) {

        DB::insert(
            "
                INSERT INTO plant_arrangement_variants (
                    product_id,
                    variant_id,
                    variant_photo,
                    variant_description,
                    status
                )
                VALUES (
                    '$product_id',
                    $variant_id,
                    ".(substr($photo, 0, 8)=="uploads/" ? "'$photo'" : "NULL").",
                    '".htmlentities($variant_description)."',
                    2
                )
            "
        );
    }

    public static function get_variants($product_id) {

        return DB::select(
            "
                SELECT variant_id, variant_photo, variant_description
                FROM plant_arrangement_variants
                WHERE product_id='$product_id' AND status=2
            "
        );
    }

    public static function get_arrangement($product_id) {

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description,
                    plant_arrangements.photo, plant_arrangements.arrangement_description,
                    plant_arrangements.substratum, plant_arrangements.irrigation, plant_arrangements.sunlight,
                    products.shortname AS plants,
                    /*IFNULL(GROUP_CONCAT(CONCAT(plants.plant_id, '|', plants.common_name) SEPARATOR ','), '') AS plants,*/
                    IFNULL(GROUP_CONCAT(CONCAT(tags.tag_id, '|', tags.tag_name) SEPARATOR ','), '') AS tags
                FROM plant_arrangements
                LEFT JOIN products ON products.product_id=plant_arrangements.product_id
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                LEFT JOIN product_categories ON product_categories.product_id=products.product_id
                LEFT JOIN tags ON tags.tag_id=product_categories.tag_id
                WHERE plant_arrangements.product_id='$product_id'
                GROUP BY plant_arrangements.product_id
            "
        );
    }

    public static function get_arrangements($filter=null, $mode=null) {

        $where = "1";
        $order = "products.product_id ASC";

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
                $where .= " AND plant_arrangements.status IN (".implode(',', $filter['status']).")";
            }
            if (isset($filter['has_ds']) && $filter['has_ds']!=0) {
                $where .= " AND plant_arrangements.has_datasheet=1";
            }
        }

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description,
                    plant_arrangements.photo, plant_arrangements.arrangement_description,
                    plant_arrangements.substratum, plant_arrangements.irrigation, plant_arrangements.sunlight,
                    plants.common_name,
                    /*IFNULL(GROUP_CONCAT(CONCAT(plants.plant_id, '|', plants.common_name) SEPARATOR ','), '') AS plants,*/
                    GROUP_CONCAT(DISTINCT(tags.tag_name) SEPARATOR ',') AS tags,
                    GROUP_CONCAT(DISTINCT(CONCAT(variant_id, '|', variant_photo, '|', variant_description)) SEPARATOR ',') AS variants,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM plant_arrangements
                LEFT JOIN plant_arrangement_variants ON plant_arrangement_variants.product_id=plant_arrangements.product_id
                LEFT JOIN products ON products.product_id=plant_arrangements.product_id
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.shortname=products.shortname
                LEFT JOIN product_categories ON product_categories.product_id=products.product_id
                LEFT JOIN tags ON tags.tag_id=product_categories.tag_id
                LEFT JOIN status_descriptions ON status_descriptions.status=plant_arrangements.status
                WHERE $where
                GROUP BY plant_arrangements.product_id
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function get_status() {

        $where = "1";

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(plant_arrangements.product_id)) AS quantity
                FROM plant_arrangements
                LEFT JOIN plant_arrangement_variants ON plant_arrangement_variants.product_id=plant_arrangements.product_id
                LEFT JOIN products ON products.product_id=plant_arrangements.product_id
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.shortname=products.shortname
                LEFT JOIN product_categories ON product_categories.product_id=products.product_id
                LEFT JOIN tags ON tags.tag_id=product_categories.tag_id
                LEFT JOIN status_descriptions ON status_descriptions.status=plant_arrangements.status
                WHERE $where
                GROUP BY plant_arrangements.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
        $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(2,3);

        return $filter;
    }
}
?>
