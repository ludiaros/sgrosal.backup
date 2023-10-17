<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ScheduleModel {

    public static function add_schedule($title, $department_id, $start_date, $end_date, $time_frame_start, $time_frame_end, $selected_workers) {

        $status = DB::insert(
            "
            INSERT INTO schedule (
                title,
                department_id,
                start_date,
                end_date,
                time_frame_start,
                time_frame_end

            )

            VALUES (
                '".htmlentities($title)."',
                $department_id,
                '$start_date',
                '$end_date',
                '$time_frame_start',
                '$time_frame_end'

            )
            "
        );

        if($status == true) {

            $request = DB::select("SELECT MAX(schedule_id) as schedule_id from schedule");
            $inserts = [];

            foreach($selected_workers as $worker) {
                $inserts[] = "(" . $request[0]['schedule_id'] . "," . $worker["employee_id"] . ", '" . $worker["work_day"] . "' , '" . $worker['hour_entrance'] . "' , '". $worker['hour_departure'] . "' )";
            }
            
            if(count($inserts) > 0) {
                $status = DB::insert(
                    "
                        INSERT INTO scheduled_workers(schedule_id, worker_id, day, hour_entrance, hour_departure)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
            
        }

        return $status;

    }

    public static function get_schedules($filter = null) {

        $where = "1";
        return DB::select(
            "
            SELECT
            schedule.schedule_id, schedule.title, schedule.start_date, schedule.end_date, schedule.time_frame_start, schedule.time_frame_end,
            GROUP_CONCAT(
                CONCAT(
                    scheduled_workers.scheduled_workers_id, '|',
                    user_data.name, '|',
                    scheduled_workers.worker_id, '|',
                    scheduled_workers.day, '|',
                    scheduled_workers.hour_entrance, '|',
                    scheduled_workers.hour_departure
                )
                SEPARATOR '!'
            ) As selected_workers,
            departments.department_name
            FROM schedule
            LEFT JOIN scheduled_workers ON schedule.schedule_id = scheduled_workers.schedule_id
            LEFT JOIN departments ON departments.department_id = schedule.department_id
            LEFT JOIN user_data ON scheduled_workers.worker_id = user_data.user_data_id
            WHERE $where
            GROUP BY schedule.schedule_id


            "
        );
    }
}
?>