<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class InvoicingModel {

/*
INSERT INTO modules (module_id, module, path, file, icon, shortname, name, description, access_to, visible_to)
VALUES (15, 'invoicing', 'invoicing', 'Controllers/Invoicing.php', 'fa-file-invoice', 'Facturación', 'Facturación', '', 'devel,administrator,salesman,assistant', 'devel,administrator,salesman,assistant');
*/

/*
INSERT INTO module_actions (action_id, module_id, action, action_path, action_icon, action_class, action_title, type, if_status, action_access_to)
VALUES (NULL, '15', 'upload', 'return $path.\'/upload\';', 'fa-upload', 'action global add', 'Importar facturas', 'global', '', 'devel,salesman,assistant');
*/
    public static function get_exported_invoices($root) {

        require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');

        $invoices = array();

        $zones = scandir($root);

        foreach ($zones as $zone) {

            $files = is_dir("$root/$zone") ? scandir("$root/$zone") : array();

            foreach ($files as $file) {

                if (!is_dir("$root/$zone/$file") && pathinfo($file, PATHINFO_EXTENSION)=='xls') {

                    $spreadsheet = $reader->load("$root/$zone/$file");
                    $worksheet = $spreadsheet->getActiveSheet();

                    $highestRow = $worksheet->getHighestRow();

                    for ($row=2; $row<=$highestRow; ++$row) {

                        $invoice_id = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();
                        $invoices[$invoice_id]['invoice_id'] = $invoice_id;
                        $invoices[$invoice_id]['zone_id'] = $worksheet->getCellByColumnAndRow(15, $row)->getFormattedValue();
                        $invoices[$invoice_id]['file'] = "$zone/$file";

                        $product_id = $worksheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
                        $invoices[$invoice_id]['products'][$product_id]['product_id'] = $product_id;
                        $invoices[$invoice_id]['products'][$product_id]['quantity'] = $worksheet->getCellByColumnAndRow(11, $row)->getFormattedValue();
                        $invoices[$invoice_id]['products'][$product_id]['invoiced'] = $worksheet->getCellByColumnAndRow(12, $row)->getFormattedValue();
                        $invoices[$invoice_id]['products'][$product_id]['details'] = $worksheet->getCellByColumnAndRow(21, $row)->getFormattedValue();
                    }
                }
            }
        }

        return $invoices;
    }

    public static function upload_invoices($user_id, $dispatch_date, $invoice_list) {

        $clients = array();
        $new_products = array();
        $products = array();
        $invoices = array();
        $new_invoice_items = array();
        $invoice_items = array();


        foreach ($invoice_list as $invoice) {

            $invoice = json_decode($invoice, true);

            $clients[$invoice['client_id']] = "(".$invoice['client_id'].", '".$invoice['client_name']."', '', '', '".$invoice['zone_id']."', '0', 2)";
            $invoices[$invoice['invoice_id']] = "('".$invoice['invoice_id']."', ".$invoice['client_id'].", '$dispatch_date', '".$invoice['zone_id']."', '".$invoice['file']."', $user_id, NOW(), 13)";

            foreach ($invoice['products'] as $product) {
                $new_products[$product['product_id']] = "('".$product['product_id']."', '".$product['product_description']."', '".$product['section']."', 2)";
                $products[$product['product_id']] = " UPDATE products SET product_description='".$product['product_description']."', section='".$product['section']."' WHERE product_id='".$product['product_id']."'";
                $new_invoice_items[] = "(".$invoice['invoice_id'].", '".$product['product_id']."', '".$product['section']."', '".trim($product['details'], " .\t\n\r\0\x0B")."', ".$product['quantity'].", 0, 0, '".$product['creation_date']."', 21)";
                $invoice_items[] = "UPDATE invoice_items SET quantity=".$product['quantity'].", details='".trim($product['details'], " .\t\n\r\0\x0B")."' WHERE invoice_id=".$invoice['invoice_id']." AND product_id='".$product['product_id']."'";
            }
        }

        DB::insert(
            "
                INSERT IGNORE INTO clients (client_id, client_name, address, phone, zone_id, route_order, status)
                VALUES ".implode(', ', $clients)."
            "
        );

        DB::insert(
            "
                INSERT IGNORE INTO products (product_id, product_description, section, status)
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
                INSERT IGNORE INTO invoices(invoice_id, client_id, invoice_date, zone_id, filename, created_by, creation_date, status)
                VALUES ".implode(', ', $invoices)."
            "
        );

        DB::insert(
            "
                INSERT IGNORE INTO invoice_items(invoice_id, product_id, section, details, quantity, ready, loaded, insert_date, status)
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

    public static function update_invoice_status() {

        DB::update(
            "
                UPDATE invoices
                SET status=14
                WHERE invoices.invoice_id IN (
                    SELECT invoice_id FROM invoice_items
                    GROUP BY invoice_id
                    HAVING SUM(extracting)>0
                )
            "
        );

        DB::update(
            "
                UPDATE invoices
                SET status=15
                WHERE invoices.invoice_id IN (
                    SELECT invoice_id FROM invoice_items
                    GROUP BY invoice_id
                    HAVING SUM(extracting)=SUM(quantity)
                )
            "
        );

        DB::update(
            "
                UPDATE invoices
                SET status=16
                WHERE invoices.invoice_id IN (
                    SELECT invoice_id FROM invoice_items
                    GROUP BY invoice_id
                    HAVING SUM(loaded)=SUM(ready) AND SUM(ready)>0
                )
            "
        );
    }

    public static function delete_invoice($invoice_id) {

        DB::delete(
            "
                DELETE FROM invoices
                WHERE invoices.invoice_id=$invoice_id
            "
        );

        DB::delete(
            "
                DELETE FROM invoice_items
                WHERE invoice_items.invoice_id=$invoice_id
            "
        );

        DB::delete(
            "
                DELETE FROM routes
                WHERE route_id IN (SELECT route_id FROM route_invoices WHERE invoice_id=$invoice_id)
            "
        );

        DB::delete(
            "
                DELETE FROM route_invoices
                WHERE invoice_id=$invoice_id
            "
        );
    }

    public static function get_invoice($invoice_id) {

        return DB::select(
            "
                SELECT
                    invoices.invoice_id, invoices.creation_date, invoices.filename,
                    clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    GROUP_CONCAT(CONCAT(invoice_items.product_id, '|', products.product_description, '|', invoice_items.section, '|', invoice_items.details, '|', invoice_items.quantity, '|', invoice_items.extracting, '|', invoice_items.ready, '|', invoice_items.loaded) SEPARATOR ';') AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM invoices
                LEFT JOIN clients ON clients.client_id=invoices.client_id AND clients.zone_id=invoices.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN invoice_items ON invoice_items.invoice_id=invoices.invoice_id
                LEFT JOIN products ON products.product_id=invoice_items.product_id
                LEFT JOIN status_descriptions ON invoices.status=status_descriptions.status
                WHERE invoices.invoice_id=$invoice_id
                GROUP BY invoices.invoice_id, clients.client_id, clients.zone_id
            "
        );
    }

    public static function get_invoices($filter=null, $where="1", $order_by='invoices.invoice_id DESC') {

        self::update_invoice_status();

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'salesman':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['invoice_date']) && $filter['invoice_date']!=='') {
                $where .= " AND invoice_date>='".$filter['invoice_date']."'";
            }
            if (isset($filter['client']) && $filter['client']!=='') {
                $where .= "
                    AND (
                        invoices.invoice_id LIKE '%".$filter['client']."%'
                        OR
                        LOWER(clients.client_name) LIKE '%".strtolower($filter['client'])."%'
                    )
                ";
            }
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND invoices.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['not_routed']) && $filter['not_routed']!==null) {
                $where .= "
                    AND invoices.invoice_id NOT IN (
                        SELECT DISTINCT(invoice_id)
                        FROM route_invoices, routes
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
                    invoices.invoice_id, invoices.creation_date, invoices.filename,
                    clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    GROUP_CONCAT(CONCAT(invoice_items.product_id, '|', products.product_description, '|', invoice_items.section, '|', invoice_items.details, '|', invoice_items.quantity, '|', invoice_items.extracting, '|', invoice_items.ready, '|', invoice_items.loaded, '|', invoice_items.status) SEPARATOR ';') AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM invoices
                LEFT JOIN clients ON clients.client_id=invoices.client_id AND clients.zone_id=invoices.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN invoice_items ON invoice_items.invoice_id=invoices.invoice_id
                LEFT JOIN products ON products.product_id=invoice_items.product_id
                LEFT JOIN status_descriptions ON invoices.status=status_descriptions.status
                WHERE $where
                GROUP BY invoices.invoice_id, clients.client_id, clients.zone_id
                ORDER BY $order_by
            "
        );
    }

    public static function get_invoice_items($filter=null) {

        $where = "1";
        $having = "";
        $order_by = 'invoice_items.section ASC, products.product_description ASC';

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.invoices_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['product']) && $filter['product']!==null) {
                $where .= " AND LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['section']) && $filter['section']!==null) {
                $where .= " AND products.section='".$filter['section']."'";
            }
            if (isset($filter['sections']) && $filter['sections']!==null) {
                $where .= " AND products.section IN ('".implode("', '", $filter['sections'])."')";
            }
            if (isset($filter['invoice_date']) && $filter['invoice_date']!=='') {
                $where .= " AND invoices.invoice_date='".$filter['invoice_date']."'";
            }
            if (isset($filter['no_pending']) && $filter['no_pending']!==false) {
                $having = "HAVING (SUM(quantity)-SUM(extracting))>0";
            }
        }

        return DB::select(
            "
                SELECT
                    invoice_items.details, invoice_items.status,
                    SUM(invoice_items.quantity) AS quantity, SUM(invoice_items.extracting) AS extracting, SUM(invoice_items.ready) AS ready, SUM(invoice_items.loaded) AS loaded,
                    products.product_id, products.product_description, products.section
                FROM invoice_items
                LEFT JOIN products ON products.product_id=invoice_items.product_id
                LEFT JOIN invoices ON invoices.invoice_id=invoice_items.invoice_id
                WHERE $where
                GROUP BY invoice_items.product_id, invoice_items.details
                $having
                ORDER BY $order_by
            "
        );
    }
}
?>