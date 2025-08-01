<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class InventoryControlsModel {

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
                    150
                )
            "
        );

        if ($status===true) {
            $control = DB::select("SELECT MAX(control_id) as control_id FROM inventory_controls WHERE control_date='$control_date' AND warehouse_id=$warehouse_id AND status=150");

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

    public static function update_inventory_control($reviewed_by, $control_id) {

        DB::update(
            "
                UPDATE inventory_controls
                SET
                    reviewed_by=$reviewed_by,
                    review_date=NOW(),
                    status=154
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
        $expected = $item[0]['pbdexiste'] ?? 0;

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

    public static function get_inventory_controls($filter=null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order']) ? $filter['order'] : "inventory_controls.status ASC");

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
                ORDER BY $order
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
                        AND inventory_controls.status=150
                    ";
                break;

                case 'AX01':
                    $where .= "
                        AND inventory_controls.status=150
                    ";
                break;

                case 'IV01':
                    $where .= "
                        AND inventory_controls.status=150
                    ";
                break;

                case 'IV02':
                    $where .= "
                        AND inventory_controls.status=150
                    ";
                break;

                case 'PR06':
                    $where .= "
                        AND inventory_controls.status=150
                    ";
                break;

                default:
                    $where .= "
                        AND (
                            warehouses.manager=IF(inventory_controls.assigned_to IS NULL, ".$filter['user_id'].", FALSE)
                            OR
                            inventory_controls.assigned_to=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                        )
                        AND inventory_controls.status=150

                    ";
                break;
            }

            if (isset($filter['control_id'])) {
                $where .= " AND inventory_control_items.control_id=".$filter['control_id'];
            }
            if (isset($filter['control_date_ini']) && $filter['control_date_ini']!='') {
                $where .= " AND inventory_controls.control_date>='".$filter['control_date_ini']."'";
            }
            if (isset($filter['control_date_end']) && $filter['control_date_end']!='') {
                $where .= " AND inventory_controls.control_date<='".$filter['control_date_end']."'";
            }
            if (isset($filter['control_warehouse']) && $filter['control_warehouse']!='') {
                $where .= " AND inventory_controls.warehouse_id=".$filter['control_warehouse'];
            }
            if (isset($filter['control_product']) && $filter['control_product']!='') {
                $where .= " AND (
                        products.product_id LIKE '%".$filter['control_product']."%'
                        OR
                        UPPER(products.product_description) LIKE '%".strtoupper($filter['control_product'])."%'
                    )
                ";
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

    public static function get_filter_query($filter) {

        $where = "1";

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

                case 'IV02':
                    $where .= "
                    ";
                break;

                case 'PR06':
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
                    ";
                break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND inventory_controls.control_date>='".$filter['date_ini']."'";
            }
            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND inventory_controls.control_date<='".$filter['date_end']."'";
            }
            if (isset($filter['keyword']) && $filter['keyword']!='') {
                $where .= " AND LOWER(IFNULL(user_data.name, wh_manager.username)) LIKE '%".strtolower($filter['keyword'])."%'";
            }
            if (isset($filter['warehouses']) && is_array($filter['warehouses']) && count($filter['warehouses'])>0) {
                $where .= " AND inventory_controls.warehouse_id IN (".implode(',', $filter['warehouses']).")";
            }
            if (isset($filter['status']) && is_array($filter['status'])) {
                $where .= " AND inventory_controls.status IN (".implode(',', $filter['status']).")";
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
                    COUNT(DISTINCT(inventory_controls.control_id)) AS quantity
                FROM inventory_controls
                LEFT JOIN warehouses ON warehouses.warehouse_id=inventory_controls.warehouse_id
                LEFT JOIN user_accounts AS wh_manager ON wh_manager.user_id=warehouses.manager
                LEFT JOIN user_data ON inventory_controls.assigned_to=user_data.user_data_id
                LEFT JOIN inventory_control_items ON inventory_control_items.control_id=inventory_controls.control_id
                LEFT JOIN user_accounts AS created ON created.user_id=inventory_controls.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=inventory_controls.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=inventory_controls.status
                WHERE $where
                GROUP BY inventory_controls.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['order'] = 'inventory_controls.control_date';
        $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : '';
        $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : '';
        $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
        $filter['warehouses'] = isset($session[$path]['filter']['warehouses']) ? $session[$path]['filter']['warehouses'] : [];
        $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [150];

        return $filter;
    }
}
?>