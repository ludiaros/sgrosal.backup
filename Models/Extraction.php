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
                SET status=19
                WHERE section_id='".implode(',', $section)."' AND status=17 AND start_time<'$datetime'
            "
        );

        $extraction_task = DB::select(
            "
                SELECT extraction_id
                FROM extraction_tasks
                WHERE section_id='".implode(',', $section)."' AND status=17
            "
        );

        if ($extraction_task===null) {
            if (in_array('JDT', $section)) {
                DB::insert(
                    "
                        INSERT INTO extraction_tasks(section_id, start_time, end_time, status)
                        VALUES ('".implode(',', $section)."', '$date 08:00:00', '$date 18:00:00', 18)
                    "
                );
            }
            else {
                DB::insert(
                    "
                        INSERT INTO extraction_tasks(section_id, start_time, status)
                        VALUES ('".implode(',', $section)."', '$start_time', 17)
                    "
                );
            }

            $extraction_task = DB::select(
                "
                    SELECT extraction_id
                    FROM extraction_tasks
                    WHERE section_id='".implode(',', $section)."' AND start_time='$start_time'
                "
            );
        }

        $inserts = array();
        foreach($products as $product) {
            $inserts[] = "(".$extraction_task[0]['extraction_id'].", '".$product['product_id']."', '".$product['details']."', ".($product['quantity']-$product['extracting']).")";
        }
        DB::insert(
            "
                INSERT IGNORE INTO extraction_products (extraction_id, product_id, details, quantity)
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
                    extracting=quantity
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
                SET end_time=NOW(), status=18
                WHERE extraction_id=$extraction_id
            "
        );
    }

    public static function get_extraction_tasks($filter=null) {

        $where = "1";
        $order_by = "extraction_tasks.status ASC , extraction_tasks.extraction_id ASC";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!==null) {
                $where .= " AND extraction_tasks.start_time>='".$filter['referral_date_ini']." 00:00:00'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!==null) {
                $where .= " AND (extraction_tasks.end_time IS NULL OR extraction_tasks.end_time<='".$filter['referral_date_end']." 23:59:59')";
            }
            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                    AND (
                        extraction_tasks.section_id LIKE '%".$filter['keyword']."%'
                        OR
                        LOWER(ext_products.products) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        LOWER(user_data.name) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['product']) && $filter['product']!=='') {
                $where .= " AND LOWER(ext_products.products) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['section']) && $filter['section']!=='') {
                $where .= " AND extraction_tasks.section_id LIKE '%".$filter['section']."%'";
            }
            if (isset($filter['worker']) && $filter['worker']!=='') {
                $where .= " LOWER(user_data.name) LIKE '%".strtolower($filter['worker'])."%'";
            }
            /*
            if (isset($filter['packing']) && $filter['packing']!=='') {
                $where .= " AND LOWER(ext_products.products) LIKE '%".strtolower($filter['packing'])."%'";
            }
            */
        }

        return DB::select(
            "
                SELECT
                    extraction_tasks.extraction_id,
                    extraction_tasks.section_id, extraction_tasks.start_time, extraction_tasks.end_time,
                    /*ext_products.total, ext_products.products,*/
                    GROUP_CONCAT(user_data.name SEPARATOR ';') AS workers,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM extraction_tasks
                /*LEFT JOIN (
                    SELECT SUM(extraction_products.quantity) AS total, extraction_products.extraction_id, GROUP_CONCAT(CONCAT(extraction_products.quantity, '  ', products.product_description, ' (', extraction_products.details, ')') SEPARATOR ';') AS products
                    FROM extraction_products, products
                    WHERE extraction_products.product_id=products.product_id
                    GROUP BY extraction_products.extraction_id
                ) AS ext_products ON ext_products.extraction_id=extraction_tasks.extraction_id*/
                LEFT JOIN extraction_workers ON extraction_workers.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=extraction_tasks.status
                WHERE $where
                GROUP BY extraction_tasks.extraction_id
                ORDER BY $order_by
            "
        );
                /*
                SELECT
                    extraction_tasks.extraction_id,
                    extraction_tasks.section_id, extraction_tasks.start_time, extraction_tasks.end_time,
                    SUM(extraction_products.quantity) AS total,
                    GROUP_CONCAT(
                        CONCAT(extraction_products.quantity, '  ', products.product_description, ' (', extraction_products.details, ')')
                        SEPARATOR ';'
                    ) AS products,
                    GROUP_CONCAT(user_data.name SEPARATOR ';') AS workers,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM extraction_tasks
                LEFT JOIN extraction_products ON extraction_products.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN products ON products.product_id=extraction_products.product_id
                LEFT JOIN extraction_workers ON extraction_workers.extraction_id=extraction_tasks.extraction_id
                LEFT JOIN user_data ON user_data.user_data_id=extraction_workers.worker_id
                LEFT JOIN status_descriptions ON status_descriptions.status=extraction_tasks.status
                WHERE 1 AND extraction_tasks.extraction_id=3666
                GROUP BY extraction_tasks.extraction_id
                ORDER BY extraction_tasks.status ASC , extraction_tasks.extraction_id ASC
                */
    }
}
?>