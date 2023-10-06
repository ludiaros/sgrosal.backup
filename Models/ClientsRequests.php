<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ClientsRequestsModel {

    public static function add_client_request($created_by, $name, $phone, $end_date, $products) {

        $status = DB::insert(
            "
            INSERT into clients_requests (
                created_by,
                creation_date,
                end_date,
                name, 
                phone
            )
            VALUES (
                $created_by,
                NOW(),
                '$end_date',
                '".htmlentities(trim($name))."',
                '$phone'
            )

            "
        );

        if($status===true) {

            $request = DB::select("SELECT MAX(request_id) as request_id from clients_requests");

            $inserts = [];
            foreach($products as $product) {
                $inserts[] = "(".$request[0]['request_id'].", ". $product["product_id"] .", ". $product["quantity"] .", '". $product["details"] ."')";
            }

            if(count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO requests_products(request_id, product_id, quantity, details)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
    }


    public static function get_clients_requests($filter = null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order'])? $filter['order'] : "clients_requests.end_date ASC");

        return DB::select(
            "
                SELECT
                clients_requests.name as client_name, clients_requests.phone as client_phone, clients_requests.status, clients_requests.end_date, 
                clients_requests.created_by, clients_requests.creation_date, clients_requests.request_id, requests_products.product_id, 
                requests_products.details, requests_products.quantity, products.product_description,created.username AS created_by,
                status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title 
                FROM requests_products
                INNER JOIN clients_requests ON requests_products.request_id = clients_requests.request_id
                LEFT JOIN products ON requests_products.product_id = products.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=clients_requests.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status = clients_requests.status
                WHERE $where
                ORDER BY $order

            "
        );
    }

    public static function get_client_request ($request_id, $product_id) {
        return DB::select(
            "
                SELECT
                clients_requests.name as client_name, clients_requests.phone as client_phone, clients_requests.status, clients_requests.end_date, clients_requests.request_id, requests_products.product_id, 
                requests_products.details, requests_products.quantity, products.product_description
                FROM requests_products
                INNER JOIN clients_requests ON requests_products.request_id = clients_requests.request_id
                LEFT JOIN products ON requests_products.product_id = products.product_id
                WHERE requests_products.product_id = $product_id AND requests_products.request_id = $request_id

            "
        );
    }

    public static function get_filter_query($filter) {
        $where = "1";
        if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
            $where .= " AND clients_requests.end_date >= '".$filter['date_ini']."'";
        }

        if (isset($filter['date_end']) && $filter['date_end'] != '') {
            $where .= " AND clients_requests.end_date <= '".$filter['date_end']."'";
        }

        if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
            $where .= " AND clients_requests.status IN (".implode(',', $filter['status']).")";
        }

        if(isset($filter['client']) && $filter['client'] != '') {
            $where .= " AND LOWER(clients_requests.name) LIKE '%" . strtolower(trim(htmlentities($filter['client']))) . "%' ";
        }

        if(isset($filter['product']) && $filter['product'] != '') {
            $where .= " AND LOWER(products.product_description) LIKE '%" . strtolower(trim(htmlentities($filter['product']))) . "%' ";
        }
        return $where;
    }
}


?>