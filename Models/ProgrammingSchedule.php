<?
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ProgrammingScheduleModel {

    public static function add_programming_schedule($title, $department_id, $start_date, $end_date, $time_frame_start, $time_frame_end, $selected_workers) {

        $status = DB::insert(
            "
            INSERT INTO programming_schedule (
                title,
                department_id,
                start_date,
                end_date
                time_frame_start,
                time_frame_end

            )

            VALUES (
                '".htmlentities($title)."',
                $department_id,
                $start_date,
                $end_date,
                $time_frame_start,
                $time_frame_end

            )
            "
        );

        if($status == true) {

            $request = DB::select("SELECT MAX(programming_schedule_id) as programming_schedule_id from programming_schedule");
            $inserts = [];

            foreach($selected_workers as $worker) {
                $inserts[] = "(" . $request[0]['programming_schedule_id'] . "," . $worker["employee_id"] . "," . $worker["work_day"] . "," . $worker["work_start_hour"] . "," . $worker["work_start_hour"] . ")";
            }

            if(count($inserts)>0) {
                $status = DB::insert(
                    "
                        INSERT INTO programming_workers(programming_schedule_id, worker_id, day, hour_entrance, hour_departure)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;

    }

}
?>