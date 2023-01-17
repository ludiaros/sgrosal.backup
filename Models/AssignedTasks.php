<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class AssignedTaskModel {

    public static function add_assigned_task($created_by, $meeting_id, $start_date, $estimated_time, $units, $task_description, $worker_id, $department_id, $observations, $score, $priority) {

        DB::insert(
            "
                INSERT INTO assigned_tasks (
                    meeting_id,
                    start_date,
                    estimated_time,
                    units,
                    task_description,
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
                    $estimated_time,
                    '".htmlentities($units)."',
                    '".htmlentities($task_description)."',
                    ".($worker_id !='' ? $worker_id : NULL).",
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

    public static function edit_assigned_task($task_id, $start_date, $estimated_time, $units, $task_description, $worker_id, $department_id, $observations, $score, $priority) {

        DB::update(
            "
                UPDATE assigned_tasks
                SET
                    start_date='$start_date',
                    estimated_time=$estimated_time,
                    units='".htmlentities($units)."',
                    task_description='".htmlentities($task_description)."',
                    assigned_to=".($worker_id !='' ? $worker_id : NULL).",
                    department_id=$department_id,
                    observations='".htmlentities($observations)."',
                    score=$score,
                    priority=$priority,
                    status=".($worker_id!='' ? 141 : 140)."
                WHERE task_id=$task_id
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

    public static function set_status($task_id, $status) {

        DB::update(
            "
                UPDATE assigned_tasks
                SET status=$status
                WHERE task_id=$task_id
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
                    user_data.user_data_id, user_data.document_type, user_data.document_number, CONCAT(user_data.names, ' ', user_data.surnames) AS name,
                    departments.department_id, departments.department_name,
                    user_accounts.username AS created_by, assigned_tasks.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM
                    assigned_tasks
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
        $order = "assigned_tasks.status ASC, assigned_tasks.priority ASC, assigned_tasks.start_date ASC";

        return DB::select(
            "
                SELECT
                    assigned_tasks.task_id, assigned_tasks.meeting_id,
                    assigned_tasks.start_date, CONCAT(assigned_tasks.estimated_time, ' ', assigned_tasks.units) AS estimated_time,
                    assigned_tasks.task_description, assigned_tasks.observations,
                    assigned_tasks.score, assigned_tasks.priority,
                    CONCAT(user_data.names, ' ', user_data.surnames) AS assigned_to,
                    departments.department_name,
                    user_accounts.username AS created_by, assigned_tasks.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM
                    assigned_tasks
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                LEFT JOIN departments ON departments.department_id=assigned_tasks.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id=assigned_tasks.created_by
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

                case 'SP01':
                    $where .= "
                        AND (
                            assigned_tasks.created_by=".$filter['user_id']."
                            OR
                            assigned_tasks.assigned_to=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                        )
                    ";
                    break;

                case 'IA01':
                    $where .= "
                        AND (
                            assigned_tasks.created_by=".$filter['user_id']."
                            OR
                            assigned_tasks.assigned_to=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                        )
                    ";
                    break;

                case 'IA02':
                    $where .= "
                        AND (
                            assigned_tasks.created_by=".$filter['user_id']."
                            OR
                            assigned_tasks.assigned_to=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                        )
                    ";
                    break;

                default:
                    $where .= "
                        AND FALSE
                    ";
                    break;
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= " AND assigned_tasks.task_description LIKE '%".$filter['keyword']."%'";
            }
        }

        return $where;
    }
}
?>
