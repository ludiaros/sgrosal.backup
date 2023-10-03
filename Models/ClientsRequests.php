<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ClientsRequestsModel {

    public static function add_client_request($created_by, $name, $phone, $observations, $end_date, $products) {

        $status = DB::insert(
            "
            INSERT into clients_requests (
                created_by,
                creation_date,
                end_date,
                name, 
                phone,
                observations
            )
            VALUES (
                $created_by,
                NOW(),
                '$end_date',
                '".htmlentities(trim($name))."',
                '$phone',
                '$observations'
            )

            "
        );

        if($status===true) {

            $request = DB::select("SELECT MAX(request_id) as request_id from clients_requests");

            $inserts = [];
            foreach($products as $product) {
                $inserts[] = "(".$request[0]['request_id'].", $product)";
            }

            if(count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO requests_products(request_id, product_id)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
    }


    public static function get_clients_requests($filter = null) {

        $where = "1";
        $order = (isset($filter['order'])? $filter['order'] : "clients_requests.end_date ASC");

        return DB::select(
            "
                SELECT
                clients_requests.name as client_name, clients_requests.phone as client_phone, clients_requests.observations, clients_requests.status, clients_requests.end_date, 
                clients_requests.created_by, clients_requests.creation_date, clients_requests.request_id, requests_products.product_id, products.product_description,
                created.username AS created_by 
                FROM requests_products
                INNER JOIN clients_requests ON requests_products.request_id = clients_requests.request_id
                LEFT JOIN products ON requests_products.product_id = products.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=clients_requests.created_by
                WHERE $where
                ORDER BY $order

            "
        );
    }
}


?>