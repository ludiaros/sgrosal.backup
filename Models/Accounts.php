<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class AccountsModel {

    public static function add_transaction($created_by, $transaction_date, $account_id, $reference_uuid, $department_id, $document_number, $debit, $credit, $details) {

        DB::insert(
            "
                INSERT INTO transactions (
                    transaction_date,
                    business_id,
                    account_id,
                    reference_uuid,
                    department_id,
                    document_number,
                    debit,
                    credit,
                    balance,
                    details,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$transaction_date',
                    1,
                    '$account_id',
                    '$reference_uuid',
                    $department_id,
                    '$document_number',
                    $debit,
                    $credit,
                    ".($debit - $credit).",
                    '".htmlentities($details)."',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function add_transactions($created_by, $worker_id, $reference_uuid, $department_id, $transactions) {

        $inserts = [];

        foreach ($transactions as $transaction) {
            $transaction_date = $transaction['transaction_date'];
            $account_id = $transaction['account_id'];
            $debit = $transaction['debit'];
            $credit = $transaction['credit'];
            $details = $transaction['details'];

            $inserts[] = "
                (
                    '$transaction_date',
                    1,
                    '$account_id',
                    '$reference_uuid',
                    $department_id,
                    '$worker_id',
                    $debit,
                    $credit,
                    ".($debit - $credit).",
                    '".htmlentities($details)."',
                    $created_by,
                    NOW(),
                    2
                )
            ";
        }

        if (count($inserts)>0) {
            DB::insert(
                "
                    INSERT INTO transactions (
                        transaction_date,
                        business_id,
                        account_id,
                        reference_uuid,
                        department_id,
                        document_number,
                        debit,
                        credit,
                        balance,
                        details,
                        created_by,
                        creation_date,
                        status
                    )
                    VALUES ".implode(',', $inserts)."
                "
            );
            return true;
        }

        return null;
    }

    public static function add_from_movements($created_by, $movements) {

        $inserts = [];

        foreach ($movements as $movement) {

            $reference_uuid = $movement['uuid'] ?? '';
            $movement_date = $movement['movement_date'];
            $department_id = $movement['department_id'];
            $document_number = $movement['document_number'];
            $quantity = abs($movement['income']-$movement['outcome']);
            $details = $movement['details'];
            $accounts = (isset($movement['accounts']) ? explode(';', $movement['accounts']) : null);

            if ($accounts!==null) {
                $inserts = [];
                foreach ($accounts as $account) {
                    if (str_contains($account, ':')) {
                        $account = explode(':', $account);

                        $inserts[] = "
                            INSERT INTO transactions (
                                transaction_date,
                                business_id,
                                account_id,
                                reference_uuid,
                                department_id,
                                document_number,
                                debit,
                                credit,
                                balance,
                                details,
                                created_by,
                                creation_date,
                                status
                            )
                            VALUES (
                                '$movement_date',
                                1,
                                '".$account[1]."',
                                '$reference_uuid',
                                $department_id,
                                '$document_number',
                                '".($account[0]=='D' ? $quantity : 0)."',
                                '".($account[0]=='C' ? $quantity : 0)."',
                                '".($account[0]=='D' ? $quantity : -$quantity)."',
                                '".htmlentities($details)."',
                                $created_by,
                                NOW(),
                                2
                            )
                        ";
                    }
                }
                if (count($inserts)>0) {
                    DB::insert(implode(';', $inserts));
                }
            }
        }
    }

    public static function get_groups() {
        return [
            ['field'=>'transactions.transaction_id', 'name'=>'Agrupar por Movimiento'],
            ['field'=>'transactions.account_id', 'name'=>'Agrupar por Cuenta'],
            ['field'=>'transactions.document_number', 'name'=>'Agrupar por Vinculado']
        ];
    }

    public static function get_transaction($transaction_id) {

        return DB::select(
            "
                SELECT
                    transactions.transaction_id, transactions.transaction_date,
                    transactions.details,
                    transactions.created_by, transactions.creation_date
                FROM transactions
                LEFT JOIN user_accounts AS user_accounts.user_id=transactions.created_by
                WHERE transactions.transaction_id=$transaction_id
            "
        );
    }

    public static function get_transactions($filter=null) {

        $where = self::get_filter_query($filter);
        $order = $filter['order'] ?? "transactions.transaction_date DESC, transactions.transaction_id DESC";
        $group = $filter['group'] ?? "transactions.transaction_id";

        return DB::select(
            "
                SELECT
                    transactions.transaction_id, transactions.transaction_date,
                    transactions.account_id, transactions.reference_uuid,
                    SUM(transactions.debit) AS debit, SUM(transactions.credit) AS credit, SUM(transactions.balance) AS balance,
                    user_data.document_number, user_data.name AS requested_by,
                    departments.department_id, departments.department_name,
                    transactions.details,
                    user_accounts.username AS created_by, transactions.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM transactions
                LEFT JOIN user_accounts ON user_accounts.user_id=transactions.created_by
                LEFT JOIN user_data ON user_data.document_number=transactions.document_number
                LEFT JOIN departments ON departments.department_id=transactions.department_id
                LEFT JOIN status_descriptions ON status_descriptions.status=transactions.status
                WHERE $where
                GROUP BY $group
                ORDER BY $order
            "
        );
    }

    public static function get_totals($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    SUM(transactions.debit) AS debit,
                    SUM(transactions.credit) AS credit,
                    SUM(transactions.balance) AS balance
                FROM transactions
                LEFT JOIN user_accounts ON user_accounts.user_id=transactions.created_by
                LEFT JOIN user_data ON user_data.document_number=transactions.document_number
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
                        AND transactions.paid!=0
                    ";
                break;*/
            }

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND transactions.transaction_date>='".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND transactions.transaction_date<='".$filter['date_end']."'";
            }

            if (isset($filter['account']) && $filter['account']!='') {
                $where .= " AND transactions.account_id='".$filter['account_id']."'";
            }

            if (isset($filter['worker']) && $filter['worker']!='') {
                $where .= "
                    AND (
                        UPPER(user_data.name) LIKE '%".strtoupper($filter['worker'])."%'
                        OR
                        user_data.document_number LIKE '%".$filter['worker']."%'
                    )
                ";
            }

            if (isset($filter['department']) && $filter['department']!=null && count($filter['department'])>0) {
                $where .= " AND transactions.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['status']) && $filter['status']!=null && count($filter['status'])>0) {
                $where .= " AND transactions.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['reference_uuid']) && $filter['reference_uuid']!='') {
                $where .= " AND transactions.reference_uuid='".$filter['reference_uuid']."'";
            }
        }

        return $where;
    }
}
?>