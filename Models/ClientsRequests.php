<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ClientsRequestsModel {

    public static function add_client_request($created_by, $name, $phone, $end_date, $products) {

        $status = DB::insert(
            "
            INSERT into client_requests (
                created_by,
                creation_date,
                name,
                phone
            )
            VALUES (
                $created_by,
                NOW(),
                '".htmlentities(trim($name))."',
                '$phone'
            )

            "
        );

        if($status===true) {

            $request = DB::select("SELECT MAX(request_id) as request_id from client_requests");

            $inserts = [];
            foreach($products as $product) {
                $inserts[] = "(".$request[0]['request_id'].", '". $product["product_id"] ."', ". $product["quantity"] .", '". $product["details"] ."', '". $end_date ."')";
            }

            if(count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO request_products (request_id, product_id, quantity, details, end_date)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
    }

    public static function edit_client_request($request_id, $product_id, $name, $phone, $quantity, $details, $end_date) {

        $status = DB::update(
            "
                UPDATE request_products
                SET
                    quantity = $quantity,
                    details = '".htmlentities($details)."',
                    end_date = '{$end_date}'
                WHERE request_id =$request_id AND product_id =$product_id
            "
        );

        $status &= DB::update(
            "
                UPDATE client_requests
                SET
                    name = '".htmlentities($name)."',
                    phone = '{$phone}'
                WHERE request_id = $request_id
            "
        );

        return $status;
    }

    public static function complete_request($request_id, $product_id, $details) {
        return DB::update(
            "
                UPDATE request_products
                SET
                    details = '".htmlentities($details)."',
                    status = 201
                WHERE request_id =$request_id AND product_id =$product_id
            "
        );
    }

    public static function delete_request($request_id, $product_id) {
        return DB::update(
            "
                UPDATE request_products
                SET
                    status = 202
                WHERE request_id =$request_id AND product_id =$product_id
            "
        );
    }


    public static function get_client_requests($filter = null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order'])? $filter['order'] : "request_products.end_date ASC");

        return DB::select(
            "
                SELECT
                client_requests.name as client_name, client_requests.phone as client_phone, client_requests.created_by, client_requests.creation_date, client_requests.request_id,
                request_products.product_id, request_products.details, request_products.quantity, request_products.status, request_products.end_date, products.product_description,created.username AS created_by,
                status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM request_products
                INNER JOIN client_requests ON request_products.request_id = client_requests.request_id
                LEFT JOIN products ON request_products.product_id = products.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=client_requests.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status = request_products.status
                WHERE $where
                ORDER BY status_descriptions.status, $order

            "
        );
    }

    public static function get_client_request ($request_id, $product_id) {
        return DB::select(
            "
                SELECT
                client_requests.name as client_name, client_requests.phone as client_phone, client_requests.request_id,
                request_products.product_id, request_products.details, request_products.quantity, request_products.status, request_products.end_date, products.product_description
                FROM request_products
                INNER JOIN client_requests ON request_products.request_id = client_requests.request_id
                LEFT JOIN products ON request_products.product_id = products.product_id
                WHERE request_products.product_id = $product_id AND request_products.request_id = $request_id

            "
        );
    }

    public static function get_filter_query($filter) {
        $where = "1";
        if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
            $where .= " AND request_products.end_date >= '".$filter['date_ini']."'";
        }

        if (isset($filter['date_end']) && $filter['date_end'] != '') {
            $where .= " AND request_products.end_date <= '".$filter['date_end']."'";
        }

        if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
            $where .= " AND request_products.status IN (".implode(',', $filter['status']).")";
        }

        if(isset($filter['client']) && $filter['client'] != '') {
            $where .= " AND LOWER(client_requests.name) LIKE '%" . strtolower(trim(htmlentities($filter['client']))) . "%' ";
        }

        if(isset($filter['product']) && $filter['product'] != '') {
            $where .= " AND LOWER(products.product_description) LIKE '%" . strtolower(trim(htmlentities($filter['product']))) . "%' ";
        }
        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(request_products.request_id)) AS quantity
                FROM request_products
                INNER JOIN client_requests ON request_products.request_id = client_requests.request_id
                LEFT JOIN products ON request_products.product_id = products.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=client_requests.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status = request_products.status
                WHERE $where
                GROUP BY request_products.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
        $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';
        $filter['product']  = isset($session[$path]['filter']['product'])   ? $session[$path]['filter']['product']  : '';
        $filter['client']   = isset($session[$path]['filter']['client'])    ? $session[$path]['filter']['client']   : '';
        $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [200, 201];

        return $filter;
    }
}
?>