<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class RoutesModel {

    public static function add_route($created_by, $dispatch_date, $route_name, $clients) {

        $start_time = date('Y-m-d H:i:s');

        DB::insert(
            "
                INSERT INTO routes (route_name, dispatch_date, creation_date, created_by, status)
                VALUES ('$route_name', '$dispatch_date', NOW(), $created_by, 2)
            "
        );

        $route = DB::select(
            "
                SELECT route_id
                FROM routes
                WHERE route_name='$route_name' AND dispatch_date='$dispatch_date'
            "
        );

        $inserts = array();
        foreach($clients as $client) {
            $inserts[] = "(".$route[0]['route_id'].", '".$client."')";
        }
        DB::insert(
            "
                INSERT INTO route_clients (route_id, client_id)
                VALUES ".implode(', ', $inserts)."
            "
        );
    }

    public static function get_routes($filter=null, $where="1", $order_by='routes.route_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['product']) && $filter['product']!==null) {
                //$where .= " AND LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['product']) && $filter['product']!==null) {
                //$where .= " AND LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    routes.route_id,
                    routes.dispatch_date, routes.route_name,
                    GROUP_CONCAT(clients.client_name SEPARATOR ';') AS clients,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM routes
                LEFT JOIN route_clients ON route_clients.route_id=routes.route_id
                LEFT JOIN clients ON clients.client_id=route_clients.client_id
                LEFT JOIN status_descriptions ON status_descriptions.status=routes.status
                WHERE $where
                GROUP BY route_clients.route_id
                ORDER BY $order_by
            "
        );
    }
}
?>
