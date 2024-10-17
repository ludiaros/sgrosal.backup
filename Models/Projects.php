<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ProjectsModel {

    public static function add_projects($title, $start_date, $estimated_time, $units, $department_id, $solicited_by, $scope, $goals, $created_by, $associates, $budgets_items) {

        $status = DB::insert(
            "
            INSERT INTO
            projects (
                title,
                start_date,
                estimated_time,
                units,
                department_id,
                solicited_by,
                scope,
                goals,
                created_by,
                creation_date,
                status
            )

            VALUES (
                '".htmlentities($title)."',
                '$start_date',
                " . ($estimated_time != '' ? $estimated_time : "NULL") . ",
                '".htmlentities($units)."',
                $department_id,
                $solicited_by,
                '".htmlentities($scope)."',
                '".htmlentities($goals)."',
                $created_by,
                NOW(),
                240
            )
            "
        );


        if($status == true) {

            $request = DB::select("SELECT MAX(project_id) as project_id from projects");
            $inserts = [];

            foreach ($associates as $associate) {
                $inserts[] = "(" . $request[0]['project_id'] . ", " . $associate['associate_id'] . ")";
            }

            if (count($inserts) > 0) {
                $status = DB::insert(
                    "
                    INSERT INTO projects_associates (project_id, worker_id)
                    VALUES " . implode(', ', $inserts) . ";
                    "
                );
            }

            $inserts = [];

            foreach ($budgets_items as $item) {
                $inserts[] = "(" . $request[0]['project_id'] . ", '" . htmlentities($item['item']) . "', " . $item['quantity'] . ", " . $item['price'] . ")";
            }

            if (count($inserts) > 0) {
                $status = DB::insert(
                    "
                        INSERT INTO projects_budget (project_id, item, quantity, price)
                        VALUES " . implode(', ', $inserts) . ";
                    "
                );
            }

        }

        return $status;
    }

    public static function add_project_associate($project_id, $worker_id) {
        DB::insert(
            "
                INSERT INTO
                projects_associates(
                    project_id,
                    worker_id
                )
                VALUES (
                    $project_id,
                    $worker_id
                )
            "
        );
    }

    public static function add_project_budget($project_id, $item, $quantity, $price) {
        DB::insert(
            "
                INSERT INTO
                projects_budget (
                    project_id,
                    item,
                    quantity,
                    price
                )
                VALUES (
                    $project_id,
                    '" . htmlentities($item) . "',
                    $quantity,
                    $price
                )
            "
        );
    }

    public static function get_projects($filter = null) {

        $where = self::get_filter_query($filter);
        $order = "projects.status ASC, projects.start_date ASC";

        return DB::select(
            "
            SELECT
                projects.project_id, projects.title as project_name,
                projects.start_date, projects.estimated_time, projects.units, projects.scope, projects.goals,
                user_data.user_data_id AS solicited_by_id, user_data.document_number AS solicited_by_document_number, user_data.name AS solicited_by, departments.department_name,
                user_accounts.username as created_by, projects.creation_date,
                status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
            FROM
                projects
            LEFT JOIN user_data ON user_data.user_data_id = projects.solicited_by
            LEFT JOIN departments ON departments.department_id = projects.department_id
            LEFT JOIN user_accounts ON user_accounts.user_id = projects.created_by
            LEFT JOIN status_descriptions ON status_descriptions.status = projects.status
            WHERE $where
            ORDER BY $order
            "
        );
    }

    public static function get_project($project_id) {

        return DB::select(
            "
            SELECT
                projects.project_id, projects.title as project_name,
                projects.start_date, projects.estimated_time, projects.units, projects.scope, projects.goals,
                user_data.user_data_id AS solicited_by_id, user_data.document_number AS solicited_by_document_number, user_data.name AS solicited_by, departments.department_id, departments.department_name,
                user_accounts.username as created_by, projects.creation_date
            FROM
                projects
            LEFT JOIN user_data ON user_data.user_data_id = projects.solicited_by
            LEFT JOIN departments ON departments.department_id = projects.department_id
            LEFT JOIN user_accounts ON user_accounts.user_id = projects.created_by
            WHERE projects.project_id = $project_id
            "
        );
    }

    public static function get_project_associates($project_id) {
        return DB::select(
            "
                SELECT
                    projects_associates.project_id, projects_associates.worker_id AS associate_id,
                    user_data.name AS associate_name
                FROM
                    projects_associates
                LEFT JOIN user_data ON user_data.user_data_id = projects_associates.worker_id
                WHERE projects_associates.project_id = $project_id
            "
        );
    }

    public static function get_project_budget($project_id) {
        return DB::select(
            "
                SELECT
                    projects_budget.project_budget_id, projects_budget.project_id, projects_budget.item,
                    projects_budget.quantity, projects_budget.price
                FROM
                    projects_budget
                WHERE projects_budget.project_id = $project_id
            "
        );
    }

    public static function update_project($project_id, $title, $start_date, $estimated_time, $units, $department_id, $solicited_by, $scope, $goals, $updated_by) {

        return DB::update(
            "
                UPDATE projects
                SET
                    title = '".htmlentities($title)."',
                    start_date = '$start_date',
                    estimated_time = ".($estimated_time ? $estimated_time : 'NULL').",
                    units = '".htmlentities($units)."',
                    department_id = $department_id,
                    solicited_by = $solicited_by,
                    scope = '".htmlentities($scope)."',
                    goals = '".htmlentities($goals)."',
                    updated_date = NOW(),
                    updated_by = $updated_by
                WHERE projects.project_id = $project_id
            "
        );
    }

    public static function delete_project_associate($project_id, $associate_id) {
        DB::delete(
            "
                DELETE FROM projects_associates
                WHERE projects_associates.project_id = $project_id AND projects_associates.worker_id = $associate_id
            "
        );
    }

    public static function delete_project_budget($project_budget_id) {
        DB::delete(
            "
                DELETE FROM projects_budget
                WHERE projects_budget.project_budget_id = $project_budget_id
            "
        );
    }

    public static function reject_project($project_id) {
        return DB::update(
            "
                UPDATE projects
                SET status = 242
                WHERE projects.project_id = $project_id
            "
        );
    }

    public static function accept_project($project_id) {
        DB::update(
            "
                UPDATE projects
                SET status = 241
                WHERE projects.project_id = $project_id
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter != null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'AX01':
                    $where .= "
                    ";
                break;

                case 'AD01':
                    $where .= "
                    ";
                break;

                default:
                    $where .= "
                        AND (
                            projects.created_by=".$filter['user_id']."
                            OR
                            projects.solicited_by=".$filter['user_id']."
                        )
                    ";
                break;
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND projects.start_date >= '".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND projects.start_date <= '".$filter['date_end']."'";
            }

            if (isset($filter['worker']) && $filter['worker'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower(trim(htmlentities($filter['worker'])))."%'
                        OR
                        user_data.document_number LIKE '%".strtolower(trim($filter['worker']))."%'
                    )
                ";
            }

            if (isset($filter['department']) && $filter['department'] != null && count($filter['department'])>0) {
                $where .= " AND projects.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND projects.status IN (".implode(',', $filter['status']).")";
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
                    COUNT(DISTINCT(projects.project_id)) AS quantity
                FROM
                    projects
                LEFT JOIN user_data ON user_data.user_data_id = projects.solicited_by
                LEFT JOIN departments ON departments.department_id = projects.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id = projects.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status = projects.status
                WHERE $where
                GROUP BY projects.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['referral_date_ini']    = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini']    : date('Y-m-d');
        $filter['referral_date_end']    = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end']    : date('Y-m-d');
        $filter['referral']             = isset($session[$path]['filter']['referral'])          ? $session[$path]['filter']['referral']             : '';
        $filter['client']               = isset($session[$path]['filter']['client'])            ? $session[$path]['filter']['client']               : '';
        $filter['zone']                 = isset($session[$path]['filter']['zone'])              ? $session[$path]['filter']['zone']                 : '';
        $filter['status']               = isset($session[$path]['filter']['status'])            ? $session[$path]['filter']['status']               : [13, 14, 15, 16];

        return $filter;
    }
}