<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ScheduleModel {

    public static function add_schedule($created_by, $title, $department_id, $start_date, $end_date, $time_frame_start, $time_frame_end, $selected_workers) {

        $status = DB::insert(
            "
                INSERT INTO schedule (
                    title,
                    department_id,
                    start_date,
                    end_date,
                    time_frame_start,
                    time_frame_end,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '".htmlentities($title)."',
                    $department_id,
                    '$start_date',
                    '$end_date',
                    '$time_frame_start',
                    '$time_frame_end',
                    $created_by,
                    NOW(),
                    2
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

    public static function add_scheduled_worker($schedule_id, $worker_id, $day, $hour_entrance, $hour_departure) {

        DB::insert(
            "
            INSERT INTO scheduled_workers (
                schedule_id,
                worker_id,
                day,
                hour_entrance,
                hour_departure
            )

            VALUES(
                $schedule_id,
                $worker_id,
                '$day',
                '$hour_entrance',
                '$hour_departure'
            )
            "
        );
    }

    public static function add_review_schedule($scheduled_workers_id, $hours_entrances, $hours_departures, $review_date, $worked_complete_hours) {
        $inserts = [];
        $stopAt = count($hours_entrances);
        for($i = 1; $i <= $stopAt; $i++){

            $status = '';
            if(isset($worked_complete_hours[$i-1])) {
                $status = $worked_complete_hours[$i-1];
            } else {
                $status = 211;
            }

            $inserts[] =
                "(". $scheduled_workers_id[$i] . ", '" . $hours_entrances[$i] . "', '" . $hours_departures[$i] . "', '" . $review_date . "', " . $status . ")";
        }

        if(count($inserts)>0) {
            DB::insert(
                "
                    INSERT INTO review_schedule (scheduled_worker_id, hour_entrance, hour_departure, review_date, status)
                    VALUES ". implode(',', $inserts) . "
                "
            );
        }
    }

    public static function edit_scheduled_worker($scheduled_worker_id, $day, $hour_entrance, $hour_departure) {

        DB::update(
            "
              UPDATE scheduled_workers
              SET
                day = '$day',
                hour_entrance = '$hour_entrance',
                hour_departure = '$hour_departure'
              WHERE scheduled_workers.scheduled_workers_id = $scheduled_worker_id
            "
        );
    }

    public static function edit_schedule($schedule_id, $title, $department_id, $start_date, $end_date, $time_frame_start, $time_frame_end) {

        DB::update(
            "
              UPDATE schedule
              SET
                title = '$title',
                start_date = '$start_date',
                end_date = '$end_date',
                department_id = $department_id,
                time_frame_start = '$time_frame_start',
                time_frame_end = '$time_frame_end'
              WHERE schedule.schedule_id = $schedule_id
            "
        );
    }


    public static function delete_scheduled_worker($scheduled_worker_id) {

        DB::delete(
            "
            DELETE FROM scheduled_workers
            WHERE scheduled_workers.scheduled_workers_id = $scheduled_worker_id
            "
        );
    }


    public static function get_schedules($filter=null) {
DB::set_debug(true);
        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    schedule.schedule_id,
                    schedule.title,
                    schedule.start_date, schedule.end_date, schedule.time_frame_start, schedule.time_frame_end,
                    GROUP_CONCAT(
                        CONCAT(
                            scheduled_workers.scheduled_workers_id, '|',
                            user_data.document_number, '|',
                            user_data.name, '|',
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

    public static function get_schedule($schedule_id) {

        return DB::select(
            "
                SELECT
                schedule.schedule_id, schedule.title, schedule.department_id, schedule.start_date, schedule.end_date,
                schedule.time_frame_start, schedule.time_frame_end
                FROM
                schedule
                WHERE schedule.schedule_id = $schedule_id
            "
        );
    }

    public static function get_scheduled_workers($schedule_id) {

        return DB::select(
            "
            SELECT
            scheduled_workers.scheduled_workers_id, scheduled_workers.worker_id, scheduled_workers.day, scheduled_workers.hour_entrance, scheduled_workers.hour_departure, TIMEDIFF(scheduled_workers.hour_departure, scheduled_workers.hour_entrance) AS diff_hour,
            user_data.document_number, user_data.name
            FROM
            schedule
            LEFT JOIN scheduled_workers ON schedule.schedule_id = scheduled_workers.schedule_id
            LEFT JOIN user_data ON scheduled_workers.worker_id = user_data.user_data_id
            WHERE schedule.schedule_id = $schedule_id

            "
        );
    }

    public static function get_review_schedule($filter = null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
            SELECT
            review_schedule.hour_entrance, review_schedule.hour_departure, TIMEDIFF(review_schedule.hour_departure, review_schedule.hour_entrance) AS diff_hour, review_schedule.review_date,
            scheduled_workers.day, schedule.title, user_data.document_number, user_data.name, status_descriptions.status,
            status_descriptions.icon, status_descriptions.class, status_descriptions.title as status_title
            FROM
            review_schedule
            LEFT JOIN scheduled_workers ON scheduled_workers.scheduled_workers_id = review_schedule.scheduled_worker_id
            LEFT JOIN schedule ON scheduled_workers.schedule_id = schedule.schedule_id
            LEFT JOIN user_data ON user_data.user_data_id = scheduled_workers.worker_id
            LEFT JOIN status_descriptions ON status_descriptions.status = review_schedule.status
            WHERE $where
            "
        );

    }

    public static function get_scheduled_worker($schedule_id, $scheduled_worker_id, $filter = null) {

        return DB::select(
            "
            SELECT
            scheduled_workers.scheduled_workers_id, scheduled_workers.worker_id, scheduled_workers.day, scheduled_workers.hour_entrance, scheduled_workers.hour_departure,
            user_data.document_number, user_data.name
            FROM
            schedule
            LEFT JOIN scheduled_workers ON schedule.schedule_id = scheduled_workers.schedule_id
            LEFT JOIN user_data ON scheduled_workers.worker_id = user_data.user_data_id
            WHERE schedule.schedule_id = $schedule_id AND scheduled_workers.scheduled_workers_id = $scheduled_worker_id

            "
        );
    }

    public static function get_scheduled_worker_schedule($worker_id, $day, $hour_entrance, $hour_departure) {

        return DB::select(
            "
            SELECT
            scheduled_workers.day, scheduled_workers.hour_entrance, scheduled_workers.hour_departure
            FROM
            scheduled_workers
            WHERE scheduled_workers.worker_id = $worker_id
            AND scheduled_workers.day = '" . $day . "'
            AND (
                ('$hour_entrance' >= scheduled_workers.hour_entrance AND '$hour_entrance' <= scheduled_workers.hour_departure)
                OR ('$hour_departure' >= scheduled_workers.hour_entrance AND '$hour_departure' <= scheduled_workers.hour_departure)
                OR ('$hour_entrance' <= scheduled_workers.hour_entrance AND '$hour_departure' >= scheduled_workers.hour_departure)
            );
            "
        );

    }

    public static function get_schedule_days($schedule_id) {

        return DB::select(
            "
            SELECT
            scheduled_workers.day
            FROM
            scheduled_workers
            WHERE scheduled_workers.schedule_id = $schedule_id
            GROUP BY scheduled_workers.day
            "
        );
    }


    public static function get_filter_query($filter) {

        $where = 1;

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND schedule.created_by=".$filter['user_id']."
                    ";
                    break;
            }

            if (isset($filter['validate']) && $filter['validate']===true) {
                $where .= " AND cashbox_accounts.validate=TRUE";
            }
        }

        if(isset($filter['start_date']) && $filter['start_date'] != '') {
            $where .= " AND schedule.end_date >= '".$filter['start_date'] . "' AND schedule.start_date <= '" . $filter['start_date'] . "'";
        }

        if(isset($filter['end_date']) && $filter['end_date'] != '') {
            $where .= " AND schedule.start_date <= '".$filter['end_date'] . "' AND schedule.end_date >= '" . $filter['end_date'] . "'";
        }

        if(isset($filter['start_date_historial']) && isset($filter['end_date_historial']) && $filter['start_date_historial'] != '' && $filter['end_date_historial'] != '') {
            $where .= " AND review_schedule.review_date  BETWEEN '".$filter['start_date_historial'] . "' AND '" . $filter['end_date_historial'] . "'";
        }

        if (isset($filter['keyword']) && $filter['keyword'] != '') {
            $where .= "
                AND (
                    LOWER(user_data.name) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                    OR
                    user_data.document_number LIKE '%".strtolower($filter['keyword'])."%'
                )
            ";
        }

        if (isset($filter['review_status']) && $filter['review_status'] != null && count($filter['review_status'])>0) {
            $where .= " AND review_schedule.status IN (".implode(',', $filter['review_status']).")";
        }

        return $where;
    }
}
?>