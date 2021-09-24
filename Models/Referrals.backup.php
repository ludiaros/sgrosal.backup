<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ReferralsModel {

    public static function load_referrals($user_id) {

        /*
        SET @date := '2021-09-19';
        SET @interval := -1;
        UPDATE referrals,referral_items
        SET
            referrals.referral_date=DATE_ADD(referrals.referral_date, INTERVAL (@interval) DAY),
            referrals.creation_date=DATE_ADD(referrals.creation_date, INTERVAL (@interval) DAY),
            referral_items.insert_date=DATE_ADD(referral_items.insert_date, INTERVAL (@interval) DAY)
        WHERE
            referrals.referral_date=(@date)
            AND
            referral_items.referral_id=referrals.referral_id;
        */

        require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');

        $dir = "D:/Despacho";
        $zone_dirs = scandir($dir);

        foreach ($zone_dirs as $zone_dir) {

            $files = scandir("$dir/$zone_dir");

            foreach ($files as $file) {

                if (!is_dir("$dir/$zone_dir/$file") && pathinfo($file, PATHINFO_EXTENSION)=='xls') {

                    $spreadsheet = $reader->load("$dir/$zone_dir/$file");
                    $worksheet = $spreadsheet->getActiveSheet();

                    $highestRow = $worksheet->getHighestRow();

                    $clients = array();
                    $products = array();
                    $referrals = array();
                    $new_referral_items = array();
                    $referral_items = array();

                    for ($row=2; $row<=$highestRow; ++$row) {

                        $numero = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();
                        $fecha = date('Y-m-d');/*\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());*/
                        $nit = $worksheet->getCellByColumnAndRow(5, $row)->getFormattedValue();
                        $cliente = $worksheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                        $codigo = $worksheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
                        $nombre = $worksheet->getCellByColumnAndRow(10, $row)->getFormattedValue();
                        $total = $worksheet->getCellByColumnAndRow(11, $row)->getFormattedValue();
                        $zona = $worksheet->getCellByColumnAndRow(15, $row)->getFormattedValue();
                        $fecha_r = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(19, $row)->getValue());
                        $seccion = $worksheet->getCellByColumnAndRow(20, $row)->getFormattedValue();

                        $clients[$nit] = "($nit, '$cliente', '', '', $zona, '0', 2)";
                        $products[$codigo] = "('$codigo', '$nombre', 2)";
                        $referrals[$numero] = "('$numero', '$nit', '".$fecha->format('Y-m-d H:i:s')."', $zona, '$file', $user_id, '".$fecha_r->format('Y-m-d H:i:s')."', 14)";
                        $new_referral_items[] = "('$numero', '$codigo', '$seccion', $total, 0, 0, '".$fecha_r->format('Y-m-d H:i:s')."', 17)";
                        $referral_items[] = "UPDATE referral_items SET quantity=$total WHERE referral_id='$numero' AND product_id='$codigo'";
                    }

                    DB::insert(
                        "
                            INSERT IGNORE INTO clients (client_id, client_name, address, phone, zone_id, route_order, status)
                            VALUES ".implode(', ', $clients)."
                        "
                    );

                    DB::insert(
                        "
                            INSERT IGNORE INTO products (product_id, product_description, status)
                            VALUES ".implode(', ', $products)."
                        "
                    );

                    DB::insert(
                        "
                            INSERT IGNORE INTO referrals(referral_id, client_id, referral_date, zone_id, filename, created_by, creation_date, status)
                            VALUES ".implode(', ', $referrals)."
                        "
                    );

                    DB::insert(
                        "
                            INSERT IGNORE INTO referral_items(referral_id, product_id, section, quantity, ready, loaded, insert_date, status)
                            VALUES ".implode(', ', $new_referral_items)."
                        "
                    );
                    DB::update(
                        "
                            VALUES ".implode(';', $referral_items)."
                        "
                    );
                }
            }
        }
    }

    public static function get_referrals($filter=null, $where="1", $order_by='referrals.referral_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'salesman':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referral_date>='".$filter['referral_date']."'";
            }
            if (isset($filter['client']) && $filter['client']!=='') {
                $where .= "
                    AND (
                        referrals.referral_id LIKE '%".$filter['client']."%'
                        OR
                        LOWER(clients.client_name) LIKE '%".strtolower($filter['client'])."%'
                    )
                ";
            }
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND referrals.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['not_routed']) && $filter['not_routed']!==null) {
                $where .= "
                    AND referrals.referral_id NOT IN (
                        SELECT DISTINCT(referral_id)
                        FROM route_referrals, routes
                        WHERE routes.dispatch_date='".$filter['dispatch_date']."'
                    )
                ";
            }

            if (isset($filter['order_by']) && $filter['order_by']!==null) {
                $order_by = $filter['order_by'];
            }
        }

        return DB::select(
            "
                SELECT
                    referrals.referral_id, referrals.creation_date, referrals.filename,
                    clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    GROUP_CONCAT(CONCAT(referral_items.product_id, '|', products.product_description, '|', referral_items.section, '|', referral_items.quantity, '|', referral_items.ready, '|', referral_items.loaded) SEPARATOR ';') AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN referral_items ON referral_items.referral_id=referrals.referral_id
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referrals.referral_id, clients.client_id, clients.zone_id
                ORDER BY $order_by
            "
        );
    }

    public static function get_referral_items($filter=null) {

        $where = "1";
        $having = "";
        $order_by = 'referral_items.section ASC';

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['product']) && $filter['product']!==null) {
                $where .= " AND LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['section']) && $filter['section']!==null) {
                $where .= " AND referral_items.section='".$filter['section']."'";
            }
            if (isset($filter['sections']) && $filter['sections']!==null) {
                $where .= " AND referral_items.section IN ('".implode("', '", $filter['sections'])."')";
            }
            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referrals.referral_date='".$filter['referral_date']."'";
            }
            if (isset($filter['no_pending']) && $filter['no_pending']!==false) {
                $having = "HAVING (SUM(quantity)-SUM(extracting))>0";
            }
        }

        return DB::select(
            "
                SELECT
                    referral_items.section,
                    SUM(referral_items.quantity) AS quantity, SUM(referral_items.extracting) AS extracting, SUM(referral_items.ready) AS ready, SUM(referral_items.loaded) AS loaded,
                    products.product_id, products.product_description
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id
                WHERE $where
                GROUP BY referral_items.product_id
                $having
                ORDER BY $order_by
            "
        );
    }
}
?>
