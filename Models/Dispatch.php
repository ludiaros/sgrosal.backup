<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class DispatchModel {

    public static function mark_unavailable($referral_id, $product_id) {

        DB::update(
            "
                UPDATE referral_items
                SET status=20
                WHERE referral_id=$referral_id AND product_id='$product_id'
            "
        );
    }

    public static function mark_available($referral_id, $product_id) {

        DB::update(
            "
                UPDATE referral_items
                SET status=21
                WHERE referral_id=$referral_id AND product_id='$product_id'
            "
        );
    }

    public static function add_ready_items($product_id, $referral_id, $insert_date, $details, $ready) {

        DB::update(
            "
                UPDATE referral_items
                SET ready=ready+$ready
                WHERE
                    product_id='$product_id'
                    AND
                    referral_id=$referral_id
                    AND
                    REPLACE(details, '\n',  ' ')=REPLACE('".$details."', '\r\n',  ' ')
                    AND
                    insert_date='$insert_date'
            "
        );
    }

    public static function load_ready_items($product_id, $referral_id, $insert_date) {

        DB::update(
            "
                UPDATE referral_items
                SET received=ready
                WHERE product_id='$product_id' AND referral_id=$referral_id AND insert_date='$insert_date' AND ready>0
            "
        );
    }

    public static function undo_ready_items($product_id, $referral_id, $insert_date) {

        DB::update(
            "
                UPDATE referral_items
                SET received=0
                WHERE product_id='$product_id' AND referral_id=$referral_id AND insert_date='$insert_date' AND received>0
            "
        );
    }

    public static function get_dispatch_resume($filter=null) {

        $where = "1";
        $order_by = 'referral_items.status DESC, referral_items.section ASC';

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= " AND LOWER(route_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
            if (isset($filter['product']) && $filter['product']!=='') {
                $where .= " AND LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['client']) && $filter['client']!=='') {
                $where .= " AND (
                        LOWER(clients.client_name) LIKE '%".strtolower($filter['client'])."%'
                        OR
                        referrals.referral_id LIKE '%".strtolower($filter['client'])."%'
                    )
                ";
            }
            if (isset($filter['section']) && $filter['section']!==null) {
                $where .= " AND referral_items.section='".$filter['section']."'";
            }
            if (isset($filter['sections']) && $filter['sections']!==null) {
                $where .= " AND referral_items.section IN ('".implode("', '", $filter['sections'])."')";
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referrals.referral_date<='".$filter['referral_date_end']."'";
            }

            if (isset($filter['order_by']) && $filter['order_by']!=='') {
                switch ($filter['order_by']) {
                    case 'id':
                        $order_by = "referral_items.status DESC, referral_items.product_id ".$filter['order_asc'];
                    break;
                    case 'section':
                        $order_by = "referral_items.status DESC, referral_items.section ".$filter['order_asc'];
                    break;
                    case 'product':
                        $order_by = "referral_items.status DESC, products.product_description ".$filter['order_asc'];
                    break;
                    case 'route':
                        $order_by = "referral_items.status DESC, route_referrals.route_id ".$filter['order_asc'].", route_referrals.route_order ".$filter['order_asc'];
                    break;
                    case 'ready':
                        $order_by = "referral_items.status DESC, referral_items.ready ".$filter['order_asc'];
                    break;
                    default:
                        $order_by = "referral_items.status DESC, referral_items.section ASC";
                    break;
                }
            }
        }

        return DB::select(
            "
                SELECT
                    referral_items.referral_id, referral_items.details, referral_items.insert_date, referral_items.status,
                    clients.client_name,
                    SUM(referral_items.quantity) AS quantity, SUM(referral_items.extracting) AS extracting, SUM(referral_items.ready) AS ready, SUM(referral_items.received) AS received,
                    products.product_id, products.product_description, products.section,
                    route_referrals.route_order,
                    zones.color,
                    routes.route_name
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN referrals ON
                    referrals.referral_type=referral_items.referral_type AND
                    referrals.referral_id=referral_items.referral_id AND
                    referrals.zone_id=referral_items.zone_id
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN route_referrals ON
                    route_referrals.referral_type=referrals.referral_type AND
                    route_referrals.referral_id=referrals.referral_id AND
                    route_referrals.zone_id=referrals.zone_id
                LEFT JOIN routes ON routes.route_id=route_referrals.route_id
                LEFT JOIN zones ON zones.zone_id=referrals.zone_id
                WHERE $where
                GROUP BY referral_items.referral_id, referral_items.zone_id, referral_items.product_id, referral_items.details
                ORDER BY $order_by
            "
        );
    }
}
?>