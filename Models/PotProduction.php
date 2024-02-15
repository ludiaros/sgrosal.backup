<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PotProductionModel {

    public static function add_production_order($created_by, $cast_id, $product_id, $worker_id, $request_id, $quantity) {
        $status = true;
        if ($request_id=='') {
            $creation_date = date('Y-m-d H:i:s');
            $status = DB::insert(
                "
                    INSERT INTO pots_requests (zone_id, product_id, observations, price, quantity, making, completed, created_by, creation_date, status)
                    VALUES (99, '$product_id', '', 0, $quantity, 0, 0, $created_by, '$creation_date', 100)
                "
            );
            $request = DB::select(
                "
                    SELECT request_id
                    FROM pots_requests
                    WHERE zone_id=99 AND product_id='$product_id' AND created_by=$created_by AND creation_date='$creation_date'
                "
            );
            $request_id = $request[0]['request_id'];
        }

        $status &= DB::update(
            "
                UPDATE pots_requests
                SET making=making+$quantity, status=101
                WHERE request_id=$request_id
            "
        );

        $status &= DB::update(
            "
                UPDATE pots_casts
                SET available=available-$quantity
                WHERE cast_id=$cast_id
            "
        );
        $status &= DB::insert(
            "
                INSERT INTO pots_production_orders (request_id, worker_id, cast_id, quantity, start_date, status)
                VALUES ($request_id, $worker_id, $cast_id, $quantity, NOW(), 2)
            ",
            $multi=true
        );
        return $status;
    }

    /*public static function add_production_order($created_by, $casts) {

        $update_assignated_casts = array();
        $update_requests = array();
        $insert_orders = array();

        foreach ($casts as $cast) {
            if ($cast['value']>0) {
                $update_assignated_casts[] = "
                    UPDATE pots_casts_assignation
                    SET available=available-".$cast['value']."
                    WHERE worker_id='".$cast['assigned_to']."' AND cast_id='".$cast['cast_id']."'
                ";
                $update_requests[] = "
                    UPDATE pots_requests
                    SET making=making+".$cast['value'].", status=101
                    WHERE request_id='".$cast['request_id']."'
                ";
                $insert_orders[] = "
                    ('".$cast['request_id']."', ".$cast['worker_id'].", ".$cast['cast_id'].", ".$cast['value'].", NOW(), 2)
                ";
            }
        }

        if (count($update_assignated_casts)>0) {
            DB::update(
                implode(';', $update_assignated_casts),
                $multi=true
            );
        }

        if (count($update_requests)>0) {
            DB::update(
                implode(';', $update_requests),
                $multi=true
            );
        }

        if (count($insert_orders)>0) {
            DB::insert(
                "
                    INSERT INTO pots_production_orders (request_id, worker_id, cast_id, quantity, start_date, status)
                    VALUES ".implode(',', $insert_orders)."
                ",
                $multi=true
            );
        }
    }*/

    public static function finalize_production_order($order_id) {

        $status = true;
        $order = DB::select(
            "
                SELECT order_id, request_id, worker_id, cast_id, quantity
                FROM pots_production_orders
                WHERE order_id=$order_id
            "
        );

        if ($order!==null) {

            $status &= DB::update(
                "
                    UPDATE pots_production_orders
                    SET end_date=NOW(), status=3
                    WHERE order_id=".$order[0]['order_id']."
                "
            );

            $status &= DB::update(
                "
                    UPDATE pots_requests
                    SET making=making-".$order[0]['quantity'].", completed=completed+".$order[0]['quantity']."
                    WHERE request_id=".$order[0]['request_id']."
                "
            );

            $status &= DB::update(
                "
                    UPDATE pots_requests
                    SET status=102
                    WHERE request_id=".$order[0]['request_id']." AND completed>=quantity AND status!=102
                "
            );

            $status &= DB::update(
                "
                    UPDATE pots_casts
                    SET available=available+".$order[0]['quantity']."
                    WHERE cast_id=".$order[0]['cast_id']."
                "
            );
        }

        return $status;
    }

    public static function get_workers() {

        return DB::select(
            "
                SELECT
                    DISTINCT(pots_casts_assignation.worker_id) AS worker_id,
                    user_data.name
                FROM pots_casts_assignation
                LEFT JOIN user_data ON user_data.user_data_id=pots_casts_assignation.worker_id
            "
        );
    }
    
    /*
    public static function get_categories($filter=null) {

        $where = "1";

        if ($filter!=null) {

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }
        }

        return DB::select(
            "
                SELECT DISTINCT(product_categories.category_name) AS category
                FROM pots_casts
                LEFT JOIN product_categories ON product_categories.category_id=pots_casts.category_id
                WHERE $where
            ",
            $mode='COLUMNASKEY'
        );
    }

    */

    // MOVE TO PotsRequests
    public static function get_requests_by_cast($filter=null) {

        $where = "pots_requests.quantity-pots_requests.making-pots_requests.completed>0";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                    ";
                break;
            }

            /*if (isset($filter['sections']) && $filter['sections']!==null) {
                $where .= " AND product_categories.category_name IN ('".implode("', '", $filter['sections'])."')";
            }*/
        }
        return DB::select(
            "
                SELECT
                    pots_casts.cast_id,
                    GROUP_CONCAT(
                        CONCAT(
                            pots_requests.request_id, '|',
                            zones_for_pots.zone_name, '|',
                            zones_for_pots.zone_id, '|',
                            pots_requests.quantity, '|',
                            pots_requests.making, '|',
                            pots_requests.completed
                        )
                        SEPARATOR '!'
                    ) AS requests
                FROM pots_casts
                LEFT JOIN pots_casts_used ON pots_casts_used.cast_id=pots_casts.cast_id
                LEFT JOIN pots_requests ON pots_requests.product_id=pots_casts_used.product_id
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                WHERE $where
                GROUP BY pots_casts.cast_id
            ",
            "FIRSTCOLUMNASKEY"
        );
    }

    public static function get_products_by_cast($filter=null) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                    ";
                break;
            }
        }
        return DB::select(
            "
                SELECT
                    pots_casts.cast_id,
                    GROUP_CONCAT(
                        CONCAT(
                            products.product_id, '|',
                            products.product_description
                        )
                        SEPARATOR '!'
                    ) AS products
                FROM pots_casts
                LEFT JOIN pots_casts_used ON pots_casts_used.cast_id=pots_casts.cast_id
                LEFT JOIN products ON products.product_id=pots_casts_used.product_id
                WHERE $where
                GROUP BY pots_casts.cast_id
            ",
            "FIRSTCOLUMNASKEY"
        );
    }

    /*public static function get_product_queue($filter=null) {

        $where = "pots_requests.quantity-pots_requests.making-pots_requests.completed>0";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                    ";
                break;
            }

            if (isset($filter['sections']) && $filter['sections']!==null) {
                $where .= " AND product_categories.category_name IN ('".implode("', '", $filter['sections'])."')";
            }
        }
        return DB::select(
            "
                SELECT
                    pots_requests.request_id, DATE(creation_date) AS request_date, pots_requests.observations,
                    pots_requests.quantity, pots_requests.making, pots_requests.completed,
                    products.product_id, products.product_description,
                    zones_for_pots.zone_name, zones_for_pots.color,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM
                    pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN product_categories ON product_categories.category_id=products.category_id
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                LEFT JOIN status_descriptions ON status_descriptions.status=pots_requests.status
                WHERE $where
                GROUP BY pots_requests.request_id
                ORDER BY pots_requests.request_id ASC
            "
        );
    }*/

    public static function get_available_casts() {

        $where = "pots_casts_assignation.available>0";

        return DB::select(
            "
                SELECT
                    products.product_id,
                    SUM(pots_casts_assignation.available) AS available,
                    SUM(pots_casts_assignation.assigned) AS assigned,
                    GROUP_CONCAT(
                        CONCAT(
                            pots_casts_assignation.available, '|',
                            pots_casts_assignation.assigned, '|',
                            pots_casts_assignation.worker_id, '|',
                            pots_casts_assignation.cast_id, '|',
                            pots_casts.cast_description
                        )
                        SEPARATOR '!'
                    ) AS casts
                FROM pots_casts_assignation
                LEFT JOIN pots_casts ON pots_casts.cast_id=pots_casts_assignation.cast_id
                LEFT JOIN pots_casts_used ON pots_casts_used.cast_id=pots_casts_assignation.cast_id
                LEFT JOIN products ON products.product_id=pots_casts_used.product_id
                WHERE $where
                GROUP BY products.product_id
            ",
            'FIRSTCOLUMNASKEY'
        );
    }

    public static function get_casts($filter=null, $mode=null) {

        $where = "pots_casts.status=2 AND pots_casts.available>0";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                    ";
                break;
            }
        }

        return DB::select(
            "
                SELECT pots_casts.cast_id, pots_casts.cast_description, pots_casts.quantity, pots_casts.available
                FROM pots_casts
                LEFT JOIN pots_casts_used ON pots_casts_used.cast_id=pots_casts.cast_id
                WHERE $where
                GROUP BY pots_casts.cast_id
            ",
            $mode
        );
    }

    public static function get_production_orders($filter=null) {

        $where = "1";
        $order = "pots_production_orders.status ASC, pots_production_orders.start_date ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                    ";
                break;
            }

            if (isset($filter['order_date_ini']) && $filter['order_date_ini']!=='') {
                $where .= " AND pots_production_orders.start_date>='".$filter['order_date_ini']." 00:00:00'";
            }
            if (isset($filter['order_date_end']) && $filter['order_date_end']!=='') {
                $where .= " AND pots_production_orders.start_date<='".$filter['order_date_end']." 23:59:59'";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND pots_production_orders.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".htmlentities(strtolower($filter['keyword']))."%'
                        OR
                        LOWER(products.product_description) LIKE '%".htmlentities(strtolower($filter['keyword']))."%'
                    )
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    pots_production_orders.order_id, pots_production_orders.quantity,
                    pots_production_orders.start_date, pots_production_orders.end_date,
                    products.product_id, products.product_description, pots_requests.observations,
                    pots_casts.cast_description,
                    user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM pots_production_orders
                LEFT JOIN pots_requests ON pots_requests.request_id=pots_production_orders.request_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN pots_casts ON pots_casts.cast_id=pots_production_orders.cast_id
                LEFT JOIN user_data ON user_data.user_data_id=pots_production_orders.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=pots_production_orders.status
                WHERE $where
                ORDER BY $order
            "
        );
    }
}
?>