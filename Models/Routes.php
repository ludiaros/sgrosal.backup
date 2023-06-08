<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class RoutesModel {

    public static function add_route($created_by, $dispatch_date, $route_name, $referrals, $positions) {

        $start_time = date('Y-m-d H:i:s');
        
        $status = DB::insert(
            "
                INSERT INTO routes (route_name, dispatch_date, creation_date, created_by, status)
                VALUES ('".htmlentities($route_name)."', '$dispatch_date', NOW(), $created_by, 2)
            "
        );

        if ($status==true) {

            DB::insert(
                "
                    INSERT INTO route_referrals (route_id, referral_id, zone_id, route_order, original_order)
                    SELECT routes.route_id, referrals.referral_id, referrals.zone_id, 0, clients.route_order
                    FROM routes, referrals, clients
                    WHERE
                        routes.route_name='".htmlentities($route_name)."' AND routes.dispatch_date='$dispatch_date'
                        AND
                        referrals.client_id=clients.client_id
                        AND
                        referrals.zone_id=clients.zone_id
                        AND
                        referrals.referral_id IN (".implode(', ', $referrals).")
                        AND
                        referrals.referral_date='$dispatch_date'
                    ORDER BY clients.route_order;
                "
            );

            $updates = array();
            foreach ($positions as $referral=>$position) {
                $updates[] = "
                    UPDATE routes, route_referrals
                    SET route_referrals.route_order=$position
                    WHERE
                        routes.route_name='$route_name' AND routes.dispatch_date='$dispatch_date'
                        AND
                        routes.route_id=route_referrals.route_id
                        AND
                        route_referrals.referral_id=$referral
                ";
            }


            DB::update(
                implode(';', $updates),
                $multi=true
            );
        }
    }

    public static function get_vehicles() {

        return DB::select(
            "
                SELECT plate, description
                FROM vehicles
                WHERE status=2
            "
        );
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

    public static function get_routes($filter=null) {

        $where="1";
        $order_by='routes.route_id DESC';

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'VD01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;

                /*case 'PR01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
                $where .= " AND dispatch_date>='".$filter['date_ini']."'";
            }
            if (isset($filter['date_end']) && $filter['date_end']!=='') {
                $where .= " AND dispatch_date<='".$filter['date_end']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    routes.route_id,
                    routes.dispatch_date, routes.route_name,
                    routes.plate, routes.driver,
                    GROUP_CONCAT(CONCAT(' [', route_referrals.route_order, '] ', referrals.referral_id, ' - ', clients.client_name) ORDER BY route_referrals.route_order SEPARATOR '!') AS clients,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM routes
                LEFT JOIN route_referrals ON route_referrals.route_id=routes.route_id
                LEFT JOIN referrals ON referrals.referral_id=route_referrals.referral_id AND referrals.zone_id=route_referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=referrals.zone_id
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN status_descriptions ON status_descriptions.status=routes.status
                WHERE $where
                GROUP BY route_referrals.route_id
                ORDER BY $order_by
            "
        );
    }
}
?>
