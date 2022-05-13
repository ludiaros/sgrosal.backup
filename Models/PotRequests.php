<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PotRequestsModel {

    public static function add_pot_request($created_by, $product_id, $observations, $quantity) {

        return DB::insert(
            "
                INSERT INTO pots_requests (product_id, observations, price, quantity, making, completed, created_by, creation_date, status)
                VALUES ('$product_id', '$observations', 0, $quantity, 0, 0, $created_by, NOW(), 100)
            "
        );
    }

    public static function update_pot_request($created_by, $request_id, $observations, $quantity) {

        return DB::update(
            "
                UPDATE pots_requests
                SET observations='$observations', quantity=quantity+$quantity
                WHERE request_id=$request_id
            "
        );
    }

    public static function get_pot_request($request_id) {

        $where = "request_id=$request_id";

        return DB::select(
            "
                SELECT
                    pots_requests.request_id, pots_requests.observations, pots_requests.price,
                    pots_requests.quantity, pots_requests.making, pots_requests.completed,
                    pots_requests.creation_date,
                    products.product_id, products.product_description
                FROM pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                WHERE $where
            "
        );
    }

    public static function get_requests($filter=null) {

        $where = "1";
        $order = "pots_requests.request_id ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= "
                    AND extraction_tasks.start_time>='".$filter['referral_date_ini']."
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    pots_requests.request_id, pots_requests.observations, pots_requests.price, pots_requests.quantity, pots_requests.making, pots_requests.completed, pots_requests.creation_date,
                    products.product_id, products.product_description,
                    user_data.names, user_data.surnames,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM pots_requests
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN user_accounts ON user_accounts.user_id=pots_requests.created_by
                LEFT JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN status_descriptions ON status_descriptions.status=pots_requests.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_production_orders() {

        $where = "1";

        return DB::select(
            "
                SELECT
                    pots_production_orders.order_id, pots_production_orders.quantity,
                    pots_production_orders.start_date, pots_production_orders.end_date,
                    products.product_id, products.product_description, pots_requests.observations,
                    pots_casts.cast_description,
                    user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM pots_production_orders
                LEFT JOIN pots_requests ON pots_requests.request_id=pots_production_orders.request_id
                LEFT JOIN products ON products.product_id=pots_requests.product_id
                LEFT JOIN pots_casts ON pots_casts.cast_id=pots_production_orders.cast_id
                LEFT JOIN user_data ON user_data.user_data_id=pots_production_orders.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=pots_production_orders.status
                WHERE $where
            "
        );
    }
}
?>