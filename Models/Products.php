<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ProductsModel {

    public static function add_product($created_by, $product_description, $shortname, $section, $plant_id, $packing, $line_id, $observations) {

        DB::insert(
            "
                INSERT INTO products (
                    product_id,
                    product_description,
                    shortname,
                    section,
                    packing,
                    line_id,
                    plant_id,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    CONCAT('T', FLOOR(RAND()*(9999-1000)+1000)),
                    '".htmlentities($product_description)."',
                    '".htmlentities($shortname)."',
                    '$section',
                    '$packing',
                    '$line_id',
                    ".($plant_id != '' ? $plant_id : 0).",
                    $created_by,
                    NOW(),
                    3
                )
            "
        );
    }

    public static function add_image($created_by, $product_id, $path, $comments) {

        DB::insert(
            "
                INSERT INTO product_images (
                    product_id,
                    path,
                    comments,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$product_id',
                    '$path',
                    '".htmlentities($comments)."',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function update_prices($catalog_id=null) {

        $where1 = "TRUE";
        $where2 = "TRUE";

        if ($catalog_id!==null) {
            $where1 .= " AND catcodigo='$catalog_id'";
            $where2 .= " AND cvpcatalog='$catalog_id'";
        }

        $catalogs = PG::query(
            "
                SELECT catcodigo, catnombre
                FROM manager_rosal.cataventa
                WHERE $where1 AND catactivo>0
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
        }

        $prices = PG::query(
            "
                SELECT cvpcatalog, cvpproduct, cvpunidad, cvpvalor
                FROM manager_rosal.catvtapro
                LEFT JOIN manager_rosal.cataventa ON catcodigo=cvpcatalog
                WHERE $where2 AND cvpvalor>0 AND catactivo>0 AND cvpactivo>0
            "
        );

        DB::update(
            "
                UPDATE product_prices
                SET status=1
                WHERE 1
            "
        );

        $inserts = [];
        $updates = [];
        foreach ($prices as $price) {
            $inserts[] = "('".trim($price['cvpcatalog'])."', '".trim($price['cvpproduct'])."', '".htmlentities($price['cvpunidad'])."', '".htmlentities($price['cvpvalor'])."', 2)";
            $updates[] = "UPDATE IGNORE product_prices SET price=".htmlentities($price['cvpvalor']).", status=2 WHERE catalog_id='".trim($price['cvpcatalog'])."' AND product_id='".trim($price['cvpproduct'])."' AND unit='".htmlentities($price['cvpunidad'])."'";
        }
        foreach (array_chunk($inserts, 1000) as $chunk) {
            if (count($chunk)>0) {
                DB::insert(
                    "
                        INSERT IGNORE INTO product_prices (catalog_id, product_id, unit, price, status)
                        VALUES ".implode(',', $chunk)."
                    "
                );
            }
        }
        foreach (array_chunk($updates, 1000) as $chunk) {
            if (count($chunk)>0) {
                DB::update(
                    implode(';', $chunk),
                    $multi=true
                );
            }
        }
    }

    public static function update_section($product_id, $section) {

        DB::update(
            "
                UPDATE IGNORE products
                SET section='$section'
                WHERE product_id='$product_id';
            "
        );
    }

    public static function update_category($product_id, $category_id) {

        DB::update(
            "
                UPDATE products
                SET category_id=$category_id
                WHERE product_id='$product_id';
            "
        );
    }

    public static function update_packing($product_id, $packing) {

        DB::update(
            "
                UPDATE products
                SET packing='$packing'
                WHERE product_id='$product_id';
            "
        );
    }

    public static function enable_product($product_id) {

        DB::update(
            "
                UPDATE products
                SET status=2
                WHERE product_id='$product_id';
            "
        );
    }

    public static function disable_product($product_id) {

        DB::update(
            "
                UPDATE products
                SET status=1
                WHERE product_id='$product_id';
            "
        );
    }

    public static function remove_image($image_id) {

        DB::delete(
            "
                DELETE FROM product_images
                WHERE image_id=$image_id AND status=1
            "
        );

        DB::update(
            "
                UPDATE product_images
                SET status=1
                WHERE image_id=$image_id AND status=2
            "
        );
    }

    public static function sync_pg_products($user_id) {

        $products = PG::query(
            "
                SELECT
                    DISTINCT(producto.procodigo) AS product_id,
                    producto.pronombre AS product_description,
                    producto.procorto AS shortname,
                    producto.proubicaci AS section,
                    producto.proactivo,
                    producto.prolinea
                FROM manager_rosal.producto
                WHERE producto.pronombre!='.' AND producto.prolinea NOT IN ('05', '09', '24', '28', '90', '91', '92', '93', '94', '95', '96')
                ORDER BY product_description
            ",
            'ROSAL'
        );

        $inserts = [];
        foreach ($products as $product) {
            $inserts[] = "
                (
                    '".trim($product['product_id'])."',
                    '".trim($product['product_description'])."',
                    '".trim($product['shortname'])."',
                    0,
                    '".trim($product['section'])."',
                    0,
                    '',
                    '".trim($product['prolinea'])."',
                    0,
                    $user_id,
                    NOW(),
                    2
                )
            ";
        }
        if (count($inserts)>0) {
            foreach (array_chunk($inserts, 1000) as $chunk) {
                DB::update(
                    "INSERT IGNORE INTO products (product_id, product_description, shortname, price, section, quantity, packing, line_id, plant_id, created_by, creation_date, status)
                    VALUES ".implode(',', $chunk)
                );
            }
        }

        $updates = [];
        foreach ($products as $product) {
            $updates[] = "
                UPDATE IGNORE products
                SET
                    product_description='".$product['product_description']."',
                    shortname='".trim($product['shortname'])."',
                    /*section='".trim($product['section'])."',*/
                    line_id='".trim($product['prolinea'])."',
                    status=2
                WHERE product_id='".trim($product['product_id'])."'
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

        return $products;
    }

    public static function get_full_sections($filter=null) {

        $where = "1";
        $order_by = "products.section ASC";

        if ($filter!=null) {
        }

        return DB::select(
            "
                SELECT DISTINCT(products.section) AS section
                FROM products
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
                SELECT DISTINCT(TRIM(products.section)) AS section
                FROM referral_items
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id
                LEFT JOIN products ON products.product_id=referral_items.product_id
                WHERE $where
                GROUP BY referral_items.product_id, referral_items.details
                $having
                ORDER BY section
            ",
            $mode='COLUMNASKEY'
        );
    }

    public static function get_categories() {

        return DB::select(
            "
                SELECT product_categories.category_id, product_categories.category_name
                FROM product_categories
                WHERE status=2
            "
        );
    }

    public static function get_product_categories($product_id) {

        return DB::select(
            "
                SELECT tags.tag_id, tags.tag_name
                FROM product_categories
                LEFT JOIN tags ON tags.tag_id=product_categories.tag_id
                WHERE product_id='$product_id' AND status=2
            "
        );
    }

    public static function get_warehouses($filter=null) {

        $where = "status=2";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                    break;

                case 'PR01':
                    $where .= "
                    ";
                    break;

                case 'IV01':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND warehouses.manager=".$filter['user_id']."
                    ";
                    break;
            }
        }

        return DB::select(
            "
                SELECT warehouse_id, warehouse_reference, warehouse_name
                FROM warehouses
                WHERE $where
            "
        );
    }

    public static function get_lines() {

        $where = "1";
        $order = "product_lines.line_name ASC";

        return DB::select(
            "
                SELECT
                    product_lines.line_id, product_lines.line_name
                FROM product_lines
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_price_catalogs() {

        $where = "1";
        $order = "price_catalogs.order_by DESC, price_catalogs.catalog_name ASC";

        return DB::select(
            "
                SELECT price_catalogs.catalog_id, price_catalogs.catalog_name
                FROM price_catalogs
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_product($product_id) {

        return DB::select(
            "
                SELECT
                    products.product_id,
                    products.product_description, products.price, products.section, products.quantity, products.packing,
                    product_lines.line_id, product_lines.line_name
                FROM products
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN product_lines ON product_lines.line_id=products.line_id
                WHERE products.product_id='$product_id'
            "
        );
    }

    public static function get_product_prices($product_id) {

        return PG::query(
            "
                SELECT catnombre, cvpunidad, cvpvalor
                FROM manager_rosal.catvtapro
                LEFT JOIN manager_rosal.cataventa ON catcodigo=cvpcatalog
                WHERE cvpproduct='$product_id' AND cvpvalor>0 AND catactivo>0 AND cvpactivo>0
            "
        );
    }

    public static function get_product_existences($product_id) {

        return PG::query(
            "
                SELECT bodnombre, pbdunidad, pbdexiste
                FROM manager_rosal.probodega
                LEFT JOIN manager_rosal.bodega ON bodcodigo=pbdbodega
                WHERE pbdproduct='$product_id' AND pbdexiste>0
            "
        );
    }

    public static function get_product_images($product_id) {

        $where = "product_id='$product_id'";
        $order = "product_images.status DESC";

        return DB::select(
            "
                SELECT
                    product_images.image_id,
                    product_images.path, product_images.comments,
                    product_images.created_by, user_accounts.username, product_images.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM product_images
                LEFT JOIN user_accounts ON user_accounts.user_id=product_images.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=product_images.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_products($filter=null, $mode=null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order']) ? $filter['order'] : "products.status DESC, products.product_id ASC");

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.shortname, products.section, products.packing,
                    product_lines.line_id, product_lines.line_name,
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
                FROM products
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN product_lines ON product_lines.line_id=products.line_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id

                LEFT JOIN inventory_movements ON inventory_movements.product_id=products.product_id
                LEFT JOIN (
                    SELECT plant_id, SUM(IFNULL(cantidad_unidades, 0)) AS planted
                    FROM tasks
                    GROUP BY plant_id
                ) AS task_t ON task_t.plant_id=products.product_id

                LEFT JOIN (
                    SELECT plant_from_id, SUM(IFNULL(cantidad_usada, 0)) AS used
                    FROM tasks
                    GROUP BY plant_from_id
                ) AS task_f ON task_f.plant_from_id=products.product_id

                LEFT JOIN (
                    SELECT product_id, SUM(IFNULL(invoiced, 0)) AS invoiced
                    FROM referral_items
                    GROUP BY product_id
                ) AS sold ON sold.product_id=products.product_id

                LEFT JOIN (
                    SELECT
                        product_id,
                        AVG(product_prices.price) as average,
                        GROUP_CONCAT(
                            CONCAT(price_catalogs.catalog_name, ';', product_prices.unit, ';', product_prices.price)
                            SEPARATOR '|'
                        ) as prices
                    FROM product_prices
                    LEFT JOIN price_catalogs ON price_catalogs.catalog_id=product_prices.catalog_id
                    WHERE product_prices.catalog_id NOT IN ('000', '0000')
                    GROUP BY product_id
                ) AS price_list ON price_list.product_id=products.product_id

                LEFT JOIN status_descriptions ON status_descriptions.status=products.status
                WHERE $where
                GROUP BY products.product_id
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function get_product_ids_by_line($line_id) {

        $result = PG::query(
            "
                SELECT DISTINCT(TRIM(producto.procodigo)) AS product_id
                FROM manager_rosal.producto
                WHERE
                    producto.proactivo>0 AND
                    producto.pronombre!='.' AND
                    producto.prolinea='$line_id' AND
                    procodigo IN (SELECT DISTINCT(pbdproduct) FROM manager_rosal.probodega WHERE pbdexiste>0 AND pbdbodega NOT LIKE '%99' AND pbdbodega<>'RO03')
                ORDER BY product_id
            "
        );

        $products = [];
        foreach ($result as $product) {
            $products[$product['product_id']] = "'".$product['product_id']."'";
        }

        return $products;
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

    public static function get_pg_products($filter=null) {

        //$where = self::get_filter_query($filter);
        //$order = (isset($filter['order']) ? $filter['order'] : "products.product_id ASC");

        $products = PG::query(
            "
                SELECT
                    DISTINCT(producto.procodigo) AS product_id,
                    producto.pronombre AS product_description,
                    producto.procorto AS shortname,
                    producto.proubicaci AS section,
                    producto.proactivo,
                    producto.prolinea
                FROM manager_rosal.producto
                WHERE producto.pronombre!='.' AND producto.prolinea NOT IN ('05', '09', '24', '28', '90', '91', '92', '93', '94', '95', '96')
                ORDER BY product_description
            "
        );

        return $products;
    }

    public static function get_filter_query($filter) {

        $where = "1";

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

            if (isset($filter['id'])) {
                $where .= " AND products.product_id IN (".implode(',', $filter['id']).")";
            }

            if (isset($filter['section']) && is_array($filter['section']) && count($filter['section'])>0) {
                $where .= " AND products.section IN (".implode(',', $filter['section']).")";
            }

            if (isset($filter['section']) && is_string($filter['section']) && $filter['section']!='') {
                $where .= " AND LOWER(products.section) LIKE '%".strtolower($filter['section'])."%'";
            }

            if (isset($filter['packing']) && count($filter['packing'])>0) {
                $where .= " AND products.packing IN (".implode(',', $filter['packing']).")";
            }

            if (isset($filter['lines']) && count($filter['lines'])>0) {
                $where .= " AND products.line_id IN (".implode(',', $filter['lines']).")";
            }

            if (isset($filter['category']) && $filter['category']!=null) {
                $where .= " AND product_categories.category_name LIKE '%".$filter['category']."%'";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND products.status IN (".implode(',', $filter['status']).")";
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
                    COUNT(DISTINCT(products.product_id)) AS quantity
                FROM products
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN product_lines ON product_lines.line_id=products.line_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id

                LEFT JOIN inventory_movements ON inventory_movements.product_id=products.product_id
                LEFT JOIN (
                    SELECT plant_id, SUM(IFNULL(cantidad_unidades, 0)) AS planted
                    FROM tasks
                    GROUP BY plant_id
                ) AS task_t ON task_t.plant_id=products.product_id

                LEFT JOIN (
                    SELECT plant_from_id, SUM(IFNULL(cantidad_usada, 0)) AS used
                    FROM tasks
                    GROUP BY plant_from_id
                ) AS task_f ON task_f.plant_from_id=products.product_id

                LEFT JOIN (
                    SELECT product_id, SUM(IFNULL(invoiced, 0)) AS invoiced
                    FROM referral_items
                    GROUP BY product_id
                ) AS sold ON sold.product_id=products.product_id

                LEFT JOIN (
                    SELECT
                        product_id,
                        AVG(product_prices.price) as average,
                        GROUP_CONCAT(
                            CONCAT(price_catalogs.catalog_name, ';', product_prices.unit, ';', product_prices.price)
                            SEPARATOR '|'
                        ) as prices
                    FROM product_prices
                    LEFT JOIN price_catalogs ON price_catalogs.catalog_id=product_prices.catalog_id
                    WHERE product_prices.catalog_id NOT IN ('000', '0000')
                    GROUP BY product_id
                ) AS price_list ON price_list.product_id=products.product_id

                LEFT JOIN status_descriptions ON status_descriptions.status=products.status
                WHERE $where
                GROUP BY products.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
        $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : '';
        $filter['lines']   = isset($session[$path]['filter']['lines'])   ? $session[$path]['filter']['lines']   : ["'12'", "'16'", "'18'", "'20'", "'27'", "'29'", "'33'", "'40'"];
        $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [2, 3];

    return $filter;
    }
}
?>