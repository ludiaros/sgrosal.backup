<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class LoansModel {

    private static $days = [
        '1 MONTH'=>30,
        '15 DAY'=>15
    ];

    public static function load_loans_from_file() {

        $data = [];
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time ', '240');
        $file = "files/PRESTAMOS.xlsx";
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
        $spreadsheet = $reader->load($file);
        $worksheet = $spreadsheet->getActiveSheet();

        $highestRow = $worksheet->getHighestRow();

        for ($row=2; $row<=$highestRow; ++$row) {

            $id = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
            $type = $worksheet->getCellByColumnAndRow(1, $row)->getValue();

            $data[$row]['id'] = $id;
            $data[$row]['type'] = $type;
            $data[$row]['date'] = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(2, $row)->getValue())->format('Y-m-d');
            $data[$row]['tdoc'] = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
            $data[$row]['tnum'] = $worksheet->getCellByColumnAndRow(4, $row)->getFormattedValue();
            $data[$row]['worker_id'] = $worksheet->getCellByColumnAndRow(5, $row)->getFormattedValue();
            $data[$row]['debi'] = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
            $data[$row]['cred'] = $worksheet->getCellByColumnAndRow(8, $row)->getValue();
            $data[$row]['details'] = $worksheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
        }

        return $data;
    }
    public static function load_payments_from_file() {

        $data = [];
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time ', '240');
        $file = "files/PAGOS.xlsx";
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
        $spreadsheet = $reader->load($file);
        $worksheet = $spreadsheet->getActiveSheet();

        $highestRow = $worksheet->getHighestRow();

        for ($row=2; $row<=$highestRow; ++$row) {

            $data[$row]['fecha'] = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(1, $row)->getValue())->format('Y-m-d');
            $data[$row]['ultpago'] = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(2, $row)->getValue())->format('Y-m-d');
            $data[$row]['ref'] = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();
            $data[$row]['tdoc'] = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
            $data[$row]['ndoc'] = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
            $data[$row]['worker_id'] = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
            $data[$row]['debi'] = $worksheet->getCellByColumnAndRow(8, $row)->getValue();
            $data[$row]['cred'] = $worksheet->getCellByColumnAndRow(9, $row)->getValue();
            $data[$row]['interes'] = $worksheet->getCellByColumnAndRow(10, $row)->getValue();
            $data[$row]['capital'] = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
            $data[$row]['saldo'] = $worksheet->getCellByColumnAndRow(12, $row)->getValue();
            $data[$row]['detalle'] = $worksheet->getCellByColumnAndRow(13, $row)->getValue();
        }

        return $data;
    }

    public static function add_loan($created_by, $account_id, $loan_date, $start_date, $worker_id, $quantity, $interest, $fees, $fee, $period, $observations) {

        $creation_date = date('Y-m-d H:i:s');
        $start_date = ($start_date!='' ? $start_date : date('Y-m-d', strtotime($period, strtotime($loan_date))));

        $i = (float) $interest / 100;

        $status = DB::insert(
            "
                INSERT INTO loans(
                    account_id,
                    loan_date,
                    start_date,
                    worker_id,
                    quantity,
                    interest,
                    interest_daily,
                    weeks,
                    fees,
                    fee,
                    period,
                    observations,
                    last_extension,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$account_id',
                    '$loan_date',
                    '$start_date',
                    $worker_id,
                    $quantity,
                    $interest,
                    $interest/".self::$days[$period].",
                    " . self::$days[$period] / 7.5 . ",
                    $fees,
                    $fee,
                    '$period',
                    '".htmlentities($observations)."',
                    '$loan_date',
                    $created_by,
                    '$creation_date',
                    160
                )
            "
        );

        if ($status===true) {

            $loan = DB::select(
                "
                    SELECT
                        loans.loan_id,
                        loans.account_id, loans.loan_date, loans.start_date,
                        user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                        user_data.address, user_data.phone,
                        loans.quantity, loans.interest, loans.fees, loans.fee, loans.period,
                        IFNULL(loans.observations, '') AS observations,
                        cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name
                    FROM loans
                    LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                    LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=loans.account_id
                    WHERE loans.loan_date='$loan_date' AND loans.creation_date='$creation_date' AND loans.worker_id=$worker_id AND loans.status=160
                "
            )[0];

            self::add_payment($loan['loan_id'], $loan['loan_date'], $loan['start_date'], $loan['period'], $loan['fee'], $loan['quantity'], 0, $i*$loan['quantity'], $i);

            return $loan;
        }

        return null;
    }

    public static function auto_insert_payment($loan_id) {
        $loan = DB::select(
            "
                SELECT *
                FROM loans
                WHERE loan_id=$loan_id
            "
        )[0]??null;

        $payment = DB::select(
            "
                SELECT *
                FROM loan_payments
                WHERE loan_id=$loan_id
                ORDER BY payment_id DESC, balance ASC
                LIMIT 1
            "
        )[0]??null;

        if ($loan!=null && $payment!=null) {
            if ($payment['balance']>0) {
                $due_date = date('Y-m-d', strtotime($loan['period'], strtotime($payment['due_date'])));
                self::add_payment($loan_id, $payment['payment_date'], $due_date, $loan['period'], $loan['fee'], $payment['balance'], $payment['penalty'], $payment['interest'], $loan['interest']/100);
            }
            else {
                DB::update("UPDATE loans SET status=162 WHERE loan_id=$loan_id");
            }
        }
    }

    public static function add_manual_payment($updated_by, $loan_id, $mng_reference, $last_payment, $due_date, $payment_date, $debt, $expected, $received, $capital, $interest, $balance, $observations) {

        $uuid = uniqid('RO');

        DB::insert(
            "
                INSERT INTO loan_payments (
                    loan_id,
                    mng_reference,
                    last_payment,
                    due_date,
                    payment_date,
                    debt,
                    penalty,
                    expected,
                    received,
                    capital,
                    interest,
                    balance,
                    observations,
                    uuid,
                    updated_by,
                    update_date,
                    status
                )
                VALUES (
                    $loan_id,
                    ".($mng_reference!='' ? $mng_reference : 'NULL').",
                    '$last_payment',
                    '$due_date',
                    '$payment_date',
                    $debt,
                    0,
                    $expected,
                    $received,
                    $capital,
                    $interest,
                    $balance,
                    '$observations',
                    '$uuid',
                    $updated_by,
                    NOW(),
                    167
                )
            "
        );

        $payment = DB::select(
            "
                SELECT
                    loan_payments.payment_id,
                    loans.account_id, loans.loan_id,
                    loan_payments.payment_date, loan_payments.due_date,
                    user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone,
                    loan_payments.received, IFNULL(loan_payments.penalty, 0) AS penalty, loan_payments.interest, loan_payments.balance,
                    IFNULL(loan_payments.observations, '') AS observations,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name
                FROM loan_payments
                LEFT JOIN loans ON loans.loan_id=loan_payments.loan_id
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=loans.account_id
                WHERE loan_payments.uuid='$uuid'
            "
        );

        return $payment[0] ?? null;
    }
    public static function add_payment($loan_id, $payment_date, $due_date, $period, $fee, $quantity, $penalty, $interest, $i) {

        $expected = min(ceil(($quantity*(1+$i))/50) * 50, $fee);

        if ($quantity>0) {
            DB::insert(
                "
                    INSERT INTO loan_payments (
                        loan_id,
                        last_payment,
                        due_date,
                        expected,
                        received,
                        capital,
                        interest,
                        debt,
                        balance,
                        status
                    )
                    VALUES (
                        $loan_id,
                        '$payment_date',
                        IF($penalty>0, DATE_ADD('$payment_date', INTERVAL $period), '$due_date'),
                        $expected,
                        0,
                        0,
                        $quantity * $i,
                        $quantity,
                        $quantity,
                        165
                    )
                "
            );
        }
        else {
            DB::update(
                "
                    UPDATE loans
                    SET status=162
                    WHERE loan_id=$loan_id
                "
            );
        }
    }

    public static function update_payment($updated_by, $payment_id, $loan_id, $payment_date, $received, $observations) {

        $status = DB::update(
            "
                UPDATE loan_payments
                SET
                    payment_date='$payment_date',
                    received=$received,
                    capital=IF($received-(interest+penalty)>=0, $received-(interest+penalty), 0),
                    balance=(debt+interest+penalty)-received,
                    observations='".htmlentities($observations)."',
                    updated_by=$updated_by,
                    update_date=NOW(),
                    status=IF(DATEDIFF('$payment_date', due_date)>5, 166, 167)
                WHERE payment_id=$payment_id
            "
        );

        if ($status) {

            /*DB::update(
                "
                    UPDATE loans
                    SET status=IF(DATEDIFF('$payment_date', due_date)>5, 161, status)
                    WHERE loan_id=$loan_id
                "
            );*/

            $payment = DB::select(
                "
                    SELECT
                        loan_payments.payment_id,
                        loans.account_id, loans.loan_id,
                        loan_payments.payment_date, loan_payments.due_date,
                        user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                        user_data.address, user_data.phone,
                        loan_payments.received, IFNULL(loan_payments.penalty, 0) AS penalty, loan_payments.interest, loan_payments.balance,
                        IFNULL(loan_payments.observations, '') AS observations,
                        cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name
                    FROM loan_payments
                    LEFT JOIN loans ON loans.loan_id=loan_payments.loan_id
                    LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                    LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=loans.account_id
                    WHERE loan_payments.payment_id=$payment_id
                "
            )[0];

            $loan = DB::select(
                "
                    SELECT loan_id, loan_date, worker_id, quantity, interest, fee, period
                    FROM loans
                    WHERE loan_id=$loan_id
                "
            )[0];

            $due_date = date('Y-m-d', strtotime($loan['period'], strtotime($payment['due_date'])));
            self::add_payment($loan_id, $payment['payment_date'], $due_date, $loan['period'], $loan['fee'], $payment['balance'], $payment['penalty'], $payment['interest'], $loan['interest']/100);

            return $payment;
        }

        return null;
    }

    public static function update_payment_status($date_end) {

        DB::update(
            "
                UPDATE loan_payments, loans
                SET
                    loan_payments.interest=GREATEST(
                        CEIL(
                            CEIL((DATEDIFF(LEAST('$date_end', loan_payments.due_date), loan_payments.last_payment) - 5) / 7.5)
                            / loans.weeks * IFNULL(balance,0) * loans.interest/100
                        ),
                        0
                    ),
                    loan_payments.penalty=CEIL(IF(DATEDIFF('$date_end', due_date)>5, (DATEDIFF('$date_end', due_date))*IFNULL(balance,0)*loans.interest_daily/100, 0)),
                    loan_payments.balance=debt-capital,
                    loan_payments.status=IF(DATEDIFF('$date_end', due_date)>5 AND received=0, 166, loan_payments.status),
                    loans.status=IF(DATEDIFF('$date_end', due_date)>5 AND received=0, 161, IF(loans.status=161, 160, loans.status))
                WHERE loan_payments.loan_id=loans.loan_id AND loan_payments.received=0 AND loans.status<162
            "
        );
    }

    public static function update_loan($created_by, $loan_id, $extension_date, $debt, $extension, $interest, $fees, $fee, $period, $observations) {

        DB::insert(
            "
                INSERT INTO loan_extensions (loan_id, extension_date, extra_quantity, balance, observations, created_by, creation_date, status)
                VALUES ($loan_id, '$extension_date', $extension, $debt+$extension, '".htmlentities($observations)."', $created_by, NOW(), 2)
            "
        );

        DB::update(
            "
                UPDATE loans
                SET
                    quantity=quantity+$extension,
                    interest=$interest,
                    interest_daily=$interest/".self::$days[$period].",
                    fee=$fee,
                    period='$period',
                    last_payment='$extension_date'
                WHERE loan_id=$loan_id
            "
        );

        DB::update(
            "
                UPDATE loan_payments, loans
                SET
                    loan_payments.last_payment='$extension_date',
                    loan_payments.due_date=DATE_ADD(DATE(NOW()), INTERVAL $period),
                    loan_payments.debt=debt+$extension,
                    loan_payments.balance=balance+$extension,
                    loans.last_extension='$extension_date'
                WHERE loans.loan_id=$loan_id AND loan_payments.loan_id=loans.loan_id AND loan_payments.received=0
            "
        );

        $loan = DB::select(
            "
                SELECT
                    loans.loan_id, loans.account_id, loans.last_extension AS loan_date,
                    user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone,
                    loans.quantity, loans.interest, loans.fees, loans.fee, loans.period,
                    loans.quantity-SUM(loan_payments.capital) AS balance,
                    loans.observations,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name
                FROM loans
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN loan_payments ON loan_payments.loan_id=loans.loan_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=loans.account_id
                WHERE loans.loan_id=$loan_id
            "
        )[0];

        return $loan;
    }

    public static function update_loan_status($loan_id) {

        $loans = DB::select(
            "
                SELECT
                    loans.loan_id,
                    SUM(IF(loans.parent_id IS NULL, loans.income, 0)) AS income,
                    SUM(IF(loans.paid=TRUE, loans.outcome-IFNULL(linked.total,0), 0)) AS outcome
                FROM loans
                LEFT JOIN (
                    SELECT loans.parent_id, SUM(loans.income)+SUM(loans.outcome) AS total
                    FROM loans
                    WHERE loans.parent_id IS NOT NULL AND loans.status NOT IN (121,123)
                    GROUP BY loans.parent_id
                ) AS linked ON linked.parent_id=loans.loan_id
                WHERE status=120 AND loan_id=$loan_id
                GROUP BY loans.loan_id
                HAVING income=outcome
            "
        );

        $ids = (is_array($loans) ? array_column($loans, 'loan_id') : []);

        if (gettype($loans)=="array") {

            DB::update(
                "
                    UPDATE IGNORE loans
                    SET status=122
                    WHERE loan_id IN (".implode(', ', $ids).")
                "
            );
        }
    }

    public static function get_periods() {

        return [
            '1 MONTH' => ['period_id'=>'1 MONTH', 'period_description'=>'Mensual'],
            '15 DAY' => ['period_id'=>'15 DAY', 'period_description'=>'Quincenal']
        ];
    }

    public static function get_projection($loan) {

        $period = explode(' ', $loan['period']);

        $projection = [
            'loan_date' => $loan['last_extension'],
            'start_date' => $loan['start_date'],
            'document_type' => $loan['document_type'],
            'document_number' => $loan['document_number'],
            'name' => $loan['name'],
            'balance' => $loan['quantity']-$loan['paid'],
            'interest' => $loan['interest'],
            'fees' => ceil($loan['fees']),
            'fee' => $loan['fee']
        ];

        return self::calculate_projection($loan['last_extension'], $period, $loan['quantity'], $loan['interest'], $loan['fee'], $projection);
    }

    public static function get_manual_projection($document_type, $document_number, $name, $due_date, $start_date, $period, $quantity, $interest, $fees, $fee) {

        $period = explode(' ', $period);

        $projection = [
            'loan_date' => $due_date,
            'start_date' => $start_date,
            'document_type' => $document_type,
            'document_number' => $document_number,
            'name' => $name,
            'balance' => $quantity,
            'interest' => $interest,
            'fees' => ceil($fees),
            'fee' => $fee
        ];

        return self::calculate_projection($due_date, $period, $quantity, $interest, $fee, $projection);
    }

    private static function calculate_projection($due_date, $period, $balance, $interest, $fee, $projection) {

        if ($projection['start_date']!='') {
            $weeks = ($period[0]." ".$period[1] == '1 MONTH' ? 4 : 2);

            $fee = min($fee, ceil($balance*(1+($interest/100))/50)*50);

            $due_date = $projection['start_date'];
            $max_date = date_format(date_add(date_create($due_date), date_interval_create_from_date_string("5 DAYS")), 'Y-m-d');

            $days = date_create($projection['loan_date'])->diff(date_create($due_date))->format('%a');
            $months = floor($days / 7.5) / $weeks;

            $interests = $months * $balance * $interest/100;
            $capital = $fee - $interests;
            $balance = $balance - $capital;

            $projection['payments'][] = [
                'due_date'=>$due_date,
                'max_date'=>$max_date,
                'days'=>$days,
                'interests'=>$interests,
                'capital'=>$capital,
                'balance'=>$balance,
                'fee'=>$fee
            ];
        }

        while ($balance>0) {
            $weeks = ($period[0]." ".$period[1] == '1 MONTH' ? 4 : 2);

            $fee = min($fee, ceil($balance*(1+($interest/100))/50)*50);

            $date_ini = date_create($due_date);

            $due_date = date_format(date_add(date_create($due_date), date_interval_create_from_date_string($period[0]." ".$period[1]."S")), 'Y-m-d');
            $max_date = date_format(date_add(date_create($due_date), date_interval_create_from_date_string("5 DAYS")), 'Y-m-d');

            $date_end = date_create($due_date);
            $days = (int) $date_end->diff($date_ini)->format('%a') + 2;
            $days = floor($days / 7.5) *7.5;

            $interests = $balance * $interest/100;
            $capital = $fee - $interests;
            $balance = $balance - $capital;

            $projection['payments'][] = [
                'due_date'=>$due_date,
                'max_date'=>$max_date,
                'days'=>$days,
                'interests'=>$interests,
                'capital'=>$capital,
                'balance'=>$balance,
                'fee'=>$fee
            ];
        }

        return $projection;
    }

    public static function get_loan($loan_id) {

        return DB::select(
            "
                SELECT
                    loans.loan_id, loans.loan_date, loans.start_date,
                    loans.last_extension, loans.last_payment,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone,
                    loans.quantity, loans.interest, loans.fees, loans.fee, loans.period,
                    SUM(loan_payments.capital) AS paid,
                    loans.observations,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name
                FROM loans
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN loan_payments ON loan_payments.loan_id=loans.loan_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=loans.account_id
                LEFT JOIN (
                    SELECT loan_id, MAX(extension_date) AS extension_date
                    FROM loan_extensions
                    GROUP BY loan_id
                ) AS extension ON extension.loan_id=loans.loan_id
                WHERE loans.loan_id=$loan_id
                GROUP BY loans.loan_id
            "
        );
    }

    public static function get_payment($payment_id) {

        return DB::select(
            "
                SELECT
                    loan_payments.payment_id, loan_payments.loan_id,
                    loan_payments.payment_date, loan_payments.due_date,
                    loan_payments.received, loan_payments.penalty, loan_payments.interest, loan_payments.balance,
                    loan_payments.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name
                FROM loan_payments
                LEFT JOIN loans ON loans.loan_id=loan_payments.loan_id
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=loans.account_id
                WHERE loan_payments.payment_id=$payment_id
            "
        );
    }

    public static function get_extension($extension_id) {

        return DB::select(
            "
                SELECT
                    loan_extensions.extension_id, loan_extensions.loan_id,
                    loan_extensions.extension_date,
                    loan_extensions.extra_quantity, loan_extensions.balance,
                    loan_extensions.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name
                FROM loan_extensions
                LEFT JOIN loans ON loans.loan_id=loan_extensions.loan_id
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=loans.account_id
                WHERE loan_extensions.extension_id=$extension_id
            "
        );
    }

    public static function get_loans($filter=null) {

        self::update_payment_status($filter['date_end']);

        $where = self::get_filter_query($filter);
        $order = "loans.loan_date DESC, loans.loan_id DESC";

        $loans = DB::select(
            "
                SELECT
                    loans.loan_id, loans.loan_date, loans.last_extension,
                    user_data.document_type, user_data.document_number, user_data.name,
                    loans.quantity, loans.interest, loans.fees, loans.fee, loans.period, loans.last_payment,
                    last.payment_date, last.expected, last.received,
                    SUM(loan_payments.capital) AS paid,
                    IFNULL(pending.interest, 0) AS interests,
                    IFNULL(pending.penalty, 0) AS penalties,
                    loans.mng_reference,
                    created.username AS created_by, loans.creation_date,
                    loans.observations,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM loans
                LEFT JOIN loan_payments ON loan_payments.loan_id=loans.loan_id
                LEFT JOIN loan_payments AS last ON last.loan_id=loans.loan_id AND last.payment_id=(
                    SELECT MAX(payment_id)
                    FROM loan_payments
                    WHERE received>0 AND loan_payments.loan_id=loans.loan_id
                )
                LEFT JOIN loan_payments AS pending ON pending.loan_id=loans.loan_id AND pending.payment_id=(
                    SELECT MAX(payment_id)
                    FROM loan_payments
                    WHERE received=0 AND loan_payments.loan_id=loans.loan_id
                )
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=loans.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=loans.status
                WHERE $where
                GROUP BY loans.loan_id
                ORDER BY $order
            "
        );

        if ($loans!=null) {
            foreach ($loans as $loan) {
                if ($loan['quantity']-$loan['paid']<=0) {
                    DB::update("UPDATE loans SET status=162 WHERE loan_id=".$loan['loan_id']);
                }
            }
        }
        return $loans;

        /*$updates = [];
        foreach ($loans as $loan) {
            $id = $loan['loan_id'];
            $interest = $loan['interest'];
            $loan_date = $loan['loan_date'];
            $period = $loan['period'];
            $updates[] = "UPDATE loans SET interest_daily=ROUND(interest/IF(period='1 MONTH', 30, 15), 3) WHERE loan_id=$id";
        }
        if (count($updates)>0) {
            DB::update(implode(';', $updates));
        }*/
    }

    public static function get_payments($loan_id, $date_end) {

        self::update_payment_status($date_end);

        $where = "loan_payments.loan_id=$loan_id";
        $order = "loan_payments.status ASC, loan_payments.due_date DESC, loan_payments.balance ASC";

        return DB::select(
            "
                SELECT
                    loan_payments.payment_id,
                    loan_payments.last_payment, loan_payments.due_date, loan_payments.payment_date,
                    loan_payments.expected, loan_payments.received,
                    loan_payments.capital, loan_payments.interest, loan_payments.penalty, loan_payments.balance,
                    CONCAT('+', loans.period) AS period,
                    updated.username AS updated_by, loan_payments.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM loan_payments
                LEFT JOIN loans ON loans.loan_id=loan_payments.loan_id
                LEFT JOIN user_accounts AS updated ON updated.user_id=loan_payments.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=loan_payments.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_extensions($loan_id) {

        $where = "loan_extensions.loan_id=$loan_id";
        $order = "loan_extensions.extension_date DESC";

        return DB::select(
            "
                SELECT
                    loan_extensions.extension_id,
                    loan_extensions.extension_date,
                    loan_extensions.extra_quantity, loan_extensions.balance,
                    loan_extensions.observations,
                    user_accounts.username AS created_by
                FROM loan_extensions
                LEFT JOIN user_accounts ON user_accounts.user_id=loan_extensions.created_by
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_totals($filter=null) {

        $where = self::get_filter_query($filter);

        $totals = DB::select(
            "
                SELECT
                    SUM(quantity) AS quantity,
                    SUM(payments.capital) AS paid,
                    SUM(payments.interests+payments.penalties) AS revenue,
                    SUM(pending.interests+pending.penalties) AS interest
                FROM loans

                LEFT JOIN (
                    SELECT
                        loan_id,
                        SUM(capital) AS capital,
                        SUM(interest) AS interests,
                        SUM(penalty) AS penalties
                    FROM loan_payments
                    GROUP BY loan_id
                ) AS payments ON payments.loan_id=loans.loan_id

                LEFT JOIN (
                    SELECT
                        loan_id,
                        SUM(interest) AS interests,
                        SUM(penalty) AS penalties
                    FROM loan_payments
                    WHERE received=0
                    GROUP BY loan_id
                ) AS pending ON pending.loan_id=loans.loan_id

                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=loans.created_by
                WHERE $where
            "
        );

        if (gettype($totals)=="array") {
            return $totals[0];
        }
        else {
            return ['quantity'=>0, 'paid'=>0, 'utilities'=>0];
        }
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where .= "
                        AND loans.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND loans.loan_date>='".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND loans.loan_date<='".$filter['date_end']."'";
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

            if (isset($filter['account']) && $filter['account']!='') {
                $where .= " AND loans.account_id=".$filter['account'];
            }

            if (isset($filter['status']) && $filter['status']!=null && count($filter['status'])>0) {
                $where .= " AND loans.status IN (".implode(',', $filter['status']).")";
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
                    COUNT(DISTINCT(loans.loan_id)) AS quantity
                FROM loans
                LEFT JOIN loan_payments ON loan_payments.loan_id=loans.loan_id
                LEFT JOIN loan_payments AS last ON last.loan_id=loans.loan_id AND last.payment_id=(
                    SELECT MAX(payment_id)
                    FROM loan_payments
                    WHERE received>0 AND loan_payments.loan_id=loans.loan_id
                )
                LEFT JOIN loan_payments AS pending ON pending.loan_id=loans.loan_id AND pending.payment_id=(
                    SELECT MAX(payment_id)
                    FROM loan_payments
                    WHERE received=0 AND loan_payments.loan_id=loans.loan_id
                )
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=loans.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=loans.status
                WHERE $where
                GROUP BY loans.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
        $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
        $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
        $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
        $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [160, 161];

        return $filter;
    }
}
?>