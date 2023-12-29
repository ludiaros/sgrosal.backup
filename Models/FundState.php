<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Models/Utilities.php") ? "Models/Utilities.php" : "../Models/Utilities.php");

class FundStateModel {

    public static function get_state($state_id) {

        return DB::select(
            "
                SELECT
                    states.state_id,
                    states.state_title, states.state_description,
                    states.created_by, states.creation_date,
                    departments.department_name,
                    created.username AS created_by,
                    updated.username AS updated_by
                FROM states
                LEFT JOIN departments ON departments.department_id=states.department_id
                LEFT JOIN user_accounts AS created ON created.user_id=states.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=states.updated_by
                WHERE states.state_id=$state_id
            "
        );
    }

    public static function get_states($filter=null) {

        $where = "1";
        $order = "user_data.name";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where .= "
                        AND loans.worker_id=".$filter['user_id']."
                    ";
                break;*/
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
        }

        return DB::select(
            "
                SELECT
                    user_data.document_type, user_data.document_number, user_data.name,
                    loans.requested, payments.payed, interests.interest,
                    (loans.requested - payments.payed + interests.interest) AS total_loans,
                    investments.income, investments.revenue, investments.outcome,
                    (investments.income + investments.revenue - investments.outcome) AS total_investments,
                    170 AS status
                FROM user_data

                INNER JOIN (
                    SELECT
                        worker_id,
                        SUM(loans.quantity) AS requested
                    FROM loans
                    GROUP BY loans.loan_id, loans.worker_id
                ) AS loans ON loans.worker_id=user_data.document_number

                INNER JOIN (
                    SELECT
                        loans.worker_id,
                        SUM(loan_payments.capital) AS payed
                    FROM loan_payments
                    LEFT JOIN loans ON loans.loan_id=loan_payments.loan_id
                    GROUP BY loans.worker_id
                ) AS payments ON payments.worker_id=user_data.document_number


                INNER JOIN (
                    SELECT
                        worker_id,
                        SUM(loan_payments.interest+loan_payments.penalty) AS interest
                    FROM loans
                    LEFT JOIN loan_payments ON loan_payments.loan_id=loans.loan_id AND loan_payments.received=0
                    GROUP BY loans.loan_id, loans.worker_id
                ) AS interests ON interests.worker_id=user_data.document_number

                INNER JOIN (
                    SELECT
                        worker_id,
                        SUM(income) AS income, SUM(outcome) AS outcome, SUM(revenue) AS revenue
                    FROM fund_investments
                    GROUP BY worker_id
                ) AS investments ON investments.worker_id=user_data.document_number

                WHERE $where
                GROUP BY user_data.document_number
                HAVING (loans.requested - payments.payed + interests.interest)>0
                ORDER BY $order
            "
        );
    }
}
?>