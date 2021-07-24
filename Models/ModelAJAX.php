<?php
error_reporting(-1);

if(!@include_once("Config/DBManager.php")) {
    include_once("../Config/DBManager.php");
}

class RequestsModel {

    public function _construct() {
    }

    function add_request($requested_by, $cashbox_id, $time_of_request, $quantity_requested, $movement_type_id, $justification) {

        $db = new DBManager();

        $db->insert(
            "
                INSERT INTO requests (requested_by, cashbox_id, time_of_request, quantity_requested, movement_type_id, justification, status)
                VALUES ($requested_by, $cashbox_id, '$time_of_request', $quantity_requested, $movement_type_id, '$justification', 6)
            "
        );
    }

    function edit_request($id, $status) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE requests SET status=$status WHERE request_id=$id;
            "
        );
    }

    function approve_request($cashbox_id, $requested_by, $movement_type_id, $time_of_approving, $quantity_approved, $observations, $approved_by, $request_id) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE requests
                SET
                    time_of_approving='$time_of_approving',
                    quantity_approved=$quantity_approved,
                    observations='$observations',
                    approved_by=$approved_by,
                    status=9
                WHERE request_id=$request_id;
            "
        );

        $db->update(
            "
                UPDATE cashbox
                SET balance=balance-$quantity_approved
                WHERE cashbox_id=$cashbox_id;
            "
        );

        $db->insert(
            "
                INSERT INTO movements (date, movement_type_id, requested_by, approved_by, cashbox_id, cashbox_id_from_to, income, outcome, status)
                VALUES (NOW(), $movement_type_id, $requested_by, $approved_by, $cashbox_id, NULL, 0, $quantity_approved, 2)
            "
        );

    }

    function reject_request($request_id, $time_of_approving, $observations, $approved_by) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE requests
                SET
                    time_of_approving='$time_of_approving',
                    observations='$observations',
                    approved_by=$approved_by,
                    status=8
                WHERE request_id=$request_id;
            "
        );
    }

    function set_request_status($request_id, $status) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE requests SET status=$status WHERE request_id=$request_id;
            "
        );
    }

    function get_request($request_id) {

        $db = new DBManager();

        $data = $db->select(
            "
            SELECT
                    requests.request_id,
                    requests.time_of_request,
                    requests.time_of_approving,
                    requests.quantity_requested,
                    requests.quantity_approved,
                    requests.justification,
                    requests.movement_type_id,
                    requests.approved_by,
                    requests.status,
                    requests.observations,

                    movement_types.movement_type_description,

                    cashbox.cashbox_id,
                    cashbox.cashbox_name,

                    requests.requested_by,
                    requests.approved_by,

                    reques_data.name AS requested_by_name,
                    approv_data.name AS approved_by_name
                FROM requests
                LEFT JOIN movement_types ON movement_types.movement_type_id = requests.movement_type_id
                LEFT JOIN user_accounts reques_account ON reques_account.user_id = requests.requested_by
                LEFT JOIN user_data reques_data ON reques_data.user_data_id = reques_account.user_data_id
                LEFT JOIN user_accounts approv_account ON approv_account.user_id = requests.approved_by
                LEFT JOIN user_data approv_data ON approv_data.user_data_id = approv_account.user_data_id
                LEFT JOIN cashbox ON cashbox.cashbox_id=requests.cashbox_id
                WHERE requests.request_id=$request_id
            "
        );

        return $data;
    }

    function get_requests($filter=null, $where="1", $order_by='requests.request_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'lender':
                    $where .= "
                        AND (
                            reques_account.referrer_id=".$filter['user_id']."
                        )
                    ";
                break;
                case 'associate':
                    $where .= "
                        AND (
                            cashbox.cashbox_id IN (
                                SELECT routes.cashbox_id
                                FROM routes, route_associations
                                WHERE routes.route_id=route_associations.route_id AND route_associations.associate_id=".$filter['user_id']."
                            )
                            OR
                            reques_account.user_id=".$filter['user_id']."
                        )
                    ";
                break;
                case 'secretary':
                    $where .= "
                        AND (
                            reques_account.referrer_id IN (
                                SELECT user_id
                                FROM user_accounts
                                WHERE referrer_id=".$filter['user_referrer_id']."
                            )
                            OR
                            reques_account.referrer_id=".$filter['user_referrer_id']."
                            OR
                            reques_account.referrer_id=".$filter['user_id']."
                        )
                    ";
                break;
                case 'collector':
                    $where .= "
                        AND (
                            reques_account.user_id=".$filter['user_id']."
                            OR
                            cashbox.cashbox_id IN (
                                SELECT cashbox_id
                                FROM routes
                                WHERE collector_id=".$filter['user_id']."
                            )
                        )
                    ";
                break;
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') { $where .= " AND requests.request_id=".$filter['keyword']; }
            if (isset($filter['status']) && $filter['status'] != '*') { $where .= " AND requests.status=".$filter['status']; }
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    requests.request_id,
                    requests.requested_by,
                    requests.time_of_request,
                    requests.time_of_approving,
                    requests.quantity_requested,
                    requests.quantity_approved,
                    requests.justification,
                    requests.movement_type_id,
                    requests.approved_by,
                    requests.status,
                    requests.observations,

                    movement_types.movement_type_description,

                    cashbox.cashbox_id,
                    cashbox.cashbox_name,

                    reques_account.role_id,
                    roles.role_name,

                    reques_data.name AS requested_by_name,
                    approv_data.name AS approved_by_name,

                    status_descriptions.status,
                    status_descriptions.icon,
                    status_descriptions.class,
                    status_descriptions.title
                FROM requests
                LEFT JOIN movement_types ON movement_types.movement_type_id = requests.movement_type_id
                LEFT JOIN user_accounts reques_account ON reques_account.user_id = requests.requested_by
                LEFT JOIN roles ON roles.role_id = reques_account.role_id
                LEFT JOIN user_data reques_data ON reques_data.user_data_id = reques_account.user_data_id
                LEFT JOIN user_accounts approv_account ON approv_account.user_id = requests.approved_by
                LEFT JOIN user_data approv_data ON approv_data.user_data_id = approv_account.user_data_id
                LEFT JOIN cashbox ON cashbox.cashbox_id=requests.cashbox_id
                INNER JOIN status_descriptions ON requests.status = status_descriptions.status
                WHERE $where
                ORDER BY $order_by
            "
        );

        return $data;
    }
}
?>
