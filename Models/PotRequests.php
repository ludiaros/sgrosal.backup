<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PotRequestsModel {

    public static function add_pot_request($created_by, $product_id, $zone_id, $observations, $quantity) {

        return DB::insert(
            "
                INSERT INTO pots_requests (product_id, zone_id, observations, price, quantity, making, completed, created_by, creation_date, status)
                VALUES ('$product_id', '$zone_id', '$observations', 0, $quantity, 0, 0, $created_by, NOW(), 100)
            "
        );
    }

    public static function update_pot_request($created_by, $product_id, $zone_id, $observations, $quantity) {

        return DB::insert(
            "
                INSERT INTO pots_requests (product_id, zone_id, observations, price, quantity, making, completed, created_by, creation_date, status)
                VALUES ('$product_id', '$zone_id', '$observations', 0, $quantity, 0, 0, $created_by, NOW(), 100)
            "
        );
    }

    public static function get_pot_request($request) {

        $where = "pots_requests.product_id='".$request[0]."' AND pots_requests.zone_id='".$request[1]."'";

        return DB::select(
            "
                SELECT
                    pots_requests.product_id, pots_requests.zone_id,
                    SUM(pots_requests.quantity) AS quantity, SUM(pots_requests.making) AS making, SUM(pots_requests.completed)-deliveries.delivered AS completed, deliveries.delivered,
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
                    WHERE pots_deliveries.zone_id!=pots_deliveries.destination_zone
                    GROUP BY pots_deliveries.product_id, pots_deliveries.zone_id
                ) AS deliveries ON deliveries.product_id=pots_requests.product_id AND deliveries.zone_id=pots_requests.zone_id
                WHERE $where
                GROUP BY pots_requests.product_id, pots_requests.zone_id
            "
        );
    }

    /*
    public static function get_pot_request($request_id) {

        $where = "request_id=$request_id";

        return DB::select(
            "
                SELECT
                    pots_requests.request_id, pots_requests.observations, pots_requests.price,
                    pots_requests.quantity, pots_requests.making, pots_requests.completed,
                    pots_requests.creation_date,
                    products.product_id, products.product_description,
                    zones_for_pots.zone_id, zones_for_pots.zone_name
                FROM pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                WHERE $where
            "
        );
    }
    */
    public static function get_zones($filter=null) {

        $where = "1";
        $order = "zones_for_pots.zone_id DESC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                    break;

                case 'AD01':
                    $where .= "
                    ";
                    break;

                case 'AX01':
                    $where .= "
                    ";
                    break;

                case 'pots':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND zones_for_pots.salesman=".$filter['user_id']."
                    ";
                    break;
            }
        }

        return DB::select(
            "
                SELECT zone_id, zone_name
                FROM zones_for_pots
                WHERE $where
                ORDER BY $order
            ",
            "KEYVALUE"

        );
    }

    public static function get_requests($filter=null) {

        $where = "1";
        $order = "";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                break;

                case 'pots':
                    $where .= "
                    ";
                break;

                default:
                    $where .= "
                        AND zones_for_pots.salesman=".$filter['user_id']."
                    ";
                break;
            }
            if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
                $where .= "
                    AND pots_requests.creation_date>='".$filter['date_ini']." 00:00:00'
                ";
            }
            if (isset($filter['date_end']) && $filter['date_end']!=='') {
                $where .= "
                    AND pots_requests.creation_date<='".$filter['date_end']." 23:59:59'
                ";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND pots_requests.status IN (".implode(',', $filter['status']).")";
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
                    deliveries.list,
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
                    ) AS requests,
                    status_descriptions.status, status_descriptions.class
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
                    ) AS list
                    FROM pots_deliveries
                    LEFT JOIN user_data ON user_data.user_data_id=pots_deliveries.taken_by
                    LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_deliveries.destination_zone
                    GROUP BY pots_deliveries.product_id, pots_deliveries.zone_id
                ) AS deliveries ON deliveries.product_id=pots_requests.product_id AND deliveries.zone_id=pots_requests.zone_id
                LEFT JOIN status_descriptions ON status_descriptions.status = pots_requests.status
                WHERE $where
                GROUP BY pots_requests.product_id, pots_requests.zone_id
            "
        );
    }

    /*
    public static function get_requests_by_id($filter=null) {

        $where = "1";
        $order = "pots_requests.request_id ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                break;

                case 'pots':
                    $where .= "
                    ";
                break;

                default:
                    $where .= "
                        AND pots_requests.created_by=".$filter['user_id']."
                    ";
                break;
            }
            if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
                $where .= "
                    AND pots_requests.creation_date>='".$filter['date_ini']." 00:00:00'
                ";
            }
            if (isset($filter['date_end']) && $filter['date_end']!=='') {
                $where .= "
                    AND pots_requests.creation_date<='".$filter['date_end']." 23:59:59'
                ";
            }
            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        LOWER(products.product_description) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    pots_requests.request_id, pots_requests.observations, pots_requests.price, pots_requests.quantity, pots_requests.making, pots_requests.completed, pots_requests.creation_date,
                    zones_for_pots.zone_id, zones_for_pots.zone_name,
                    products.product_id, products.product_description,
                    user_data.names, user_data.surnames,
                    zones_for_pots.zone_id, zones_for_pots.zone_name, zones_for_pots.color,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM pots_requests
                LEFT JOIN zones_for_pots ON zones_for_pots.zone_id=pots_requests.zone_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN user_accounts ON user_accounts.user_id=pots_requests.created_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN status_descriptions ON status_descriptions.status=pots_requests.status
                WHERE $where
                ORDER BY $order
            "
        );
    }
    */
    public static function get_requests_by_id($product_id, $zone_id) {

        $order = "pots_requests.request_id ASC";
        return DB::select(
            "
                SELECT
                    pots_requests.request_id, pots_requests.observations, pots_requests.price, pots_requests.quantity, pots_requests.making, pots_requests.completed, pots_requests.creation_date,
                    products.product_id, products.product_description,
                    user_data.name
                FROM pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN user_accounts ON user_accounts.user_id=pots_requests.created_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                WHERE pots_requests.product_id = $product_id AND pots_requests.zone_id = $zone_id
                ORDER BY $order
            "
        );
    }
}
?>