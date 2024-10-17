<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class AssignedTasksModel {

    public static function add_assigned_task($created_by, $meeting_id, $start_date, $estimated_time, $units, $task_description, $type_id, $worker_id, $department_id, $observations, $score, $priority) {

        return DB::insert(
            "
                INSERT INTO assigned_tasks (
                    meeting_id,
                    start_date,
                    estimated_time,
                    units,
                    task_description,
                    type_id,
                    assigned_to,
                    department_id,
                    observations,
                    score,
                    priority,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $meeting_id,
                    '$start_date',
                    ".($estimated_time!='' ? $estimated_time : 'NULL').",
                    '".htmlentities($units)."',
                    '".htmlentities($task_description)."',
                    $type_id,
                    ".($worker_id !='' ? $worker_id : 'NULL').",
                    $department_id,
                    '".htmlentities($observations)."',
                    $score,
                    $priority,
                    $created_by,
                    NOW(),
                    ".($worker_id!='' ? 141 : 140)."
                )
            "
        );
    }

    public static function add_task_time($created_by, $task_id, $day, $start_hour, $end_hour, $details) {

        DB::insert(
            "
                INSERT INTO assigned_task_times (
                    task_id,
                    day,
                    start_hour,
                    end_hour,
                    details,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $task_id,
                    '$day',
                    '$start_hour',
                    '$end_hour',
                    '".htmlentities($details)."',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function edit_assigned_task($task_id, $start_date, $estimated_time, $units, $task_description, $type_id, $worker_id, $department_id, $observations, $score, $priority) {

        return DB::update(
            "
                UPDATE assigned_tasks
                SET
                    start_date='$start_date',
                    estimated_time=$estimated_time,
                    units='".htmlentities($units)."',
                    task_description='".htmlentities($task_description)."',
                    type_id=$type_id,
                    assigned_to=".($worker_id !='' ? $worker_id : 'NULL').",
                    department_id=$department_id,
                    observations='".htmlentities($observations)."',
                    score=$score,
                    priority=$priority,
                    status=".($worker_id!='' ? 141 : 140)."
                WHERE task_id=$task_id
            "
        );
    }

    public static function edit_task_time($time_id, $day, $start_hour, $end_hour, $details) {

        DB::update(
            "
                UPDATE assigned_task_times
                SET
                    day='$day',
                    start_hour='$start_hour',
                    end_hour='$end_hour',
                    details='".htmlentities($details)."',
                    status=3
                WHERE time_id=$time_id
            "
        );
    }

    public static function set_priority($task_id, $priority) {

        DB::update(
            "
                UPDATE assigned_tasks
                SET priority=$priority
                WHERE task_id=$task_id
            "
        );
    }

    public static function set_score($task_id, $score) {

        DB::update(
            "
                UPDATE assigned_tasks
                SET score=$score
                WHERE task_id=$task_id
            "
        );
    }

    public static function complete_assigned_task($reviewed_by, $task_id) {

        return DB::update(
            "
                UPDATE assigned_tasks
                SET reviewed_by=$reviewed_by, review_date=NOW(), status=142
                WHERE task_id=$task_id
            "
        );
    }

    public static function reject_assigned_task($reviewed_by, $task_id) {

        return DB::update(
            "
                UPDATE assigned_tasks
                SET reviewed_by=$reviewed_by, review_date=NOW(), status=143
                WHERE task_id=$task_id
            "
        );
    }

    public static function get_types() {

        return DB::select(
            "
                SELECT type_id, type_description
                FROM task_types
                WHERE status=2
            "
        );
    }

    public static function get_task_time($time_id) {

        return DB::select(
            "
                SELECT
                    time_id,
                    task_id, day, start_hour, end_hour, details,
                    created_by, creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM assigned_task_times
                LEFT JOIN status_descriptions ON status_descriptions.status=assigned_task_times.status
                WHERE time_id=$time_id
            "
        );
    }

    public static function get_task_times($filter) {

        $where = "1";

        if ($filter!=null) {
            if (isset($filter['task_id']) && $filter['task_id']!='') {
                $where .= " AND assigned_task_times.task_id=".$filter['task_id'];
            }
            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND assigned_task_times.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    assigned_task_times.time_id, assigned_task_times.task_id,
                    assigned_task_times.day,
                    assigned_task_times.start_hour, assigned_task_times.end_hour,
                    TIMEDIFF(assigned_task_times.end_hour, assigned_task_times.start_hour) AS total,
                    assigned_task_times.details,
                    user_accounts.username AS created_by, assigned_task_times.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM assigned_task_times
                LEFT JOIN user_accounts ON user_accounts.user_id=assigned_task_times.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=assigned_task_times.status
                WHERE $where
            "
        );
    }

    public static function get_assigned_task($task_id) {

        return DB::select(
            "
                SELECT
                    assigned_tasks.task_id, assigned_tasks.meeting_id,
                    assigned_tasks.start_date, assigned_tasks.estimated_time, assigned_tasks.units,
                    assigned_tasks.task_description, assigned_tasks.observations,
                    assigned_tasks.score, assigned_tasks.priority,
                    task_types.type_id, task_types.type_description,
                    user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                    departments.department_id, departments.department_name,
                    user_accounts.username AS created_by, assigned_tasks.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM
                    assigned_tasks
                LEFT JOIN task_types ON task_types.type_id=assigned_tasks.type_id
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                LEFT JOIN departments ON departments.department_id=assigned_tasks.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id=assigned_tasks.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=assigned_tasks.status
                WHERE task_id=$task_id
            "
        );
    }

    public static function get_assigned_tasks($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "assigned_tasks.status ASC, assigned_tasks.priority DESC, assigned_tasks.score ASC, assigned_tasks.start_date ASC";

        return DB::select(
            "
                SELECT
                    assigned_tasks.task_id, assigned_tasks.meeting_id,
                    assigned_tasks.start_date, assigned_tasks.estimated_time, assigned_tasks.units,
                    assigned_tasks.task_description, assigned_tasks.observations,
                    assigned_tasks.score, assigned_tasks.priority,
                    task_types.type_id, task_types.type_description,
                    user_data.name AS assigned_to,
                    departments.department_name,
                    user_accounts.username AS created_by, assigned_tasks.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM
                    assigned_tasks
                LEFT JOIN task_types ON task_types.type_id=assigned_tasks.type_id
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                LEFT JOIN departments ON departments.department_id=assigned_tasks.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id=assigned_tasks.created_by
                LEFT JOIN user_data AS account_data ON account_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN status_descriptions ON status_descriptions.status=assigned_tasks.status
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

                case 'AD01':
                    $where .= "
                    ";
                    break;

                case 'AX01':
                    $where .= "
                    ";
                    break;

                case 'MK01':
                    $where .= "
                        AND (
                            assigned_tasks.created_by=".$filter['user_id']."
                            OR
                            departments.department_name='MARKETING'
                            OR
                            assigned_tasks.assigned_to=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                            OR
                            assigned_tasks.assigned_to IN (SELECT user_data_id FROM user_accounts WHERE role_id IN (27, 34))
                        )
                    ";
                break;

                default:
                    $where .= "
                        AND (
                            assigned_tasks.created_by=".$filter['user_id']."
                            OR
                            assigned_tasks.assigned_to=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                        )
                    ";
                    break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND assigned_tasks.start_date >= '".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND assigned_tasks.start_date <= '".$filter['date_end']."'";
            }

            if (isset($filter['type']) && $filter['type'] != null && count($filter['type'])>0) {
                $where .= " AND assigned_tasks.type_id IN (".implode(',', $filter['type']).")";
            }

            if (isset($filter['department']) && $filter['department'] != null && count($filter['department'])>0) {
                $where .= " AND assigned_tasks.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['worker']) && $filter['worker'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower(trim(htmlentities($filter['worker'])))."%'
                        OR
                        user_data.document_number LIKE '%".strtolower(trim($filter['worker']))."%'
                        OR
                        LOWER(account_data.name) LIKE '%".strtolower(trim(htmlentities($filter['worker'])))."%'
                        OR
                        account_data.document_number LIKE '%".strtolower(trim($filter['worker']))."%'
                    )
                ";
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        LOWER(assigned_tasks.task_description) LIKE '%".$filter['keyword']."%'
                        OR
                        LOWER(assigned_tasks.observations) LIKE '%".strtolower(trim($filter['worker']))."%'
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND assigned_tasks.status IN (".implode(',', $filter['status']).")";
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
                    COUNT(DISTINCT(assigned_tasks.task_id)) AS quantity
                FROM assigned_tasks
                LEFT JOIN task_types ON task_types.type_id=assigned_tasks.type_id
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                LEFT JOIN departments ON departments.department_id=assigned_tasks.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id=assigned_tasks.created_by
                LEFT JOIN user_data AS account_data ON account_data.user_data_id=user_accounts.user_data_id
                LEFT JOIN status_descriptions ON status_descriptions.status=assigned_tasks.status
                WHERE $where
                GROUP BY assigned_tasks.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
        $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
        $filter['type']         = isset($session[$path]['filter']['type'])          ? $session[$path]['filter']['type']         : array();
        $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : array();
        $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
        $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
        $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(140,141,142);

        return $filter;
    }
}
?>