<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class SavingsModel {

    public static function load_from_file() {

        $data = [];
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time ', '240');
        $file = "files/AGG.xls";
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');
        $spreadsheet = $reader->load($file);
        $worksheet = $spreadsheet->getActiveSheet();

        $highestRow = $worksheet->getHighestRow();

        for ($row=2; $row<=$highestRow; ++$row) {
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

    public static function add_revenue($updated_by, $distribution_id, $date_ini, $date_end, $total, $collected, $insurance) {

        DB::update(
            "
                UPDATE fund_distributions
                SET
                    date_end='$date_end',
                    funds=$total,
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

    public static function add_savings($created_by, $account_id, $investment_date, $worker_id, $category_id, $quantity, $observations, $mng_reference) {

        $creation_date = date('Y-m-d H:i:s');

        $status = DB::insert(
            "
                INSERT INTO fund_investments(
                    mng_reference,
                    account_id,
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
                    ".($mng_reference!='' ? $mng_reference : "NULL").",
                    $account_id,
                    '$investment_date',
                    '$worker_id',
                    $category_id,
                    '".htmlentities($observations)."',
                    (SELECT IF(modifier=1, $quantity, 0) FROM movement_categories WHERE category_id=$category_id),
                    (SELECT IF(modifier=-1, $quantity, 0) FROM movement_categories WHERE category_id=$category_id),
                    0,
                    '$investment_date',
                    $created_by,
                    '$creation_date',
                    170
                )
            "
        );

        if ($status===true) {
            $investment = DB::select(
                "
                    SELECT
                        fund_investments.investment_id,
                        fund_investments.account_id, fund_investments.investment_date, fund_investments.observations,
                        fund_investments.income,
                        total.balance,
                        user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                        cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                        user_data.address, user_data.phone
                    FROM fund_investments
                    INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                    LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=fund_investments.account_id
                    LEFT JOIN (
                        SELECT worker_id, (SUM(income)+SUM(revenue)-SUM(outcome)) AS balance
                        FROM fund_investments
                        WHERE investment_date<='$investment_date'
                        GROUP BY worker_id
                    ) AS total ON total.worker_id=user_data.document_number
                    WHERE
                        fund_investments.investment_date='$investment_date' AND
                        fund_investments.worker_id='$worker_id' AND
                        fund_investments.category_id=$category_id AND
                        fund_investments.observations='".htmlentities($observations)."' AND
                        fund_investments.creation_date='$creation_date'
                "
            )[0];

            return $investment;
        }

        return null;
    }

    public static function update_revenue($created_by, $date_end, $revenue, $insurance) {

        $inserts = [];
        $guarantee = 0;

        foreach ($revenue as $data) {

            $data = json_decode($data, true);

            if (in_array($data['document_number'], ['02', '16357976'])) {
                $guarantee += $data['revenue'];
            }
            else {
                $inserts[] = "
                    ('$date_end', '".$data['document_number']."', 32, 0, 0, ".$data['revenue'].", '$date_end', $created_by, NOW(), 170)
                ";
            }
        }

        if (count($inserts)>0) {

            DB::insert(
                "
                    INSERT INTO fund_investments (investment_date, worker_id, category_id, income, outcome, revenue, last_update, created_by, creation_date, status)
                    VALUES ".implode(',', $inserts)."
                "
            );
            if ($insurance>0) {
                DB::insert(
                    "
                        INSERT INTO fund_investments (investment_date, worker_id, category_id, income, outcome, revenue, created_by, creation_date, status)
                        VALUES (DATE(NOW()), '01', 32, 0, 0, ROUND($insurance), $created_by, NOW(), 170)
                    "
                );
            }
            if ($guarantee>0) {
                DB::insert(
                    "
                        INSERT INTO fund_investments (investment_date, worker_id, category_id, income, outcome, revenue, created_by, creation_date, status)
                        VALUES (DATE(NOW()), '01', 32, 0, 0, ROUND($guarantee), $created_by, NOW(), 170)
                    "
                );
            }
            DB::update(
                "
                    UPDATE fund_investments
                    SET status=172
                    WHERE (income+revenue-outcome)<=0
                "
            );
        }
    }

    public static function withdraw_savings($created_by, $account_id, $withdraw_date, $worker_id, $category_id, $quantity, $observations, $mng_reference) {

        $q = $quantity;
        $update_date = date('Y-m-d H:i:s');

        $investments = DB::select(
            "
                SELECT *
                FROM fund_investments
                WHERE account_id=$account_id AND worker_id='$worker_id' AND (income+revenue-outcome)>0
            "
        );

        $updates = [];
        foreach ($investments as $investment) {
            $outcome = min($investment['income']+$investment['revenue']-$investment['outcome'], $quantity);
            $quantity = $quantity - $outcome;
            if ($outcome>0) {
                $updates[] = "
                    UPDATE fund_investments
                    SET outcome=outcome+$outcome, last_update=DATE(NOW()), updated_by=$created_by, update_date='$update_date'
                    WHERE investment_id=".$investment['investment_id']."
                ";
            }
        }

        if (count($updates)>0) {
            DB::update(
                implode(';', $updates),
                $multi=true
            );
        }

        $status = DB::insert(
            "
                INSERT INTO fund_withdraws (
                    mng_reference,
                    account_id,
                    withdraw_date,
                    worker_id,
                    observations,
                    quantity,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    ".($mng_reference!='' ? $mng_reference : "NULL").",
                    $account_id,
                    '$withdraw_date',
                    '$worker_id',
                    '".htmlentities($observations)."',
                    $q,
                    $created_by,
                    '$update_date',
                    172
                )
            "
        );
        DB::update(
            "
                UPDATE fund_investments
                SET status=172
                WHERE (income+revenue-outcome)<=0
            "
        );

        $withdraw = DB::select(
            "
                SELECT
                    fund_withdraws.withdraw_id,
                    fund_withdraws.account_id, fund_withdraws.withdraw_date, fund_withdraws.observations,
                    fund_withdraws.quantity,
                    total.balance,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                    user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone
                FROM fund_withdraws
                INNER JOIN user_data ON user_data.document_number=fund_withdraws.worker_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=fund_withdraws.account_id
                LEFT JOIN (
                    SELECT worker_id, (SUM(income)+SUM(revenue)-SUM(outcome)) AS balance
                    FROM fund_investments
                    WHERE investment_date<='$withdraw_date'
                    GROUP BY worker_id
                ) AS total ON total.worker_id=user_data.document_number
                WHERE
                    fund_withdraws.withdraw_date='$withdraw_date' AND
                    fund_withdraws.worker_id='$worker_id' AND
                    fund_withdraws.observations='".htmlentities($observations)."' AND
                    fund_withdraws.creation_date='$update_date'
            "
        )[0];

        return $withdraw;
    }

    public static function get_current_period($date_end) {

        return DB::select(
            "
                SELECT
                    distribution_id,
                    date_start, IFNULL(date_end, '$date_end') AS date_end,
                    (SELECT SUM(insurance) FROM fund_distributions) AS insurance
                FROM fund_distributions
                WHERE status=2
            "
        )[0];
    }

    public static function get_active_funds($filter) {

        $where = "fund_investments.worker_id!='01' AND fund_investments.status=170";

        if ($filter!=null) {

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND fund_investments.investment_date<='".$filter['date_end']."'";
            }
            if (isset($filter['account']) && $filter['account']!='') {
                $where .= " AND fund_investments.account_id='".trim($filter['account'])."'";
            }
        }

        //FONDOS SIN RESTRICCIÓN DE DÍAS DEL AHORRO
        $funds = DB::select(
            "
                SELECT
                    SUM(
                        IFNULL(fund_investments.income+fund_investments.revenue-fund_investments.outcome, 0)
                    ) AS total,
                    SUM(IFNULL(fund_investments.income+fund_investments.revenue-fund_investments.outcome, 0)) AS nettotal
                FROM fund_investments
                WHERE $where
            "
        );

        //FONDOS CON RESTRICCIÓN DE DÍAS DEL AHORRO
        /*$funds = DB::select(
            "
                SELECT
                    SUM(
                        (
                            DATEDIFF('".$filter['date_end']."', GREATEST(fund_investments.investment_date, '".$filter['date_ini']."'))
                            /
                            DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."')
                        )*IFNULL(fund_investments.income+fund_investments.revenue-fund_investments.outcome, 0)
                    ) AS total,
                    SUM(IFNULL(fund_investments.income+fund_investments.revenue-fund_investments.outcome, 0)) AS nettotal
                FROM fund_investments
                WHERE $where
            "
        );*/

        if (is_array($funds) && count($funds)>0) {
            return $funds[0];
        }
        return ['total'=>0, 'nettotal'=>0];
    }

    public static function get_collected_funds($filter) {

        $utilities_factor = 1;
        $guarantee_factor = 0.2;

        $where = 'loan_payments.status>165';

        if ($filter!=null) {

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND loan_payments.payment_date>='".$filter['date_ini']."'";
            }
            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND loan_payments.payment_date<='".$filter['date_end']."'";
            }
            if (isset($filter['account']) && $filter['account']!='') {
                $where .= " AND loans.account_id='".trim($filter['account'])."'";
            }
        }

        $collected = DB::select(
            "
                SELECT
                    IFNULL($utilities_factor*SUM(IFNULL(loan_payments.received-loan_payments.capital, 0)), 0) AS total,
                    IFNULL($guarantee_factor*SUM(IFNULL(loan_payments.received-loan_payments.capital, 0)), 0) AS insurance
                FROM loan_payments
                LEFT JOIN loans ON loans.loan_id=loan_payments.loan_id
                WHERE $where
            "
        );
        if (is_array($collected) && count($collected)>0) {
            return $collected[0];
        }
        return ['total'=>0, 'insurance'=>0];
    }

    public static function get_distributions($filter) {

        $where = "fund_distributions.status=1";
        $order = "fund_distributions.distribution_id DESC";

        return DB::select(
            "
                SELECT distribution_id,
                fund_distributions.date_start, fund_distributions.date_end,
                fund_distributions.funds, fund_distributions.utilities, fund_distributions.insurance,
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

        $where = "fund_investments.worker_id!='01' AND (fund_investments.income+fund_investments.revenue-fund_investments.outcome)>0";
        $order = "user_data.name";

        if ($filter!=null) {

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND fund_investments.investment_date<='".$filter['date_end']."'";
            }
            if (isset($filter['account']) && $filter['account']!='') {
                $where .= " AND fund_investments.account_id='".trim($filter['account'])."'";
            }
        }

        // ASIGNACIÓN DE UTLIDADES SIN RESTRICCIÓN DE DÍAS DEL AHORRO
        return DB::select(
            "
                SELECT
                    DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."') AS period,
                    SUM(fund_investments.income+fund_investments.revenue) AS income,
                    SUM(fund_investments.outcome) AS outcome,
                    SUM((fund_investments.income+fund_investments.revenue-fund_investments.outcome)/$total) AS netpc,
                    SUM((fund_investments.income+fund_investments.revenue-fund_investments.outcome)/$total) AS fullpc,
                    ROUND(SUM($collected*(fund_investments.income+fund_investments.revenue-fund_investments.outcome)/$total)) AS revenue,
                    user_data.document_type, user_data.document_number, user_data.name
                FROM fund_investments
                INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                WHERE $where
                GROUP BY user_data.document_number
                ORDER BY $order
            "
        );

        // ASIGNACIÓN DE UTLIDADES CON RESTRICCIÓN DE DÍAS DEL AHORRO
        /*return DB::select(
            "
                SELECT
                    DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."') AS period,
                    SUM(fund_investments.income+fund_investments.revenue) AS income,
                    SUM(fund_investments.outcome) AS outcome,
                    SUM(
                        (
                            DATEDIFF('".$filter['date_end']."', GREATEST(fund_investments.investment_date, '".$filter['date_ini']."'))
                            /
                            DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."')
                        )*(fund_investments.income+fund_investments.revenue-fund_investments.outcome)/$total
                    ) AS netpc,
                    SUM((fund_investments.income+fund_investments.revenue-fund_investments.outcome)/$total) AS fullpc,
                    ROUND(
                        SUM(
                            (
                                DATEDIFF('".$filter['date_end']."', GREATEST(fund_investments.investment_date, '".$filter['date_ini']."'))
                                /
                                DATEDIFF('".$filter['date_end']."', '".$filter['date_ini']."')
                            )*$collected*(fund_investments.income+fund_investments.revenue-fund_investments.outcome)/$total
                        )
                    )AS revenue,
                    user_data.document_type, user_data.document_number, user_data.name
                FROM fund_investments
                INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                WHERE $where
                GROUP BY user_data.document_number
                ORDER BY $order
            "
        );*/
    }

    public static function get_investment($investment_id) {

        return DB::select(
            "
                SELECT
                    fund_investments.investment_id,
                    fund_investments.investment_date, fund_investments.observations,
                    fund_investments.income,
                    total.balance,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_name,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone
                FROM fund_investments
                INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=fund_investments.account_id
                LEFT JOIN (
                    SELECT worker_id, account_id, (SUM(income)+SUM(revenue)-SUM(outcome)) AS balance
                    FROM fund_investments
                    WHERE investment_date<=(SELECT investment_date FROM fund_investments WHERE investment_id=$investment_id)
                    GROUP BY worker_id, account_id
                ) AS total ON total.worker_id=user_data.document_number AND total.account_id=cashbox_accounts.cashbox_id
                WHERE fund_investments.investment_id=$investment_id
            "
        );
    }

    public static function get_withdraw($withdraw_id) {

        return DB::select(
            "
                SELECT
                    fund_withdraws.withdraw_id,
                    fund_withdraws.withdraw_date, fund_withdraws.observations,
                    fund_withdraws.quantity,
                    total.balance,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_name,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_data.address, user_data.phone
                FROM fund_withdraws
                INNER JOIN user_data ON user_data.document_number=fund_withdraws.worker_id
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=fund_withdraws.account_id
                LEFT JOIN (
                    SELECT worker_id, account_id, (SUM(income)+SUM(revenue)-SUM(outcome)) AS balance
                    FROM fund_investments
                    WHERE investment_date<=(SELECT withdraw_date FROM fund_withdraws WHERE withdraw_id=$withdraw_id)
                    GROUP BY worker_id, account_id
                ) AS total ON total.worker_id=user_data.document_number AND total.account_id=cashbox_accounts.cashbox_id
                WHERE fund_withdraws.withdraw_id=$withdraw_id
            "
        );
    }

    public static function get_investments($filter) {

        $where = "1";
        $order = "fund_investments.investment_date DESC";

        if ($filter!=null) {

            if (isset($filter['worker_id']) && $filter['worker_id']!='') {
                $where .= " AND fund_investments.worker_id='".$filter['worker_id']."'";
            }

            if (isset($filter['account']) && $filter['account']!=null) {
                $where .= " AND fund_investments.account_id=".$filter['account'];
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
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM fund_investments
                INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                INNER JOIN movement_categories ON movement_categories.category_id=fund_investments.category_id
                LEFT JOIN user_accounts AS created ON created.user_id=fund_investments.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=fund_investments.updated_by
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=fund_investments.account_id
                LEFT JOIN status_descriptions ON status_descriptions.status=fund_investments.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_withdraws($filter) {

        $where = "1";
        $order = "fund_withdraws.withdraw_date DESC";

        if ($filter!=null) {

            if (isset($filter['worker_id']) && $filter['worker_id']!='') {
                $where .= " AND fund_withdraws.worker_id='".$filter['worker_id']."'";
            }

            if (isset($filter['account']) && $filter['account']!=null) {
                $where .= " AND fund_withdraws.account_id=".$filter['account'];
            }
        }

        return DB::select(
            "
                SELECT
                    fund_withdraws.withdraw_id,
                    fund_withdraws.withdraw_date, fund_withdraws.observations, fund_withdraws.quantity,
                    user_accounts.username, fund_withdraws.creation_date,
                    cashbox_accounts.cashbox_id, cashbox_accounts.account_id, cashbox_accounts.account_name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM fund_withdraws
                LEFT JOIN user_accounts ON user_accounts.user_id=fund_withdraws.created_by
                LEFT JOIN cashbox_accounts ON cashbox_accounts.cashbox_id=fund_withdraws.account_id
                LEFT JOIN status_descriptions ON status_descriptions.status=fund_withdraws.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_savings($filter) {

        $where_left = "1";
        $where_right= "1";
        $order = "user_data.name ASC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where_left .= "
                        AND loans.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['worker']) && $filter['worker']!='') {
                $where_left .= "
                    AND (
                        LOWER(user_data.document_number) LIKE'%".strtolower($filter['worker'])."%'
                        OR
                        LOWER(user_data.name) LIKE'%".strtolower($filter['worker'])."%'
                    )
                ";
            }

            if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
                $where_right .= " AND fund_investments.investment_date>='".$filter['date_ini']."'";
            }
            if (isset($filter['date_end']) && $filter['date_end']!=='') {
                $where_right .= " AND fund_investments.investment_date<='".$filter['date_end']."'";
            }
            if (isset($filter['account']) && $filter['account']!='') {
                $where_right .= " AND fund_investments.account_id=".$filter['account'];
            }
            if (isset($filter['status']) && $filter['status']!=null && count($filter['status'])>0) {
                $where_right .= " AND fund_investments.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    user_data.document_type, user_data.document_number, user_data.name,
                    investments.income, investments.revenue, investments.outcome,
                    investments.income+investments.revenue-investments.outcome,
                    170 AS status
                FROM user_data
                INNER JOIN (
                    SELECT
                        worker_id,
                        SUM(income) AS income, SUM(outcome) AS outcome, SUM(revenue) AS revenue
                    FROM fund_investments
                    WHERE $where_right
                    GROUP BY worker_id
                ) AS investments ON investments.worker_id=user_data.document_number

                WHERE $where_left

                ORDER BY user_data.name
            "
        );

        //CONSULTA INEFICIENTE
        /*return DB::select(
            "
                SELECT
                    SUM(fund_investments.income) AS income,
                    SUM(fund_investments.outcome) AS outcome,
                    SUM(fund_investments.revenue) AS revenue,
                    user_data.document_type, user_data.document_number, user_data.name,
                    170 AS status
                FROM fund_investments
                INNER JOIN user_data ON user_data.document_number=fund_investments.worker_id
                WHERE $where
                GROUP BY fund_investments.worker_id
                ORDER BY $order
            "
        );*/
    }

    public static function get_totals($filter=null) {

        $where = self::get_filter_query($filter);

        $totals = DB::select(
            "
                SELECT
                    SUM(fund_investments.income) AS income,
                    SUM(fund_investments.outcome) AS outcome,
                    SUM(fund_investments.revenue) AS revenue
                FROM fund_investments
                WHERE $where
            "
        );

        if (is_array($totals) && count($totals)>0) {
            return $totals[0];
        }
        else {
            return ['income'=>0, 'outcome'=>0, 'revenue'=>0];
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

            if (isset($filter['date_ini']) && $filter['date_ini']!=='') {
                $where .= " AND fund_investments.investment_date>='".$filter['date_ini']."'";
            }
            if (isset($filter['date_end']) && $filter['date_end']!=='') {
                $where .= " AND fund_investments.investment_date<='".$filter['date_end']."'";
            }

            if (isset($filter['worker']) && $filter['worker']!='') {
                $where .= "
                    AND fund_investments.worker_id IN (
                        SELECT user_data.document_number
                        FROM user_data
                        WHERE
                            LOWER(user_data.document_number) LIKE'%".strtolower($filter['worker'])."%'
                            OR
                            LOWER(user_data.name) LIKE'%".strtolower($filter['worker'])."%'
                    )
                ";
            }

            if (isset($filter['account']) && $filter['account']!='') {
                $where .= " AND fund_investments.account_id=".$filter['account'];
            }

            if (isset($filter['status']) && $filter['status']!=null && count($filter['status'])>0) {
                $where .= " AND fund_investments.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }
}
?>