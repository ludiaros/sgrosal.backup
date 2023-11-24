<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PotInventoryModel {

    public static function get_item($delivery) {

        $where = "1";

        return DB::select(
            "
                SELECT
                    pots_requests.product_id, pots_requests.zone_id,
                    SUM(pots_requests.quantity) AS quantity,
                    SUM(pots_requests.making) AS making,
                    SUM(pots_requests.completed) AS completed,
                    SUM(pots_deliveries.delivered) AS delivered,
                    zones_for_pots.zone_id, zones_for_pots.zone_name,
                    products.product_id, products.product_description
                FROM pots_requests
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN pots_deliveries ON pots_deliveries.product_id=pots_requests.product_id AND pots_deliveries.zone_id=pots_requests.zone_id
                WHERE $where
                GROUP BY pots_requests.product_id, pots_requests.zone_id
            "
        );
    }

    public static function get_inventory($filter=null) {

        $where = "1";
        $order = "pots_requests.zone_id, pots_requests.product_id";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }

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
                    SUM(pots_requests.quantity) AS quantity,
                    SUM(pots_requests.making) AS making,
                    SUM(pots_requests.completed) AS completed,
                    deliveries.delivered,
                    SUM(pots_requests.completed)-IFNULL(deliveries.delivered, 0) AS available,
                    deliveries.delivery_list,
                    production.production_list,
                    zones_for_pots.zone_id, zones_for_pots.zone_name, zones_for_pots.color,
                    products.product_id, products.product_description,
                    GROUP_CONCAT(
                        CONCAT(
                            pots_requests.request_id, '|',
                            pots_requests.creation_date, '|',
                            user_data.name, '|',
                            pots_requests.making, '|',
                            pots_requests.completed, '|',
                            pots_requests.quantity, '|',
                            pots_requests.observations
                        )
                        SEPARATOR '!'
                    ) AS request_list
                FROM pots_requests
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN user_accounts ON user_accounts.user_id=pots_requests.created_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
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
                    ) AS delivery_list
                    FROM pots_deliveries
                    LEFT JOIN user_data ON user_data.user_data_id=pots_deliveries.taken_by
                    LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_deliveries.destination_zone
                    GROUP BY pots_deliveries.product_id, pots_deliveries.zone_id
                ) AS deliveries ON deliveries.product_id=pots_requests.product_id AND deliveries.zone_id=pots_requests.zone_id
                LEFT JOIN (
                    SELECT
                        pots_requests.product_id, pots_requests.zone_id,
                        GROUP_CONCAT(
                            CONCAT(
                                CONCAT(
                                    pots_production_orders.request_id, '|',
                                    pots_casts.cast_description, '|',
                                    user_data.name, '|',
                                    pots_production_orders.quantity, '|',
                                    pots_production_orders.start_date
                                )
                            )
                            SEPARATOR '!'
                    ) AS production_list
                    FROM pots_production_orders
                    LEFT JOIN pots_requests ON pots_requests.request_id=pots_production_orders.request_id
                    LEFT JOIN user_data ON user_data.user_data_id=pots_production_orders.worker_id
                    LEFT JOIN pots_casts ON pots_casts.cast_id=pots_production_orders.cast_id
                    WHERE pots_production_orders.status=2
                    GROUP BY pots_requests.product_id, pots_requests.zone_id
                ) AS production ON production.product_id=pots_requests.product_id AND production.zone_id=pots_requests.zone_id
                WHERE $where
                GROUP BY pots_requests.product_id, pots_requests.zone_id
                ORDER BY $order
            "
        );
    }
}
?>