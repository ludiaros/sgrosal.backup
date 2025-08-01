<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class CashboxModel {

    public static function add_movement($created_by, $parent_id, $movement_date, $worker_id, $cashbox_id, $bank_id, $reference_type, $reference_id, $department_id, $cash_reg_id, $as_note, $movements) {

        $creation_date = date("Y-m-d H:i:s");

        $results = [];

        foreach ($movements as $movement) {

            $uuid = uniqid('RO');
            $type_id = $movement['type_id'];
            $category_id = $movement['category_id'];
            $accounts = $movement['accounts'] ?? '';
            $quantity = $movement['quantity'];
            $details = $movement['details'];

            if ($category_id==1 && $parent_id==null) {
                $parent = self::insert_movement($created_by, $uuid, $movement_date, $parent_id, $cashbox_id, $bank_id, $reference_type, $reference_id, $quantity, $as_note, $worker_id, $type_id, 28, $accounts, $department_id, $cash_reg_id, $details, $creation_date);
                self::insert_movement($created_by, $uuid, $movement_date, $parent[0]['movement_id'], $cashbox_id, $bank_id, $reference_type, $reference_id, $quantity, $as_note, $worker_id, $type_id, $category_id, $accounts, $department_id, $cash_reg_id, $details, $creation_date);
                //$category_id = 28;
            }
            elseif ($category_id==35 && $parent_id==null) {
                $parent = self::insert_movement($created_by, $uuid, $movement_date, $parent_id, $cashbox_id, $bank_id, $reference_type, $reference_id, $quantity, $as_note, $worker_id, $type_id, 42, $accounts, $department_id, $cash_reg_id, $details, $creation_date);
                self::insert_movement($created_by, $uuid, $movement_date, $parent[0]['movement_id'], $cashbox_id, $bank_id, $reference_type, $reference_id, $quantity, $as_note, $worker_id, $type_id, $category_id, $accounts, $department_id, $cash_reg_id, $details, $creation_date);
                //$category_id = 28;
            }
            else {
                self::insert_movement($created_by, $uuid, $movement_date, $parent_id, $cashbox_id, $bank_id, $reference_type, $reference_id, $quantity, $as_note, $worker_id, $type_id, $category_id, $accounts, $department_id, $cash_reg_id, $details, $creation_date);
            }

            if ($parent_id!=null) {
                //self::update_movement_status($parent_id);
            }
            $results[] = DB::select(
                "
                    SELECT
                        movements.movement_id, movements.movement_date, movements.uuid,
                        cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                        bank_accounts.bank_id, bank_accounts.bank_name,
                        movement_types.type_id, movement_types.type_description,
                        movement_categories.category_id, movement_categories.category_description,
                        IF(movements.accounts!='', movements.accounts, movement_categories.accounts) AS accounts,
                        movements.details,
                        user_data.document_type, user_data.document_number, user_data.phone, user_data.name AS requested_by,
                        departments.department_id, departments.department_name,
                        movements.reference_type, movements.reference_id, movements.income, movements.outcome,
                        created.username AS created_by, movements.creation_date,
                        updated.username AS updated_by, movements.update_date
                    FROM
                        movements
                    LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=movements.cashbox_id
                    LEFT JOIN bank_accounts ON bank_accounts.bank_id=movements.bank_id
                    LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                    LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                    LEFT JOIN departments ON departments.department_id=movements.department_id
                    LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                    LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                    LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                    WHERE movements.uuid='$uuid' AND movement_categories.category_id=$category_id
                "
            )[0] ?? [];
        }
        return $results;
    }

    private static function insert_movement($created_by, $uuid, $movement_date, $parent_id, $cashbox_id, $bank_id, $reference_type, $reference_id, $quantity, $as_note, $worker_id, $type_id, $category_id, $accounts, $department_id, $cash_reg_id, $details, $creation_date) {

        $return = DB::insert(
            "
                INSERT INTO movements (
                    movement_date,
                    parent_id,
                    cashbox_id,
                    bank_id,
                    type_id,
                    category_id,
                    accounts,
                    details,
                    requested_by,
                    department_id,
                    cash_reg_id,
                    reference_type,
                    reference_id,
                    income,
                    outcome,
                    paid,
                    as_note,
                    uuid,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$movement_date',
                    ".($parent_id==null ? 'NULL' : $parent_id).",
                    $cashbox_id,
                    ".($category_id==37 && $bank_id!='' ? "'$bank_id'" : "NULL").",
                    $type_id,
                    ".$category_id.",
                    '".$accounts."',
                    '".htmlentities($details)."',
                    $worker_id,
                    $department_id,
                    ".($department_id==11 && $cash_reg_id!=0 ? "'$cash_reg_id'" : "NULL").",
                    ".($reference_type!='' ? "'$reference_type'" : "NULL").",
                    ".($reference_id!='' ? "'$reference_id'" : "NULL").",
                    (SELECT IF(($category_id!=23 AND modifier=1) OR ($category_id=23 AND $quantity>0), ABS($quantity), 0) FROM movement_categories WHERE category_id=$category_id),
                    (SELECT IF(($category_id!=23 AND modifier=-1) OR ($category_id=23 AND $quantity<0), ABS($quantity), 0) FROM movement_categories WHERE category_id=$category_id),
                    ".($as_note!=null ? "0" : "(SELECT accountable FROM movement_categories WHERE category_id=$category_id)").",
                    ".($as_note!=null ? 'TRUE' : 'FALSE').",
                    '$uuid',
                    $created_by,
                    '$creation_date',
                    (SELECT IF(".($as_note!=null ? 'TRUE' : 'FALSE').", 121, IFNULL(default_status, 120)) FROM movement_categories WHERE category_id=$category_id)
                )
            "
        );

        if ($return===true) {
            return DB::select(
                "
                    SELECT movement_id
                    FROM movements
                    WHERE
                        movement_date='$movement_date' AND
                        requested_by=$worker_id AND
                        type_id=$type_id AND
                        category_id=$category_id AND
                        department_id=$department_id AND
                        details='".htmlentities($details)."' AND
                        creation_date='$creation_date' AND
                        status=(SELECT IF(".($as_note!=null ? 'TRUE' : 'FALSE').", 121, IFNULL(default_status, 120)) FROM movement_categories WHERE category_id=$category_id)
                "
            );
        }
    }

    public static function add_transfer($created_by, $transfer_date, $cashbox_from, $cashbox_to, $quantity, $details, $reference_type='', $reference_id='') {

        $uuid = uniqid('RO');
        $creation_date = date("Y-m-d H:i:s");

        $transfer = DB::insert(
            "
                INSERT INTO cashbox_transfers (
                    transfer_date,
                    cashbox_from,
                    cashbox_to,
                    quantity,
                    details,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$transfer_date',
                    $cashbox_from,
                    $cashbox_to,
                    $quantity,
                    '".htmlentities($details)."',
                    $created_by,
                    '$creation_date',
                    2
                )

            "
        );

        if ($transfer===true) {
            self::insert_movement($created_by, $uuid, $transfer_date, null, $cashbox_from, '', $reference_type, $reference_id, $quantity, null, 0, 1, 40, '', 2, 0, $details, $creation_date);
            self::insert_movement($created_by, $uuid, $transfer_date, null, $cashbox_to, '', $reference_type, $reference_id, $quantity, null, 0, 1, 41, '', 2, 0, $details, $creation_date);
        }

        return $transfer;
    }

    public static function edit_movement($updated_by, $movement_id, $movement_date, $cashbox_id, $bank_id, $reference_type, $reference_id, $quantity, $as_note, $requested_by, $type_id, $category_id, $department_id, $cash_reg_id, $details) {

        DB::update(
            "
                UPDATE movements
                SET
                    movement_date='$movement_date',
                    cashbox_id='$cashbox_id',
                    bank_id=".($category_id==37 && $bank_id!='' ? "'$bank_id'" : "NULL").",
                    type_id=$type_id,
                    category_id=$category_id,
                    details='".htmlentities($details)."',
                    requested_by=$requested_by,
                    department_id=$department_id,
                    cash_reg_id=".($department_id==11 && $cash_reg_id!=0 ? "'$cash_reg_id'" : "NULL").",
                    reference_type=".($reference_type!='' ? "'$reference_type'" : "NULL").",
                    reference_id=".($reference_id!='' ? "'$reference_id'" : "NULL").",
                    income=(SELECT IF(($category_id!=23 AND modifier=1) OR ($category_id=23 AND $quantity>0), ABS($quantity), 0) FROM movement_categories WHERE category_id=$category_id),
                    outcome=(SELECT IF(($category_id!=23 AND modifier=-1) OR ($category_id=23 AND $quantity<0), ABS($quantity), 0) FROM movement_categories WHERE category_id=$category_id),
                    paid=".($as_note!=null ? "0" : "paid/*(SELECT accountable FROM movement_categories WHERE category_id=$category_id)")."*/,
                    as_note=".($as_note!=null ? 'TRUE' : 'FALSE').",
                    updated_by=$updated_by,
                    update_date=NOW()/*,
                    status=(SELECT default_status FROM movement_categories WHERE category_id=$category_id)*/
                WHERE movement_id=$movement_id
            "
        );

        $movement = DB::select(
            "
                SELECT
                    movements.movement_id, movements.movement_date, movements.uuid,
                    movement_types.type_id, movement_types.type_description,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                    bank_accounts.bank_id, bank_accounts.bank_name,
                    movement_categories.category_id, movement_categories.category_description,
                    IF(movements.accounts!='', movements.accounts, movement_categories.accounts) AS accounts,
                    movements.details,
                    user_data.document_type, user_data.document_number, user_data.phone, user_data.name AS requested_by,
                    departments.department_id, departments.department_name,
                    movements.reference_type, movements.reference_id, movements.income, movements.outcome,
                    created.username AS created_by, movements.creation_date,
                    updated.username AS updated_by, movements.update_date
                FROM
                    movements
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=movements.cashbox_id
                LEFT JOIN bank_accounts ON bank_accounts.bank_id=movements.bank_id
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                WHERE
                    movements.movement_date='$movement_date' AND
                    movements.requested_by=$requested_by AND
                    movement_types.type_id=$type_id AND
                    movement_categories.category_id=$category_id AND
                    departments.department_id=$department_id AND
                    movements.details='".htmlentities($details)."'
            "
        );

        return (isset($movement[0]) ? $movement[0] : null);
    }

    public static function update_pending_movement($updated_by, $movement_id) {

        DB::update(
            "
                UPDATE movements
                SET
                    paid=TRUE,
                    movement_date=DATE(NOW()),
                    updated_by=$updated_by,
                    update_date=NOW(),
                    status=122
                WHERE movement_id=$movement_id
            "
        );
    }

    public static function review_movement($reviewed_by, $movement_id) {

        DB::update(
            "
                UPDATE movements
                SET
                    reviewed_by=$reviewed_by,
                    review_date=NOW(),
                    status=126
                WHERE movement_id=$movement_id
            "
        );
    }

    public static function delete_movement($updated_by, $movement_id) {

        DB::update(
            "
                UPDATE movements
                SET status=123, updated_by=$updated_by, update_date=NOW()
                WHERE movement_id=$movement_id OR parent_id=$movement_id
            "
        );
    }

    public static function update_movement_status($movement_id) {

        $movements = DB::select(
            "
                SELECT
                    movements.movement_id,
                    SUM(IF(movements.parent_id IS NULL, movements.income, 0)) AS income,
                    SUM(IF(movements.paid=TRUE, movements.outcome-IFNULL(linked.total,0), 0)) AS outcome
                FROM movements
                LEFT JOIN (
                    SELECT movements.parent_id, SUM(movements.income)+SUM(movements.outcome) AS total
                    FROM movements
                    WHERE movements.parent_id IS NOT NULL AND movements.status NOT IN (121,123,126,127)
                    GROUP BY movements.parent_id
                ) AS linked ON linked.parent_id=movements.movement_id
                WHERE status=120 AND movement_id=$movement_id
                GROUP BY movements.movement_id
                HAVING income=outcome
            "
        );

        if (is_array($movements) && count($movements)>0) {

            DB::update(
                "
                    UPDATE IGNORE movements
                    SET status=122
                    WHERE movement_id IN (".implode(', ', array_column($movements, 'movement_id')).")
                "
            );
        }
    }

    public static function add_cashbox_invoice($user_id, $movement_id, $invoice_id, $invoice_date, $supplier_id, $supplier_name, $city, $phone, $email, $base_value, $taxes) {

        DB::insert(
            "
                INSERT INTO invoices (invoice_id, invoice_date, supplier_id, supplier_name, city, phone, email, base_value)
                VALUES ('$invoice_id', '$invoice_date', $supplier_id, '".htmlentities($supplier_name)."', '".htmlentities($city)."', '$phone', '$email', $base_value)
            "
        );

        DB::insert(
            "
                INSERT INTO cashbox_invoices(movement_id, invoice_id, created_by, creation_date, status)
                VALUES ($movement_id, '$invoice_id', $user_id, NOW(), 2)
            "
        );

        $inserts = array();
        foreach ($taxes as $tax) {
            if ($tax['value']>0) {
                $inserts[] = "
                    INSERT INTO invoice_taxes (invoice_id, tax_name, subtotal, status)
                    VALUES ('$invoice_id', '".$tax['name']."', '".$tax['value']."', 2)
                ";
            }
        }
        if (count($inserts)>0) {
            DB::insert(implode(';', $inserts));
        }
    }

    public static function json_to_array($movements) {

        return array_map(function($movement) { return json_decode($movement, true); }, $movements);
    }

    public static function sync_allowances($allowances, $department, $type, $category, $details) {

        return array_map(
            function($allowance) use ($department, $type, $category, $details) {
                $allowance = json_decode($allowance, true);
                $i = $allowance['movement_id'];
                return [
                    'movement_id' => $i,
                    'department_id' => $department[$i],
                    'type_id' => $type[$i],
                    'category_id' => $category[$i],
                    'details' => $details[$i]
                ];
            },
            $allowances
        );
    }

    public static function update_allowance_movements($updated_by, $movements) {

        $updates = [];

        foreach ($movements as $movement) {
            $updates[] = "
                UPDATE movements
                SET
                    movement_date='".date('Y-m-d')."',
                    department_id=".$movement['department_id'].",
                    type_id=".$movement['type_id'].",
                    category_id=".$movement['category_id'].",
                    details='".htmlentities($movement['details'])."',
                    updated_by=$updated_by,
                    update_date=NOW(),
                    status=121
                WHERE movement_id=".$movement['movement_id']."
            ";
        }

        DB::update(implode(';', $updates));
    }

    public static function sync_movements($updated_by, $date_end, $cashbox_id, $movements) {

        DB::update(
            "
                UPDATE cashbox_accounts
                SET updated_by=$updated_by, update_date=DATE_ADD('$date_end', INTERVAL 1 DAY)
                WHERE cashbox_id=$cashbox_id
            "
        );

        foreach ($movements as $movement) {
            $movement = json_decode($movement, true);
            switch ($movement['tipo']) {
                case 'TRASLADOS':
                    self::add_transfer(
                        $updated_by,
                        $movement['fecha'],
                        $cashbox_id,
                        3,
                        $movement['mcnvaldebi']-$movement['mcnvalcred'],
                        $movement['docdetalle'],
                        $movement['mcntipodoc'],
                        $movement['mcnnumedoc']
                    );
                    break;
                case 'DATAFONOS':
                    self::add_movement(
                        $updated_by,                //created_by
                        null,                       //parent_id
                        $movement['fecha'],         //movement_date
                        0,                          //worker_id
                        $cashbox_id,                //cashbox_id
                        null,                       //bank_id
                        $movement['mcntipodoc'],    //reference_type
                        $movement['mcnnumedoc'],    //reference_id
                        1,                          //department_id
                        null,                       //cash_reg_id
                        null,                       //as_note
                        [                           //movements
                            [
                                'type_id'=>3,
                                'category_id'=>43,
                                'details'=>$movement['docdetalle'],
                                'quantity'=>$movement['mcnvaldebi']-$movement['mcnvalcred']
                            ]
                        ]
                    );
                    break;
                case 'GASTOS NO FISCALES':
                    self::add_movement(
                        $updated_by,                //created_by
                        null,                       //parent_id
                        $movement['fecha'],         //movement_date
                        0,                          //worker_id
                        $cashbox_id,                //cashbox_id
                        null,                       //bank_id
                        $movement['mcntipodoc'],    //reference_type
                        $movement['mcnnumedoc'],    //reference_id
                        1,                          //department_id
                        null,                       //cash_reg_id
                        null,                       //as_note
                        [                           //movements
                            [
                                'type_id'=>3,
                                'category_id'=>3,
                                'details'=>$movement['docdetalle'],
                                'quantity'=>$movement['mcnvaldebi']-$movement['mcnvalcred']
                            ]
                        ]
                    );
                    break;
                case 'INGRESOS TOTALES':
                    self::add_movement(
                        $updated_by,                //created_by
                        null,                       //parent_id
                        $movement['fecha'],         //movement_date
                        0,                          //worker_id
                        $cashbox_id,                //cashbox_id
                        null,                       //bank_id
                        $movement['mcntipodoc'],    //reference_type
                        $movement['mcnnumedoc'],    //reference_id
                        1,                          //department_id
                        null,                       //cash_reg_id
                        null,                       //as_note
                        [                           //movements
                            [
                                'type_id'=>3,
                                'category_id'=>5,
                                'details'=>$movement['docdetalle'],
                                'quantity'=>$movement['mcnvaldebi']-$movement['mcnvalcred']
                            ]
                        ]
                    );
                    break;
                case 'GASTOS FISCALES':
                    self::add_movement(
                        $updated_by,                //created_by
                        null,                       //parent_id
                        $movement['fecha'],         //movement_date
                        0,                          //worker_id
                        $cashbox_id,                //cashbox_id
                        null,                       //bank_id
                        $movement['mcntipodoc'],    //reference_type
                        $movement['mcnnumedoc'],    //reference_id
                        1,                          //department_id
                        null,                       //cash_reg_id
                        null,                       //as_note
                        [                           //movements
                            [
                                'type_id'=>3,
                                'category_id'=>3,
                                'details'=>$movement['docdetalle'],
                                'quantity'=>$movement['mcnvaldebi']-$movement['mcnvalcred']
                            ]
                        ]
                    );
                    break;
            }
        }
    }


    public static function get_reviewed_allowance($filter) {

        $where = "movements.status=126";

        if ($filter!=null) {

            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "
                    ";
                break;
            }

            if (isset($filter['allowance_date_ini']) && $filter['allowance_date_ini']!='') {
                $where .= " AND movements.movement_date>='".$filter['allowance_date_ini']."'";
            }

            if (isset($filter['allowance_date_end']) && $filter['allowance_date_end']!='') {
                $where .= " AND movements.movement_date<='".$filter['allowance_date_end']."'";
            }

            if (isset($filter['allowance_department_id']) && $filter['allowance_department_id']!='') {
                $where .= " AND movements.department_id=".$filter['allowance_department_id'];
            }

            if (isset($filter['allowance_type_id']) && $filter['allowance_type_id']!='') {
                $where .= " AND movements.type_id=".$filter['allowance_type_id'];
            }

            if (isset($filter['allowance_category_id']) && $filter['allowance_category_id']!='') {
                $where .= " AND movements.category_id=".$filter['allowance_category_id'];
            }
        }

        return DB::select(
            "
                SELECT
                    movements.movement_id, movements.movement_date, movements.uuid, movements.paid,
                    movements.parent_id,
                    movements.reference_type, movements.reference_id,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                    movement_types.type_id, movement_types.type_description,
                    movement_categories.category_id, movement_categories.category_description, movement_categories.accountable,
                    movements.details,
                    movements.income, movements.outcome,
                    user_data.document_type, user_data.document_number, user_data.name AS requested_by, user_data.phone,
                    departments.department_id, departments.department_name, movements.cash_reg_id,
                    created.username AS created_by, movements.creation_date,
                    reviewed.username AS reviewed_by, movements.review_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM movements
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=movements.cashbox_id
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS reviewed ON reviewed.user_id=movements.reviewed_by
                LEFT JOIN status_descriptions ON status_descriptions.status=movements.status
                WHERE $where
            "
        );
    }

    public static function pg_get_movement($reference_type, $reference_id) {

        return PG::query(
            "
                SELECT
                    DATE(mcnfecha) AS movement_date, 3 AS cashbox_id, mcncuenta AS account_id,
                    docvincula AS document_number,
                    ABS(mcnvaldebi-mcnvalcred) AS quantity,
                    mcndetalle AS details
                FROM manager_rosal.mngmcn
                LEFT JOIN manager_rosal.mngdoc ON (docempresa, docclase, docvinkey, doctipo, docnumero)=(mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
                WHERE
                    mcntipodoc='$reference_type' AND
                    mcnnumedoc=$reference_id AND
                    mcncuenta='11050522'
            ",
            'ROSAL'
        );
    }

    public static function pg_get_movements($cashbox_id, $date_end) {

        $account = DB::select(
            "
                SELECT server, m_schema, cost_center, account_id, income, outcome, movements, dataphones, DATE(update_date) AS update_date
                FROM cashbox_accounts
                WHERE cashbox_id=$cashbox_id AND validate=TRUE AND status=2
            "
        );

        if ($account!=null) {

            $server = $account[0]['server'];
            $m_schema = $account[0]['m_schema'];
            $cost_center = $account[0]['cost_center'];
            $account_id = $account[0]['account_id'];
            $date_ini = $account[0]['update_date'];
            $validate_inc = $account[0]['income'];
            $validate_out = $account[0]['outcome'];
            $validate_mov = $account[0]['movements'];
            $validate_dat = $account[0]['dataphones'];

            $income = [];
            $outcome = [];
            $movements = [];
            $dataphones = [];

            if ($validate_inc) {
                $income = PG::query(
                    "
                        SELECT
                            DATE(mngmcn.mcnfecha) AS fecha, '$account_id' AS mcncuenta,
                            NULL AS mcntipodoc, NULL AS mcnnumedoc,
                            '0' AS vincedula,
                            'INGRESOS TOTALES' AS tipo,
                            SUM(mngmcn.mcnvaldebi) AS mcnvaldebi,
                            0 AS mcnvalcred,
                            NULL AS mcnmoduser, NULL AS mcnmodfec, 'INGRESOS TOTALES' AS docdetalle
                        FROM $m_schema.mngmcn
                        WHERE
                            mngmcn.mcncuenta='$account_id' AND
                            mngmcn.mcnnewfec>='$date_ini 00:00:00' AND
                            mngmcn.mcnnewfec<='$date_end 23:59:59' AND
                            mngmcn.mcntipodoc NOT IN ('EJN.', 'EBT', 'ESJ', 'ERC1', 'ERC2', 'ERC3', 'ERC4', 'ERC5', 'GBT', 'GSJ')
                        GROUP BY DATE(mngmcn.mcnfecha)
                        HAVING SUM(mngmcn.mcnvaldebi)>0
                    ",
                    $server
                );
            }

            if ($validate_out) {
                $outcome = PG::query(
                    "
                        SELECT
                        DATE(mngmcn.mcnfecha) AS fecha, '$account_id' AS mcncuenta,
                            NULL AS mcntipodoc, NULL AS mcnnumedoc,
                            '0' AS vincedula,
                            'GASTOS FISCALES' AS tipo,
                            0 AS mcnvaldebi,
                            SUM(mngmcn.mcnvalcred) AS mcnvalcred,
                            NULL AS mcnmoduser, NULL AS mcnmodfec, 'GASTOS FISCALES' AS docdetalle
                        FROM $m_schema.mngmcn
                        WHERE
                            mngmcn.mcncuenta='$account_id' AND
                            mngmcn.mcnnewfec>='$date_ini 00:00:00' AND
                            mngmcn.mcnnewfec<='$date_end 23:59:59' AND
                            mngmcn.mcntipodoc NOT IN ('EJN.', 'EBT', 'ESJ', 'ERC1', 'ERC2', 'ERC3', 'ERC4', 'ERC5', 'GBT', 'GSJ')
                        GROUP BY DATE(mngmcn.mcnfecha)
                        HAVING SUM(mngmcn.mcnvalcred)>0
                    ",
                    $server
                );
            }

            if ($validate_mov) {
                $movements = PG::query(
                    "
                        SELECT
                            mngmcn.mcnfecha AS fecha, mngmcn.mcncuenta,
                            mngmcn.mcntipodoc, mngmcn.mcnnumedoc,
                            vincedula,
                            CASE
                                WHEN mngmcn.mcntipodoc IN ('EJN.', 'EBT', 'ESJ') THEN 'TRASLADOS'
                                WHEN (mngmcn.mcntipodoc IN ('ERC1', 'ERC2', 'ERC3', 'ERC4', 'ERC5') AND mngmcn.mcnvaldebi>0) THEN 'IGNORE'
                                WHEN (mngmcn.mcntipodoc IN ('ERC1', 'ERC2', 'ERC3', 'ERC4', 'ERC5') AND mngmcn.mcnvalcred>0) THEN 'TRASLADOS'
                                WHEN mngmcn.mcntipodoc IN ('GBT', 'GSJ') THEN 'GASTOS NO FISCALES'
                            END AS tipo,
                            mngmcn.mcnvaldebi, mngmcn.mcnvalcred,
                            mngmcn.mcnmoduser, mngmcn.mcnmodfec, docdetalle
                        FROM $m_schema.mngmcn
                        LEFT JOIN $m_schema.mngdoc ON (docempresa, docclase, docvinkey, doctipo, docnumero)=(mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
                        LEFT JOIN $m_schema.mngmcn AS destino ON destino.mcncuenta='839530' AND (destino.mcntipodoc, destino.mcnnumedoc)=(mngmcn.mcntipodoc, mngmcn.mcnnumedoc)
                        LEFT JOIN $m_schema.vinculado ON vincedula=destino.mcnvincula
                        WHERE
                            mngmcn.mcncuenta='$account_id' AND
                            mngmcn.mcnnewfec>='$date_ini 00:00:00' AND
                            mngmcn.mcnnewfec<='$date_end 23:59:59' AND
                            mngmcn.mcntipodoc IN ('EJN.', 'EBT', 'ESJ', 'ERC1', 'ERC2', 'ERC3', 'ERC4', 'ERC5', 'GBT', 'GSJ')
                        ORDER BY fecha
                    ",
                    $server
                );
            }

            if ($validate_dat) {
                $dataphones = PG::query(
                    "
                        SELECT
                            docfecha AS fecha,
                            doctipo AS mcntipodoc, docnumero AS mcnnumedoc,
                            vincedula,
                            'DATAFONOS' AS tipo,
                            docccosto, '$account_id' AS mcncuenta,
                            mcnvaldebi, 0 AS mcnvalcred,
                            docdetalle
                        FROM $m_schema.mngdoc
                        LEFT JOIN $m_schema.mngmcn ON (docempresa, docclase, docvinkey, doctipo, docnumero)=(mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
                        LEFT JOIN $m_schema.vinculado ON docvincula=vincedula
                        LEFT JOIN $m_schema.formapago ON frpcodigo=docforpago
                        WHERE
                            mngmcn.mcncuenta='$account_id' AND
                            mngdoc.docnewfec>='$date_ini 00:00:00' AND
                            mngdoc.docnewfec<='$date_end 23:59:59' AND
                            docforpago IN ('0103', '0303') AND
                            docccosto='$cost_center'
                    ",
                    $server
                );
            }

            return array_merge($income, $outcome, $movements, $dataphones);
        }

        return false;
    }

    public static function get_workers_used($filter) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    DISTINCT(movements.requested_by) AS user_data_id, user_data.document_type, user_data.document_number, user_data.name
                FROM movements
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=movements.status
                WHERE $where
            "
        );
    }

    public static function get_departments_used($filter) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    DISTINCT(movements.department_id) AS department_id, departments.department_name
                FROM movements
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=movements.status
                WHERE $where
            "
        );
    }

    public static function get_accounts($filter) {

        $where = "status=2";
        $order = "priority ASC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND (
                            access_to LIKE '%".$filter['user_role']."%'
                            OR
                            access_to LIKE '%".$filter['user_name']."%'
                        )
                    ";
                    break;
            }

            if (isset($filter['validate']) && $filter['validate']===true) {
                $where .= " AND cashbox_accounts.validate=TRUE";
            }

            if (isset($filter['fund']) && $filter['fund']===true) {
                $where .= " AND cashbox_accounts.fund=TRUE";
            }

            if (isset($filter['order']) && $filter['order']!='') {
                $order = $filter['order'];
            }
        }

        return DB::select(
            "
                SELECT cashbox_id, account_id, account_name, validate
                FROM cashbox_accounts
                WHERE $where
                ORDER BY $order
            "
        );
    }
    public static function get_banks($filter) {

        $where = "status=2";
        $order = "bank_id";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                default:
                    /*$where .= "
                        AND access_to LIKE '%".$filter['user_role']."%'
                    ";*/
                    break;
            }
        }

        return DB::select(
            "
                SELECT bank_id, bank_name
                FROM bank_accounts
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_movement_categories($filter) {

        $where = "1";
        $order = "category_description";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND (
                            movement_categories.access_to LIKE '%".$filter['user_role']."%'
                            OR
                            movement_categories.access_to LIKE '%".$filter['user_name']."%'
                        )
                    ";
                    break;
            }

            if (isset($filter['module']) && $filter['module']!='') {
                $where .= " AND movement_categories.module='".$filter['module']."'";
            }

            if (isset($filter['status']) && count($filter['status'])>0) {
                $where .= " AND movement_categories.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    category_id, category_description, modifier
                FROM movement_categories
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_categories_used($filter) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    DISTINCT(movements.category_id) AS category_id, movement_categories.category_description
                FROM movements
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=movements.status
                WHERE $where
            "
        );
    }

    public static function get_movement_types() {

        $where = "status=2";
        $order = "type_description";

        return DB::select(
            "
                SELECT
                    type_id, type_description
                FROM movement_types
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_cash_regs() {

        return [
            ['cash_reg_id'=>'0', 'cash_reg_name'=>'GENERAL'],
            ['cash_reg_id'=>'1', 'cash_reg_name'=>'1'],
            ['cash_reg_id'=>'2', 'cash_reg_name'=>'2'],
            ['cash_reg_id'=>'3', 'cash_reg_name'=>'3'],
            ['cash_reg_id'=>'4', 'cash_reg_name'=>'4'],
            ['cash_reg_id'=>'5', 'cash_reg_name'=>'5'],
            ['cash_reg_id'=>'PECES', 'cash_reg_name'=>'PECES'],
            ['cash_reg_id'=>'REDES', 'cash_reg_name'=>'REDES']
        ];
    }

    public static function get_invoices($movement_id) {

        $where = "cashbox_invoices.movement_id=$movement_id";
        $order = "invoices.invoice_date DESC";

        return DB::select(
            "
                SELECT
                    invoices.invoice_id, invoices.invoice_date,
                    invoices.supplier_id, invoices.supplier_name,
                    invoices.city, invoices.phone, invoices.email,
                    GROUP_CONCAT(
                        CONCAT(invoice_taxes.tax_name, '|', invoice_taxes.subtotal)
                        SEPARATOR '!'
                    ) AS tax_list,
                    invoices.base_value,
                    (invoices.base_value+IFNULL(SUM(invoice_taxes.subtotal),0)) AS total
                FROM cashbox_invoices
                LEFT JOIN invoices ON invoices.invoice_id=cashbox_invoices.invoice_id
                LEFT JOIN invoice_taxes ON invoice_taxes.invoice_id=invoices.invoice_id AND invoice_taxes.subtotal>0
                WHERE $where
                GROUP BY invoices.invoice_id
                ORDER BY $order
            "
        );
    }

    public static function get_types_used($filter) {

        $where = self::get_filter_query($filter);
        $order = "movement_types.type_description";

        return DB::select(
            "
                SELECT
                    DISTINCT(movements.type_id) AS type_id, movement_types.type_description
                FROM movements
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=movements.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_reference($movement_id) {

        return DB::select(
            "
                SELECT
                    reference.movement_id, reference.movement_date, movement_categories.category_description,
                    user_data.document_number, user_data.name AS requested_by,
                    reference.income, reference.outcome
                FROM movements
                INNER JOIN movements AS reference ON reference.movement_id=movements.parent_id
                LEFT JOIN movement_categories ON movement_categories.category_id=reference.category_id
                LEFT JOIN user_data ON user_data.user_data_id=reference.requested_by
                WHERE movements.movement_id=$movement_id
            "
        );
    }

    public static function get_cashbox($cashbox_id) {

        return DB::select(
            "
                SELECT cashbox_id, account_id, account_name, DATE(update_date) AS update_date
                FROM cashbox_accounts
                WHERE cashbox_id=$cashbox_id
            "
        );
    }

    public static function get_cashbox_balance($cashbox_id, $end_date) {

        return DB::select(
            "
                SELECT
                    SUM(IF(movements.paid>0, movements.income, 0)) AS income,
                    SUM(IF(movements.paid>0, movements.outcome, 0)) AS outcome,
                    SUM(
                        IF(movements.paid>0, movements.income, 0)
                        -
                        IF(movements.paid>0, movements.outcome, 0)
                    ) + IFNULL(SUM(linked.total), 0) AS total
                FROM movements
                LEFT JOIN (
                    SELECT
                        movements.parent_id,
                        SUM(
                            IF(movement_categories.sum_as_income= 1, (movements.income+movements.outcome), 0)
                            -
                            IF(movement_categories.sum_as_income=-1, (movements.income+movements.outcome), 0)
                        ) AS total
                    FROM movements
                    LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                    WHERE
                        movements.parent_id IS NOT NULL AND
                        /*movements.movement_date<'$end_date' AND*/
                        /*movement_categories.accountable=TRUE AND*/
                        movements.category_id!=29 AND
                        movements.status NOT IN (121,123,126,127)
                    GROUP BY movements.parent_id
                ) AS linked ON linked.parent_id=movements.movement_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=movements.cashbox_id
                LEFT JOIN bank_accounts ON bank_accounts.bank_id=movements.bank_id
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                WHERE
                    movements.movement_date<'$end_date' AND
                    movements.cashbox_id=$cashbox_id AND
                    movements.paid=TRUE AND
                    movements.status IN (120,121,122)
            "
        )[0];
    }

    public static function pg_get_cashbox_balance($cashbox_id, $date_end, $quantity) {

        $account = DB::select(
            "
                SELECT server, m_schema, account_id
                FROM cashbox_accounts
                WHERE cashbox_id=$cashbox_id
            "
        );

        $server = $account[0]['server'];
        $m_schema = $account[0]['m_schema'];
        $account_id = $account[0]['account_id'];

        if (is_array($account) && count($account)>0) {

            $balance = PG::query(
                "
                    SELECT
                        $cashbox_id AS cashbox_id,
                        $quantity AS quantity,
                        $account_id AS account,
                        (SUM(mcnvaldebi)-SUM(mcnvalcred))::INTEGER AS balance,
                        (SUM(mcnvaldebi)-SUM(mcnvalcred))-$quantity AS diff,
                        FLOOR(ABS((SUM(mcnvaldebi)-SUM(mcnvalcred))-$quantity)/10000)*10000 AS mindiff,
                        CEIL(ABS((SUM(mcnvaldebi)-SUM(mcnvalcred))-$quantity)/10000)*10000 AS maxdiff
                    FROM $m_schema.mngmcn
                    WHERE mcncuenta='$account_id' AND mcnfecha<='$date_end'
                ",
                $server
            );

            return $balance;
        }
        else {
            return "No se puede consultar el estado";
        }
    }

    public static function log_balance_query($queried_by, $cashbox_id, $date_end, $quantity, $balance) {

        DB::insert(
            "
                INSERT INTO cashbox_queries (cashbox_id, date_end, quantity, expected, queried_by, query_date)
                VALUES ($cashbox_id, '$date_end', $quantity, $balance, $queried_by, NOW())
            "
        );

        return $balance;
    }

    public static function get_movement($movement_id) {

        return DB::select(
            "
                SELECT
                    movements.movement_id, movements.movement_date, movements.uuid,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                    bank_accounts.bank_id, bank_accounts.bank_name,
                    movement_types.type_id, movement_types.type_description,
                    movement_categories.category_id, movement_categories.category_description,
                    movements.reference_type, movements.reference_id,
                    IF(movements.accounts!='', movements.accounts, movement_categories.accounts) AS accounts,
                    movements.details,
                    user_data.user_data_id, user_data.user_data_id AS requested_id, user_data.document_type, user_data.document_number, user_data.phone, user_data.name AS requested_by,
                    departments.department_id, departments.department_name,
                    movements.cash_reg_id,
                    movements.income, movements.outcome,
                    IF(movements.income=0, movements.outcome, movements.income) AS quantity,
                    movements.as_note,
                    created.username AS created_by, movements.creation_date,
                    updated.username AS updated_by, movements.update_date
                FROM movements
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=movements.cashbox_id
                LEFT JOIN bank_accounts ON bank_accounts.bank_id=movements.bank_id
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                WHERE movements.movement_id=$movement_id
            "
        );
    }

    public static function get_movements($filter=null) {

        $where = self::get_filter_query($filter);

        $date_ini = $filter['date_ini'] ?? '';
        $date_end = $filter['date_end'] ?? '';

        $order = $filter['order'] ?? "movements.movement_date DESC, movements.status ASC, movements.movement_id DESC";

        return DB::select(
            "
                SELECT
                    movements.movement_id, movements.movement_date, movements.uuid, movements.paid,
                    movements.parent_id,
                    movements.reference_type, movements.reference_id,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                    bank_accounts.bank_id, bank_accounts.bank_name,
                    movement_types.type_id, movement_types.type_description,
                    movement_categories.category_id, movement_categories.category_description, movement_categories.accountable,
                    IF(movements.accounts!='', movements.accounts, movement_categories.accounts) AS accounts,
                    movements.details,
                    user_data.document_type, user_data.document_number, user_data.name AS requested_by, user_data.phone,
                    departments.department_id, departments.department_name, movements.cash_reg_id,
                    IF(movements.category_id IN (28, 42), SUM(linked.income), movements.income) AS income,
                    IF(movements.category_id IN (28, 42), SUM(linked.outcome), movements.outcome) AS outcome,
                    created.username AS created_by, movements.creation_date,
                    updated.username AS updated_by, movements.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM movements
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=movements.cashbox_id
                LEFT JOIN bank_accounts ON bank_accounts.bank_id=movements.bank_id
                LEFT JOIN (
                    SELECT
                        movements.parent_id,
                        IF(movement_categories.sum_as_income= 1, (movements.income+movements.outcome), 0) AS income,
                        IF(movement_categories.sum_as_income=-1, (movements.income+movements.outcome), 0) AS outcome
                    FROM movements
                    LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                    WHERE
                        movements.parent_id IS NOT NULL AND
                        /*movement_categories.accountable=TRUE AND */
                        ".($date_ini!='' ? "movements.movement_date>='$date_ini' AND " : '')."
                        ".($date_end!='' ? "movements.movement_date<='$date_end' AND " : '')."
                        movements.status NOT IN (121,123,125,126,127)
                    GROUP BY movements.movement_id
                ) AS linked ON linked.parent_id=movements.movement_id
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=movements.status
                WHERE $where
                GROUP BY movements.movement_id
                ORDER BY $order
            "
        );
    }

    public static function get_queries($filter=null) {

        $where = "1";
        $order = "query_date DESC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND (
                            cashbox_accounts.access_to LIKE '%".$filter['user_role']."%'
                            OR
                            cashbox_accounts.access_to LIKE '%".$filter['user_name']."%'
                        )
                    ";
                    break;
            }
        }

        return DB::select(
            "
                SELECT
                    cashbox_queries.cashbox_id,
                    cashbox_queries.date_end,
                    cashbox_accounts.account_id, cashbox_accounts.account_name,
                    cashbox_queries.quantity, cashbox_queries.expected,
                    (cashbox_queries.quantity-cashbox_queries.expected) AS diff,
                    user_accounts.username,
                    cashbox_queries.query_date
                FROM cashbox_queries
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=cashbox_queries.cashbox_id
                LEFT JOIN user_accounts ON user_accounts.user_id=cashbox_queries.queried_by
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_transfers($filter=null) {

        $where = "1";
        $order = "transfer_date DESC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND (
                            cashbox_f.access_to LIKE '%".$filter['user_role']."%'
                            OR
                            cashbox_f.access_to LIKE '%".$filter['user_name']."%'
                            OR
                            cashbox_t.access_to LIKE '%".$filter['user_role']."%'
                            OR
                            cashbox_t.access_to LIKE '%".$filter['user_name']."%'
                        )
                    ";
                    break;
            }

            if (isset($filter['validate']) && $filter['validate']===true) {
                $where .= " AND cashbox_accounts.validate=TRUE";
            }
        }

        return DB::select(
            "
                SELECT
                    cashbox_transfers.transfer_id,
                    cashbox_transfers.transfer_date,
                    cashbox_f.cashbox_id AS cf_id, cashbox_f.account_id AS cf_account, cashbox_f.account_name AS cf_name,
                    cashbox_t.cashbox_id AS ct_id, cashbox_t.account_id AS ct_account, cashbox_t.account_name AS ct_name,
                    cashbox_transfers.quantity, cashbox_transfers.details,
                    cashbox_transfers.created_by, cashbox_transfers.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM cashbox_transfers
                LEFT JOIN cashbox_accounts AS cashbox_f ON cashbox_f.cashbox_id=cashbox_transfers.cashbox_from
                LEFT JOIN cashbox_accounts AS cashbox_t ON cashbox_t.cashbox_id=cashbox_transfers.cashbox_to
                LEFT JOIN status_descriptions ON status_descriptions.status=cashbox_transfers.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_totals($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    SUM(IF(movements.paid>0, movements.income, 0)) AS income,
                    SUM(IF(movements.paid>0, movements.outcome, 0)) AS outcome,
                    SUM(
                        IF(movements.paid>0, movements.income, 0)
                        -
                        IF(movements.paid>0, movements.outcome, 0)
                    ) + IFNULL(SUM(linked.total), 0) AS total
                FROM movements
                LEFT JOIN (
                    SELECT
                        movements.parent_id,
                        SUM(
                            IF(movement_categories.sum_as_income= 1, (movements.income+movements.outcome), 0)
                            -
                            IF(movement_categories.sum_as_income=-1, (movements.income+movements.outcome), 0)
                        ) AS total
                    FROM movements
                    LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                    WHERE
                        movements.parent_id IS NOT NULL AND
                        /*movement_categories.accountable=TRUE AND*/
                        movements.category_id!=29 AND
                        movements.status NOT IN (121,123,125,126,127)
                    GROUP BY movements.parent_id
                ) AS linked ON linked.parent_id=movements.movement_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=movements.cashbox_id
                LEFT JOIN bank_accounts ON bank_accounts.bank_id=movements.bank_id
                LEFT JOIN movement_types ON movement_types.type_id=movements.type_id
                LEFT JOIN movement_categories ON movement_categories.category_id=movements.category_id
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_data ON user_data.user_data_id=movements.requested_by
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                WHERE $where
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                /*case 'AX01':
                    $where .= "
                    ";
                break;

                default:
                    $where .= "
                        AND movements.paid!=0
                    ";
                break;*/
            }

            if (isset($filter['parent_id']) && $filter['parent_id']!='') {
                $where .= " AND movements.parent_id=".$filter['parent_id'];
            }

            if (isset($filter['linked_id']) && $filter['linked_id']!='') {
                $where .= " AND (movements.movement_id=".$filter['linked_id']." OR movements.parent_id=".$filter['linked_id'].")";
            }

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND movements.movement_date>='".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND movements.movement_date<='".$filter['date_end']."'";
            }

            if (isset($filter['keyword']) && $filter['keyword']!='') {
                $where .= "
                    AND (
                        LOWER(movement_categories.category_description) LIKE'%".strtolower($filter['keyword'])."%'
                        OR
                        LOWER(movements.details) LIKE'%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['worker']) && $filter['worker']!='') {
                $where .= "
                    AND (
                        LOWER(user_data.document_number) LIKE'%".strtolower($filter['worker'])."%'
                        OR
                        LOWER(user_data.name) LIKE'%".strtolower($filter['worker'])."%'
                    )
                ";
            }

            if (isset($filter['department']) && $filter['department']!=null && count($filter['department'])>0) {
                $where .= " AND departments.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['type']) && $filter['type']!=null && count($filter['type'])>0) {
                $where .= " AND movement_types.type_id IN (".implode(',', $filter['type']).")";
            }

            if (isset($filter['account']) && $filter['account']!='') {
                $where .= " AND movements.cashbox_id='".trim($filter['account'])."'";
            }

            if (isset($filter['showall']) && $filter['showall']==false) {
                $where .= " AND (
                    movements.paid=TRUE
                ";
                if (isset($filter['includes']) && $filter['includes']!=null && count($filter['includes'])>0) {
                    $where .= " OR movements.movement_id IN (".implode(',', $filter['includes']).")";
                }
                $where .= "
                    )
                ";
            }


            if (isset($filter['status']) && $filter['status']!=null && count($filter['status'])>0) {
                $where .= " AND movements.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['linked_id']    = isset($session[$path]['filter']['linked_id'])     ? $session[$path]['filter']['linked_id']    : '';
        $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [120, 121, 122];
        $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
        $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : date('Y-m-d');
        $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
        $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
        $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : [];
        $filter['type']         = isset($session[$path]['filter']['type'])          ? $session[$path]['filter']['type']         : [];

        if ($filter!=null) {

            switch ($filter['user_role']) {
                case 'devel':
                    $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [126,127];
                    $filter['showall']  = isset($session[$path]['filter']['showall'])   ? $session[$path]['filter']['showall']  : true;
                    break;

                case 'GC01':
                    $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [126,127];
                    $filter['showall']  = isset($session[$path]['filter']['showall'])   ? $session[$path]['filter']['showall']  : true;
                    break;

                default:
                    $filter['showall']  = isset($session[$path]['filter']['showall'])   ? $session[$path]['filter']['showall']  : false;
                    break;
            }
        }

        return $filter;
    }
}
?>