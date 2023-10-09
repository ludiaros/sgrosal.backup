<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class ExtractionModel {

    public static function add_extraction_task($section, $products, $workers) {

        $start_time = date('Y-m-d H:i:s');
        $date = date('Y-m-d');
        $datetime = date('Y-m-d 00:00:00');

        DB::update(
            "
                UPDATE extraction_tasks
                SET status=12
                WHERE section_id='".implode(',', $section)."' AND status=10 AND start_time<'$datetime'
            "
        );

        $extraction_task = DB::select(
            "
                SELECT extraction_id
                FROM extraction_tasks
                WHERE section_id='".implode(',', $section)."' AND status=10
            "
        );

        if ($extraction_task===null) {
            if (in_array('JDT', $section)) {
                DB::insert(
                    "
                        INSERT INTO extraction_tasks(section_id, start_time, end_time, status)
                        VALUES ('".implode(',', $section)."', '$date 08:00:00', '$date 18:00:00', 9)
                    "
                );
                $extraction_task = DB::select(
                    "
                        SELECT extraction_id
                        FROM extraction_tasks
                        WHERE section_id='".implode(',', $section)."' AND start_time='$date 08:00:00'
                    "
                );
            }
            else {
                DB::insert(
                    "
                        INSERT INTO extraction_tasks(section_id, start_time, status)
                        VALUES ('".implode(',', $section)."', '$start_time', 10)
                    "
                );
                $extraction_task = DB::select(
                    "
                        SELECT extraction_id
                        FROM extraction_tasks
                        WHERE section_id='".implode(',', $section)."' AND start_time='$start_time'
                    "
                );
            }
        }

        $inserts = array();
        foreach($products as $product) {
            $inserts[] = "
                (
                    ".$extraction_task[0]['extraction_id'].",
                    '".$product['product_id']."',
                    '".$product['details']."',
                    (SELECT products.packing FROM products WHERE products.product_id=extraction_products.product_id AND products.packing IS NOT NULL AND products.packing!=''),
                    ".($product['quantity']-$product['extracting'])."
                )
            ";
        }
        DB::insert(
            "
                INSERT IGNORE INTO extraction_products (extraction_id, product_id, details, packing, quantity)
                VALUES ".implode(', ', $inserts)."
            "
        );

        $inserts = array();
        foreach($workers as $worker) {
            $inserts[] = "(".$extraction_task[0]['extraction_id'].", ".$worker['user_data_id'].", NOW())";
        }
        DB::insert(
            "
                INSERT IGNORE INTO extraction_workers(extraction_id, worker_id, start_time)
                VALUES ".implode(', ', $inserts)."
            "
        );

        DB::update(
            "
                UPDATE
                    referral_items, products
                SET
                    referral_items.extracting=referral_items.quantity
                WHERE
                    products.section IN ('".implode("', '", $section)."')
                    AND
                    referral_items.product_id=products.product_id
            "
        );
    }

    public static function stop_extraction_task($extraction_id) {
        DB::update(
            "
                UPDATE extraction_tasks
                SET end_time=NOW(), status=11
                WHERE extraction_id=$extraction_id
            "
        );
    }

    public static function get_workers_by_day($date_ini, $date_end) {

        $where = "(extraction_tasks.status=9 OR extraction_tasks.status=11)";

        if ($date_ini!='') {
            $where .= " AND DATE(extraction_tasks.start_time)>='$date_ini'";
        }
        if ($date_end!='') {
            $where .= " AND DATE(extraction_tasks.end_time)<='$date_end'";
        }

        return DB::select(
            "
                /*SELECT logs.log_date AS task_date, user_data.name, '09:00:00' AS work_time, ' | | | | ' AS tasks
                FROM logs
                JOIN user_accounts ON user_accounts.user_id=logs.user_id
                JOIN user_data ON user_data.user_data_id=user_accounts.user_data_id
                WHERE logs.role_name IN ('DP01', 'PR01')
                UNION*/
                SELECT
                    DATE(extraction_tasks.start_time) AS task_date,
                    user_data.name,
                    SEC_TO_TIME(
                        SUM(
                            TIME_TO_SEC(IF(extraction_tasks.status=9, NOW(), extraction_tasks.end_time))
                            -
                            TIME_TO_SEC(IF(extraction_tasks.status=9, NOW(), extraction_tasks.start_time))
                        )
                    ) AS work_time,
                    GROUP_CONCAT(
                        CONCAT(
                            extraction_tasks.extraction_id, '|',
                            extraction_tasks.section_id, '|',
                            extraction_tasks.start_time, '|',
                            extraction_tasks.end_time, '|',
                            TIMEDIFF(extraction_tasks.end_time, extraction_tasks.start_time)
                        )
                        ORDER BY extraction_tasks.status ASC
                        SEPARATOR '!'
                    ) AS tasks
                FROM extraction_workers
                INNER JOIN extraction_tasks ON extraction_tasks.extraction_id=extraction_workers.extraction_id
                INNER JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                WHERE $where
                GROUP BY DATE(extraction_tasks.start_time), extraction_workers.worker_id
                ORDER BY task_date DESC
            "
        );
    }

    public static function get_workers_with_packing($date_ini, $date_end) {

        $where = "(extraction_tasks.status=9 OR extraction_tasks.status=11)";

        if ($date_ini!='') {
            $where .= " AND DATE(extraction_tasks.start_time)>='$date_ini'";
        }
        if ($date_end!='') {
            $where .= " AND DATE(extraction_tasks.end_time)<='$date_end'";
        }

        return DB::select(
            "
                SELECT user_data.name, SUM(extraction_products.quantity) AS quantity, extraction_products.packing
                FROM extraction_workers
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN extraction_tasks ON extraction_tasks.extraction_id=extraction_workers.extraction_id
                LEFT JOIN extraction_products ON extraction_products.extraction_id=extraction_tasks.extraction_id
                WHERE $where AND extraction_products.packing IS NOT NULL AND extraction_products.packing!=''
                GROUP BY extraction_workers.worker_id, extraction_products.packing
            "
        );
    }

    public static function get_extraction_task($extraction_id) {

        $where = "extraction_tasks.extraction_id=$extraction_id";

        return DB::select(
            "
                SELECT
                    extraction_tasks.extraction_id,
                    extraction_tasks.section_id, extraction_tasks.start_time, extraction_tasks.end_time,
                    GROUP_CONCAT(user_data.name SEPARATOR '!') AS workers,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM extraction_tasks
                LEFT JOIN extraction_workers ON extraction_workers.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=extraction_tasks.status
                WHERE $where
                GROUP BY extraction_tasks.extraction_id
            "
        );
    }

    public static function get_extraction_tasks($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "extraction_tasks.status ASC , extraction_tasks.extraction_id ASC";

        return DB::select(
            "
                SELECT
                    extraction_tasks.extraction_id,
                    extraction_tasks.section_id, extraction_tasks.start_time, extraction_tasks.end_time,
                    GROUP_CONCAT(user_data.name SEPARATOR '!') AS workers,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM extraction_tasks
                LEFT JOIN extraction_workers ON extraction_workers.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=extraction_tasks.status
                WHERE $where
                GROUP BY extraction_tasks.extraction_id
                ORDER BY $order
            "
        );
    }

    public static function get_products_by_extraction_id($extraction_id) {

        $where = "extraction_id=$extraction_id";

        return DB::select(
            "
                SELECT
                    products.product_id,
                    products.product_description, products.section, extraction_products.details,
                    extraction_products.quantity, 0 AS extracting
                FROM extraction_products
                LEFT JOIN products ON products.product_id=extraction_products.product_id
                WHERE $where
            "
        );
    }

    public static function get_workers_by_extraction_id($extraction_id) {

        $where = "extraction_id=$extraction_id";

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.name
                FROM extraction_workers
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                WHERE $where
            "
        );
    }

    public static function get_extraction_products($extraction_ids) {

        $where = "extraction_id IN (".implode(', ', $extraction_ids).")";

        return DB::select(
            "
                SELECT
                    extraction_products.extraction_id,
                    SUM(extraction_products.quantity) AS total,
                    GROUP_CONCAT(CONCAT(extraction_products.quantity, '  ', products.product_description, ' (', extraction_products.details, ')') SEPARATOR '!') AS products
                FROM extraction_products
                LEFT JOIN products ON products.product_id=extraction_products.product_id
                WHERE $where
                GROUP BY extraction_products.extraction_id
            ",
            'FIRSTCOLUMNASKEY'
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!==null) {
                $where .= "
                    AND extraction_tasks.start_time>='".$filter['referral_date_ini']." 00:00:00'
                ";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!==null) {
                $where .= "
                    AND (extraction_tasks.end_time IS NULL OR extraction_tasks.end_time<='".$filter['referral_date_end']." 23:59:59')
                ";
            }
            if (isset($filter['product']) && $filter['product']!=='') {
                $where .= "
                    AND extraction_tasks.extraction_id IN (
                        SELECT
                            extraction_products.extraction_id
                        FROM
                            extraction_products, products
                        WHERE
                            extraction_products.product_id=products.product_id
                            AND (
                                products.product_id LIKE '%".strtolower($filter['product'])."%'
                                OR
                                LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'
                                OR
                                LOWER(products.packing) LIKE '%".strtolower($filter['product'])."%'
                            )
                    )
                ";
            }
            if (isset($filter['section']) && $filter['section']!=='') {
                $where .= "
                    AND extraction_tasks.section_id LIKE '%".$filter['section']."%'
                ";
            }
            if (isset($filter['worker']) && $filter['worker']!=='') {
                $where .= "
                    AND LOWER(user_data.name) LIKE '%".strtolower($filter['worker'])."%'
                ";
            }
        }

        return $where;
    }
}
?>