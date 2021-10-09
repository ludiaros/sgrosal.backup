<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ReferralsModel {

    public static function get_referrals($filter=null, $where="1", $order_by='referrals.referral_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'salesman':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['client']) && $filter['client']!=='') {
                $where .= "
                    AND (
                        referrals.referral_id LIKE '%".$filter['client']."%'
                        OR
                        LOWER(clients.client_name) LIKE '%".strtolower($filter['client'])."%'
                    )
                ";
            }
            if (isset($filter['zone']) && $filter['zone']!=='*') {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND referrals.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    referrals.referral_id, referrals.creation_date,
                    clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    GROUP_CONCAT(CONCAT(referral_items.product_id, '|', products.product_description, '|', referral_items.section, '|', referral_items.quantity, '|', referral_items.ready, '|', referral_items.loaded) SEPARATOR ';') AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN referral_items ON referral_items.referral_id=referrals.referral_id
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referrals.referral_id
                ORDER BY $order_by
            "
        );
    }

    public static function get_referral_items($filter=null, $where="1", $order_by='referral_items.section ASC') {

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
        }

        return DB::select(
            "
                SELECT
                    referral_items.section,
                    SUM(referral_items.quantity) AS quantity, SUM(referral_items.ready) AS ready, SUM(referral_items.loaded) AS loaded,
                    products.product_id, products.product_description
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                WHERE $where
                GROUP BY referral_items.product_id
                ORDER BY $order_by
            "
        );
    }
}
?>
