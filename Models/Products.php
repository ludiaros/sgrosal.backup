<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ProductsModel {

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
                SELECT cvpcatalog, cvpproduct, cvpunidad, cvpvalor
                FROM manager_rosal.catvtapro
                LEFT JOIN manager_rosal.cataventa ON catcodigo=cvpcatalog
                WHERE cvpvalor>0 AND catactivo>0 AND cvpactivo>0
            "
        );

        //$inserts = [];
        $updates = [];
        foreach ($prices as $price) {
            //$inserts[] = "('".trim($price['cvpcatalog'])."', '".trim($price['cvpproduct'])."', '".htmlentities($price['cvpunidad'])."', '".htmlentities($price['cvpvalor'])."', 2)";
            $updates[] = "UPDATE product_prices SET price=".htmlentities($price['cvpvalor'])." WHERE catalog_id='".trim($price['cvpcatalog'])."' AND product_id='".trim($price['cvpproduct'])."' AND unit='".htmlentities($price['cvpunidad'])."'";
        }
        /*foreach (array_chunk($inserts, 1000) as $chunk) {
            if (count($chunk)>0) {
                DB::insert(
                    "
                        INSERT INTO product_prices (catalog_id, product_id, unit, price, status)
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

    public static function add_inventory_control($created_by, $control_date, $warehouse_id, $assigned_to, $observations, $items) {

        $status = DB::insert(
            "
                INSERT IGNORE INTO inventory_controls (
                    control_date,
                    warehouse_id,
                    assigned_to,
                    control_observations,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$control_date',
                    $warehouse_id,
                    ".($assigned_to!='' ? $assigned_to : 'NULL').",
                    '".htmlentities($observations)."',
                    $created_by,
                    NOW(),
                    3
                )
            "
        );

        if ($status===true) {
            $control = DB::select("SELECT MAX(control_id) as control_id FROM inventory_controls WHERE control_date='$control_date' AND warehouse_id=$warehouse_id AND status=3");

            $inserts = [];
            foreach ($items as $item) {
                if (strlen($item)>3) {
                    $inserts[] = "(".$control[0]['control_id'].", $item, 0, 0, 151)";
                }
            }

            if (count($inserts)>0) {
                DB::insert(
                    "
                        INSERT INTO inventory_control_items (control_id, product_id, expected, reported, status)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
    }

    public static function add_control_item_observation($user_id, $control_id, $product_id, $observations) {

        DB::update(
            "
                UPDATE inventory_control_items
                SET observations='".htmlentities($observations)."'
                WHERE control_id=$control_id AND product_id='$product_id'
            "
        );
    }

    public static function update_section($product_id, $section) {

        DB::update(
            "
                UPDATE products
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
    public static function update_inventory_control($reviewed_by, $control_id) {

        DB::update(
            "
                UPDATE inventory_controls
                SET
                    reviewed_by=$reviewed_by,
                    review_date=NOW(),
                    status=2
                WHERE control_id=$control_id
            "
        );
    }

    public static function update_inventory_control_item($reviewed_by, $control_id, $product_id, $reported, $details) {

        $warehouse = DB::select(
            "
                SELECT warehouse_reference, server, m_schema, m_empresa
                FROM warehouses
                WHERE warehouse_id=(SELECT warehouse_id FROM inventory_controls WHERE control_id=$control_id)
            "
        );
        $warehouse_reference = $warehouse[0]['warehouse_reference'];
        $m_schema = $warehouse[0]['m_schema'];
        $m_empresa = $warehouse[0]['m_empresa'];
        $server = $warehouse[0]['server'];

        $item = PG::query(
            "
                SELECT pbdproduct, pbdexiste
                FROM $m_schema.probodega
                WHERE pbdbodega='$warehouse_reference' AND pbdempresa='$m_empresa' AND pbdproduct='$product_id'
            ",
            $server
        );
        $expected = $item[0]['pbdexiste'];

        DB::update(
            "
                UPDATE inventory_control_items
                SET
                    expected=$expected,
                    reported=$reported,
                    details='".htmlentities($details)."',
                    reviewed_by=$reviewed_by,
                    review_date=NOW(),
                    status=153
                WHERE control_id=$control_id AND product_id='$product_id'
            "
        );

        DB::update(
            "
                UPDATE inventory_controls
                SET
                    updated_by=$reviewed_by,
                    update_date=NOW()
                WHERE control_id=$control_id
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

    public static function sync_pg_products() {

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
                    2
                )
            ";
        }
        if (count($inserts)>0) {
            foreach (array_chunk($inserts, 1000) as $chunk) {
                DB::update(
                    "INSERT IGNORE INTO products (product_id, product_description, shortname, price, section, quantity, packing, line_id, plant_id, status)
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
                    section='".trim($product['section'])."',
                    line_id='".trim($product['prolinea'])."'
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

    public static function get_inventory_controls($filter=null) {

        $where = "1";
        $order = (isset($filter['order']) ? $filter['order'] : "inventory_controls.status ASC");

        if ($filter!=null) {
            if (isset($filter['control_status']) && is_numeric($filter['control_status'])) {
                $where .= " AND inventory_controls.status=".$filter['control_status']."";
            }
        }

        return DB::select(
            "
                SELECT
                    inventory_controls.control_id, inventory_controls.control_date, inventory_controls.control_observations,
                    warehouses.warehouse_id, warehouses.warehouse_name,
                    IFNULL(user_data.name, wh_manager.username) AS assigned_to,
                    SUM(ABS(inventory_control_items.expected-inventory_control_items.reported)) AS difference,
                    SUM(IF(inventory_control_items.expected-inventory_control_items.reported!=0 AND inventory_control_items.status!=151, 1, 0)) AS errors,
                    SUM(inventory_control_items.reported) AS reported, SUM(inventory_control_items.expected) AS expected,
                    created.username AS created_by, inventory_controls.creation_date,
                    updated.username AS updated_by, inventory_controls.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM inventory_controls
                LEFT JOIN warehouses ON warehouses.warehouse_id=inventory_controls.warehouse_id
                LEFT JOIN user_accounts AS wh_manager ON wh_manager.user_id=warehouses.manager
                LEFT JOIN user_data ON inventory_controls.assigned_to=user_data.user_data_id
                LEFT JOIN inventory_control_items ON inventory_control_items.control_id=inventory_controls.control_id
                LEFT JOIN user_accounts AS created ON created.user_id=inventory_controls.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=inventory_controls.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=inventory_controls.status
                WHERE $where
                GROUP BY inventory_controls.control_id
            "
        );
    }
    public static function get_inventory_control_items($filter=null) {

        $where = "1";
        $order = (isset($filter['order']) ? $filter['order'] : "inventory_control_items.control_id, inventory_control_items.status, products.product_description");

        if ($filter!=null) {

            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                break;

                case 'AX01':
                    $where .= "
                    ";
                break;

                case 'IV01':
                    $where .= "
                    ";
                break;

                case 'PR05':
                    $where .= "
                    ";
                break;

                default:
                    $where .= "
                        AND (
                            warehouses.manager=IF(inventory_controls.assigned_to IS NULL, ".$filter['user_id'].", FALSE)
                            OR
                            inventory_controls.assigned_to=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                        )
                        AND inventory_controls.status=3

                    ";
                break;
            }

            if (isset($filter['control_id'])) {
                $where .= " AND inventory_control_items.control_id=".$filter['control_id']."";
            }
        }

        return DB::select(
            "
                SELECT
                    inventory_control_items.control_id, inventory_control_items.expected, inventory_control_items.reported,
                    inventory_control_items.details, inventory_control_items.observations, user_data.name,
                    inventory_controls.control_date, inventory_controls.control_observations, warehouses.warehouse_name,
                    products.product_id, products.product_description,
                    created.username AS created_by, inventory_controls.creation_date,
                    reviewed.username AS reviewed_by, inventory_control_items.review_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM inventory_control_items
                LEFT JOIN inventory_controls ON inventory_controls.control_id=inventory_control_items.control_id
                LEFT JOIN user_data ON user_data.user_data_id=inventory_controls.assigned_to
                LEFT JOIN warehouses ON warehouses.warehouse_id=inventory_controls.warehouse_id
                LEFT JOIN products ON products.product_id=inventory_control_items.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=inventory_controls.created_by
                LEFT JOIN user_accounts AS reviewed ON reviewed.user_id=inventory_control_items.reviewed_by
                LEFT JOIN status_descriptions ON status_descriptions.status=inventory_control_items.status
                WHERE $where
                ORDER BY $order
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

    public static function get_product($id) {

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.price, products.section, products.packing,
                    GROUP_CONCAT(CONCAT(plants.plant_id, ',', plants.common_name) SEPARATOR '|') as plants
                FROM products
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                WHERE products.product_id=$id
            "
        );
    }

    public static function get_products($filter=null, $mode=null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order']) ? $filter['order'] : "products.product_id ASC");

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.price, products.section, products.quantity, products.packing,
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
}
?>
