<?php
if(!@include_once("Config/DBManager.php")) {
    include_once("../Config/DBManager.php");
}

class ShiftsModel {

    public function _construct() {
    }

    function open_shift($collector_id, $day, $opened_at, $routes) {

        $db = new DBManager();

        $db->insert(
            "
                INSERT INTO shifts (day, opened_at, collector_id, status)
                VALUES ('$day', '$opened_at', $collector_id, 4)
            "
        );

        $data = $db->select(
            "
                SELECT shift_id
                FROM shifts
                WHERE day='$day' AND opened_at='$opened_at'
            "
        );

        $shift_id = $data[0]['shift_id'];

        $inserts = array();
        foreach ($routes as $route) {
            $inserts[] = "(".$shift_id.", ".$route['route_id'].", ".$route['cashbox_id'].", ".$route['balance'].")";
        }
        if (count($inserts)>0) {
            $db->insert(
                "
                    INSERT INTO shift_associations (shift_id, route_id, cashbox_id, balance_at_opening)
                    VALUES ".implode(', ', $inserts)."
                "
            );
        }
    }

    function close_shift($shift_id, $closed_at, $routes) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE shifts
                SET closed_at='$closed_at', status=5
                WHERE shift_id=$shift_id;
            "
        );

        foreach ($routes as $route) {
            $db->update(
                "
                    UPDATE shift_associations
                    SET
                        expected_balance_at_closing=".$route['expected_balance_at_closing'].",
                        balance_at_closing=".$route['balance_at_closing']."
                    WHERE shift_id=$shift_id AND route_id=".$route['route_id']."
                "
            );
        }
    }

    function edit_shift($id, $status) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE shifts SET status=$status WHERE shift_id=$id;
            "
        );
    }

    public static function get_jobs($order="internal_code") {


        $db = new DBManager();

        $data = $db->select(
            "
                SELECT job_id, internal_code, job_description, price
                FROM jobs
                ORDER BY $order
            "
        );

        return $data;
    }

    public static function get_liquidation_resume() {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    user_data.user_data_id,
                    MIN(shifts.day) AS date_from, MAX(shifts.day) AS date_to,
                    SUM(shifts.cantidad_unidades*shifts.precio_unidad) AS total,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.alias
                FROM shifts
                LEFT JOIN user_data ON user_data.user_data_id=shifts.worker_id
                WHERE shifts.status=4
                GROUP BY user_data.user_data_id
            "
        );

        return $data;
    }

    function get_shift($shift_id) {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    shifts.shift_id, shifts.day,
                    shifts.seccion, shifts.lote, shifts.mesa,
                    shifts.quantity, shifts.inserted_quantity, shifts.observations, shifts.total,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.alias,
                    jobs.internal_code, jobs.job_description
                FROM shifts
                LEFT JOIN user_data ON user_data.user_data_id=shifts.worker_id
                LEFT JOIN jobs ON jobs.job_id=shifts.job_id
                WHERE shifts.shift_id=$shift_id
            "
        );

        return $data;
    }

    public static function get_shifts($filter=null, $where="1", $order_by='shifts.shift_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {

                case 'collector':
                    $where .= "
                        AND shifts.collector_id=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') { $where .= " AND shifts.day >= '".$filter['date_ini']."'"; }
            if (isset($filter['date_end']) && $filter['date_end'] != '') { $where .= " AND shifts.day <= '".$filter['date_end']."'"; }

            if (isset($filter['keyword']) && $filter['keyword'] != '') { $where .= " AND shifts.shift_id=".$filter['keyword']; }
            if (isset($filter['status']) && $filter['status'] != '*') { $where .= " AND shifts.status IN (".implode(',', $filter['status']).")"; }
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    shifts.shift_id, shifts.day,
                    shifts.seccion, shifts.lote, shifts.mesa, shifts.labor, shifts.llena,
                    shifts.cantidad_ingresada, shifts.cantidad_unidades, shifts.cantidad_unidades*shifts.precio_unidad as total,
                    shifts.observations,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.alias,
                    jobs.internal_code, jobs.job_description, jobs.price,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM shifts
                LEFT JOIN user_data ON user_data.user_data_id=shifts.worker_id
                LEFT JOIN jobs ON jobs.job_id=shifts.job_id
                LEFT JOIN status_descriptions ON status_descriptions.status=shifts.status
                WHERE $where
                ORDER BY $order_by
            "
        );

        return $data;
    }
}
?>
