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
                220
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

}