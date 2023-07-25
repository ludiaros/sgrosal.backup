<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class LoansModel {

    private static $days = [
        '1 MONTH'=>30,
        '15 DAY'=>15
    ];

    public static function add_loan($created_by, $loan_date, $worker_id, $quantity, $interest, $fees, $period) {

        $q = (float) $quantity;
        $i = (float) $interest / 100;
        $f = (float) $fees;

        $fee = ceil(($q * (((1 + $i)**$f)*$i) / (((1 + $i)**$f)-1) / 50)) * 50;

        $status = DB::insert(
            "
                INSERT INTO loans(
                    loan_date,
                    worker_id,
                    quantity,
                    interest,
                    interest_daily,
                    fees,
                    fee,
                    period,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$loan_date',
                    $worker_id,
                    $quantity,
                    $interest,
                    $interest/".self::$days[$period].",
                    $fees,
                    $fee,
                    '$period',
                    $created_by,
                    NOW(),
                    160
                )
            "
        );

        if ($status===true) {

            $loan = DB::select(
                "
                    SELECT loan_id, loan_date, worker_id, quantity, interest, fee, period
                    FROM loans
                    WHERE loan_date='$loan_date' AND worker_id=$worker_id AND status=160
                "
            )[0];

            self::add_payment($loan['loan_id'], $loan['loan_date'], $loan['period'], $loan['fee'], $loan['quantity'], 0, $i*$loan['quantity'], $i);
            return $loan;
        }

        return null;
    }

    public static function add_payment($loan_id, $last_payment, $period, $fee, $quantity, $penalty, $interest, $i) {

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
                        '$last_payment',
                        IF($penalty>0, DATE_ADD(DATE(NOW()), INTERVAL $period), DATE_ADD('$last_payment', INTERVAL $period)),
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

    public static function add_investment($created_by, $investment_date, $worker_id, $category_id, $observations, $quantity) {

        $status = DB::insert(
            "
                INSERT INTO fund_investments(
                    investment_date,
                    worker_id,
                    category_id,
                    observations,
                    income,
                    outcome,
                    revenue,
                    last_update,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$investment_date',
                    $worker_id,
                    $category_id,
                    '".htmlentities($observations)."',
                    (SELECT IF(modifier=1, $quantity, 0) FROM movement_categories WHERE category_id=$category_id),
                    (SELECT IF(modifier=-1, $quantity, 0) FROM movement_categories WHERE category_id=$category_id),
                    0,
                    '$investment_date',
                    $created_by,
                    NOW(),
                    170
                )
            "
        );

        if ($status) {
            return true;
        }
        return null;
    }

    public static function update_payment($updated_by, $payment_id, $loan_id, $payment_date, $received, $observations) {
        DB::set_debug(true);
        $status = DB::update(
            "
                UPDATE loan_payments
                SET
                    payment_date='$payment_date',
                    received=$received,
                    capital=IF($received-(interest+penalty)>=0, $received-(interest+penalty), 0),
                    balance=debt-capital,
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
                    SELECT payment_id, loan_id, due_date, payment_date, debt, penalty, expected, received, capital, interest, balance, observations, updated_by, update_date, status
                    FROM loan_payments
                    WHERE payment_id=$payment_id
                "
            )[0];

            $loan = DB::select(
                "
                    SELECT loan_id, loan_date, worker_id, quantity, interest, fee, period
                    FROM loans
                    WHERE loan_id=$loan_id
                "
            )[0];

            self::add_payment($loan_id, $payment['due_date'], $loan['period'], $loan['fee'], $payment['balance'], $payment['penalty'], $payment['interest'], $loan['interest']/100);
        }

        return null;
    }

    public static function update_payment_status($date_end) {

        return DB::update(
            "
                UPDATE loan_payments, loans
                SET
                    loan_payments.interest=DATEDIFF(LEAST('$date_end', due_date), loan_payments.last_payment)*IFNULL(balance,0)*loans.interest_daily/100,
                    loan_payments.penalty=IF(DATEDIFF('$date_end', due_date)>5, DATEDIFF('$date_end', due_date)*IFNULL(balance,0)*loans.interest_daily/100, 0),
                    loan_payments.balance=debt-capital,
                    loan_payments.status=IF(DATEDIFF('$date_end', due_date)>5 AND received=0, 166, loan_payments.status)
                WHERE loan_payments.loan_id=loans.loan_id AND loan_payments.received=0
            "
        );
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

    public static function update_revenue($start_date, $end_date) {

        //SET @revenue = (SELECT SUM(interest+penalty) FROM loan_payments WHERE received>0 AND (payment_date BETWEEN $start_date AND $end_date));
        //SET @totals = (SELECT SUM(DATEDIFF($end_date, investment_date)) FROM fund_investments WHERE income>0);
    }

    public static function get_periods() {

        return [
            '1 MONTH' => ['period_id'=>'1 MONTH', 'period_description'=>'Mensual'],
            '15 DAY' => ['period_id'=>'15 DAY', 'period_description'=>'Quincenal']
        ];
    }

    public static function get_current_period() {

        return DB::select(
            "
                SELECT
                    distribution_id,
                    date_start,
                    IFNULL(
                        date_end,
                        LEAST(DATE_SUB(DATE(NOW()), INTERVAL 1 DAY), DATE_ADD(date_start, INTERVAL 1 MONTH))
                    ) AS date_end,
                    (SELECT SUM(insurance) FROM fund_distributions) AS insurance
                FROM fund_distributions
                WHERE status=2
            "
        )[0];
    }

    public static function get_active_funds($filter) {

        $where = 'fund_investments.status=170';

        if ($filter!=null) {

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND fund_investments.investment_date<='".$filter['date_end']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    SUM(
                        (
                            DATEDIFF('".$filter['date_end']."', GREATEST(fund_investments.investment_date, '".$filter['date_ini']."'))
                            /
                            DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."')
                        )*IFNULL(fund_investments.income-fund_investments.outcome+fund_investments.revenue, 0)
                    ) AS total,
                    SUM(IFNULL(fund_investments.income-fund_investments.outcome+fund_investments.revenue, 0)) AS nettotal
                FROM fund_investments
                WHERE $where
            "
        )[0];
    }

    public static function get_collected_funds($filter) {

        $where = 'loan_payments.status>165';

        if ($filter!=null) {

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND loan_payments.payment_date>='".$filter['date_ini']."'";
            }
            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND loan_payments.payment_date<='".$filter['date_end']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    IFNULL(0.8*SUM(IFNULL(loan_payments.received-loan_payments.capital, 0)), 0) AS total,
                    IFNULL(0.2*SUM(IFNULL(loan_payments.received-loan_payments.capital, 0)), 0) AS insurance
                FROM loan_payments
                WHERE $where
            "
        )[0];
    }

    public static function get_loan($loan_id) {

        return DB::select(
            "
                SELECT
                    loans.loan_id, loans.loan_date,
                    user_data.document_type, user_data.document_number, user_data.name,
                    loans.quantity, loans.interest, loans.fees, loans.fee, loans.period,
                    loans.observations
                FROM loans
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                WHERE loans.loan_id=$loan_id
            "
        );
    }

    public static function get_loans($filter=null) {

        self::update_payment_status($filter['date_end']);

        $where = self::get_filter_query($filter);
        $order = "loans.status ASC, loans.loan_date DESC, loans.loan_id DESC";

        return DB::select(
            "
                SELECT
                    loans.loan_id, loans.loan_date,
                    user_data.document_type, user_data.document_number, user_data.name,
                    loans.quantity, loans.interest, loans.fees, loans.fee, loans.period, loans.last_payment,
                    last.payment_date, last.expected, last.received,
                    SUM(loan_payments.capital) AS paid,
                    SUM(loan_payments.interest) AS interests,
                    SUM(loan_payments.penalty) AS penalties,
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
                LEFT JOIN user_data ON user_data.document_number=loans.worker_id
                LEFT JOIN user_accounts AS created ON created.user_id=loans.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=loans.status
                WHERE $where
                GROUP BY loans.loan_id
                ORDER BY $order
            "
        );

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

        $where = "loan_id=$loan_id";
        $order = "loan_payments.payment_id DESC";

        return DB::select(
            "
                SELECT
                    payment_id,
                    due_date, payment_date,
                    expected, received, capital, interest, balance, penalty,
                    updated.username AS updated_by, loan_payments.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM loan_payments
                LEFT JOIN user_accounts AS updated ON updated.user_id=loan_payments.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=loan_payments.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_investments($filter) {

        $where = "1";
        $order = "user_data.name ASC, fund_investments.investment_date";

        if ($filter!=null) {

            if (isset($filter['group']) && $filter['group']>0) {

                return DB::select(
                    "
                        SELECT
                            SUM(IF(fund_investments.category_id=26, fund_investments.income, 0)) AS income,
                            SUM(fund_investments.outcome) AS outcome,
                            SUM(IF(fund_investments.category_id=32, fund_investments.income, 0)) AS revenue,
                            user_data.document_type, user_data.document_number, user_data.name
                        FROM fund_investments
                        INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                        WHERE $where
                        GROUP BY fund_investments.worker_id
                        ORDER BY $order
                    "
                );
            }
        }

        return DB::select(
            "
                SELECT
                    fund_investments.investment_id,
                    fund_investments.investment_date, fund_investments.last_update, fund_investments.observations,
                    fund_investments.income, fund_investments.outcome, fund_investments.revenue,
                    user_data.document_type, user_data.document_number, user_data.name,
                    movement_categories.category_id, movement_categories.category_description,
                    created.username AS created_by, fund_investments.creation_date,
                    updated.username AS updated_by, fund_investments.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM fund_investments
                INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                INNER JOIN movement_categories ON movement_categories.category_id=fund_investments.category_id
                LEFT JOIN user_accounts AS created ON created.user_id=fund_investments.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=fund_investments.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=fund_investments.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function add_revenue($updated_by, $investments, $distribution_id, $date_ini, $date_end, $total, $collected, $insurance) {

        $updates = [];

        foreach ($investments as $investment) {

            $investment = json_decode($investment, true);

            $updates[$investment['investment_id']] = "
                UPDATE IGNORE fund_investments
                SET
                    revenue=revenue+".$investment['revenue'].",
                    last_update=DATE(NOW()),
                    updated_by=$updated_by,
                    update_date=NOW()
                WHERE investment_id=".$investment['investment_id']."
            ";
        }

        if (count($updates)>0) {

            $status = DB::update(implode(';', $updates));

            DB::update(
                "
                    UPDATE fund_distributions
                    SET
                        date_end='$date_end',
                        funds=$total,
                        loans=(SELECT SUM(quantity) FROM loans WHERE loan_date>='$date_ini' AND loan_date<='$date_end'),
                        utilities=$collected,
                        insurance=$insurance,
                        updated_by=$updated_by,
                        update_date=NOW(),
                        status=1
                    WHERE distribution_id=$distribution_id
                "
            );
            DB::insert(
                "
                    INSERT INTO fund_distributions (date_start, funds, utilities, insurance, updated_by, update_date, status)
                    VALUES (DATE_ADD('$date_end', INTERVAL 1 DAY), 0, 0, 0, $updated_by, NOW(), 2)
                "
            );
        }
    }

    public static function get_distributions($filter) {

        $where = "fund_distributions.status=1";
        $order = "fund_distributions.distribution_id DESC";

        return DB::select(
            "
                SELECT distribution_id,
                fund_distributions.date_start, fund_distributions.date_end,
                fund_distributions.funds, fund_distributions.loans, fund_distributions.utilities, fund_distributions.insurance,
                updated.username, fund_distributions.update_date,
                status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM fund_distributions
                LEFT JOIN user_accounts AS updated ON updated.user_id=fund_distributions.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=fund_distributions.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_revenue($filter, $total, $collected) {

        $where = "1";
        $order = "fund_investments.investment_id DESC";

        if ($filter!=null) {

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND fund_investments.investment_date<='".$filter['date_end']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    fund_investments.investment_id,
                    fund_investments.investment_date,
                    (
                        DATEDIFF('".$filter['date_end']."', GREATEST(fund_investments.investment_date, '".$filter['date_ini']."'))
                    ) AS days,
                    (
                        DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."')
                    ) AS period,
                    fund_investments.income,
                    fund_investments.outcome,
                    (
                        DATEDIFF('".$filter['date_end']."', GREATEST(fund_investments.investment_date, '".$filter['date_ini']."'))
                        /
                        DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."')
                    )*fund_investments.income/$total AS netpc,
                    fund_investments.income/$total AS fullpc,
                    (
                        DATEDIFF('".$filter['date_end']."', GREATEST(fund_investments.investment_date, '".$filter['date_ini']."'))
                        /
                        DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."')
                    )*$collected*fund_investments.income/$total AS revenue,
                    user_data.document_type, user_data.document_number, user_data.name,
                    movement_categories.category_id, movement_categories.category_description,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM fund_investments
                INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                INNER JOIN movement_categories ON movement_categories.category_id=fund_investments.category_id
                LEFT JOIN status_descriptions ON status_descriptions.status=fund_investments.status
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
                    SUM(payments.interests+payments.penalties) AS revenue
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

            if (isset($filter['status']) && $filter['status']!=null && count($filter['status'])>0) {
                $where .= " AND loans.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }
}
?>
