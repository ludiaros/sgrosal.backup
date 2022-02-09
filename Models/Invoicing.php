<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class InvoicingModel {

    public static function get_exported_invoices($root, $zone_dirs, $date_ini, $date_end) {

        require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');

        $referrals = array();

        foreach (scandir($root) as $zone) {

            if (!in_array($zone, $zone_dirs)) { continue; }

            $files = is_dir("$root/$zone") ? scandir("$root/$zone") : array();

            foreach ($files as $file) {

                if (!is_dir("$root/$zone/$file") && pathinfo($file, PATHINFO_EXTENSION)=='xls') {

                    $spreadsheet = $reader->load("$root/$zone/$file");
                    $worksheet = $spreadsheet->getActiveSheet();

                    $highestRow = $worksheet->getHighestRow();

                    $referral_id = -1;
                    $total_invoiced_items = 0;

                    for ($row=2; $row<=$highestRow; ++$row) {

                        $invoice_date = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(24, $row)->getValue());

                        if ($invoice_date->getTimestamp()>=strtotime($date_ini.' 00:00:00') && $invoice_date->getTimestamp()<=strtotime($date_end.' 23:59:59')) {

                        $last_referral_id = $referral_id;
                        $referral_id = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();

                            if ($last_referral_id!=$referral_id) {

                                $referrals[$referral_id]['referral_id'] = $referral_id;
                                $referrals[$referral_id]['referral_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                                $referrals[$referral_id]['review_date'] = date('Y-m-d H:i:s');
                                $referrals[$referral_id]['sale_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                                $referrals[$referral_id]['client_id'] = $worksheet->getCellByColumnAndRow(5, $row)->getFormattedValue();
                                $referrals[$referral_id]['client_name'] = $worksheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                                $referrals[$referral_id]['zone_id'] = $worksheet->getCellByColumnAndRow(15, $row)->getFormattedValue();
                                $referrals[$referral_id]['invoice_type'] = $worksheet->getCellByColumnAndRow(22, $row)->getFormattedValue();
                                $referrals[$referral_id]['invoice_number'] = $worksheet->getCellByColumnAndRow(23, $row)->getFormattedValue();
                                $referrals[$referral_id]['invoice_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(24, $row)->getValue());
                                $referrals[$referral_id]['file'] = "$zone/$file";

                                $total_invoiced_items = 0;
                            }

                            $product_id = $worksheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
                            $referrals[$referral_id]['products'][$product_id]['product_id'] = $product_id;
                            $referrals[$referral_id]['products'][$product_id]['product_description'] = $worksheet->getCellByColumnAndRow(10, $row)->getFormattedValue();
                            $referrals[$referral_id]['products'][$product_id]['quantity'] = $worksheet->getCellByColumnAndRow(11, $row)->getFormattedValue();
                            $referrals[$referral_id]['products'][$product_id]['invoiced'] = $worksheet->getCellByColumnAndRow(12, $row)->getFormattedValue();
                            $referrals[$referral_id]['products'][$product_id]['total_value'] = $worksheet->getCellByColumnAndRow(14, $row)->getFormattedValue();
                            $referrals[$referral_id]['products'][$product_id]['creation_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(19, $row)->getValue())->format('Y-m-d H:i:s');
                            $referrals[$referral_id]['products'][$product_id]['section'] = $worksheet->getCellByColumnAndRow(20, $row)->getFormattedValue();
                            $referrals[$referral_id]['products'][$product_id]['details'] = $worksheet->getCellByColumnAndRow(21, $row)->getFormattedValue();

                            $total_invoiced_items = $total_invoiced_items + $referrals[$referral_id]['products'][$product_id]['invoiced'];
                            $referrals[$referral_id]['total_invoiced_items'] = $total_invoiced_items;
                        }
                    }
                }
            }
        }
        return $referrals;
    }

    public static function upload_invoices($user_id, $invoice_list) {

        $clients = array();
        $invoices = array();
        $new_products = array();
        $products = array();
        $new_invoice_items = array();
        $invoice_items = array();

        foreach ($invoice_list as $invoice) {

            $invoice = json_decode($invoice, true);

            $clients[$invoice['client_id']] = "
                (
                    ".$invoice['client_id'].",
                    '".$invoice['client_name']."',
                    '',
                    '',
                    '".$invoice['zone_id']."',
                    '0',
                    2
                )
            ";

            $invoices[] = "
                UPDATE IGNORE
                    referrals
                SET
                    invoice_type='".$invoice['invoice_type']."',
                    invoice_id='".$invoice['invoice_number']."',
                    filename='".$invoice['file']."',
                    reviewed_by=$user_id,
                    review_date='".date('Y-m-d H:i:s')."',
                    status=23
                WHERE
                    referral_id=".$invoice['referral_id']." AND zone_id='".$invoice['zone_id']."' AND status<25
            ";

            foreach ($invoice['products'] as $product) {

                $new_products[$product['product_id']] = "
                    (
                        '".$product['product_id']."',
                        '".$product['product_description']."',
                        ".($product['total_value']/$product['quantity']).",
                        '".$product['section']."',
                        2
                    )
                ";

                $products[$product['product_id']] = "
                    UPDATE IGNORE
                        products
                    SET
                        product_description='".$product['product_description']."',
                        price=".($product['total_value']/$product['quantity']).",
                        section='".$product['section']."'
                    WHERE
                        product_id='".$product['product_id']."'
                ";

                $new_invoice_items[] = "
                    (
                        ".$invoice['referral_id'].",
                        '".$invoice['zone_id']."',
                        '".$product['product_id']."',
                        '".$product['section']."',
                        '".trim($product['details'], " .\t\n\r\0\x0B")."',
                        ".$product['quantity'].",
                         0,
                         0,
                        ".$product['quantity'].",
                        ".$product['invoiced'].",
                        ".($product['total_value']/$product['quantity']).",
                        ".($product['total_value']/$product['quantity']).",
                        '".$product['creation_date']."',
                        21
                    )
                ";

                $invoice_items[] = "
                    UPDATE IGNORE
                        referral_items
                    SET
                        amended=".$product['quantity'].",
                        invoiced=".$product['invoiced'].",
                        invoiced_price=".($product['total_value']/$product['quantity'])."
                    WHERE
                        referral_id=".$invoice['referral_id']."
                        AND
                        zone_id='".$invoice['zone_id']."'
                        AND
                        product_id='".$product['product_id']."'
                        AND
                        status<25
                 ";
            }
        }

        DB::insert(
            "
                INSERT IGNORE INTO clients (client_id, client_name, address, phone, zone_id, route_order, status)
                VALUES ".implode(', ', $clients)."
            "
        );

        DB::update(
            "
                ".implode(';', $invoices)."
            ",
            $multi=true
        );

        DB::insert(
            "
                INSERT IGNORE INTO products (product_id, product_description, price, section, status)
                VALUES ".implode(', ', $new_products)."
            "
        );
        DB::update(
            "
                ".implode(';', $products)."
            ",
            $multi=true
        );

        DB::insert(
            "
                INSERT IGNORE INTO referral_items (referral_id, zone_id, product_id, section, details, quantity, ready, loaded, amended, invoiced, current_price, invoiced_price, insert_date, status)
                VALUES ".implode(', ', $new_invoice_items)."
            "
        );

        DB::update(
            "
                ".implode(';', $invoice_items)."
            ",
            $multi=true
        );
    }

    public static function update_referral_status($filter) {

        $where = 1;

        if ($filter!=null) {

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referral_date<='".$filter['referral_date_end']."'";
            }
        }

        DB::update(
            "
                UPDATE
                    referrals
                SET
                    reviewed_by=".$filter['user_id'].",
                    review_date='".date('Y-m-d H:i:s')."',
                    status=25
                WHERE
                    $where
                    AND
                    referrals.status<25
                    AND
                    referrals.referral_id IN (
                        SELECT referral_id FROM referral_items
                        GROUP BY referral_id
                        HAVING SUM(ready)>0 AND SUM(ready)=SUM(amended) AND SUM(amended)=SUM(invoiced)
                    )
            "
        );
    }

    public static function add_return_code($referral_id, $zone_id, $return_code) {

        DB::update(
            "
                UPDATE
                    referrals
                SET
                    return_code='$return_code'
                WHERE
                    referral_id=$referral_id AND zone_id='$zone_id'
            "
        );
    }

    public static function add_observation($referral_id, $zone_id, $observations) {

        DB::update(
            "
                UPDATE
                    referrals
                SET
                    salesman_observations='$observations'
                WHERE
                    referral_id=$referral_id AND zone_id='$zone_id'
            "
        );
    }

    public static function approve_invoice($user_id, $referral_id, $zone_id, $return_code) {

        DB::update(
            "
                UPDATE
                    referrals
                SET
                    return_code='$return_code',
                    reviewed_by=$user_id,
                    review_date='".date('Y-m-d H:i:s')."',
                    status=25
                WHERE
                    referral_id=$referral_id AND zone_id='$zone_id'
            "
        );

        DB::update(
            "
                UPDATE
                    referral_items
                SET
                    status=25
                WHERE
                    referral_id=$referral_id AND zone_id='$zone_id'
            "
        );
    }

    public static function get_invoice($referral_id, $zone_id) {

        return DB::select(
            "
                SELECT
                    referrals.referral_id, referrals.zone_id, referrals.filename, referrals.salesman_observations, referrals.return_code,
                    referrals.referral_date, referrals.review_date,
                    clients.client_id, clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    reported.username AS reported_by_username,
                    reviewed.username AS reviewed_by_username
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN user_accounts AS reported ON reported.user_id=referrals.created_by
                LEFT JOIN user_accounts AS reviewed ON reviewed.user_id=referrals.reviewed_by
                WHERE referrals.referral_id=$referral_id AND referrals.zone_id='$zone_id'
            "
        );
    }

    public static function get_invoices($filter=null) {

        $where = "1";
        $order = "referrals.status DESC";

        self::update_referral_status($filter);

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'salesman':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referral_date<='".$filter['referral_date_end']."'";
            }
            if (isset($filter['client']) && $filter['client']!=='') {
                $where .= "
                    AND (
                        referrals.referral_id LIKE '%".$filter['client']."%'
                        OR
                        clients.client_id LIKE '%".strtolower($filter['client'])."%'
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
            if (isset($filter['order_by']) && $filter['order_by']!==null) {
                $order = $filter['order_by'];
            }
        }

        return DB::select(
            "
                SELECT
                    referrals.referral_id, referrals.zone_id, referrals.filename, referrals.salesman_observations, referrals.return_code,
                    referrals.invoice_type, referrals.invoice_id,
                    referrals.referral_date, referrals.review_date,
                    clients.client_id, clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    reported.username AS reported_by_username,
                    reviewed.username AS reviewed_by_username,
                    SUM(referral_items.quantity) AS quantity, SUM(referral_items.quantity*referral_items.current_price) AS requested_value,
                    SUM(referral_items.ready) AS ready, SUM(referral_items.ready*referral_items.current_price) AS dispatched_value,
                    SUM(referral_items.amended) AS amended, SUM(referral_items.amended*referral_items.current_price) AS amended_value,
                    SUM(referral_items.invoiced) AS invoiced, SUM(referral_items.invoiced*referral_items.invoiced_price) AS invoiced_value,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN user_accounts AS reported ON reported.user_id=referrals.created_by
                LEFT JOIN user_accounts AS reviewed ON reviewed.user_id=referrals.reviewed_by
                LEFT JOIN referral_items ON referral_items.referral_id=referrals.referral_id AND referral_items.zone_id=referrals.zone_id
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referrals.referral_id, referrals.zone_id, clients.client_id
                ORDER BY $order
            "
        );
    }

    public static function get_invoice_items($referral_id, $zone_id) {

        $where = "1";
        $order_by = "referral_items.section ASC, products.product_description ASC";

        return DB::select(
            "
                SELECT
                    referral_items.details, referral_items.status,
                    referral_items.quantity, (referral_items.quantity*referral_items.current_price) AS requested_value,
                    referral_items.ready, (referral_items.ready*referral_items.current_price) AS dispatched_value,
                    referral_items.amended, (referral_items.amended*referral_items.current_price) AS amended_value,
                    referral_items.invoiced, (referral_items.invoiced*referral_items.invoiced_price) AS invoiced_value,
                    products.product_id, products.product_description, products.section
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id AND referrals.zone_id=referral_items.zone_id
                WHERE referrals.referral_id=$referral_id AND referrals.zone_id='$zone_id'
                GROUP BY referral_items.product_id, referral_items.details
                ORDER BY $order_by
            "
        );
    }
}
?>