<?php
if(!@include_once("Config/DB.php")) {
    include_once("../Config/DB.php");
}

class TasksModel {

    public static function add_task($created_by, $day, $worker_id, $job_id, $plant_id, $seccion, $lote, $mesa, $cantidad_ingresada, $precio_unidad, $observations) {

        DB::insert(
            "
                INSERT INTO tasks (
                    day,
                    worker_id,
                    job_id,
                    plant_id,
                    seccion,
                    lote,
                    mesa,
                    cantidad_ingresada,
                    cantidad_unidades,
                    precio_unidad,
                    observations,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$day',
                    $worker_id,
                    $job_id,
                    $plant_id,
                    $seccion,
                    $lote,
                    $mesa,
                    '$cantidad_ingresada',
                    ".eval("return $cantidad_ingresada;").",
                    $precio_unidad,
                    '$observations',
                    $created_by,
                    NOW(),
                    4
                );
            "
        );
    }

    public static function close_task($task_id, $closed_at, $routes) {

        DB::update(
            "
                UPDATE tasks
                SET closed_at='$closed_at', status=5
                WHERE task_id=$task_id;
            "
        );

        foreach ($routes as $route) {
            DB::update(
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

    public static function edit_task($task_id, $seccion, $lote, $mesa, $cantidad_ingresada, $precio_unidad, $observations) {

        DB::update(
            "
                UPDATE tasks
                SET
                    seccion=$seccion,
                    lote=$lote,
                    mesa=$mesa,
                    cantidad_ingresada='$cantidad_ingresada',
                    cantidad_unidades=".eval("return $cantidad_ingresada;").",
                    precio_unidad=$precio_unidad,
                    observations='$observations'
                WHERE task_id=$task_id;
            "
        );
    }

    public static function add_job($internal_code, $job_description, $price) {

        DB::insert(
            "
                INSERT INTO jobs (internal_code, job_description, price)
                VALUES ('$internal_code', '$job_description', $price)
            "
        );
    }

    public static function get_jobs($order="internal_code") {

        return DB::select(
            "
                SELECT job_id, internal_code, job_description, price
                FROM jobs
                ORDER BY $order
            "
        );
    }

    public static function get_task($task_id) {

        return DB::select(
            "
                SELECT
                    tasks.task_id, tasks.day, tasks.creation_date,
                    tasks.seccion, tasks.lote, tasks.mesa,
                    tasks.cantidad_ingresada, tasks.cantidad_unidades, tasks.cantidad_unidades*tasks.precio_unidad as total,
                    tasks.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_accounts.username,
                    jobs.internal_code, jobs.job_description, jobs.price,
                    plants.scientific_name, plants.common_name
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=tasks.created_by
                LEFT JOIN jobs ON jobs.job_id=tasks.job_id
                LEFT JOIN plants ON plants.plant_id=tasks.plant_id
                WHERE tasks.task_id=$task_id
            "
        );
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

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        user_data.document_number LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status'] != null) {
                $where .= " AND tasks.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    tasks.task_id, tasks.day, tasks.creation_date,
                    tasks.seccion, tasks.lote, tasks.mesa,
                    tasks.cantidad_ingresada, tasks.cantidad_unidades, tasks.cantidad_unidades*tasks.precio_unidad as total,
                    tasks.observations,
                    user_data.document_type, user_data.document_number, user_data.name,
                    user_accounts.username,
                    jobs.internal_code, jobs.job_description, jobs.price,
                    plants.scientific_name, plants.common_name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=tasks.created_by
                LEFT JOIN jobs ON jobs.job_id=tasks.job_id
                LEFT JOIN plants ON plants.plant_id=tasks.plant_id
                LEFT JOIN status_descriptions ON status_descriptions.status=tasks.status
                WHERE $where
                ORDER BY $order_by
            "
        );
    }
}
?>
