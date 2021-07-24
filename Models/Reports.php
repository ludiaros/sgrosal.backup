<?php
error_reporting(-1);

if(!@include_once("Config/DBManager.php")) {
    include_once("../Config/DBManager.php");
}

class ReportsModel {

    public function _construct() {
    }

    function get_movement_types($filter=null, $where="1") {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'associate':
                    $where .= "
                        AND can_create LIKE '%".$filter['user_role']."%'
                    ";
                break;

                case 'collector':
                    $where .= "
                        AND can_create LIKE '%".$filter['user_role']."%'
                    ";
                break;
            }

            if (isset($filter['module']) && $filter['module']!='') { $where .= " AND module='".$filter['module']."'"; }
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT movement_type_id, movement_type_description, module
                FROM movement_types
                WHERE $where
            "
        );

        return $data;
    }

    function get_totals_by_cashbox($cashbox_id) {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT SUM(income) AS income, SUM(outcome) AS outcome
                FROM movements
                WHERE cashbox_id=$cashbox_id
            "
        );

        return $data;
    }

    function get_movements_by_cashbox($filter, $where="1") {

        if ($filter!=null) {
            if (isset($filter['cashbox_id']) && $filter['cashbox_id'] != '*') { $where .= " AND movements.cashbox_id=".$filter['cashbox_id']; }
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    movements.date, movements.income, movements.outcome,
                    movement_types.movement_type_description AS description,
                    cashbox.cashbox_name
                FROM movements
                LEFT JOIN movement_types ON movement_types.movement_type_id=movements.movement_type_id
                LEFT JOIN cashbox ON cashbox.cashbox_id=movements.cashbox_id
                WHERE $where
            "
        );

        return $data;
    }

    function get_movements($filter=null, $where="1", $order_by='movements.movement_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'lender':
                    $where .= "
                        AND (
                            movements.requested_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id IN (
                                    SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_id']."
                                )
                            )
                            OR
                            movements.requested_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_id']."
                            )
                            OR
                            movements.requested_by=".$filter['user_id']."
                            OR
                            movements.approved_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id IN (
                                    SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_id']."
                                )
                            )
                            OR
                            movements.approved_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_id']."
                            )
                            OR
                            movements.approved_by=".$filter['user_id']."
                        )
                    ";
                break;

                case 'associate':
                    $where .= "
                        AND (
                            movements.requested_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_id']."
                            )
                            OR
                            movements.requested_by=".$filter['user_id']."
                            OR
                            movements.approved_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_id']."
                            )
                            OR
                            movements.approved_by=".$filter['user_id']."
                        )
                    ";
                break;

                case 'secretary':
                    $where .= "
                        AND (
                            movements.requested_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id IN (
                                    SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_referrer_id']."
                                )
                            )
                            OR
                            movements.requested_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_referrer_id']."
                            )
                            OR
                            movements.requested_by=".$filter['user_id']."
                            OR
                            movements.approved_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id IN (
                                    SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_referrer_id']."
                                )
                            )
                            OR
                            movements.approved_by IN (
                                SELECT user_id FROM user_accounts WHERE referrer_id=".$filter['user_referrer_id']."
                            )
                            OR
                            movements.approved_by=".$filter['user_id']."
                        )
                    ";
                break;

                case 'collector':
                    $where .= "
                        AND (
                            movements.requested_by=".$filter['user_id']."
                            OR
                            movements.approved_by=".$filter['user_id']."
                        )
                    ";
                break;
            }

            if (isset($filter['opened_at']) && $filter['opened_at'] != '') { $where .= " AND movements.date >= '".$filter['opened_at']."'"; }
            if (isset($filter['closed_at']) && $filter['closed_at'] != '') { $where .= " AND movements.date <= '".$filter['closed_at']."'"; }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') { $where .= " AND movements.date >= '".$filter['date_ini']." 00:00:00'"; }
            if (isset($filter['date_end']) && $filter['date_end'] != '') { $where .= " AND movements.date <= '".$filter['date_end']." 23:59:59'"; }
            if (isset($filter['keyword']) && $filter['keyword'] != '') { $where .= " AND movement_types.movement_type_description LIKE '%".$filter['keyword']."%'"; }
            if (isset($filter['requested_by']) && $filter['requested_by'] != '*') { $where .= " AND movements.requested_by=".$filter['requested_by']; }
            if (isset($filter['approved_by']) && $filter['approved_by'] != '*') { $where .= " AND movements.approved_by=".$filter['approved_by']; }
            if (isset($filter['cashbox_id']) && $filter['cashbox_id'] != '*') { $where .= " AND movements.cashbox_id=".$filter['cashbox_id']; }
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    movements.date,
                    movements.income, movements.outcome,
                    movement_types.movement_type_description AS description,
                    requested.username AS requested_by_name, approved.username AS approved_by_name,
                    this_cashbox.cashbox_name AS this_cashbox_name, from_to_cashbox.cashbox_name AS from_to_cashbox_name
                FROM movements
                LEFT JOIN movement_types ON movement_types.movement_type_id=movements.movement_type_id
                LEFT JOIN user_accounts requested ON requested.user_id=movements.requested_by
                LEFT JOIN user_accounts approved ON approved.user_id=movements.approved_by
                LEFT JOIN cashbox this_cashbox ON this_cashbox.cashbox_id=movements.cashbox_id
                LEFT JOIN cashbox from_to_cashbox ON from_to_cashbox.cashbox_id=movements.cashbox_id_from_to
                WHERE $where
                ORDER BY $order_by
            "
        );

        return $data;
    }
}
?>