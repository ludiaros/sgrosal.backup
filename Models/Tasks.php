<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class TasksModel {

    public static function update_prices($file) {

        if(in_array($file["type"], ['text/xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])){

            move_uploaded_file($_FILES['file']['tmp_name'], '../files/'.$file['name']);

            require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');

            $spreadsheet = $reader->load('../files/'.$file['name']);
            $worksheet = $spreadsheet->getSheet(0);

            $highestRow = $worksheet->getHighestRow();

            $updates = array();

            for ($row=2; $row<=$highestRow; ++$row) {

                $internal_code = $worksheet->getCellByColumnAndRow(1, $row)->getFormattedValue();
                $job_description = $worksheet->getCellByColumnAndRow(2, $row)->getFormattedValue();
                $price = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();


                $updates[] = "
                    UPDATE IGNORE jobs
                    SET old_price=price, price=$price
                    WHERE internal_code='$internal_code' AND job_description='$job_description'
                ";
            }

            DB::update(implode('; ', $updates), $multi=true);

            DB::log_query();
        }
    }

    public static function add_task($created_by, $day, $worker_id, $job_id, $plant_id, $seccion, $lote, $mesa, $cantidad_ingresada, $precio_unidad, $observations) {

        $cantidad_formateada = $cantidad_ingresada;
        if (strpos($cantidad_ingresada, "+")!==false) {
            $cantidad_formateada = "($cantidad_ingresada";
            $cantidad_formateada = str_replace("+", ")+", $cantidad_formateada);
        }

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
                    ".($plant_id=='' ? 1 : $plant_id).",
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

    public static function edit_task($task_id, $seccion, $lote, $mesa, $cantidad_ingresada, $precio_unidad, $observations, $status=null) {

        $precio_unidad = ($precio_unidad>0 ? ", precio_unidad=$precio_unidad" : "");
        if ($status!=null) { $status = ", status=$status"; }

        DB::update(
            "
                UPDATE tasks
                SET
                    seccion=$seccion,
                    lote=$lote,
                    mesa=$mesa,
                    cantidad_ingresada='$cantidad_ingresada',
                    cantidad_unidades=".eval("return $cantidad_ingresada;").",
                    observations='$observations'
                    $precio_unidad
                    $status
                WHERE task_id=$task_id;
            "
        );
    }

    public static function add_job($internal_code, $job_description, $price) {

        DB::insert(
            "
                INSERT IGNORE INTO jobs (internal_code, job_description, price, status)
                VALUES ('$internal_code', '$job_description', $price, 2)
            "
        );
    }

    public static function edit_job($job_id, $internal_code, $job_description, $price) {

        DB::insert(
            "
                UPDATE IGNORE jobs
                SET
                    internal_code='$internal_code',
                    job_description='$job_description',
                    price=$price
                WHERE job_id=$job_id
            "
        );
    }

    public static function get_job($job_id) {

        return DB::select(
            "
                SELECT job_id, internal_code, job_description, price
                FROM jobs
                WHERE job_id=$job_id
            "
        );
    }

    public static function get_jobs($status="(2)", $order="status DESC, internal_code ASC", $mode=null) {

        return DB::select(
            "
                SELECT job_id, internal_code, job_description, price, status
                FROM jobs
                WHERE status IN $status
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function enable_job($job_id) {

        DB::update(
            "
                UPDATE jobs
                SET status=2
                WHERE job_id=$job_id
            "
        );
    }

    public static function disable_job($job_id) {

        DB::update(
            "
                UPDATE jobs
                SET status=1
                WHERE job_id=$job_id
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
/*
        DB::update("update tasks set cantidad_ingresada=replace(concat(floor(rand()*(10-8)+8), '*50+', floor(rand()*(50-0)+0)), '+0', '') where task_id>74");

        $tasks = DB::select("select task_id, cantidad_ingresada from tasks");

        foreach ($tasks as $task) {
            $cantidad = $task['cantidad_ingresada'];
            $cantidad = str_replace("+1", "", $cantidad);
            if (strpos($task['cantidad_ingresada'], "+")!==false) {
                $cantidad = "(".$task['cantidad_ingresada'];
                $cantidad = str_replace("+", ")+", $cantidad);
            }
            DB::update("update tasks set cantidad_unidades=".eval("return $cantidad;")." where task_id=".$task['task_id']);
        }
*/
        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where .= "
                        AND tasks.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND tasks.day >= '".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND tasks.day <= '".$filter['date_end']."'";
            }

            if (isset($filter['worker']) && $filter['worker'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower($filter['worker'])."%'
                        OR
                        user_data.document_number LIKE '%".strtolower($filter['worker'])."%'
                    )
                ";
            }

            if (isset($filter['labor']) && $filter['labor'] != '') {
                $where .= "
                    AND (
                        LOWER(jobs.job_description) LIKE '%".strtolower($filter['labor'])."%'
                        OR
                        LOWER(tasks.observations) LIKE '%".strtolower($filter['labor'])."%'
                    )";
            }

            if (isset($filter['seccion']) && $filter['seccion'] != '') {
                $where .= " AND tasks.seccion=".strtolower($filter['seccion'])."";
            }

            if (isset($filter['lote']) && $filter['lote'] != '') {
                $where .= " AND tasks.lote=".strtolower($filter['lote'])."";
            }

            if (isset($filter['mesa']) && $filter['mesa'] != '') {
                $where .= " AND tasks.mesa=".strtolower($filter['mesa'])."";
            }

            if (isset($filter['plant']) && $filter['plant'] != '') {
                $where .= " AND (LOWER(plants.common_name) LIKE '%".strtolower($filter['plant'])."%')";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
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
                    jobs.internal_code, jobs.job_description, tasks.precio_unidad AS price,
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