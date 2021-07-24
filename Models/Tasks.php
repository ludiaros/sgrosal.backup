<?php
if(!@include_once("Config/DBManager.php")) {
    include_once("../Config/DBManager.php");
}

class TasksModel {

    public function _construct() {
    }

    function open_task($collector_id, $day, $opened_at, $routes) {

        $db = new DBManager();

        $db->insert(
            "
                INSERT INTO tasks (day, opened_at, collector_id, status)
                VALUES ('$day', '$opened_at', $collector_id, 4)
            "
        );

        $data = $db->select(
            "
                SELECT task_id
                FROM tasks
                WHERE day='$day' AND opened_at='$opened_at'
            "
        );

        $task_id = $data[0]['task_id'];

        $inserts = array();
        foreach ($routes as $route) {
            $inserts[] = "(".$task_id.", ".$route['route_id'].", ".$route['cashbox_id'].", ".$route['balance'].")";
        }
        if (count($inserts)>0) {
            $db->insert(
                "
                    INSERT INTO task_associations (task_id, route_id, cashbox_id, balance_at_opening)
                    VALUES ".implode(', ', $inserts)."
                "
            );
        }
    }

    function close_task($task_id, $closed_at, $routes) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE tasks
                SET closed_at='$closed_at', status=5
                WHERE task_id=$task_id;
            "
        );

        foreach ($routes as $route) {
            $db->update(
                "
                    UPDATE task_associations
                    SET
                        expected_balance_at_closing=".$route['expected_balance_at_closing'].",
                        balance_at_closing=".$route['balance_at_closing']."
                    WHERE task_id=$task_id AND route_id=".$route['route_id']."
                "
            );
        }
    }

    function edit_task($id, $status) {

        $db = new DBManager();

        $db->update(
            "
                UPDATE tasks SET status=$status WHERE task_id=$id;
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
                    MIN(tasks.day) AS date_from, MAX(tasks.day) AS date_to,
                    SUM(tasks.cantidad_unidades*tasks.precio_unidad) AS total,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.alias
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                WHERE tasks.status=4
                GROUP BY user_data.user_data_id
            "
        );

        return $data;
    }

    function get_task($task_id) {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    tasks.task_id, tasks.day,
                    tasks.seccion, tasks.lote, tasks.mesa,
                    tasks.quantity, tasks.inserted_quantity, tasks.observations, tasks.total,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.alias,
                    jobs.internal_code, jobs.job_description
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                LEFT JOIN jobs ON jobs.job_id=tasks.job_id
                WHERE tasks.task_id=$task_id
            "
        );

        return $data;
    }

    public static function get_tasks($filter=null, $where="1", $order_by='tasks.task_id DESC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {

                case 'collector':
                    $where .= "
                        AND tasks.collector_id=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') { $where .= " AND tasks.day >= '".$filter['date_ini']."'"; }
            if (isset($filter['date_end']) && $filter['date_end'] != '') { $where .= " AND tasks.day <= '".$filter['date_end']."'"; }

            if (isset($filter['keyword']) && $filter['keyword'] != '') { $where .= " AND tasks.task_id=".$filter['keyword']; }
            if (isset($filter['status']) && $filter['status'] != '*') { $where .= " AND tasks.status IN (".implode(',', $filter['status']).")"; }
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    tasks.task_id, tasks.day,
                    tasks.seccion, tasks.lote, tasks.mesa, tasks.labor, tasks.llena,
                    tasks.cantidad_ingresada, tasks.cantidad_unidades, tasks.cantidad_unidades*tasks.precio_unidad as total,
                    tasks.observations,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.alias,
                    jobs.internal_code, jobs.job_description, jobs.price,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                LEFT JOIN jobs ON jobs.job_id=tasks.job_id
                LEFT JOIN status_descriptions ON status_descriptions.status=tasks.status
                WHERE $where
                ORDER BY $order_by
            "
        );

        return $data;
    }
}
?>
