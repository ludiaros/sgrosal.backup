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
        
    }
}


?>