<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PotsModel {

    public static function add_pot_request($created_by, $product_id, $observations, $quantity) {

        return DB::insert(
            "
                INSERT INTO pots_requests (product_id, observations, price, quantity, making, completed, created_by, creation_date, status)
                VALUES ('$product_id', '$observations', 0, $quantity, 0, 0, $created_by, NOW(), 100)
            "
        );
    }

    public static function update_pot_request($created_by, $request_id, $observations, $quantity) {

        return DB::update(
            "
                UPDATE pots_requests
                SET observations='$observations', quantity=$quantity
                WHERE request_id=$request_id
            "
        );
    }

    public static function add_production_order($created_by, $casts) {

        $update_assignated_casts = array();
        $update_requests = array();
        $insert_orders = array();

        foreach ($casts as $cast) {
            if ($cast['value']>0) {
                $update_assignated_casts[] = "
                    UPDATE pots_casts_assignation
                    SET available=available-".$cast['value']."
                    WHERE worker_id='".$cast['worker_id']."' AND cast_id='".$cast['cast_id']."'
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
    }


    public static function finalize_production_order($order_id) {

        $order = DB::select(
            "
                SELECT order_id, request_id, worker_id, cast_id, quantity
                FROM pots_production_orders
                WHERE order_id=$order_id
            "
        );

        if ($order!==null) {

            DB::update(
                "
                    UPDATE pots_production_orders
                    SET end_date=NOW(), status=3
                    WHERE order_id=".$order[0]['order_id']."
                "
            );

            DB::update(
                "
                    UPDATE pots_requests
                    SET making=making-".$order[0]['quantity'].", completed=completed+".$order[0]['quantity']."
                    WHERE request_id=".$order[0]['request_id']."
                "
            );

            DB::update(
                "
                    UPDATE pots_requests
                    SET status=102
                    WHERE request_id=".$order[0]['request_id']." AND quantity=completed
                "
            );

            DB::update(
                "
                    UPDATE pots_casts_assignation
                    SET available=available+".$order[0]['quantity']."
                    WHERE worker_id=".$order[0]['worker_id']." AND cast_id=".$order[0]['cast_id']."
                "
            );
        }
    }

    public static function add_extraction_task($section, $products, $workers) {

        $start_time = date('Y-m-d H:i:s');
        $date = date('Y-m-d');
        $datetime = date('Y-m-d 00:00:00');

        DB::update(
            "
                UPDATE extraction_tasks
                SET status=12
                WHERE section_id='".implode(',', $section)."' AND status=10 AND start_time<'$datetime'
            "
        );

        $extraction_task = DB::select(
            "
                SELECT extraction_id
                FROM extraction_tasks
                WHERE section_id='".implode(',', $section)."' AND status=10
            "
        );

        if ($extraction_task===null) {
            if (in_array('JDT', $section)) {
                DB::insert(
                    "
                        INSERT INTO extraction_tasks(section_id, start_time, end_time, status)
                        VALUES ('".implode(',', $section)."', '$date 08:00:00', '$date 18:00:00', 9)
                    "
                );
                $extraction_task = DB::select(
                    "
                        SELECT extraction_id
                        FROM extraction_tasks
                        WHERE section_id='".implode(',', $section)."' AND start_time='$date 08:00:00'
                    "
                );
            }
            else {
                DB::insert(
                    "
                        INSERT INTO extraction_tasks(section_id, start_time, status)
                        VALUES ('".implode(',', $section)."', '$start_time', 10)
                    "
                );
                $extraction_task = DB::select(
                    "
                        SELECT extraction_id
                        FROM extraction_tasks
                        WHERE section_id='".implode(',', $section)."' AND start_time='$start_time'
                    "
                );
            }
        }

        $inserts = array();
        foreach($products as $product) {
            $inserts[] = "(".$extraction_task[0]['extraction_id'].", '".$product['product_id']."', '".$product['details']."', ".($product['quantity']-$product['extracting']).")";
        }
        DB::insert(
            "
                INSERT IGNORE INTO extraction_products (extraction_id, product_id, details, quantity)
                VALUES ".implode(', ', $inserts)."
            "
        );

        $inserts = array();
        foreach($workers as $worker) {
            $inserts[] = "(".$extraction_task[0]['extraction_id'].", ".$worker['user_data_id'].", NOW())";
        }
        DB::insert(
            "
                INSERT IGNORE INTO extraction_workers(extraction_id, worker_id, start_time)
                VALUES ".implode(', ', $inserts)."
            "
        );

        DB::update(
            "
                UPDATE
                    referral_items, products
                SET
                    extracting=quantity
                WHERE
                    products.section IN ('".implode("', '", $section)."')
                    AND
                    referral_items.product_id=products.product_id
            "
        );
    }

    public static function stop_extraction_task($extraction_id) {
        DB::update(
            "
                UPDATE extraction_tasks
                SET end_time=NOW(), status=11
                WHERE extraction_id=$extraction_id
            "
        );
    }

    public static function get_workers() {

        return DB::select(
            "
                SELECT
                    DISTINCT(pots_casts_assignation.worker_id),
                    user_data.name
                FROM pots_casts_assignation
                LEFT JOIN user_data ON user_data.user_data_id=pots_casts_assignation.worker_id
            "
        );
    }

    public static function get_pot_request($request_id) {

        $where = "request_id=$request_id";

        return DB::select(
            "
                SELECT
                    pots_requests.request_id, pots_requests.observations, pots_requests.price,
                    pots_requests.quantity, pots_requests.making, pots_requests.completed,
                    pots_requests.creation_date,
                    products.product_id, products.product_description
                FROM pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                WHERE $where
            "
        );
    }

    public static function get_categories($filter=null) {

        $where = "1";

        if ($filter!=null) {

            /*if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }*/
        }

        return DB::select(
            "
                SELECT DISTINCT(product_categories.category_name) AS category
                FROM pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN product_categories ON product_categories.category_id=products.category_id
                WHERE $where
            ",
            $mode='COLUMNASKEY'
        );
    }

    public static function get_pots_requests($filter=null) {

        $where = "1";
        $order = "pots_requests.request_id ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= "
                    AND extraction_tasks.start_time>='".$filter['referral_date_ini']."
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    pots_requests.request_id, pots_requests.observations, pots_requests.price, pots_requests.quantity, pots_requests.making, pots_requests.completed, pots_requests.creation_date,
                    products.product_id, products.product_description,
                    user_data.names, user_data.surnames,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN user_accounts ON user_accounts.user_id=pots_requests.created_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN status_descriptions ON status_descriptions.status=pots_requests.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_product_queue($filter=null) {

        $where = "pots_requests.quantity-pots_requests.making-pots_requests.completed>0";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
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
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM
                    pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN product_categories ON product_categories.category_id=products.category_id
                LEFT JOIN status_descriptions ON status_descriptions.status=pots_requests.status
                WHERE $where
                GROUP BY pots_requests.request_id
                ORDER BY pots_requests.request_id ASC
            "
        );
    }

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

    public static function get_production_orders() {

        $where = "1";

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
            "
        );
    }

    public static function get_extraction_products($extraction_ids) {

        $where = "extraction_id IN (".implode(', ', $extraction_ids).")";

        return DB::select(
            "
                SELECT
                    extraction_products.extraction_id,
                    SUM(extraction_products.quantity) AS total,
                    GROUP_CONCAT(CONCAT(extraction_products.quantity, '  ', products.product_description, ' (', extraction_products.details, ')') SEPARATOR '!') AS products
                FROM extraction_products
                LEFT JOIN products ON products.product_id=extraction_products.product_id
                WHERE $where
                GROUP BY extraction_products.extraction_id
            ",
            'FIRSTCOLUMNASKEY'
        );
    }
}
?>