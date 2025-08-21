<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ReferralsModel {

    public static function get_exported_referrals($root, $zone_dirs) {

        require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");

        $referrals = array();

        foreach (scandir($root) as $zone) {

            if (!in_array($zone, $zone_dirs)) { continue; }

            $files = is_dir("$root/$zone") ? scandir("$root/$zone") : array();

            foreach ($files as $file) {

                $ext = pathinfo($file, PATHINFO_EXTENSION);

                if (!is_dir("$root/$zone/$file") && in_array($ext, ['xls', 'XLS', 'xlsx', 'XLSX'])) {

                    $reader = (in_array($ext, ['xls', 'XLS']) ? \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls') : \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx'));
                    $spreadsheet = $reader->load("$root/$zone/$file");
                    $worksheet = $spreadsheet->getActiveSheet();

                    $highestRow = $worksheet->getHighestRow();

                    for ($row=2; $row<=$highestRow; ++$row) {

                        $referral_id = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                        $referrals[$referral_id]['referral_id'] = $referral_id;
                        $referrals[$referral_id]['referral_date'] = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                        $referrals[$referral_id]['sale_date'] = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(4, $row)->getValue());
                        $referrals[$referral_id]['client_id'] = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                        $referrals[$referral_id]['client_name'] = $worksheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                        $referrals[$referral_id]['zone_id'] = $worksheet->getCellByColumnAndRow(15, $row)->getFormattedValue();
                        $referrals[$referral_id]['file'] = "$zone/$file";
                        $referrals[$referral_id]['server'] = "$zone/$file";

                        $product_id = $worksheet->getCellByColumnAndRow(9, $row)->getValue();
                        $details = $worksheet->getCellByColumnAndRow(21, $row)->getFormattedValue();
                        $referrals[$referral_id]['products'][$product_id][$details]['product_id'] = $product_id;
                        $referrals[$referral_id]['products'][$product_id][$details]['details'] = $details;
                        $referrals[$referral_id]['products'][$product_id][$details]['product_description'] = $worksheet->getCellByColumnAndRow(10, $row)->getFormattedValue();
                        $referrals[$referral_id]['products'][$product_id][$details]['quantity'] = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
                        $referrals[$referral_id]['products'][$product_id][$details]['total_value'] = $worksheet->getCellByColumnAndRow(14, $row)->getValue();
                        $referrals[$referral_id]['products'][$product_id][$details]['creation_date'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(19, $row)->getValue())->format('Y-m-d H:i:s');
                        $referrals[$referral_id]['products'][$product_id][$details]['section'] = $worksheet->getCellByColumnAndRow(20, $row)->getValue();
                    }
                }
            }
        }

        return $referrals;
    }

    public static function upload_referrals($user_id, $dispatch_date, $referral_list) {

        $clients = array();
        $new_products = array();
        $products = array();
        $referrals = array();
        $new_referral_items = array();
        $referral_items = array();

        foreach ($referral_list as $referral) {

            $referral = json_decode($referral, true);

            $clients[$referral['client_id']] = "
                (
                    ".$referral['client_id'].",
                    '".$referral['client_name']."',
                    '',
                    '',
                    '".$referral['zone_id']."',
                    '0',
                    2
                )
            ";

            $referrals[$referral['referral_id']] = "
                (
                    '".trim($referral['referral_type'])."',
                    '".trim($referral['referral_id'])."',
                    ".$referral['client_id'].",
                    '$dispatch_date',
                    '".$referral['zone_id']."',
                    '".$referral['file']."',
                    $user_id,
                    NOW(),
                    13
                )
            ";

            foreach ($referral['products'] as $product_variants) {
                foreach ($product_variants as $product) {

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
                        UPDATE
                            products
                        SET
                            product_description='".$product['product_description']."',
                            price=".($product['total_value']/$product['quantity']).",
                            section=IFNULL(section, '".$product['section']."')
                        WHERE
                            product_id='".$product['product_id']."'
                    ";

                    $new_referral_items[] = "
                        (
                            '".trim($referral['referral_type'])."',
                            '".trim($referral['referral_id'])."',
                            '".$referral['zone_id']."',
                            '".$product['product_id']."',
                            '".$product['section']."',
                            '".htmlentities(trim($product['details'], " .\t\n\r\0\x0B"))."',
                            ".$product['quantity'].",
                            0,
                            NULL,
                            0,
                            0,
                            ".($product['total_value']/$product['quantity']).",
                            0,
                            '".$product['creation_date']."',
                            21
                        )
                    ";

                    $referral_items[] = "
                        UPDATE
                            referral_items
                        SET
                            quantity=".$product['quantity'].",
                            details='".htmlentities(trim($product['details'], " .\t\n\r\0\x0B"))."',
                            current_price=".($product['total_value']/$product['quantity'])."
                        WHERE
                            referral_type='".$referral['referral_type']."' AND
                            referral_id=".$referral['referral_id']." AND
                            zone_id='".$referral['zone_id']."' AND
                            product_id='".$product['product_id']."' AND
                            details='".htmlentities(trim($product['details'], " .\t\n\r\0\x0B"))."'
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
                INSERT IGNORE INTO referrals (referral_type, referral_id, client_id, referral_date, zone_id, filename, created_by, creation_date, status)
                VALUES ".implode(', ', $referrals)."
            "
        );

        DB::insert(
            "
                INSERT IGNORE INTO referral_items (referral_type, referral_id, zone_id, product_id, section, details, quantity, ready, received, amended, invoiced, current_price, invoiced_price, insert_date, status)
                VALUES ".implode(', ', $new_referral_items)."
            "
        );
        DB::update(
            "
                ".implode(';', $referral_items)."
            ",
            $multi=true
        );
    }

    public static function add_item($referral_type, $referral_id, $zone_id, $product_id, $quantity, $details) {

        DB::insert(
            "
                INSERT IGNORE INTO referral_items (referral_type, referral_id, zone_id, product_id, section, details, quantity, ready, received, amended, invoiced, current_price, invoiced_price, insert_date, status)
                VALUES (
                    $referral_type,
                    $referral_id,
                    '$zone_id',
                    '$product_id',
                    (SELECT section FROM products WHERE product_id='$product_id'),
                    '".htmlentities(trim($details, " .\t\n\r\0\x0B"))."',
                    $quantity,
                    0,
                    0,
                    0,
                    0,
                    0,
                    0,
                    NOW(),
                    21
                )
            "
        );
    }

    public static function add_comment($referral_id, $zone_id, $user_id, $comment) {

        DB::insert(
            "
                INSERT INTO referral_comments (referral_id, zone_id, comment, created_by, creation_date, status)
                VALUES ($referral_id, '$zone_id', '".htmlentities($comment)."', $user_id, NOW(), 3)
            "
        );
    }

    public static function undo_last_comment($referral_id, $zone_id, $user_id) {

        DB::update(
            "
                UPDATE referral_comments
                SET status=4
                WHERE comment_id=(
                    SELECT MAX(comment_id)
                    FROM referral_comments
                    WHERE referral_id=$referral_id AND zone_id='$zone_id' AND created_by=$user_id AND  status=3
                )
            "
        );
    }

    public static function end_incidence($referral_id, $zone_id, $responsible) {

        DB::insert(
            "
                UPDATE referral_comments
                SET responsible='".htmlentities($responsible)."', status=2
                WHERE referral_id=$referral_id AND zone_id='$zone_id' AND status=3
            "
        );
    }

    public static function update_received_item($referral_type, $referral_id, $zone_id, $product_id, $details, $received) {

        DB::update(
            "
                UPDATE referral_items
                SET received=$received
                WHERE
                    referral_type='$referral_type' AND
                    referral_id=$referral_id AND
                    TRIM(zone_id)=TRIM('$zone_id') AND
                    product_id='$product_id' AND
                    details='".htmlentities($details)."'
            "
        );
    }

    public static function update_received_items($items, $received) {

        $updates = [];

        foreach ($items as $key=>$item) {

            $item = json_decode($item, true);

            $updates[] = "
                UPDATE referral_items
                SET received=".$received[$key]."
                WHERE
                    referral_type='".$item['referral_type']."' AND
                    referral_id='".$item['referral_id']."' AND
                    TRIM(zone_id)=TRIM('".$item['zone_id']."') AND
                    product_id='".$item['product_id']."' AND
                    details='".htmlentities($item['details'])."'
            ";
        }

        if (count($updates)>0) {
            DB::update(implode(';', $updates), $multi=true);
        }
    }

    public static function get_zone_dirs($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'VD01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
        }

        return DB::select(
            "
                SELECT zones.zone_id, zones.zone_dir
                FROM zones
                WHERE $where
            ",
            $mode='KEYVALUE'
        );
    }

    public static function get_zone_colors($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'VD01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
        }

        return DB::select(
            "
                SELECT DISTINCT(zones.zone_id) AS zone, abbr, color, class
                FROM zones
                WHERE $where
                ORDER BY zone_dir
            "
        );
    }

    public static function pg_get_referrals($filter) {

        $where = "mcncantid<>0 AND mcnclase='RM00' AND mcnindinv='E' AND mcntipodoc IN ('RMV1', 'RMV2', 'RMVJ', 'RV01', 'RV02', 'RV03')";

        if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
            $where .= " AND mcnfecha>='".$filter['date_ini']."'";
        }
        if (isset($filter['date_end']) && $filter['date_end']!=='') {
            $where .= " AND mcnfecha<='".$filter['date_end']."'";
        }
        if (isset($filter['zones']) && count($filter['zones'])>0) {
            $where .= " AND mcnvende IN ('".implode("', '", $filter['zones'])."')";
        }

        $products1 = PG::query(
            "
                SELECT
                    mcnfecha, mcnnewfec,
                    mcntipodoc, mcnnumedoc::INTEGER,
                    procodigo, pronombre, mcndetalle, TRIM(proubicaci) AS proubicaci,
                    vincedula, vinnombre,
                    mcnvende,
                    mcncanti_o AS remisionado,
                    mcnparci_o as valor_total,
                    'SIST. ANT.' AS server
                FROM mng_jazmin_1.mngmcn
                LEFT JOIN mng_jazmin_1.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                LEFT JOIN mng_jazmin_1.producto ON procodigo = mngmcn.mcnproduct
                LEFT JOIN mng_jazmin_1.vinculado ON docvincula = vincedula
                LEFT join mng_jazmin_1.mngcco ON ccocodigo = docccosto
                WHERE $where
                ORDER BY mcnvende, mcntipodoc, mcnnumedoc
            ",
            'SISANT'
        );

        $products2 = PG::query(
            "
                SELECT
                    mcnfecha, mcnnewfec,
                    mcntipodoc, mcnnumedoc::INTEGER,
                    procodigo, pronombre, mcndetalle, TRIM(proubicaci) AS proubicaci,
                    vincedula, vinnombre,
                    mcnvende,
                    mcncanti_o AS remisionado,
                    mcnparci_o as valor_total,
                    'ROSAL' AS server
                FROM manager_ROSAL.mngmcn
                LEFT JOIN manager_ROSAL.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                LEFT JOIN manager_ROSAL.producto ON procodigo = mngmcn.mcnproduct
                LEFT JOIN manager_ROSAL.vinculado ON docvincula = vincedula
                LEFT join manager_ROSAL.mngcco ON ccocodigo = docccosto
                WHERE $where
                ORDER BY mcnvende, mcntipodoc, mcnnumedoc
            ",
            'ROSAL'
        );

        $products = array_merge($products1, $products2);

        $referrals = [];
        foreach ($products as $product) {

            $referral_id = $product['mcnnumedoc'];
            $referrals[$referral_id]['referral_id'] = $referral_id;
            $referrals[$referral_id]['referral_type'] = $product['mcntipodoc'];
            $referrals[$referral_id]['referral_date'] = $product['mcnfecha'];
            $referrals[$referral_id]['sale_date'] = $product['mcnfecha'];
            $referrals[$referral_id]['client_id'] = $product['vincedula'];
            $referrals[$referral_id]['client_name'] = $product['vinnombre'];
            $referrals[$referral_id]['zone_id'] = $product['mcnvende'];
            $referrals[$referral_id]['file'] = $product['server'];
            $referrals[$referral_id]['server'] = $product['server'];

            $product_id = $product['procodigo'];
            $details = $product['mcndetalle'];
            $referrals[$referral_id]['products'][$product_id][$details]['product_id'] = $product_id;
            $referrals[$referral_id]['products'][$product_id][$details]['details'] = $details;
            $referrals[$referral_id]['products'][$product_id][$details]['product_description'] = $product['pronombre'];
            $referrals[$referral_id]['products'][$product_id][$details]['quantity'] = $product['remisionado'];
            $referrals[$referral_id]['products'][$product_id][$details]['total_value'] = $product['valor_total'];
            $referrals[$referral_id]['products'][$product_id][$details]['creation_date'] = $product['mcnnewfec'];
            $referrals[$referral_id]['products'][$product_id][$details]['section'] = $product['proubicaci'];
        }

        return $referrals;
    }

    public static function pg_get_orders($filter) {

        $where = "pddcant_pd<>0 AND pedclase='PD00' AND pedtipo IN ('PR1')";

        if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
            $where .= " AND pedfecha>='".$filter['date_ini']."'";
        }
        if (isset($filter['date_end']) && $filter['date_end']!=='') {
            $where .= " AND pedfecha<='".$filter['date_end']."'";
        }
        if (isset($filter['zones']) && count($filter['zones'])>0) {
            $where .= " AND pedvende IN ('".implode("', '", $filter['zones'])."')";
        }

        $products = PG::query(
            "
                SELECT
                    pedfecha, pddnewfec,
                    pedtipo, pednumero::INTEGER,
                    procodigo, pronombre, pdddetalle, TRIM(proubicaci) AS proubicaci,
                    vincedula, vinnombre,
                    pedvende,
                    pddcant_pd AS remisionado,
                    pddcant_pd*pddprecio as valor_total,
                    'SIST. ANT.' AS server
                FROM manager_rosal.pedidodt
                LEFT JOIN manager_rosal.pedido ON (pedempresa,pedclase,pedtipo,pednumero)=(pddempresa,pddclase,pddtipo,pddnumero)
                LEFT JOIN manager_rosal.producto ON procodigo=pddproduct
                LEFT JOIN manager_rosal.vinculado ON vincedula=pddvincula
                LEFT join manager_rosal.mngcco ON ccocodigo=pedccosto
                WHERE $where
                ORDER BY pedvende, pedtipo, pednumero
            ",
            'ROSAL'
        );

        $referrals = [];
        foreach ($products as $product) {

            $referral_id = $product['pednumero'];
            $referrals[$referral_id]['referral_id'] = $referral_id;
            $referrals[$referral_id]['referral_type'] = $product['pedtipo'];
            $referrals[$referral_id]['referral_date'] = $product['pedfecha'];
            $referrals[$referral_id]['sale_date'] = $product['pedfecha'];
            $referrals[$referral_id]['client_id'] = $product['vincedula'];
            $referrals[$referral_id]['client_name'] = $product['vinnombre'];
            $referrals[$referral_id]['zone_id'] = $product['pedvende'];
            $referrals[$referral_id]['file'] = $product['server'];
            $referrals[$referral_id]['server'] = $product['server'];

            $product_id = $product['procodigo'];
            $details = $product['pdddetalle'];
            $referrals[$referral_id]['products'][$product_id][$details]['product_id'] = $product_id;
            $referrals[$referral_id]['products'][$product_id][$details]['details'] = $details;
            $referrals[$referral_id]['products'][$product_id][$details]['product_description'] = $product['pronombre'];
            $referrals[$referral_id]['products'][$product_id][$details]['quantity'] = $product['remisionado'];
            $referrals[$referral_id]['products'][$product_id][$details]['total_value'] = $product['valor_total'];
            $referrals[$referral_id]['products'][$product_id][$details]['creation_date'] = $product['pddnewfec'];
            $referrals[$referral_id]['products'][$product_id][$details]['section'] = $product['proubicaci'];
        }

        return $referrals;
    }

    public static function get_totals($filter) {

        $where = self::get_filter_query($filter);

        $result = DB::select(
            "
                SELECT
                    SUM(ready) AS ready,
                    SUM(ready*current_price) AS value_ready,
                    SUM(quantity) AS quantity,
                    SUM(quantity*current_price) AS value_requested
                FROM
                    referral_items
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id AND referrals.zone_id=referral_items.zone_id
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=referrals.zone_id
                WHERE $where
            "
        );

        if ($result==null) {
            $result[] = array(
                "ready"=>0,
                "value_ready"=>0,
                "quantity"=>0,
                "value_requested"=>0
            );
        }
        return $result;
    }

    public static function update_referral_status($filter) {

        $where = 1;

        if ($filter!=null) {

            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referral_date='".$filter['referral_date']."'";
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referral_date<='".$filter['referral_date_end']."'";
            }
        }

        DB::update(
            "
                UPDATE referrals
                SET status=14
                WHERE $where AND (referrals.status=13 OR referrals.status=15 OR referrals.status=16) AND referrals.referral_id IN (
                    SELECT referrals.referral_id
                    FROM referral_items, referrals
                    WHERE $where AND (referral_items.referral_id=referrals.referral_id AND referral_items.zone_id=referrals.zone_id)
                    GROUP BY referral_items.referral_id, referral_items.zone_id
                    HAVING SUM(referral_items.extracting)>0
                )
            "
        );

        DB::update(
            "
                UPDATE referrals
                SET status=15
                WHERE $where AND (referrals.status=13 OR referrals.status=14 OR referrals.status=16) AND referrals.referral_id IN (
                    SELECT referrals.referral_id
                    FROM referral_items, referrals
                    WHERE $where AND referral_items.status=21 AND (referral_items.referral_id=referrals.referral_id AND referral_items.zone_id=referrals.zone_id)
                    GROUP BY referral_items.referral_id, referral_items.zone_id
                    HAVING SUM(referral_items.extracting)=SUM(referral_items.quantity)
                )
            "
        );

        DB::update(
            "
                UPDATE referrals
                SET status=16
                WHERE $where AND referrals.status<16 AND referrals.referral_id IN (
                    SELECT referrals.referral_id
                    FROM referral_items, referrals
                    WHERE $where AND referral_items.status=21 AND (referral_items.referral_id=referrals.referral_id AND referral_items.zone_id=referrals.zone_id)
                    GROUP BY referral_items.referral_id, referral_items.zone_id
                    HAVING SUM(referral_items.ready)>=SUM(referral_items.quantity)
                )
            "
        );
    }

    public static function delete_referral($referral_id, $zone_id) {

        DB::delete(
            "
                DELETE referrals, referral_items
                FROM referrals
                LEFT JOIN referral_items ON referrals.referral_id=referral_items.referral_id AND referrals.zone_id=referral_items.zone_id
                WHERE referrals.referral_id=$referral_id AND referrals.zone_id='$zone_id'
            "
        );

        DB::delete(
            "
                DELETE FROM routes
                WHERE route_id IN (
                    SELECT route_id
                    FROM route_referrals
                    WHERE referral_id=$referral_id AND zone_id='$zone_id'
                )
            "
        );

        DB::delete(
            "
                DELETE FROM route_referrals
                WHERE referral_id=$referral_id AND zone_id='$zone_id'
            "
        );
    }

    public static function get_extraction_workers_by_referral($referral_id, $zone_id) {

        return DB::select(
            "
                SELECT
                    referral_items.product_id,
                    GROUP_CONCAT(DISTINCT(user_data.name) SEPARATOR ', ') AS name
                FROM referral_items
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id AND referrals.zone_id=referral_items.zone_id
                LEFT JOIN extraction_products ON extraction_products.product_id=referral_items.product_id
                LEFT JOIN extraction_tasks ON extraction_tasks.extraction_id=extraction_products.extraction_id AND DATE(extraction_tasks.start_time)=referrals.referral_date
                LEFT JOIN extraction_workers ON extraction_workers.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE referrals.referral_id=$referral_id AND referrals.zone_id='$zone_id'
                GROUP BY referral_items.product_id
            ",
            $mode='KEYVALUE'
        );
    }

    public static function get_pending_items($filter=null) {

        $where = "1";
        $order = "referrals.status DESC, referrals.referral_id";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'CL01':
                    $where .= "
                        AND (
                            clients.client_id=".$filter['client_id']."
                            AND
                            clients.zone_id='".$filter['zone_id']."'
                        )
                    ";
                break;

                case 'VD01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;

                case 'PV01':
                    $where .= "
                        AND referrals.zone_id='.'
                    ";
                break;

                /*case 'PR01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referral_date='".$filter['referral_date']."'";
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referral_date<='".$filter['referral_date_end']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    referral_items.referral_type, referral_items.referral_id, referral_items.zone_id,
                    referrals.referral_date,
                    products.product_id, products.product_description,
                    referral_items.section, referral_items.details,
                    referral_items.quantity, referral_items.ready, IFNULL(referral_items.received, '.') AS received, referral_items.invoiced,
                    referral_items.status
                FROM referral_items
                LEFT JOIN referrals ON  referrals.referral_type=referral_items.referral_type AND
                                        referrals.referral_id=referral_items.referral_id AND
                                        TRIM(referrals.zone_id)=TRIM(referral_items.zone_id)
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN products ON products.product_id=referral_items.product_id
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_referral($referral_type, $referral_id, $zone_id=null) {

        $where = "referrals.referral_type='$referral_type' AND referrals.referral_id=$referral_id";

        if ($zone_id!=null) {
            $where .= " AND referrals.zone_id='$zone_id'";
        }

        return DB::select(
            "
                SELECT
                    referrals.referral_type, referrals.referral_id, referrals.zone_id,
                    referrals.referral_date, referrals.creation_date, referrals.filename,
                    clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    SUM(referral_items.ready*referral_items.current_price) AS value_ready,
                    SUM(referral_items.quantity*referral_items.current_price) AS value_total,
                    GROUP_CONCAT(
                        CONCAT(
                            referral_items.product_id, '|',
                            products.product_description, '|',
                            referral_items.section, '|',
                            referral_items.details, '|',
                            referral_items.quantity, '|',
                            referral_items.extracting, '|',
                            referral_items.ready, '|',
                            IFNULL(referral_items.received, ''), '|',
                            (referral_items.current_price*referral_items.quantity), '|',
                            referral_items.status
                        )
                        SEPARATOR '!'
                    ) AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN referral_items ON referral_items.referral_type=referrals.referral_type AND
                                            referral_items.referral_id=referrals.referral_id AND
                                            TRIM(referral_items.zone_id)=TRIM(referrals.zone_id)
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referral_items.referral_type, referral_items.referral_id, referral_items.zone_id
            "
        );
    }

    public static function get_referrals($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "referrals.status DESC, referrals.referral_id";

        self::update_referral_status($filter);

        return DB::select(
            "
                SELECT
                    referrals.referral_type, referrals.referral_id, referrals.zone_id,
                    referrals.referral_date, referrals.creation_date, referrals.filename,
                    clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    SUM(referral_items.ready*referral_items.current_price) AS value_ready,
                    SUM(referral_items.quantity*referral_items.current_price) AS value_total,
                    GROUP_CONCAT(
                        CONCAT(
                            referral_items.product_id, '|',
                            products.product_description, '|',
                            referral_items.section, '|',
                            referral_items.details, '|',
                            referral_items.quantity, '|',
                            referral_items.extracting, '|',
                            referral_items.ready, '|',
                            IFNULL(referral_items.received, ''), '|',
                            (referral_items.current_price*referral_items.quantity), '|',
                            referral_items.status
                        )
                        SEPARATOR '!'
                    ) AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND TRIM(clients.zone_id)=TRIM(referrals.zone_id)
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN referral_items ON referral_items.referral_type=referrals.referral_type AND
                                            referral_items.referral_id=referrals.referral_id AND
                                            TRIM(referral_items.zone_id)=TRIM(referrals.zone_id)
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referrals.referral_id, referrals.zone_id, clients.client_id
                ORDER BY $order
            "
        );
    }

    public static function get_pdvreferrals($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "referrals.status DESC, referrals.referral_id";

        return DB::select(
            "
                SELECT
                    referrals.referral_type, referrals.referral_id, referrals.zone_id, referrals.creation_date, referrals.filename,
                    clients.client_name, clients.address, clients.phone, clients.route_order, clients.subzone,
                    zones.zone_name,
                    SUM(referral_items.ready*referral_items.current_price) AS value_ready,
                    SUM(referral_items.quantity*referral_items.current_price) AS value_total,
                    GROUP_CONCAT(
                        CONCAT(
                            referral_items.product_id, '|',
                            products.product_description, '|',
                            referral_items.details, '|',
                            referral_items.quantity, '|',
                            IFNULL(partials.dispatched, 0), '|',
                            IFNULL(partials.received, 0), '|',
                            IFNULL(partials.amended, 0), '|',
                            (referral_items.current_price*referral_items.quantity), '|',
                            referral_items.status
                        )
                        ORDER BY products.product_description
                        SEPARATOR '!'
                    ) AS items,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN referral_items ON
                    referral_items.referral_type=referrals.referral_type AND
                    referral_items.referral_id=referrals.referral_id AND
                    TRIM(referral_items.zone_id)=TRIM(referrals.zone_id)

                LEFT JOIN (
                    SELECT
                        referral_type, referral_id,
                        product_id, details,
                        SUM(quantity) AS dispatched, SUM(received) AS received, SUM(amended) AS amended
                    FROM referral_partial_items
                    GROUP BY referral_type, referral_id, product_id, details
                ) AS partials ON    partials.referral_type=referral_items.referral_type AND
                                    partials.referral_id=referral_items.referral_id AND
                                    partials.product_id=referral_items.product_id AND
                                    partials.details=referral_items.details

                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referrals.referral_type, referrals.referral_id
                ORDER BY $order
            "
        );
    }

    public static function get_referral_items($filter=null) {

        $where = "1";
        $having = "";
        $order_by = 'referral_items.section ASC, products.product_description ASC';

        if ($filter!=null) {

            if (isset($filter['sections'])) {
                if (in_array('DDM', $filter['sections'])) {
                    return array(
                        array(
                            'details'=>'',
                            'quantity'=>'1',
                            'extracting'=>'0',
                            'ready'=>'0',
                            'product_id'=>'1',
                            'product_description'=>'DESCARGUE DE MATERIAL',
                            'section'=>'DDM'
                        )
                    );
                }
                if (in_array('JDT', $filter['sections'])) {
                    return array(
                        array(
                            'details'=>'',
                            'quantity'=>'1',
                            'extracting'=>'0',
                            'ready'=>'0',
                            'product_id'=>'2',
                            'product_description'=>'JEFE DE TURNO',
                            'section'=>'JDT'
                        )
                    );
                }
                if (in_array('LDM', $filter['sections'])) {
                    return array(
                        array(
                            'details'=>'',
                            'quantity'=>'1',
                            'extracting'=>'0',
                            'ready'=>'0',
                            'product_id'=>'3',
                            'product_description'=>'LABORES DE MANTENIMIENTO',
                            'section'=>'LDM'
                        )
                    );
                }
            }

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
            if (isset($filter['section']) && $filter['section']!=='') {
                $where .= " AND TRIM(products.section)='".$filter['section']."'";
            }
            if (isset($filter['sections']) && $filter['sections']!==null) {
                $where .= " AND TRIM(products.section) IN ('".implode("', '", $filter['sections'])."')";
            }
            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referrals.referral_date='".$filter['referral_date']."'";
            }

            if (isset($filter['referral_type']) && is_array($filter['referral_type'])) {
                $where .= " AND referrals.referral_type IN ('".implode("', '", $filter['referral_type'])."')";
            }

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referrals.referral_date<='".$filter['referral_date_end']."'";
            }

            if (isset($filter['no_pending']) && $filter['no_pending']!==false) {
                $having = "HAVING (SUM(referral_items.quantity)-SUM(referral_items.extracting))>0";
            }
        }

        return DB::select(
            "
                SELECT
                    referral_items.details, referral_items.status,
                    SUM(referral_items.quantity) AS quantity,
                    SUM(referral_items.extracting) AS extracting,
                    SUM(referral_items.ready) AS ready,
                    SUM(IFNULL(referral_items.received, 0)) AS received,
                    products.product_id, products.product_description, TRIM(products.section) AS section
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN referrals ON referrals.referral_id=referral_items.referral_id AND referrals.zone_id=referral_items.zone_id
                WHERE $where
                GROUP BY referral_items.product_id, referral_items.details
                $having
                ORDER BY $order_by
            "
        );
    }

    public static function insert_read_marks($user_id, $comment_ids) {

        $inserts = [];
        if ($comment_ids!=null) {
            foreach ($comment_ids as $comment_id) {
                $inserts[] = "($comment_id, $user_id, NOW())";
            }
            DB::insert(
                "
                    INSERT IGNORE INTO referral_comment_views (comment_id, user_id, view_date)
                    VALUES ".implode(',', $inserts)."
                "
            );
        }
    }

    public static function get_comments_by_referral($referral_id, $zone_id) {

        return DB::select(
            "
                SELECT
                    referral_comments.comment_id, referral_comments.comment, referral_comments.creation_date,
                    GROUP_CONCAT(DISTINCT(CONCAT(referral_comment_views.view_date, '|', viewed_by.user_id, '|', viewed_by.username)) SEPARATOR ';') AS views,
                    user_accounts.user_id, user_accounts.username,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referral_comments
                LEFT JOIN referral_comment_views ON referral_comment_views.comment_id=referral_comments.comment_id
                LEFT JOIN user_accounts AS viewed_by ON viewed_by.user_id=referral_comment_views.user_id
                LEFT JOIN user_accounts ON user_accounts.user_id=referral_comments.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=referral_comments.status
                WHERE referral_comments.referral_id=$referral_id AND referral_comments.zone_id='$zone_id'
                GROUP BY referral_comments.comment_id
            "
        );
    }

    public static function get_comments_resume($filter) {

        $where = "referral_comments.status=3";

        if (isset($filter['id'])) { $filter['user_id'] = $filter['id']; }
        if (isset($filter['role'])) { $filter['user_role'] = $filter['role']; }

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                        AND referral_comments.created_by!=".$filter['user_id']."
                    ";
                break;

                case 'AD01':
                    $where .= "
                        AND referral_comments.created_by!=".$filter['user_id']."
                    ";
                break;

                case 'DP01':
                    $where .= "
                        AND referral_comments.created_by!=".$filter['user_id']."
                    ";
                break;

                case 'PR01':
                    $where .= "
                        AND (
                            referral_comments.created_by!=".$filter['user_id']."
                            OR
                            zones.salesman=".$filter['user_id']."
                        )
                    ";
                break;

                case 'AX01':
                    $where .= "
                        AND referral_comments.created_by!=".$filter['user_id']."
                    ";
                break;

                case 'CL01':
                    $where .= "
                        AND (
                            referrals.client_id=".$filter['client_id']."
                            AND
                            referrals.zone_id='".$filter['zone_id']."'
                            AND
                            referral_comments.created_by!=".$filter['user_id']."
                        )
                    ";
                break;

                default:
                    $where .= "
                        AND false
                    ";
            }
        }

        return DB::select(
            "
                SELECT
                    referrals.referral_date,
                    referral_comments.referral_id, referral_comments.zone_id,
                    COUNT(referral_comment_views.comment_id) AS viewed,
                    COUNT(referral_comments.comment_id) AS messages,
                    IFNULL(clients.alt_name, clients.client_name) AS client_name,
                    user_data.name AS worker_name,
                    routes.plate, routes.driver
                FROM referral_comments
                LEFT JOIN referral_comment_views ON referral_comment_views.comment_id=referral_comments.comment_id AND referral_comment_views.user_id=".$filter['user_id']."
                LEFT JOIN referrals ON referrals.referral_id=referral_comments.referral_id AND referrals.zone_id=referral_comments.zone_id
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN extraction_tasks ON DATE(extraction_tasks.start_time)=referrals.referral_date AND extraction_tasks.section_id='JDT'
                LEFT JOIN extraction_workers ON extraction_workers.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN route_referrals ON route_referrals.referral_id=referrals.referral_id AND route_referrals.zone_id=referrals.zone_id
                LEFT JOIN routes ON routes.route_id=route_referrals.route_id
                LEFT JOIN zones ON referral_comments.zone_id=zones.zone_id
                WHERE $where
                GROUP BY referral_comments.referral_id, referral_comments.zone_id
            "
        );
    }

    public static function get_all_comments($filter) {

        $where = "1";
        $order = "status_descriptions.status DESC, referrals.referral_date ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'AD01':
                    $where .= "
                    ";
                break;

                case 'AX01':
                    $where .= "
                    ";
                break;

                case 'CL01':
                    $where .= "
                        AND (
                            referrals.client_id=".$filter['client_id']."
                            AND
                            referrals.zone_id='".$filter['zone_id']."'
                            AND
                            referral_comments.created_by!=".$filter['user_id']."
                        )
                    ";
                break;

                case 'VD01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;

                case 'PR01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;

                default:
                    $where .= "
                        AND false
                    ";
            }
        }

        return DB::select(
            "
                SELECT
                    referrals.referral_date,
                    referral_comments.referral_id, referral_comments.zone_id,
                    COUNT(referral_comments.comment_id) AS messages,
                    GROUP_CONCAT(DISTINCT(responsible) SEPARATOR ',') AS responsible,
                    IFNULL(clients.alt_name, clients.client_name) AS client_name,
                    user_data.name AS worker_name,
                    routes.plate, routes.driver,
                    MAX(referral_comments.status) AS status,
                    status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM referral_comments
                LEFT JOIN referrals ON referrals.referral_id=referral_comments.referral_id AND referrals.zone_id=referral_comments.zone_id
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND clients.zone_id=referrals.zone_id
                LEFT JOIN extraction_tasks ON DATE(extraction_tasks.start_time)=referrals.referral_date AND extraction_tasks.section_id='JDT'
                LEFT JOIN extraction_workers ON extraction_workers.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN route_referrals ON route_referrals.referral_id=referrals.referral_id AND route_referrals.zone_id=referrals.zone_id
                LEFT JOIN routes ON routes.route_id=route_referrals.route_id
                LEFT JOIN zones ON referral_comments.zone_id=zones.zone_id
                LEFT JOIN status_descriptions ON status_descriptions.status=referral_comments.status
                WHERE $where
                GROUP BY referral_comments.referral_id, referral_comments.zone_id
                ORDER BY $order
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'CL01':
                    $where .= "
                        AND (
                            clients.client_id=".$filter['client_id']."
                            AND
                            clients.zone_id='".$filter['zone_id']."'
                        )
                    ";
                break;

                case 'VD01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;

                case 'PV01':
                    $where .= "
                        AND referrals.zone_id='.'
                    ";
                break;

                /*case 'PR01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['referral_date']) && $filter['referral_date']!=='') {
                $where .= " AND referral_date='".$filter['referral_date']."'";
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referral_date<='".$filter['referral_date_end']."'";
            }
            if (isset($filter['referral_type']) && is_array($filter['referral_type'])) {
                $where .= " AND referrals.referral_type IN ('".implode("', '", $filter['referral_type'])."')";
            }
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= " AND LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'";
            }
            if (isset($filter['client']) && $filter['client']!=='') {
                $where .= "
                    AND (
                        clients.client_id LIKE '%".$filter['client']."%' OR
                        LOWER(clients.client_name) LIKE '%".strtolower($filter['client'])."%'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND referrals.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['not_routed']) && $filter['not_routed']!==null) {
                $where .= "
                    AND (referrals.referral_id, referrals.zone_id) NOT IN (
                        SELECT referral_id, zone_id
                        FROM route_referrals, routes
                        WHERE route_referrals.route_id=routes.route_id AND routes.dispatch_date>='".$filter['referral_date_ini']."'
                    )
                ";
            }

            //Prioritary
            if (isset($filter['referral']) && $filter['referral']!=='') {
                $where = "
                    referrals.referral_id LIKE '".trim($filter['referral'])."'
                ";
            }

            //Order
            if (isset($filter['order_by']) && $filter['order_by']!==null) {
                $order = $filter['order_by'];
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
                    COUNT(DISTINCT(CONCAT(referrals.referral_id, referrals.referral_id))) AS quantity
                FROM referrals
                LEFT JOIN clients ON clients.client_id=referrals.client_id AND TRIM(clients.zone_id)=TRIM(referrals.zone_id)
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN referral_items ON referral_items.referral_type=referrals.referral_type AND
                                            referral_items.referral_id=referrals.referral_id AND
                                            TRIM(referral_items.zone_id)=TRIM(referrals.zone_id)
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN status_descriptions ON referrals.status=status_descriptions.status
                WHERE $where
                GROUP BY referrals.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['referral_date_ini']    = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini']    : date('Y-m-d');
        $filter['referral_date_end']    = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end']    : date('Y-m-d');
        $filter['referral']             = isset($session[$path]['filter']['referral'])          ? $session[$path]['filter']['referral']             : '';
        $filter['client']               = isset($session[$path]['filter']['client'])            ? $session[$path]['filter']['client']               : '';
        $filter['zone']                 = isset($session[$path]['filter']['zone'])              ? $session[$path]['filter']['zone']                 : '';
        $filter['status']               = isset($session[$path]['filter']['status'])            ? $session[$path]['filter']['status']               : [13, 14, 15, 16];

        return $filter;
    }
}
?>