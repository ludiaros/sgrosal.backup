<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PlantsModel {

    public static function add_plant($created_by, $common_name, $scientific_name, $height, $substratum, $irrigation, $sunlight, $tags, $comments, $warning, $photo) {

        $creation_date = date('Y-m-d H:i:s');
        $status = DB::insert(
            "
                INSERT INTO plants (
                    photo,
                    common_name,
                    scientific_name,
                    height,
                    substratum,
                    irrigation,
                    sunlight,
                    comments,
                    warning,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    ".(substr($photo, 0, 8)=="uploads/" ? "'$photo'" : "NULL").",
                    '".htmlentities($common_name)."',
                    '$scientific_name',
                    $height,
                    '".htmlentities($substratum)."',
                    '".htmlentities($irrigation)."',
                    $sunlight,
                    '".htmlentities($comments)."',
                    '".htmlentities($warning)."',
                    $created_by,
                    '$creation_date',
                    2
                )
            "
        );

        if ($status===true) {
            $plant = DB::select("SELECT plant_id FROM plants WHERE common_name='".htmlentities($common_name)."' AND creation_date='$creation_date'");

            $inserts = [];
            foreach ($tags as $tag) {
                $inserts[] = "(".$plant[0]['plant_id'].", $tag, 2)";
            }

            if (count($inserts)>0) {
                DB::insert(
                    "
                        INSERT INTO plant_tags (plant_id, tag_id, status)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }
    }

    public static function add_plant_tag($plant_id, $tag_id) {

        DB::insert(
            "
                INSERT INTO plant_tags (plant_id, tag_id, status)
                VALUES ($plant_id, $tag_id, 2)
            "
        );
    }

    public static function delete_plant_tag($plant_id, $tag_id) {

        DB::delete(
            "
                DELETE FROM plant_tags
                WHERE plant_id=$plant_id AND tag_id=$tag_id
            "
        );
    }

    public static function edit_plant($plant_id, $common_name, $scientific_name, $height, $substratum, $irrigation, $sunlight, $comments, $warning, $photo) {

        $status = DB::update(
            "
                UPDATE
                    plants
                SET
                    ".(substr($photo, 0, 8)=="uploads/" ? "photo='$photo'," : '')."
                    common_name='".htmlentities($common_name)."',
                    scientific_name='$scientific_name',
                    height=$height,
                    substratum='".htmlentities($substratum)."',
                    irrigation='".htmlentities($irrigation)."',
                    sunlight=$sunlight,
                    comments='".htmlentities($comments)."',
                    warning='".htmlentities($warning)."',
                    has_datasheet=1
                WHERE
                    plant_id=$plant_id
            "
        );

        /*if ($status===true) {
            $inserts = [];
            foreach ($tags as $tag) {
                $inserts[] = "(".$plant_id.", $tag, 2)";
            }

            if (count($inserts)>0) {
                DB::delete(
                    "
                        DELETE FROM plant_tags
                        WHERE plant_id=$plant_id
                    "
                );
                DB::insert(
                    "
                        INSERT INTO plant_tags (plant_id, tag_id, status)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }*/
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

        return DB::select(
            "
                SELECT tag_id, tag_name
                FROM tags
                WHERE category_id=$category_id
            "
        );
    }

    public static function get_plant_tags($plant_id) {

        return DB::select(
            "
                SELECT tags.tag_id, tags.tag_name
                FROM plant_tags
                LEFT JOIN tags ON tags.tag_id=plant_tags.tag_id
                WHERE plant_id=$plant_id
            "
        );
    }

    public static function get_plant($id) {

        return DB::select(
            "
                SELECT
                    plants.plant_id,
                    plants.common_name, plants.scientific_name, plants.shortname, plants.photo,
                    GROUP_CONCAT(tags.tag_name SEPARATOR ',') AS tags,
                    plants.height, plants.substratum, plants.irrigation, plants.sunlight,
                    plants.comments, plants.warning
                FROM plants
                LEFT JOIN plant_tags ON plant_tags.plant_id=plants.plant_id
                LEFT JOIN tags ON tags.tag_id=plant_tags.tag_id
                WHERE plants.plant_id=$id
            "
        );
    }

    public static function get_plants($filter=null, $mode=null) {

        $where = "1";
        $order = isset($filter['order']) ? $filter['order'] : "plants.common_name";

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
            if (isset($filter['has_ds']) && $filter['has_ds']!=0) {
                $where .= " AND plants.has_datasheet=1";
            }
        }

        return DB::select(
            "
                SELECT
                    plants.plant_id,
                    plants.common_name, plants.common_name AS plant_name, plants.scientific_name, plants.shortname, plants.photo,
                    plants.height, plants.substratum, plants.irrigation, plants.sunlight,
                    plants.comments, plants.warning,
                    GROUP_CONCAT(tags.tag_name SEPARATOR ',') AS tags,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM plants
                LEFT JOIN plant_tags ON plant_tags.plant_id=plants.plant_id
                LEFT JOIN tags ON tags.tag_id=plant_tags.tag_id
                LEFT JOIN status_descriptions ON status_descriptions.status=plants.status
                WHERE $where
                GROUP BY plants.plant_id
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function pg_get_plants() {

        require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

        $plants = PG::query(
            "
                SELECT
                    TRIM(procodigo) AS product_id, TRIM(pronombre) AS product_description, TRIM(tllnombre) AS packing,
                    TRIM(proubicaci) AS section, 0 AS price,
                    TRIM(procodigo) AS plant_id,
                    CONCAT(TRIM(procodigo), ' [', TRIM(prolinea), '] - ', TRIM(procorto)) AS common_name,
                    '' AS substratum, '' AS irrigation, '' AS sunlight,
                    proactivo AS status, '' AS icon, '' AS class, 'Activo' AS title
                FROM manager_rosal.producto
                LEFT JOIN manager_rosal.talla ON tllcodigo=protalla
                WHERE prolinea IN ('20', '26', '33', '40') AND proactivo>0
                ORDER BY product_description, packing;
            "
        );

        /*$inserts = [];
        $updates = [];

        foreach ($plants as $plant) {
            $inserts[] = "
                (
                    '".$plant['product_id']."',
                    '".htmlentities($plant['product_description'])."',
                    '".htmlentities($plant['common_name'])."',
                    ".$plant['price'].",
                    '".$plant['section']."',
                    0,
                    '".$plant['packing']."',
                    0,
                    0,
                    ".$plant['status']."+1,
                )
            ";
            $updates[] = "
                UPDATE IGNORE products
                SET
                    product_description='".htmlentities($plant['product_description'])."',
                    shortname='".htmlentities($plant['common_name'])."',
                    section='".$plant['section']."',
                    packing='".$plant['packing']."'
                WHERE product_id='".$plant['product_id']."'
            ";
        }

        DB::set_debug(true);

        DB::insert(
            "
                INSERT IGNORE INTO products (product_id, product_description, shortname, price, section, quantity, packing, category_id, plant_id, status)
                VALUES ".implode(',', $inserts)."
            "
        );
        DB::update(implode(';', $updates));*/

        return $plants;
    }

    public static function get_products($filter=null, $mode=null) {

        $where = "1";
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
            if (isset($filter['plant_id']) && $filter['plant_id']!=0) {
                $where .= " AND plant_products.plant_id=".$filter['plant_id'];
            }
            if (isset($filter['shortname']) && $filter['shortname']!='') {
                $where .= " AND products.shortname='".$filter['shortname']."'";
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
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                LEFT JOIN status_descriptions ON status_descriptions.status=products.status
                WHERE $where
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
                    COUNT(DISTINCT(plants.plant_id)) AS quantity
                FROM plants
                LEFT JOIN plant_tags ON plant_tags.plant_id=plants.plant_id
                LEFT JOIN tags ON tags.tag_id=plant_tags.tag_id
                LEFT JOIN status_descriptions ON status_descriptions.status=plants.status
                WHERE $where
                GROUP BY plants.status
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
