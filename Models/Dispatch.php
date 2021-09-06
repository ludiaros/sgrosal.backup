<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class DispatchModel {

    public static function add_ready_items($product_id, $referral_id, $insert_date, $ready) {

        DB::update(
            "
                UPDATE referral_items
                SET ready=ready+$ready
                WHERE product_id='$product_id' AND referral_id=$referral_id AND insert_date='$insert_date'
            "
        );
    }

    public static function load_ready_items($product_id) {

        DB::update(
            "
                UPDATE referral_items
                SET loaded=ready
                WHERE product_id=$product_id
            "
        );
    }

    public static function get_dispatch_resume($filter=null, $where="1", $order_by='referral_items.section ASC, zone_id ASC, route_order DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['product']) && $filter['product']!==null) {
                $where .= " AND LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['section']) && $filter['section']!==null) {
                $where .= " AND referral_items.section='".$filter['section']."'";
            }
            if (isset($filter['sections']) && $filter['sections']!==null) {
                $where .= " AND referral_items.section IN ('".implode("', '", $filter['sections'])."')";
            }
            if (isset($filter['zone']) && $filter['zone']!==null) {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referrals.referral_date='".$filter['referral_date']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    referral_items.section, referral_items.referral_id, referral_items.insert_date,
                    SUM(referral_items.quantity) AS quantity, SUM(referral_items.ready) AS ready, SUM(referral_items.loaded) AS loaded,
                    products.product_id, products.product_description,
                    clients.route_order,
                    zones.zone_id, zones.zone_name
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id
                LEFT JOIN clients ON clients.client_id=referrals.client_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                WHERE $where
                GROUP BY referral_items.referral_id, referral_items.product_id, referral_items.insert_date
                ORDER BY $order_by
            "
        );
    }
}
?>
