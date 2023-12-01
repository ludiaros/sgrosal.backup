<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PotDeliveriesModel {

    public static function add_delivery($created_by, $product_id, $zone_id, $destination_zone, $worker_id, $delivered, $observations) {

        DB::insert(
            "
                INSERT INTO pots_deliveries(product_id, zone_id, destination_zone, delivered, taken_by, created_by, creation_date)
                VALUES ('$product_id', '$zone_id', '$destination_zone', $delivered, $worker_id, $created_by, NOW())
            "
        );

        if($zone_id!==$destination_zone) {
            $requests = DB::select(
                "
                    SELECT *
                    FROM pots_requests
                    WHERE product_id=$product_id AND zone_id=$zone_id
                    ORDER BY creation_date DESC
                "
            );
            $updates = array();
            foreach ($requests as $request) {
                $discounted = min($request['completed'], $delivered);
                $delivered = $delivered - $discounted;
                if ($discounted==0) { break; }
                $updates[] = "
                    UPDATE pots_requests
                    SET quantity=quantity+$discounted
                    WHERE request_id=".$request['request_id']."
                ";
            }
            DB::update(implode(';', $updates));
        }
    }

    public static function update_delivery($created_by, $request_id, $observations, $quantity) {

        return DB::update(
            "
                UPDATE pots_requests
                SET observations='$observations', quantity=$quantity
                WHERE request_id=$request_id
            "
        );
    }

    public static function get_delivery($delivery) {

        $where = "pots_requests.product_id='".$delivery[0]."' AND pots_requests.zone_id='".$delivery[1]."'";

        return DB::select(
            "
                SELECT
                    pots_requests.product_id, pots_requests.zone_id,
                    SUM(pots_requests.completed) AS completed, deliveries.delivered,
                    zones_for_pots.zone_id, zones_for_pots.zone_name,
                    products.product_id, products.product_description
                FROM pots_requests
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN (
                    SELECT
                        pots_deliveries.product_id, pots_deliveries.zone_id,
                        SUM(pots_deliveries.delivered) AS delivered
                    FROM pots_deliveries
                    GROUP BY pots_deliveries.product_id, pots_deliveries.zone_id
                ) AS deliveries ON deliveries.product_id=pots_requests.product_id AND deliveries.zone_id=pots_requests.zone_id
                WHERE $where
                GROUP BY pots_requests.product_id, pots_requests.zone_id
            "
        );
    }

    public static function get_deliveries($filter=null) {

        $where = "pots_requests.completed>0";
        $order = "SUM(IFNULL(deliveries.delivered,0))<SUM(pots_requests.completed) DESC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            /*if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= "
                    AND extraction_tasks.start_time>='".$filter['referral_date_ini']."
                ";
            }*/
            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                    AND (
                        LOWER(zones_for_pots.zone_name) LIKE '%".htmlentities(strtolower($filter['keyword']))."%'
                        OR
                        LOWER(products.product_description) LIKE '%".htmlentities(strtolower($filter['keyword']))."%'
                    )
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    pots_requests.product_id, pots_requests.zone_id,
                    GROUP_CONCAT(pots_requests.observations SEPARATOR ' ') AS observations,
                    SUM(pots_requests.completed) AS quantity, deliveries.delivered,
                    deliveries.list,
                    zones_for_pots.zone_id, zones_for_pots.zone_name, zones_for_pots.color,
                    products.product_id, products.product_description
                FROM pots_requests
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN (
                    SELECT
                        pots_deliveries.product_id, pots_deliveries.zone_id,
                        SUM(IFNULL(pots_deliveries.delivered, 0)) AS delivered,
                        GROUP_CONCAT(
                            CONCAT(
                                CONCAT(
                                    user_data.name, '|',
                                    pots_deliveries.delivered, '|',
                                    pots_deliveries.creation_date, '|',
                                    zones_for_pots.zone_name
                                )
                            )
                            SEPARATOR '!'
                    ) AS list
                    FROM pots_deliveries
                    LEFT JOIN user_data ON user_data.user_data_id=pots_deliveries.taken_by
                    LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_deliveries.destination_zone
                    GROUP BY pots_deliveries.product_id, pots_deliveries.zone_id
                ) AS deliveries ON deliveries.product_id=pots_requests.product_id AND deliveries.zone_id=pots_requests.zone_id
                WHERE $where
                GROUP BY pots_requests.product_id, pots_requests.zone_id
                ORDER BY $order
            "
        );
    }
}
?>