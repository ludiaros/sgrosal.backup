<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class InvoicingModel {

    public static function get_exported_invoices($root, $zone_dirs, $date_ini, $date_end) {

        require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");

        $referrals = array();

        foreach (scandir($root) as $zone) {

            if (!in_array($zone, $zone_dirs)) { continue; }

            $files = is_dir("$root/$zone") ? scandir("$root/$zone") : [];

            foreach ($files as $file) {

                $ext = pathinfo($file, PATHINFO_EXTENSION);

                if (!is_dir("$root/$zone/$file") && in_array($ext, ['xls', 'XLS'])) {

                    $reader = (in_array($ext, ['xls', 'XLS']) ? \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls') : \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx'));
                    $spreadsheet = $reader->load("$root/$zone/$file");
                    $worksheet = $spreadsheet->getActiveSheet();

                    $highestRow = $worksheet->getHighestRow();

                    $referral_id = -1;
                    $total_invoiced_items = 0;

                    for ($row=2; $row<=$highestRow; ++$row) {

                        $invoice_date = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(24, $row)->getValue());

                        if (
                            $invoice_date->getTimestamp()>=strtotime($date_ini.' 00:00:00')
                            &&
                            $invoice_date->getTimestamp()<=strtotime($date_end.' 23:59:59')
                        ) {

                        $last_referral_id = $referral_id;
                        $referral_id = $worksheet->getCellByColumnAndRow(3, $row)->getValue();

                            if ($last_referral_id!=$referral_id) {

                                $referrals[$referral_id]['referral_id'] = $referral_id;
                                $referrals[$referral_id]['referral_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                                $referrals[$referral_id]['review_date'] = date('Y-m-d H:i:s');
                                $referrals[$referral_id]['sale_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                                $referrals[$referral_id]['client_id'] = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                                $referrals[$referral_id]['client_name'] = $worksheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                                $referrals[$referral_id]['zone_id'] = $worksheet->getCellByColumnAndRow(15, $row)->getFormattedValue();

                                $referrals[$referral_id]['invoice_type'] = $worksheet->getCellByColumnAndRow(22, $row)->getFormattedValue();
                                $referrals[$referral_id]['invoice_number'] = $worksheet->getCellByColumnAndRow(23, $row)->getValue();
                                $referrals[$referral_id]['invoice_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(24, $row)->getValue());

                                $referrals[$referral_id]['file'] = "$zone/$file";

                                $total_invoiced_items = 0;
                            }

                            $product_id = $worksheet->getCellByColumnAndRow(9, $row)->getValue();
                            $referrals[$referral_id]['products'][$product_id]['product_id'] = $product_id;
                            $referrals[$referral_id]['products'][$product_id]['product_description'] = $worksheet->getCellByColumnAndRow(10, $row)->getFormattedValue();
                            $referrals[$referral_id]['products'][$product_id]['quantity'] = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
                            $referrals[$referral_id]['products'][$product_id]['invoiced'] = $worksheet->getCellByColumnAndRow(12, $row)->getValue();
                            $referrals[$referral_id]['products'][$product_id]['total_value'] = $worksheet->getCellByColumnAndRow(14, $row)->getValue();
                            $referrals[$referral_id]['products'][$product_id]['creation_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(19, $row)->getValue())->format('Y-m-d H:i:s');
                            $referrals[$referral_id]['products'][$product_id]['section'] = $worksheet->getCellByColumnAndRow(20, $row)->getValue();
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
                    invoice_id='".$invoice['invoice_id']."',
                    filename='".$invoice['file']."',
                    reviewed_by=$user_id,
                    review_date='".date('Y-m-d H:i:s')."',
                    status=23
                WHERE
                    referral_id=".$invoice['referral_id']." AND zone_id='".$invoice['zone_id']."' AND status<25
            ";

            foreach ($invoice['products'] as $details) {
                foreach ($details as $product) {

                    $new_products[$product['product_id']] = "
                        (
                            '".$product['product_id']."',
                            '".trim($product['product_description'])."',
                            ".($product['total_value']/$product['quantity']).",
                            '".$product['section']."',
                            $user_id,
                            NOW(),
                            2
                        )
                    ";

                    $products[$product['product_id']] = "
                        UPDATE IGNORE
                            products
                        SET
                            product_description='".trim($product['product_description'])."',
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
                            ".$product['quantity'].",
                            ".$product['quantity'].",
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
                            received=".$product['invoiced'].",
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
        }

        DB::insert(
            "
                INSERT IGNORE INTO clients (client_id, client_name, address, phone, zone_id, route_order, status)
                VALUES ".implode(', ', $clients)."
            "
        );

        foreach (array_chunk($invoices, 1000, true) as $slice) {
            DB::update(
                "
                    ".implode(';', $slice)."
                ",
                $multi=true
            );
        }

        DB::insert(
            "
                INSERT IGNORE INTO products (product_id, product_description, price, section, created_by, creation_date, status)
                VALUES ".implode(', ', $new_products)."
            "
        );

        foreach (array_chunk($products, 1000, true) as $slice) {
            DB::update(
                "
                    ".implode(';', $slice)."
                ",
                $multi=true
            );
        }

        foreach (array_chunk($new_invoice_items, 1000, true) as $slice) {
            DB::insert(
                "
                    INSERT IGNORE INTO referral_items (referral_id, zone_id, product_id, section, details, quantity, ready, received, amended, invoiced, current_price, invoiced_price, insert_date, status)
                    VALUES ".implode(', ', $slice)."
                "
            );
        }

        foreach (array_chunk($invoice_items, 1000, true) as $slice) {
            DB::update(
                "
                    ".implode(';', $slice)."
                ",
                $multi=true
            );
        }
    }

    public static function update_referral_status($user_id, $where) {

        DB::update(
            "
                UPDATE
                    referrals
                LEFT JOIN zones ON zones.zone_id=referrals.zone_id
                SET
                    reviewed_by=$user_id,
                    review_date='".date('Y-m-d H:i:s')."',
                    status=25
                WHERE
                    $where AND referrals.status>=23 AND
                    (referrals.referral_id, referrals.zone_id) IN (
                        SELECT referral_id, zone_id FROM referral_items
                        GROUP BY referral_id, zone_id
                        HAVING SUM(ready)>0 AND SUM(ABS(ready-invoiced))=0
                    )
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
                    referrals.referral_id, referrals.referral_date,
                    referrals.invoice_type, referrals.invoice_id,
                    referrals.zone_id, referrals.filename, referrals.salesman_observations, referrals.return_code,
                    referrals.review_date,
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

        $where = self::get_filter_query($filter);
        $order = "referrals.status ASC, referrals.referral_date DESC";

        self::update_referral_status($filter['user_id'], $where);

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
                GROUP BY referrals.referral_id, referrals.zone_id
                ORDER BY $order
            "
        );
    }

    public static function pg_get_invoices($filter) {

        $where = "mcncantid<>0 AND (mcnref1 LIKE '%RMV%' OR mcnref1 LIKE '%RV%') AND mcnclase='FV00'";

        if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
            $where .= " AND mcnfecha>='".$filter['date_ini']."'";
        }
        if (isset($filter['date_end']) && $filter['date_end']!=='') {
            $where .= " AND mcnfecha<='".$filter['date_end']."'";
        }
        if (isset($filter['zones']) && count($filter['zones'])>0) {
            $where .= " AND mcnvende IN ('".implode("', '", $filter['zones'])."')";
        }

        $products = PG::query(
            "
                SELECT
                    mcnfecha, mcnnewfec,
                    mcntipodoc, mcnnumedoc::INTEGER, mcnref1,
                    TRIM(procodigo) AS procodigo, pronombre, mcndetalle, TRIM(proubicaci) AS proubicaci,
                    vincedula, vinnombre,
                    TRIM(mcnvende) AS mcnvende,
                    mcncanti_o AS remisionado,
                    mcnparci_o as valor_total,
                    'ROSAL' AS server
                FROM manager_ROSAL.mngmcn
                LEFT JOIN manager_ROSAL.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                LEFT JOIN manager_ROSAL.producto ON procodigo=mngmcn.mcnproduct
                LEFT JOIN manager_ROSAL.vinculado ON docvincula=vincedula
                WHERE $where
                ORDER BY mcnfecha, mcnnumedoc
            ",
            'ROSAL'
        );

        /*$products2 = PG::query(
            "
                SELECT
                    mcnfecha, mcnnewfec,
                    mcntipodoc, mcnnumedoc::INTEGER, mcnref1,
                    TRIM(procodigo) AS procodigo, pronombre, mcndetalle, TRIM(proubicaci) AS proubicaci,
                    vincedula, vinnombre,
                    TRIM(mcnvende) AS mcnvende,
                    mcncanti_o AS remisionado,
                    mcnparci_o as valor_total,
                    'SISANT' AS server
                FROM mng_jazmin_1.mngmcn
                LEFT JOIN mng_jazmin_1.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                LEFT JOIN mng_jazmin_1.producto ON procodigo=mngmcn.mcnproduct
                LEFT JOIN mng_jazmin_1.vinculado ON docvincula=vincedula
                WHERE $where
                ORDER BY mcnfecha, mcnnumedoc
            ",
            'SISANT'
        );

        $products = array_merge($products1, $products2);*/

        $invoice_id = -1;
        $total_invoiced_items = 0;

        $invoices = [];
        foreach ($products as $product) {

            $last_invoice_id = $invoice_id;
            $invoice_id = $product['mcnnumedoc'];

            $reference = explode(',', $product['mcnref1']);

            if ($last_invoice_id!=$invoice_id) {

                $invoices[$invoice_id]['referral_id'] = $reference[4];
                $invoices[$invoice_id]['referral_type'] = $reference[3];
                $invoices[$invoice_id]['invoice_id'] = $product['mcnnumedoc'];
                $invoices[$invoice_id]['invoice_type'] = $product['mcntipodoc'];
                $invoices[$invoice_id]['sale_date'] = $product['mcnfecha'];
                $invoices[$invoice_id]['client_id'] = $product['vincedula'];
                $invoices[$invoice_id]['client_name'] = $product['vinnombre'];
                $invoices[$invoice_id]['zone_id'] = $product['mcnvende'];
                $invoices[$invoice_id]['file'] = $product['server'];
                $invoices[$invoice_id]['server'] = $product['server'];

                $total_invoiced_items = 0;
            }

            $product_id = $product['procodigo'];
            $details = htmlentities($product['mcndetalle']);
            $invoices[$invoice_id]['products'][$product_id][$details]['product_id'] = $product_id;
            $invoices[$invoice_id]['products'][$product_id][$details]['details'] = $details;
            $invoices[$invoice_id]['products'][$product_id][$details]['product_description'] = $product['pronombre'];
            $invoices[$invoice_id]['products'][$product_id][$details]['quantity'] = $product['remisionado'];
            $invoices[$invoice_id]['products'][$product_id][$details]['invoiced'] = $product['remisionado'];
            $invoices[$invoice_id]['products'][$product_id][$details]['total_value'] = $product['valor_total'];
            $invoices[$invoice_id]['products'][$product_id][$details]['creation_date'] = $product['mcnnewfec'];
            $invoices[$invoice_id]['products'][$product_id][$details]['section'] = $product['proubicaci'];

            $total_invoiced_items = $total_invoiced_items + $invoices[$invoice_id]['products'][$product_id][$details]['invoiced'];
            $invoices[$invoice_id]['total_invoiced_items'] = $total_invoiced_items;

        }

        return $invoices;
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

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'VD01':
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
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND referrals.status IN (".implode(',', $filter['status']).")";
            }
            if (isset($filter['order_by']) && $filter['order_by']!==null) {
                $order = $filter['order_by'];
            }

            //Prioritary
            if (isset($filter['client']) && $filter['client']!=='') {
                $where = "
                    referrals.referral_id LIKE '%".$filter['client']."%'
                    OR
                    clients.client_id LIKE '%".strtolower($filter['client'])."%'
                    OR
                    LOWER(clients.client_name) LIKE '%".strtolower($filter['client'])."%'
                ";
            }
        }

        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(referrals.referral_id)) AS quantity
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN user_accounts AS reported ON reported.user_id=referrals.created_by
                LEFT JOIN user_accounts AS reviewed ON reviewed.user_id=referrals.reviewed_by
                LEFT JOIN referral_items ON referral_items.referral_id=referrals.referral_id AND referral_items.zone_id=referrals.zone_id
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referrals.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d', strtotime("-1 MONTHS"));
        $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
        $filter['client'] = isset($session[$path]['filter']['client']) ? $session[$path]['filter']['client'] : '';
        $filter['zone'] = isset($session[$path]['filter']['zone']) ? $session[$path]['filter']['zone'] : '';
        $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(23,24);

        return $filter;
    }
}
?>