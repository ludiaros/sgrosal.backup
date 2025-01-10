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
                    SET job_description='".htmlentities(trim($job_description))."', old_price=price, price=$price
                    WHERE internal_code='$internal_code'
                ";
            }

            DB::update(implode('; ', $updates), $multi=true);
        }
    }

    public static function add_task($created_by, $day, $worker_id, $job_id, $plant_id, $plant_from_id, $seccion, $seccion_origen, $mesa, $cantidad_ingresada, $cantidad_usada, $precio_unidad, $observations, $calification) {

        $cantidad_ingresada_formateada = $cantidad_ingresada;
        if (strpos($cantidad_ingresada, ':')!==false) {
            $time = explode(':', $cantidad_ingresada);
            $cantidad_ingresada_formateada = $time[0] + ($time[1]/60);
        }
        if (strpos($cantidad_ingresada, '+')!==false) {
            $cantidad_ingresada_formateada = "($cantidad_ingresada";
            $cantidad_ingresada_formateada = str_replace("+", ")+", $cantidad_ingresada_formateada);
        }
        if ($cantidad_ingresada=='') { $cantidad_ingresada_formateada = '0'; }


        $cantidad_usada_formateada = $cantidad_usada;
        if (strpos($cantidad_usada, ':')!==false) {
            $time = explode(':', $cantidad_usada);
            $cantidad_usada_formateada = $time[0] + ($time[1]/60);
        }
        if (strpos($cantidad_usada, '+')!==false) {
            $cantidad_usada_formateada = "($cantidad_usada";
            $cantidad_usada_formateada = str_replace("+", ")+", $cantidad_usada_formateada);
        }
        if ($cantidad_usada=='') { $cantidad_usada_formateada = '0'; }

        return DB::insert(
            "
                INSERT INTO tasks (
                    day,
                    worker_id,
                    job_id,
                    plant_id,
                    plant_from_id,
                    lote,
                    seccion,
                    seccion_origen,
                    mesa,
                    cantidad_ingresada,
                    cantidad_unidades,
                    cantidad_usada,
                    precio_unidad,
                    observations,
                    calification,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$day',
                    $worker_id,
                    $job_id,
                    '".($plant_id=='' ? 0 : $plant_id)."',
                    '".($plant_from_id=='' ? 0 : $plant_from_id)."',
                    0,
                    '$seccion',
                    '$seccion_origen',
                    '$mesa',
                    '$cantidad_ingresada',
                    ".eval("return $cantidad_ingresada_formateada;").",
                    ".eval("return $cantidad_usada_formateada;").",
                    $precio_unidad,
                    '".htmlentities($observations)."',
                    $calification,
                    $created_by,
                    NOW(),
                    ".($created_by==58 ? 7 : 4)."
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

    public static function edit_task($updated_by, $task_id, $day, $worker_id, $job_id, $plant_id, $plant_from_id, $seccion, $seccion_origen, $mesa, $cantidad_ingresada, $cantidad_usada, $precio_unidad, $observations, $calification, $status=null) {

        $precio_unidad = ($precio_unidad>0 ? "precio_unidad=$precio_unidad," : "");
        if ($status!=null) { $status = ", status=$status"; }

        $cantidad_formateada = $cantidad_ingresada;
        if (strpos($cantidad_ingresada, ':')!==false) {
            $time = explode(':', $cantidad_ingresada);
            $cantidad_formateada = $time[0] + ($time[1]/60);
        }
        if (strpos($cantidad_ingresada, '+')!==false) {
            $cantidad_formateada = "($cantidad_ingresada";
            $cantidad_formateada = str_replace("+", ")+", $cantidad_formateada);
        }

        return DB::update(
            "
                UPDATE tasks
                SET
                    day='$day',
                    worker_id=$worker_id,
                    job_id=$job_id,
                    plant_id='$plant_id',
                    plant_from_id='$plant_from_id',
                    seccion='".strtoupper($seccion)."',
                    seccion_origen='".strtoupper($seccion_origen)."',
                    mesa='$mesa',
                    cantidad_ingresada='$cantidad_ingresada',
                    cantidad_usada=$cantidad_usada,
                    cantidad_unidades=".eval("return $cantidad_formateada;").",
                    observations='".htmlentities($observations)."',
                    calification=$calification,
                    $precio_unidad
                    updated_by=$updated_by,
                    update_date=NOW()
                    $status
                WHERE task_id=$task_id;
            "
        );
    }

    public static function approve_task($updated_by, $task_id) {

        return DB::update(
            "
                UPDATE tasks
                SET status=4, updated_by=$updated_by, update_date=NOW()
                WHERE task_id=$task_id;
            "
        );
    }

    public static function delete_task($deleted_by, $task_id) {

        return DB::update(
            "
                UPDATE tasks
                SET status=6, updated_by=$deleted_by, update_date=NOW()
                WHERE task_id=$task_id;
            "
        );
    }

    public static function add_job($internal_code, $job_description, $price) {

        return DB::insert(
            "
                INSERT IGNORE INTO jobs (internal_code, job_description, price, department_id, status)
                VALUES ('$internal_code', '".htmlentities($job_description)."', $price, 5, 2)
            "
        );
    }

    public static function edit_job($job_id, $internal_code, $job_description, $price) {

        return DB::insert(
            "
                UPDATE IGNORE jobs
                SET
                    internal_code='$internal_code',
                    job_description='".htmlentities($job_description)."',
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

    public static function get_jobs($filter=null, $mode=null) {

        $where = "1";
        $order = "status DESC, internal_code ASC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'SP01':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                break;

                case 'AP01':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                break;

                case 'IA02':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                break;

                case 'PR08':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                break;

                case 'AX01':
                    $where .= "
                        AND jobs.department_id IN (3, 6)
                    ";
                break;

                case 'TR02':
                    $where .= "
                        AND jobs.department_id IN (3)
                    ";
                break;

                default:
                    $where .= " AND false";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND jobs.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT job_id, internal_code, job_description, price, status
                FROM jobs
                WHERE $where
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function enable_job($job_id) {

        return DB::update(
            "
                UPDATE jobs
                SET status=2
                WHERE job_id=$job_id
            "
        );
    }

    public static function disable_job($job_id) {

        return DB::update(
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
                    tasks.seccion, tasks.seccion_origen, tasks.mesa,
                    tasks.cantidad_ingresada, tasks.cantidad_unidades, tasks.cantidad_unidades*tasks.precio_unidad as total,
                    tasks.cantidad_usada,
                    tasks.observations,
                    tasks.calification,
                    user_data.user_data_id AS worker_id, user_data.document_type, user_data.document_number, user_data.name,
                    tasks.created_by, user_accounts.username,
                    jobs.job_id, jobs.internal_code, jobs.job_description, jobs.price,
                    tasks.plant_id, tasks.plant_from_id,
                    products_from.packing AS packing_from,
                    products_to.packing AS packing_to,
                    products_to.shortname AS common_name,
                    TIME_TO_SEC(TIMEDIFF(NOW(), tasks.creation_date)) AS elapsed
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=tasks.created_by
                LEFT JOIN jobs ON jobs.job_id=tasks.job_id
                LEFT JOIN products AS products_from ON products_from.product_id=tasks.plant_from_id
                LEFT JOIN products AS products_to ON products_to.product_id=tasks.plant_id
                LEFT JOIN plant_products ON plant_products.product_id=products_from.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                WHERE tasks.task_id=$task_id
            "
        );
    }

    public static function get_tasks($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "tasks.task_id DESC";

        return DB::select(
            "
                SELECT
                    tasks.task_id, tasks.day, tasks.creation_date,
                    tasks.seccion, tasks.seccion_origen, tasks.mesa,
                    tasks.cantidad_ingresada, tasks.cantidad_unidades, tasks.cantidad_unidades*tasks.precio_unidad as total,
                    tasks.cantidad_usada,
                    tasks.observations,
                    tasks.calification,
                    user_data.document_type, user_data.document_number, user_data.name,
                    tasks.created_by, user_accounts.username,
                    jobs.internal_code, jobs.job_description, jobs.modifier, tasks.precio_unidad AS price,
                    tasks.plant_id, tasks.plant_from_id,
                    products_from.packing AS packing_from,
                    products_to.packing AS packing_to,
                    products_to.shortname AS common_name,
                    TIME_TO_SEC(TIMEDIFF(NOW(), tasks.creation_date)) AS elapsed,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=tasks.created_by
                LEFT JOIN jobs ON jobs.job_id=tasks.job_id
                LEFT JOIN products AS products_from ON products_from.product_id=tasks.plant_from_id
                LEFT JOIN products AS products_to ON products_to.product_id=tasks.plant_id
                LEFT JOIN plant_products ON plant_products.product_id=products_from.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                LEFT JOIN status_descriptions ON status_descriptions.status=tasks.status
                WHERE $where
                ORDER BY $order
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

                case 'SP01':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                    break;

                case 'AP01':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                    break;

                case 'IA02':
                    $where .= "
                        AND jobs.department_id=5
                    ";
                    break;

                case 'AX01':
                    $where .= "
                    ";
                    break;

                case 'HR01':
                    $where .= "
                    ";
                    break;

                case 'TR02':
                    $where .= "
                        AND (
                            tasks.created_by=".$filter['user_id']." AND
                            jobs.department_id=3
                        )
                    ";
                    break;

                default:
                    $where .= " AND false";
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
                        LOWER(user_data.name) LIKE '%".strtolower(htmlentities(trim($filter['worker'])))."%'
                        OR
                        user_data.document_number LIKE '%".strtolower(trim($filter['worker']))."%'
                    )
                ";
            }

            if (isset($filter['labor']) && $filter['labor'] != '') {
                $where .= "
                    AND (
                        LOWER(jobs.job_description) LIKE '%".strtolower(htmlentities(trim($filter['labor'])))."%'
                        OR
                        LOWER(tasks.observations) LIKE '%".strtolower(htmlentities(trim($filter['labor'])))."%'
                    )";
            }

            if (isset($filter['job']) && $filter['job'] != '') {
                $where .= "
                    AND (
                        LOWER(jobs.job_description) LIKE '%".strtolower(htmlentities(trim($filter['job'])))."%'
                        OR
                        LOWER(tasks.observations) LIKE '%".strtolower(htmlentities(trim($filter['job'])))."%'
                    )";
            }

            if (isset($filter['seccion']) && $filter['seccion'] != '') {
                $where .= " AND LOWER(tasks.seccion)='".strtolower($filter['seccion'])."'";
            }

            if (isset($filter['seccion_origen']) && $filter['seccion_origen'] != '') {
                $where .= " AND LOWER(tasks.seccion_origen)='".strtolower($filter['seccion_origen'])."'";
            }

            if (isset($filter['lote']) && $filter['lote'] != '') {
                $where .= " AND tasks.lote=".strtolower($filter['lote'])."";
            }

            if (isset($filter['mesa']) && $filter['mesa'] != '') {
                $where .= " AND tasks.mesa=".strtolower($filter['mesa'])."";
            }

            if (isset($filter['plant']) && $filter['plant'] != '') {
                $where .= " AND (LOWER(plants.common_name) LIKE '%".strtolower(htmlentities($filter['plant']))."%')";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND tasks.status IN (".implode(',', $filter['status']).")";
            }

            if (isset($filter['task_status']) && $filter['task_status'] != null && count($filter['task_status'])>0) {
                $where .= " AND tasks.status IN (".implode(',', $filter['task_status']).")";
            }

            if (isset($filter['min_value'])) {
                $where .= " AND tasks.precio_unidad>=".$filter['min_value'];
            }
        }

        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(tasks.task_id)) AS quantity
                FROM tasks
                LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
                LEFT JOIN user_accounts ON user_accounts.user_id=tasks.created_by
                LEFT JOIN jobs ON jobs.job_id=tasks.job_id
                LEFT JOIN products AS products_from ON products_from.product_id=tasks.plant_from_id
                LEFT JOIN products AS products_to ON products_to.product_id=tasks.plant_id
                LEFT JOIN plant_products ON plant_products.product_id=products_from.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                LEFT JOIN status_descriptions ON status_descriptions.status=tasks.status
                WHERE $where
                GROUP BY tasks.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
        $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
        $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
        $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [4, 7];

        return $filter;
    }
}
?>