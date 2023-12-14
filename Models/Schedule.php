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
                foreach($days as $worker) {
                    $inserts[]="
                        (
                            ".$request[0]['schedule_id'].",
                            '".$worker["worker_id"]."',
                            '".$worker["work_day"]."',
                            ".($worker['hour_ini1']!='' ? "'".$worker['hour_ini1'].":00'" : 'NULL').",
                            ".($worker['hour_end1']!='' ? "'".$worker['hour_end1'].":00'" : 'NULL').",
                            ".($worker['hour_ini2']!='' ? "'".$worker['hour_ini2'].":00'" : 'NULL').",
                            ".($worker['hour_end2']!='' ? "'".$worker['hour_end2'].":00'" : 'NULL').",
                            '".$worker['normal']."',
                            '".$worker['extra']."'
                        )
                    ";
                }
            }

            if(count($inserts) > 0) {
                $status=DB::insert(
                    "
                        INSERT INTO scheduled_workers (
                            schedule_id,
                            worker_id,
                            day,
                            hour_ini1,
                            hour_end1,
                            hour_ini2,
                            hour_end2,
                            normal,
                            extra
                        )
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }

        }

        return $status;

    }

    public static function add_scheduled_worker($schedule_id, $worker_id, $day, $hour_ini1, $hour_end1, $hour_ini2, $hour_end2, $normal, $extra) {

        DB::insert(
            "
            INSERT INTO scheduled_workers (
                schedule_id,
                worker_id,
                day,
                hour_ini1,
                hour_end1,
                hour_ini2,
                hour_end2,
                normal,
                extra
            )

            VALUES(
                $schedule_id,
                $worker_id,
                '$day',
                ".($hour_ini1!='' ? "'".$hour_ini1.":00'" : 'NULL').",
                ".($hour_end1!='' ? "'".$hour_end1.":00'" : 'NULL').",
                ".($hour_ini2!='' ? "'".$hour_ini2.":00'" : 'NULL').",
                ".($hour_end2!='' ? "'".$hour_end2.":00'" : 'NULL').",
                $normal,
                $extra
            )
            "
        );
    }

    public static function add_schedule_review($scheduled_workers_id, $review_date, $hour_ini1, $hour_end1, $hour_ini2, $hour_end2, $normal, $extra, $hours) {

        $inserts = [];

        for($i=0; $i<count($scheduled_workers_id); $i++) {

            if (isset($hours[$i])) {

                $total = ((strtotime($hour_end1[$i]) - strtotime($hour_ini1[$i])) + (strtotime($hour_end2[$i]) - strtotime($hour_ini2[$i])))/3600;
                $normals = min($total, $normal[$i]);
                $extras = max(0, $total-$normals);

                $inserts[] = "
                    (
                        ". $scheduled_workers_id[$i].",
                        '".$review_date."',
                        ".($hour_ini1[$i]!='' ? "'".$hour_ini1[$i]."'" : 'NULL').",
                        ".($hour_end1[$i]!='' ? "'".$hour_end1[$i]."'" : 'NULL').",
                        ".($hour_ini2[$i]!='' ? "'".$hour_ini2[$i]."'" : 'NULL').",
                        ".($hour_end2[$i]!='' ? "'".$hour_end2[$i]."'" : 'NULL').",
                        $normals,
                        $extras,
                        210
                    )
                ";
            }
        }

        if(count($inserts)>0) {

            DB::insert(
                "
                    INSERT INTO schedule_review (
                        scheduled_worker_id,
                        review_date,
                        hour_ini1,
                        hour_end1,
                        hour_ini2,
                        hour_end2,
                        normal,
                        extra,
                        status
                    )
                    VALUES ".implode(',', $inserts)."
                "
            );
        }
    }

    public static function add_schedule_manual_review($reviewed_by, $worker_id, $day, $review_date, $hour_ini, $hour_end) {

        $extras = (strtotime($hour_end) - strtotime($hour_ini))/3600;

        DB::insert(
            "
                INSERT INTO schedule_manual_reviews (
                    worker_id,
                    day,
                    hour_ini,
                    hour_end,
                    extra,
                    reviewed_by,
                    review_date,
                    status
                )
                VALUES (
                    '$worker_id',
                    '$day',
                    ".($hour_ini!='' ? "'".$hour_ini."'" : 'NULL').",
                    ".($hour_end!='' ? "'".$hour_end."'" : 'NULL').",
                    $extras,
                    $reviewed_by,
                    '$review_date',
                    210
                )
            "
        );
    }

    public static function edit_scheduled_worker($scheduled_worker_id, $day, $hour_ini1, $hour_end1, $hour_ini2, $hour_end2, $normal, $extra) {

        DB::update(
            "
                UPDATE scheduled_workers
                SET
                    day='$day',
                    hour_ini1=".($hour_ini1!='' ? "'".$hour_ini1."'" : 'NULL').",
                    hour_end1=".($hour_end1!='' ? "'".$hour_end1."'" : 'NULL').",
                    hour_ini2=".($hour_ini2!='' ? "'".$hour_ini2."'" : 'NULL').",
                    hour_end2=".($hour_end2!='' ? "'".$hour_end2."'" : 'NULL').",
                    normal=$normal,
                    extra=$extra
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

    public static function liquidate_hours($updated_by, $reviews) {

        $updates = [];

        foreach ($reviews as $review) {

            $review = json_decode($review, true);
            if ($review['type']=='auto') {
                $updates[] = "
                    UPDATE schedule_review
                    SET updated_by=$updated_by, update_date=NOW(), status=211
                    WHERE review_id=".$review['review_id']."
                ";
            }
            if ($review['type']=='manual') {
                $updates[] = "
                    UPDATE schedule_manual_reviews
                    SET updated_by=$updated_by, update_date=NOW(), status=211
                    WHERE review_id=".$review['review_id']."
                ";
            }
        }

        if (count($updates)>0) {
            DB::update(
                implode(';', $updates),
                true
            );
        }
    }

    public static function delete_scheduled_worker($scheduled_worker_id) {

        DB::delete(
            "
                DELETE FROM scheduled_workers
                WHERE scheduled_workers.scheduled_workers_id=$scheduled_worker_id
            "
        );
    }

    public static function get_date_range($status) {

        $review_dates = DB::select(
            "
                SELECT MIN(review_date) AS min, MAX(review_date) AS max
                FROM schedule_review
                WHERE status=210
            "
        );

        $manual_dates = DB::select(
            "
                SELECT MIN(review_date) AS min, MAX(review_date) AS max
                FROM schedule_manual_reviews
                WHERE status=210
            "
        );

        return [
            'min'=>min($review_dates[0]['min'], $manual_dates[0]['min']),
            'max'=>max($review_dates[0]['max'], $manual_dates[0]['max'])
        ];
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
                            scheduled_workers.hour_ini1, '|',
                            scheduled_workers.hour_end1, '|',
                            IFNULL(scheduled_workers.hour_ini2, ''), '|',
                            IFNULL(scheduled_workers.hour_end2, '')
                        )
                        ORDER BY user_data.name, scheduled_workers.scheduled_workers_id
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
                    schedule.schedule_id, schedule.title, schedule.department_id,
                    schedule.date_ini, schedule.date_end,
                    schedule.time_ini, schedule.time_end
                FROM schedule
                WHERE schedule.schedule_id=$schedule_id
            "
        );
    }

    public static function get_scheduled_workers($schedule_id) {

        return DB::select(
            "
                SELECT
                    scheduled_workers.scheduled_workers_id,
                    scheduled_workers.worker_id,
                    user_data.document_type, user_data.document_number, user_data.name,
                    scheduled_workers.day,
                    scheduled_workers.hour_ini1, scheduled_workers.hour_end1,
                    scheduled_workers.hour_ini2, scheduled_workers.hour_end2,
                    TIME_TO_SEC(
                        ADDTIME(
                            IFNULL(TIMEDIFF(scheduled_workers.hour_end1, scheduled_workers.hour_ini1), '00:00:00'),
                            IFNULL(TIMEDIFF(scheduled_workers.hour_end2, scheduled_workers.hour_ini2), '00:00:00')
                        )
                    )/3600 AS diff_hour,
                    scheduled_workers.normal, scheduled_workers.extra
                FROM schedule
                LEFT JOIN scheduled_workers ON scheduled_workers.schedule_id=schedule.schedule_id
                LEFT JOIN user_data ON user_data.document_number=scheduled_workers.worker_id
                WHERE schedule.schedule_id=$schedule_id
            "
        );
    }

    public static function get_scheduled_worker($scheduled_worker_id) {

        return DB::select(
            "
                SELECT
                    scheduled_workers.scheduled_workers_id,
                    scheduled_workers.worker_id,
                    user_data.document_type, user_data.document_number, user_data.name,
                    scheduled_workers.day,
                    scheduled_workers.hour_ini1, scheduled_workers.hour_end1,
                    scheduled_workers.hour_ini2, scheduled_workers.hour_end2,
                    scheduled_workers.normal, scheduled_workers.extra
                FROM schedule
                LEFT JOIN scheduled_workers ON schedule.schedule_id=scheduled_workers.schedule_id
                LEFT JOIN user_data ON scheduled_workers.worker_id=user_data.document_number
                WHERE scheduled_workers.scheduled_workers_id=$scheduled_worker_id
            "
        );
    }

    public static function get_schedule_reviews($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    'auto' as type,
                    schedule_review.review_id,
                    schedule.title,
                    scheduled_workers.day,
                    schedule_review.review_date,
                    schedule_review.hour_ini1, schedule_review.hour_end1,
                    schedule_review.hour_ini2, schedule_review.hour_end2,
                    schedule_review.normal, schedule_review.extra,
                    TIME_TO_SEC(
                        ADDTIME(
                            IFNULL(TIMEDIFF(schedule_review.hour_end1, schedule_review.hour_ini1), '00:00:00'),
                            IFNULL(TIMEDIFF(schedule_review.hour_end2, schedule_review.hour_ini2), '00:00:00')
                        )
                    )/3600 AS diff_hour,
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

    public static function get_schedule_manual_reviews($filter=null) {

        $where = "1";
        $order = "schedule_manual_reviews.review_date ASC, user_data.document_number";

        if ($filter!=null) {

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

                case 'HR01':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        schedule_manual_reviews.reviewed_by=".$filter['user_id']."
                    ";
                    break;
            }

            if(isset($filter['review_ini']) && $filter['review_ini']!='') {
                $where .= " AND schedule_manual_reviews.review_date>='".$filter['review_ini']."'";
            }

            if(isset($filter['review_end']) && $filter['review_end']!='') {
                $where .= " AND schedule_manual_reviews.review_date<='".$filter['review_end']."'";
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

            if (isset($filter['days']) && $filter['days'] != null && count($filter['days'])>0) {
                $where .= " AND schedule_manual_reviews.day IN ('".implode("','", $filter['days'])."')";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND schedule_manual_reviews.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    'manual' as type,
                    schedule_manual_reviews.review_id,
                    '' AS title,
                    schedule_manual_reviews.day,
                    schedule_manual_reviews.review_date,
                    schedule_manual_reviews.hour_ini AS hour_ini1, schedule_manual_reviews.hour_end AS hour_end1,
                    '' AS hour_ini2, '' AS hour_end2,
                    0 AS normal, schedule_manual_reviews.extra,
                    TIME_TO_SEC(IFNULL(TIMEDIFF(schedule_manual_reviews.hour_end, schedule_manual_reviews.hour_ini), '00:00:00'))/3600 AS diff_hour,
                    user_data.document_type, user_data.document_number, user_data.name,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM schedule_manual_reviews
                LEFT JOIN user_data ON user_data.document_number=schedule_manual_reviews.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=schedule_manual_reviews.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_scheduled_worker_schedule($worker_id, $day) {

        return DB::select(
            "
                SELECT scheduled_workers.scheduled_workers_id
                FROM scheduled_workers
                WHERE scheduled_workers.worker_id=$worker_id AND scheduled_workers.day='".$day."'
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

                case 'AX01':
                    $where .= "
                    ";
                    break;

                case 'AD01':
                    $where .= "
                    ";
                    break;

                case 'HR01':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND schedule.created_by=".$filter['user_id']."
                    ";
                    break;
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

        if (isset($filter['extra']) && $filter['extra']==true) {
            $where .= " AND schedule_review.extra>0";
        }
        if (isset($filter['days']) && $filter['days'] != null && count($filter['days'])>0) {
            $where .= " AND scheduled_workers.day IN ('".implode("','", $filter['days'])."')";
        }

        if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
            $where .= " AND schedule_review.status IN (".implode(',', $filter['status']).")";
        }

        return $where;
    }
}
?>