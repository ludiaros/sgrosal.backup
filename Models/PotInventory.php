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
            /*if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= "
                    AND extraction_tasks.start_time>='".$filter['referral_date_ini']."
                ";
            }*/
        }

        return DB::select(
            "
                SELECT
                    pots_requests.product_id, pots_requests.zone_id,
                    SUM(pots_requests.quantity) AS quantity,
                    SUM(pots_requests.making) AS making,
                    SUM(pots_requests.completed) AS completed,
                    deliveries.delivered,
                    SUM(pots_requests.completed)-deliveries.delivered AS available,
                    zones_for_pots.zone_id, zones_for_pots.zone_name,
                    products.product_id, products.product_description,
                    product_categories.category_name
                FROM pots_requests
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN product_categories ON product_categories.category_id=products.category_id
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