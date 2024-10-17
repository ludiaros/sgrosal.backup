<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class CatalogsModel {

    public static function add_image($created_by, $catalog_id, $path, $comments) {

        DB::insert(
            "
                INSERT INTO catalog_images (
                    catalog_id,
                    path,
                    comments,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$catalog_id',
                    '$path',
                    '".htmlentities($comments)."',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function update_prices() {

        /*$catalogs = PG::query(
            "
                SELECT catcodigo, catnombre
                FROM manager_rosal.cataventa
                WHERE catactivo>0
                ORDER BY catcodigo
            "
        );

        $inserts = [];
        foreach ($catalogs as $catalog) {
            $inserts[] = "('".trim($catalog['catcodigo'])."', '".htmlentities($catalog['catnombre'])."', 2)";
        }
        if (count($inserts)>0) {
            DB::insert(
                "
                    INSERT IGNORE INTO price_catalogs (catalog_id, catalog_name, status)
                    VALUES ".implode(',', $inserts)."
                "
            );
        }*/

        $prices = PG::query(
            "
                SELECT cvpcatalog, cvpcatalog, cvpunidad, cvpvalor
                FROM manager_rosal.catvtapro
                LEFT JOIN manager_rosal.cataventa ON catcodigo=cvpcatalog
                WHERE cvpvalor>0 AND catactivo>0 AND cvpactivo>0
            "
        );

        //$inserts = [];
        $updates = [];
        foreach ($prices as $price) {
            //$inserts[] = "('".trim($price['cvpcatalog'])."', '".trim($price['cvpcatalog'])."', '".htmlentities($price['cvpunidad'])."', '".htmlentities($price['cvpvalor'])."', 2)";
            $updates[] = "UPDATE catalog_prices SET price=".htmlentities($price['cvpvalor'])." WHERE catalog_id='".trim($price['cvpcatalog'])."' AND catalog_id='".trim($price['cvpcatalog'])."' AND unit='".htmlentities($price['cvpunidad'])."'";
        }
        /*foreach (array_chunk($inserts, 1000) as $chunk) {
            if (count($chunk)>0) {
                DB::insert(
                    "
                        INSERT INTO catalog_prices (catalog_id, catalog_id, unit, price, status)
                        VALUES ".implode(',', $chunk)."
                    "
                );
            }
        }*/
        foreach (array_chunk($updates, 1000) as $chunk) {
            if (count($chunk)>0) {
                DB::update(
                    implode(';', $chunk),
                    $multi=true
                );
            }
        }

        /*DB::update(
            "
                ".implode(';', $prices)."
            ",
            $multi=true
        );*/
    }

    public static function update_section($catalog_id, $section) {

        DB::update(
            "
                UPDATE catalogs
                SET section='$section'
                WHERE catalog_id='$catalog_id';
            "
        );
    }

    public static function update_category($catalog_id, $category_id) {

        DB::update(
            "
                UPDATE catalogs
                SET category_id=$category_id
                WHERE catalog_id='$catalog_id';
            "
        );
    }

    public static function update_packing($catalog_id, $packing) {

        DB::update(
            "
                UPDATE catalogs
                SET packing='$packing'
                WHERE catalog_id='$catalog_id';
            "
        );
    }

    public static function enable_catalog($catalog_id) {

        DB::update(
            "
                UPDATE catalogs
                SET status=2
                WHERE catalog_id='$catalog_id';
            "
        );
    }

    public static function disable_catalog($catalog_id) {

        DB::update(
            "
                UPDATE catalogs
                SET status=1
                WHERE catalog_id='$catalog_id';
            "
        );
    }

    public static function remove_image($image_id) {

        DB::delete(
            "
                DELETE FROM catalog_images
                WHERE image_id=$image_id AND status=1
            "
        );

        DB::update(
            "
                UPDATE catalog_images
                SET status=1
                WHERE image_id=$image_id AND status=2
            "
        );
    }

    public static function sync_pg_catalogs() {

        $catalogs = PG::query(
            "
                SELECT
                    DISTINCT(catalogo.procodigo) AS catalog_id,
                    catalogo.pronombre AS catalog_description,
                    catalogo.procorto AS shortname,
                    catalogo.proubicaci AS section,
                    catalogo.proactivo,
                    catalogo.prolinea
                FROM manager_rosal.catalogo
                WHERE catalogo.pronombre!='.' AND catalogo.prolinea NOT IN ('05', '09', '24', '28', '90', '91', '92', '93', '94', '95', '96')
                ORDER BY catalog_description
            ",
            'ROSAL'
        );

        $inserts = [];
        foreach ($catalogs as $catalog) {
            $inserts[] = "
                (
                    '".trim($catalog['catalog_id'])."',
                    '".trim($catalog['catalog_description'])."',
                    '".trim($catalog['shortname'])."',
                    0,
                    '".trim($catalog['section'])."',
                    0,
                    '',
                    '".trim($catalog['prolinea'])."',
                    0,
                    2
                )
            ";
        }
        if (count($inserts)>0) {
            foreach (array_chunk($inserts, 1000) as $chunk) {
                DB::update(
                    "INSERT IGNORE INTO catalogs (catalog_id, catalog_description, shortname, price, section, quantity, packing, line_id, plant_id, status)
                    VALUES ".implode(',', $chunk)
                );
            }
        }

        $updates = [];
        foreach ($catalogs as $catalog) {
            $updates[] = "
                UPDATE IGNORE catalogs
                SET
                    catalog_description='".$catalog['catalog_description']."',
                    shortname='".trim($catalog['shortname'])."',
                    section='".trim($catalog['section'])."',
                    line_id='".trim($catalog['prolinea'])."'
                WHERE catalog_id='".trim($catalog['catalog_id'])."'
            ";
        }
        if (count($updates)>0) {
            foreach (array_chunk($updates, 1000) as $chunk) {
                DB::update(
                    implode(';', $chunk),
                    $multi=true
                );
            }
        }

        return $catalogs;
    }

    public static function get_full_sections($filter=null) {

        $where = "1";
        $order_by = "catalogs.section ASC";

        if ($filter!=null) {
        }

        return DB::select(
            "
                SELECT DISTINCT(catalogs.section) AS section
                FROM catalogs
                WHERE $where
                ORDER BY $order_by
            "
        );
    }

    public static function get_sections($filter=null) {

        $where = "1";
        $having = "";

        if ($filter!=null) {

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referrals.referral_date<='".$filter['referral_date_end']."'";
            }
            if (isset($filter['no_pending']) && $filter['no_pending']!==false) {
                $having = "HAVING (SUM(referral_items.quantity)-SUM(referral_items.extracting))>0";
            }
        }

        return DB::select(
            "
                SELECT 'DDM' AS section
                UNION
                SELECT 'JDT' AS section
                UNION
                SELECT 'LDM' AS section
                UNION
                SELECT DISTINCT(TRIM(catalogs.section)) AS section
                FROM referral_items
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id
                LEFT JOIN catalogs ON catalogs.catalog_id=referral_items.catalog_id
                WHERE $where
                GROUP BY referral_items.catalog_id, referral_items.details
                $having
                ORDER BY section
            ",
            $mode='COLUMNASKEY'
        );
    }

    public static function get_categories() {

        return DB::select(
            "
                SELECT catalog_categories.category_id, catalog_categories.category_name
                FROM catalog_categories
                WHERE status=2
            "
        );
    }

    public static function get_catalog_categories($catalog_id) {

        return DB::select(
            "
                SELECT tags.tag_id, tags.tag_name
                FROM catalog_categories
                LEFT JOIN tags ON tags.tag_id=catalog_categories.tag_id
                WHERE catalog_id='$catalog_id' AND status=2
            "
        );
    }

    public static function get_warehouses($filter=null) {

        return DB::select(
            "
                SELECT warehouse_id, warehouse_reference, warehouse_name
                FROM warehouses
                WHERE status=2
            "
        );
    }

    public static function get_lines() {

        $where = "1";
        $order = "catalog_lines.line_name ASC";

        return DB::select(
            "
                SELECT
                    catalog_lines.line_id, catalog_lines.line_name
                FROM catalog_lines
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_catalog($catalog_id) {

        return DB::select(
            "
                SELECT
                    catalogs.catalog_id,
                    catalogs.catalog_description, catalogs.price, catalogs.section, catalogs.quantity, catalogs.packing,
                    catalog_lines.line_id, catalog_lines.line_name
                FROM catalogs
                LEFT JOIN plant_catalogs ON plant_catalogs.catalog_id=catalogs.catalog_id
                LEFT JOIN catalog_lines ON catalog_lines.line_id=catalogs.line_id
                WHERE catalogs.catalog_id='$catalog_id'
            "
        );
    }

    public static function get_catalog_prices($catalog_id) {

        return PG::query(
            "
                SELECT catnombre, cvpunidad, cvpvalor
                FROM manager_rosal.catvtapro
                LEFT JOIN manager_rosal.cataventa ON catcodigo=cvpcatalog
                WHERE cvpcatalog='$catalog_id' AND cvpvalor>0 AND catactivo>0 AND cvpactivo>0
            "
        );
    }

    public static function get_catalog_existences($catalog_id) {

        return PG::query(
            "
                SELECT bodnombre, pbdunidad, pbdexiste
                FROM manager_rosal.probodega
                LEFT JOIN manager_rosal.bodega ON bodcodigo=pbdbodega
                WHERE pbdcatalog='$catalog_id' AND pbdexiste>0
            "
        );
    }

    public static function get_catalog_images($catalog_id) {

        $where = "catalog_id='$catalog_id'";
        $order = "catalog_images.status DESC";

        return DB::select(
            "
                SELECT
                    catalog_images.image_id,
                    catalog_images.path,
                    catalog_images.created_by, user_accounts.username, catalog_images.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM catalog_images
                LEFT JOIN user_accounts ON user_accounts.user_id=catalog_images.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=catalog_images.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_catalogs($filter=null, $mode=null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order']) ? $filter['order'] : "catalogs.catalog_id ASC");

        return DB::select(
            "
                SELECT
                    catalogs.catalog_id, catalogs.catalog_description, catalogs.price, catalogs.section, catalogs.quantity, catalogs.packing,
                    catalog_lines.line_id, catalog_lines.line_name,
                    GROUP_CONCAT(CONCAT(plants.plant_id, ',', plants.common_name) SEPARATOR '|') as plants,

                    SUM(IFNULL(inventory_movements.quantity, 0)) AS stock,
                    task_t.planted,
                    task_f.used,
                    sold.invoiced,
                    (
                        SUM(IFNULL(inventory_movements.quantity, 0))
                        +
                        IFNULL(task_t.planted,0)
                        -
                        IFNULL(task_f.used,0)
                        -
                        IFNULL(sold.invoiced,0)
                    ) AS total,

                    price_list.average, price_list.prices,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM catalogs
                LEFT JOIN plant_catalogs ON plant_catalogs.catalog_id=catalogs.catalog_id
                LEFT JOIN catalog_lines ON catalog_lines.line_id=catalogs.line_id
                LEFT JOIN plants ON plants.plant_id=plant_catalogs.plant_id

                LEFT JOIN inventory_movements ON inventory_movements.catalog_id=catalogs.catalog_id
                LEFT JOIN (
                    SELECT plant_id, SUM(IFNULL(cantidad_unidades, 0)) AS planted
                    FROM tasks
                    GROUP BY plant_id
                ) AS task_t ON task_t.plant_id=catalogs.catalog_id

                LEFT JOIN (
                    SELECT plant_from_id, SUM(IFNULL(cantidad_usada, 0)) AS used
                    FROM tasks
                    GROUP BY plant_from_id
                ) AS task_f ON task_f.plant_from_id=catalogs.catalog_id

                LEFT JOIN (
                    SELECT catalog_id, SUM(IFNULL(invoiced, 0)) AS invoiced
                    FROM referral_items
                    GROUP BY catalog_id
                ) AS sold ON sold.catalog_id=catalogs.catalog_id

                LEFT JOIN (
                    SELECT
                        catalog_id,
                        AVG(catalog_prices.price) as average,
                        GROUP_CONCAT(
                            CONCAT(price_catalogs.catalog_name, ';', catalog_prices.unit, ';', catalog_prices.price)
                            SEPARATOR '|'
                        ) as prices
                    FROM catalog_prices
                    LEFT JOIN price_catalogs ON price_catalogs.catalog_id=catalog_prices.catalog_id
                    WHERE catalog_prices.catalog_id NOT IN ('000', '0000')
                    GROUP BY catalog_id
                ) AS price_list ON price_list.catalog_id=catalogs.catalog_id

                LEFT JOIN status_descriptions ON status_descriptions.status=catalogs.status
                WHERE $where
                GROUP BY catalogs.catalog_id
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function get_catalog_ids_by_line($line_id) {

        $result = PG::query(
            "
                SELECT DISTINCT(TRIM(catalogo.procodigo)) AS catalog_id
                FROM manager_rosal.catalogo
                WHERE
                    catalogo.proactivo>0 AND
                    catalogo.pronombre!='.' AND
                    catalogo.prolinea='$line_id' AND
                    procodigo IN (SELECT DISTINCT(pbdcatalog) FROM manager_rosal.probodega WHERE pbdexiste>0 AND pbdbodega NOT LIKE '%99' AND pbdbodega<>'RO03')
                ORDER BY catalog_id
            "
        );

        $catalogs = [];
        foreach ($result as $catalog) {
            $catalogs[$catalog['catalog_id']] = "'".$catalog['catalog_id']."'";
        }

        return $catalogs;
    }

    public static function get_pg_lines() {

        $lines = PG::query(
            "
                SELECT
                    TRIM(lincodigo) AS line_id,
                    TRIM(linnombre) AS line_name,
                    (linactivo+1) AS status
                FROM manager_rosal.linea
                WHERE lincodigo NOT IN ('05', '09', '24', '28', '90', '91', '92', '93', '94', '95', '96')
                ORDER BY line_name
            "
        );

        return $lines;
    }

    public static function get_pg_catalogs($filter=null) {

        //$where = self::get_filter_query($filter);
        //$order = (isset($filter['order']) ? $filter['order'] : "catalogs.catalog_id ASC");

        $catalogs = PG::query(
            "
                SELECT
                    DISTINCT(catalogo.procodigo) AS catalog_id,
                    catalogo.pronombre AS catalog_description,
                    catalogo.procorto AS shortname,
                    catalogo.proubicaci AS section,
                    catalogo.proactivo,
                    catalogo.prolinea
                FROM manager_rosal.catalogo
                WHERE catalogo.pronombre!='.' AND catalogo.prolinea NOT IN ('05', '09', '24', '28', '90', '91', '92', '93', '94', '95', '96')
                ORDER BY catalog_description
            "
        );

        return $catalogs;
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'catalog':
                    $where .= "
                        AND catalog_accounts.catalog_data_id=".$filter['catalog_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        catalogs.catalog_id LIKE '%".strtoupper($filter['keyword'])."%'
                        OR
                        LOWER(catalogs.catalog_description) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['id'])) {
                $where .= " AND catalogs.catalog_id IN (".implode(',', $filter['id']).")";
            }

            if (isset($filter['section']) && is_array($filter['section']) && count($filter['section'])>0) {
                $where .= " AND catalogs.section IN (".implode(',', $filter['section']).")";
            }

            if (isset($filter['section']) && is_string($filter['section']) && $filter['section']!='') {
                $where .= " AND LOWER(catalogs.section) LIKE '%".strtolower($filter['section'])."%'";
            }

            if (isset($filter['packing']) && count($filter['packing'])>0) {
                $where .= " AND catalogs.packing IN (".implode(',', $filter['packing']).")";
            }

            if (isset($filter['lines']) && count($filter['lines'])>0) {
                $where .= " AND catalogs.line_id IN (".implode(',', $filter['lines']).")";
            }

            if (isset($filter['category']) && $filter['category']!=null) {
                $where .= " AND catalog_categories.category_name LIKE '%".$filter['category']."%'";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND catalogs.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(catalogs.catalog_id)) AS quantity
                FROM catalogs
                LEFT JOIN plant_catalogs ON plant_catalogs.catalog_id=catalogs.catalog_id
                LEFT JOIN catalog_lines ON catalog_lines.line_id=catalogs.line_id
                LEFT JOIN plants ON plants.plant_id=plant_catalogs.plant_id

                LEFT JOIN inventory_movements ON inventory_movements.catalog_id=catalogs.catalog_id
                LEFT JOIN (
                    SELECT plant_id, SUM(IFNULL(cantidad_unidades, 0)) AS planted
                    FROM tasks
                    GROUP BY plant_id
                ) AS task_t ON task_t.plant_id=catalogs.catalog_id

                LEFT JOIN (
                    SELECT plant_from_id, SUM(IFNULL(cantidad_usada, 0)) AS used
                    FROM tasks
                    GROUP BY plant_from_id
                ) AS task_f ON task_f.plant_from_id=catalogs.catalog_id

                LEFT JOIN (
                    SELECT catalog_id, SUM(IFNULL(invoiced, 0)) AS invoiced
                    FROM referral_items
                    GROUP BY catalog_id
                ) AS sold ON sold.catalog_id=catalogs.catalog_id

                LEFT JOIN (
                    SELECT
                        catalog_id,
                        AVG(catalog_prices.price) as average,
                        GROUP_CONCAT(
                            CONCAT(price_catalogs.catalog_name, ';', catalog_prices.unit, ';', catalog_prices.price)
                            SEPARATOR '|'
                        ) as prices
                    FROM catalog_prices
                    LEFT JOIN price_catalogs ON price_catalogs.catalog_id=catalog_prices.catalog_id
                    WHERE catalog_prices.catalog_id NOT IN ('000', '0000')
                    GROUP BY catalog_id
                ) AS price_list ON price_list.catalog_id=catalogs.catalog_id

                LEFT JOIN status_descriptions ON status_descriptions.status=catalogs.status
                WHERE $where
                GROUP BY catalogs.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
        $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : '';
        $filter['lines']   = isset($session[$path]['filter']['lines'])   ? $session[$path]['filter']['lines']   : ['12', '16', '18', '20', '27', '29', '33', '40'];
        $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [1, 2];

        return $filter;
    }
}
?>
