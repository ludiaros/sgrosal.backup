<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PDVDispatchModel {

    public static function add_referral_partial($created_by, $dispatch_date, $selected, $products, $details, $quantities) {

        $start_time = date('Y-m-d H:i:s');

        $status = DB::insert(
            "
                INSERT INTO referral_partials (dispatch_date, creation_date, created_by, status)
                VALUES ('".htmlentities($route_name)."', '$dispatch_date', NOW(), $created_by, 2)
            "
        );

        if ($status==true) {

            $route = DB::select(
                "
                    SELECT route_id
                    FROM routes
                    WHERE routes.route_name='".htmlentities($route_name)."' AND routes.dispatch_date='$dispatch_date'
                "
            )[0];

            $inserts = [];
            foreach ($referrals as $referral) {
                $inserts[] = "
                    (".$route['route_id'].", $referral, '".$zones[$referral]."', ".$positions[$referral].", 0)
                ";
            }
            if (count($inserts)>0) {
                DB::insert(
                    "
                        INSERT INTO route_referrals (route_id, referral_id, zone_id, route_order, original_order)
                        VALUES ".implode(',', $inserts)."
                    ",
                    $multi=true
                );
            }
        }
    }

    public static function add_driver($route_id, $plate, $driver) {

        DB::update(
            "
                UPDATE routes
                SET plate='$plate', driver='".htmlentities($driver)."'
                WHERE routes.route_id=$route_id
            "
        );
    }

    public static function delete_route($route_id) {

        DB::delete(
            "
                DELETE FROM routes
                WHERE routes.route_id=$route_id
            "
        );
        DB::delete(
            "
                DELETE FROM route_referrals
                WHERE route_referrals.route_id=$route_id
            "
        );
    }

    public static function get_referral_items($filter=null) {

        $where = "1";
        $order_by = 'referral_items.section ASC, products.product_description ASC';

        if ($filter!=null) {

            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['referral_type']) && is_array($filter['referral_type'])) {
                $where .= " AND referrals.referral_type IN ('".implode("', '", $filter['referral_type'])."')";
            }
            if (isset($filter['referral_id']) && $filter['referral_id']!=='') {
                $where .= " AND referrals.referral_id LIKE '%".$filter['referral_id']."%'";
            }

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referrals.referral_date<='".$filter['referral_date_end']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    referral_items.details, referral_items.status,
                    SUM(referral_items.quantity) AS quantity,
                    SUM(referral_items.extracting) AS extracting,
                    SUM(referral_items.ready) AS ready,
                    SUM(referral_items.loaded) AS loaded,
                    products.product_id, products.product_description, TRIM(products.section) AS section
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id AND referrals.zone_id=referral_items.zone_id
                WHERE $where
                GROUP BY referral_items.product_id, referral_items.details
                ORDER BY $order_by
            "
        );
    }
}
?>
