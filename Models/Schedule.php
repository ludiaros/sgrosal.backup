<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class ScheduleModel {

    public static function add_schedule($created_by, $title, $department_id, $date_ini, $date_end, $time_ini, $time_end, $workers) {

        $status=DB::insert(
            "
                INSERT INTO schedule (
                    title,
                    department_id,
                    date_ini,
                    date_end,
                    time_ini,
                    time_end,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '".htmlentities($title)."',
                    $department_id,
                    '$date_ini',
                    '$date_end',
                    '$time_ini',
                    '$time_end',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );

        if($status == true) {

            $request=DB::select("SELECT MAX(schedule_id) as schedule_id from schedule");
            $inserts=[];

            foreach($workers as $days) {
                foreach($days as $hours) {
                    foreach($hours as $worker) {
                        $inserts[]="
                            (
                                ".$request[0]['schedule_id'].",
                                '".$worker["worker_id"]."',
                                '".$worker["work_day"]."',
                                '".$worker['hour_ini']."',
                                '".$worker['hour_end']."',
                                '".$worker['extra']."'
                            )
                        ";
                    }
                }
            }

            if(count($inserts) > 0) {
                $status=DB::insert(
                    "
                        INSERT INTO scheduled_workers (schedule_id, worker_id, day, hour_ini, hour_end, extra)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }

        }

        return $status;

    }

    public static function add_scheduled_worker($schedule_id, $worker_id, $day, $time_ini, $time_end) {

        DB::insert(
            "
            INSERT INTO scheduled_workers (
                schedule_id,
                worker_id,
                day,
                time_ini,
                time_end
            )

            VALUES(
                $schedule_id,
                $worker_id,
                '$day',
                '$time_ini',
                '$time_end'
            )
            "
        );
    }

    public static function add_schedule_review($scheduled_workers_id, $hour_extra, $hour_ini, $hour_end, $review_date, $worked_complete_hours) {

        $inserts=[];

        for($i=1; $i<=count($hour_ini); $i++){

            $status=211;

            if(isset($worked_complete_hours[$i-1])) {
                $status=$worked_complete_hours[$i-1];
            }

            $inserts[]="
                (
                    ". $scheduled_workers_id[$i].",
                    '".$hour_ini[$i]."',
                    '".$hour_end[$i]."',
                    ".$hour_extra[$i].",
                    '".$review_date."',
                    ".$status."
                )
            ";
        }

        if(count($inserts)>0) {
            DB::insert(
                "
                    INSERT INTO schedule_review (scheduled_worker_id, hour_ini, hour_end, extra, review_date, status)
                    VALUES ".implode(',', $inserts)."
                "
            );
        }
    }

    public static function edit_scheduled_worker($scheduled_worker_id, $day, $time_ini, $time_end) {

        DB::update(
            "
              UPDATE scheduled_workers
              SET
                day='$day',
                time_ini='$time_ini',
                time_end='$time_end'
              WHERE scheduled_workers.scheduled_workers_id=$scheduled_worker_id
            "
        );
    }

    public static function edit_schedule($schedule_id, $title, $department_id, $date_ini, $date_end, $time_ini, $time_end) {

        DB::update(
            "
              UPDATE schedule
              SET
                title='$title',
                date_ini='$date_ini',
                date_end='$date_end',
                department_id=$department_id,
                time_ini='$time_ini',
                time_end='$time_end'
              WHERE schedule.schedule_id=$schedule_id
            "
        );
    }


    public static function delete_scheduled_worker($scheduled_worker_id) {

        DB::delete(
            "
            DELETE FROM scheduled_workers
            WHERE scheduled_workers.scheduled_workers_id=$scheduled_worker_id
            "
        );
    }


    public static function get_schedules($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "schedule.date_ini DESC";

        return DB::select(
            "
                SELECT
                    schedule.schedule_id,
                    schedule.title,
                    schedule.date_ini, schedule.date_end, schedule.time_ini, schedule.time_end,
                    GROUP_CONCAT(
                        CONCAT(
                            scheduled_workers.scheduled_workers_id, '|',
                            user_data.document_number, '|',
                            user_data.name, '|',
                            scheduled_workers.day, '|',
                            scheduled_workers.hour_ini, '|',
                            scheduled_workers.hour_end
                        )
                        ORDER BY user_data.name, scheduled_workers.day, scheduled_workers.hour_ini
                        SEPARATOR '!'
                    ) As selected_workers,
                    departments.department_name
                FROM schedule
                LEFT JOIN scheduled_workers ON scheduled_workers.schedule_id=schedule.schedule_id
                LEFT JOIN departments ON departments.department_id=schedule.department_id
                LEFT JOIN user_data ON user_data.document_number=scheduled_workers.worker_id
                WHERE $where
                GROUP BY schedule.schedule_id
                ORDER BY $order
            "
        );
    }

    public static function get_schedule($schedule_id) {

        return DB::select(
            "
                SELECT
                schedule.schedule_id, schedule.title, schedule.department_id, schedule.date_ini, schedule.date_end,
                schedule.time_ini, schedule.time_end
                FROM
                schedule
                WHERE schedule.schedule_id=$schedule_id
            "
        );
    }

    public static function get_scheduled_workers($schedule_id) {

        return DB::select(
            "
                SELECT
                    scheduled_workers.scheduled_workers_id,
                    user_data.document_number, user_data.name,
                    scheduled_workers.day, scheduled_workers.hour_ini, scheduled_workers.hour_end,
                    TIMEDIFF(scheduled_workers.hour_end, scheduled_workers.hour_ini) AS diff_hour,
                    scheduled_workers.extra
                FROM schedule
                LEFT JOIN scheduled_workers ON scheduled_workers.schedule_id=schedule.schedule_id
                LEFT JOIN user_data ON user_data.document_number=scheduled_workers.worker_id
                WHERE schedule.schedule_id=$schedule_id
            "
        );
    }

    public static function get_schedule_review($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    schedule_review.hour_ini, schedule_review.hour_end, schedule_review.extra,
                    TIMEDIFF(schedule_review.hour_end, schedule_review.hour_ini) AS diff_hour,
                    schedule_review.review_date,
                    scheduled_workers.day, schedule.title,
                    user_data.document_type, user_data.document_number, user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM schedule_review
                LEFT JOIN scheduled_workers ON scheduled_workers.scheduled_workers_id=schedule_review.scheduled_worker_id
                LEFT JOIN schedule ON scheduled_workers.schedule_id=schedule.schedule_id
                LEFT JOIN user_data ON user_data.document_number=scheduled_workers.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=schedule_review.status
                WHERE $where
            "
        );

    }

    public static function get_scheduled_worker($schedule_id, $scheduled_worker_id, $filter=null) {

        return DB::select(
            "
                SELECT
                    scheduled_workers.scheduled_workers_id,
                    scheduled_workers.worker_id,
                    scheduled_workers.day, scheduled_workers.time_ini, scheduled_workers.time_end,
                    user_data.document_number, user_data.name
                FROM schedule
                LEFT JOIN scheduled_workers ON schedule.schedule_id=scheduled_workers.schedule_id
                LEFT JOIN user_data ON scheduled_workers.worker_id=user_data.user_data_id
                WHERE schedule.schedule_id=$schedule_id AND scheduled_workers.scheduled_workers_id=$scheduled_worker_id
            "
        );
    }

    public static function get_scheduled_worker_schedule($worker_id, $day, $hour_ini, $hour_end) {

        return DB::select(
            "
                SELECT scheduled_workers.day, scheduled_workers.hour_ini, scheduled_workers.hour_end
                FROM scheduled_workers
                WHERE
                    scheduled_workers.worker_id=$worker_id AND
                    scheduled_workers.day='".$day."' AND (
                        ('$hour_ini'>=scheduled_workers.hour_ini AND '$hour_ini'<=scheduled_workers.hour_end) OR
                        ('$hour_end'>=scheduled_workers.hour_ini AND '$hour_end'<=scheduled_workers.hour_end) OR
                        ('$hour_ini'<=scheduled_workers.hour_ini AND '$hour_end'>=scheduled_workers.hour_end)
                    )
            "
        );

    }

    public static function get_schedule_days($schedule_id) {

        return DB::select(
            "
                SELECT scheduled_workers.day
                FROM scheduled_workers
                WHERE scheduled_workers.schedule_id=$schedule_id
                GROUP BY scheduled_workers.day
            "
        );
    }


    public static function get_filter_query($filter) {

        $where=1;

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

        if(isset($filter['date_ini']) && $filter['date_ini']!='') {
            $where .= " AND schedule.date_ini>='".$filter['date_ini']."'";
        }

        if(isset($filter['date_end']) && $filter['date_end']!='') {
            $where .= " AND schedule.date_end<='".$filter['date_end']."'";
        }

        if(isset($filter['review_ini']) && $filter['review_ini']!='') {
            $where .= " AND schedule_review.review_date>='".$filter['review_ini']."'";
        }

        if(isset($filter['review_end']) && $filter['review_end']!='') {
            $where .= " AND schedule_review.review_date<='".$filter['review_end']."'";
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

        if (isset($filter['extra']) && $filter['extra']!="") {
            $where .= " AND schedule_review.extra=".$filter['extra']."";
        }

        if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
            $where .= " AND schedule_review.status IN (".implode(',', $filter['status']).")";
        }

        return $where;
    }
}
?>