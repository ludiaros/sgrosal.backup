<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class RoutesModel {

    public static function add_route($created_by, $dispatch_date, $route_name, $referrals) {

        $start_time = date('Y-m-d H:i:s');

        $status = DB::insert(
            "
                INSERT INTO routes (route_name, dispatch_date, creation_date, created_by, status)
                VALUES ('$route_name', '$dispatch_date', NOW(), $created_by, 2)
            "
        );

        if ($status==true) {

            $route = DB::select(
                "
                    SELECT route_id
                    FROM routes
                    WHERE route_name='$route_name' AND dispatch_date='$dispatch_date'
                "
            );

            /*$inserts = array();
            foreach($referrals as $referral) {
                $inserts[] = "(".$route[0]['route_id'].", '".$referral."')";
            }*/
            DB::insert(
                "
                    INSERT INTO route_referrals (route_id, referral_id, route_order)
                        SELECT ".$route[0]['route_id'].", referrals.referral_id, clients.route_order
                        FROM referrals, clients
                        WHERE referrals.client_id=clients.client_id AND referrals.referral_id IN (".implode(', ', $referrals).")
                "
            );
        }
    }

    public static function get_routes($filter=null, $order_by='routes.route_id DESC') {

        $where="1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['dispatch_date']) && $filter['dispatch_date']!==null) {
                $where .= " AND dispatch_date='".$filter['dispatch_date']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    routes.route_id,
                    routes.dispatch_date, routes.route_name,
                    GROUP_CONCAT(CONCAT(referrals.referral_id, ' - ', clients.client_name) SEPARATOR ';') AS clients,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM routes
                LEFT JOIN route_referrals ON route_referrals.route_id=routes.route_id
                LEFT JOIN referrals ON referrals.referral_id=route_referrals.referral_id
                LEFT JOIN clients ON clients.client_id=referrals.client_id
                LEFT JOIN status_descriptions ON status_descriptions.status=routes.status
                WHERE $where
                GROUP BY route_referrals.route_id
                ORDER BY $order_by
            "
        );
    }
}
?>
