<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ClientsRequestsModel {
    public static function add_client_request($created_by, $product_id, $type, $name, $phone, $details, $creation_date, $date_end, $request_status) {
        
    }
}


?>