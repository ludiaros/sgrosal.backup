<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class PDVDispatchModel {

    public static function add_referral_partial($created_by, $dispatch_date, $worker_id, $items, $referrals, $products, $details, $quantities) {

        if (array_sum($quantities)>0) {

            $creation_date = date('Y-m-d H:i:s');

            $status = DB::insert(
                "
                    INSERT INTO referral_partials (dispatch_date, created_by, creation_date, delivered_by, status)
                    VALUES ('$dispatch_date', $created_by, '$creation_date', $worker_id, 2)
                "
            );

            if ($status==true) {

                $partial = DB::select(
                    "
                        SELECT partial_id
                        FROM referral_partials
                        WHERE creation_date='$creation_date'
                    "
                )[0];

                $inserts = [];
                $updates = [];
                foreach ($items as $i) {
                    if ($quantities[$i]>0) {
                        $inserts[] = "
                            (".$partial['partial_id'].", '".$referrals[$i]['type']."', ".$referrals[$i]['id'].", '".trim($products[$i])."', '".$details[$i]."', ".$quantities[$i].", 3)
                        ";
                        $updates[] = "
                            UPDATE referral_items
                            SET ready=ready+".$quantities[$i]."
                            WHERE
                                referral_type='".$referrals[$i]['type']."' AND
                                referral_id=".$referrals[$i]['id']." AND
                                product_id='".trim($products[$i])."' AND
                                details='".$details[$i]."'
                        ";
                    }
                }
                if (count($inserts)>0) {
                    DB::insert(
                        "
                            INSERT INTO referral_partial_items (partial_id, referral_type, referral_id, product_id, details, quantity, status)
                            VALUES ".implode(',', $inserts)."
                        ",
                        $multi=true
                    );

                    DB::update(implode(';', $updates));
                }

                return $partial;
            }
        }
        return null;
    }

    public static function review_referral_partial_items($reviewed_by, $partial_id, $referral_type, $referral_id, $product_id, $details, $received) {

        DB::update(
            "
                UPDATE referral_partial_items
                SET received=$received, reviewed_by=$reviewed_by, review_date=NOW(), status=2
                WHERE
                    partial_id=$partial_id AND
                    referral_type='$referral_type' AND
                    referral_id=$referral_id AND
                    product_id='$product_id' AND
                    details='$details'
            "
        );

        DB::update(
            "
                UPDATE referral_items
                SET received=$received
                WHERE
                    TRIM(referral_type)=TRIM('$referral_type') AND
                    referral_id=$referral_id AND
                    product_id='$product_id' AND
                    details='$details'
            "
        );
    }

    public static function sync_referral_partial_items($referral_type, $referral_id) {

        $items = PG::query(
            "
                SELECT TRIM(mcnproduct) AS mcnproduct, TRIM(mcndetalle) AS mcndetalle, SUM(mcncantid) AS mcncantid
                FROM manager_rosal.mngmcn
                WHERE mcnref1 LIKE '%$referral_type,$referral_id%'
                GROUP BY TRIM(mcnproduct), TRIM(mcndetalle)
            "
        );

        $updates = [];
        foreach ($items as $item) {
            $updates[] = "
                UPDATE referral_partial_items
                SET amended=".$item['mcncantid']."
                WHERE
                    referral_type='".$referral_type."' AND
                    referral_id='$referral_id' AND
                    product_id='".$item['mcnproduct']."' AND
                    details='".htmlentities($item['mcndetalle'])."'
            ";
        }
        DB::update(implode(';', $updates));
    }

    public static function delete_referral_partial($partial_id) {

        DB::delete(
            "
                DELETE FROM referral_partials
                WHERE partial_id=$partial_id
            "
        );
        DB::delete(
            "
                DELETE FROM referral_partial_items
                WHERE partial_id=$partial_id
            "
        );
    }

    public static function get_referral_items($filter=null) {

        $where = "referral_items.status=21";
        $order_by = 'products.product_description ASC';

        if ($filter!=null) {

            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['referral_type']) && is_array($filter['referral_type'])) {
                $where .= " AND referrals.referral_type IN ('".implode("', '", $filter['referral_type'])."')";
            }
            if (isset($filter['referral_id']) && $filter['referral_id']!=='') {
                $where .= " AND referrals.referral_id LIKE '%".$filter['referral_id']."%'";
            }

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referrals.referral_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referrals.referral_date<='".$filter['referral_date_end']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    referrals.referral_type, referrals.referral_id,
                    products.product_id, products.product_description, referral_items.details, TRIM(products.section) AS section,
                    referral_items.quantity,
                    SUM(referral_partial_items.quantity) AS dispatched,
                    SUM(referral_partial_items.received) AS received,
                    (referral_items.quantity-SUM(IFNULL(referral_partial_items.received, IFNULL(referral_partial_items.quantity, 0)))) AS total,
                    referral_items.status
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                LEFT JOIN referrals ON referrals.referral_type=referral_items.referral_type AND referrals.referral_id=referral_items.referral_id
                LEFT JOIN referral_partial_items ON
                    referral_partial_items.referral_type=referral_items.referral_type AND
                    referral_partial_items.referral_id=referral_items.referral_id AND
                    referral_partial_items.product_id=referral_items.product_id AND
                    referral_partial_items.details=referral_items.details
                WHERE $where
                GROUP BY referrals.referral_type, referrals.referral_id, referral_items.product_id, referral_items.details
                HAVING IFNULL(referral_items.quantity-SUM(IFNULL(referral_partial_items.received, IFNULL(referral_partial_items.quantity, 0))), 0)>0
                ORDER BY $order_by
            "
        );
    }

    public static function get_referral_partial($partial_id) {

        $where = "referral_partials.partial_id=$partial_id";

        return DB::select(
            "
                SELECT
                    referral_partials.partial_id,
                    referral_partials.dispatch_date,
                    created.username AS created_by, referral_partials.creation_date,
                    delivered.name AS delivered_by, referral_partials.delivery_date,
                    referral_partials.status
                FROM referral_partials
                LEFT JOIN user_accounts AS created ON created.user_id=referral_partials.created_by
                LEFT JOIN user_data AS delivered ON delivered.user_data_id=referral_partials.delivered_by
                WHERE $where
            "
        );
    }

    public static function get_referral_partials($filter=null) {

        $where = self::get_filter_query($filter);
        $order = 'referral_partial_items.partial_id DESC, referral_partial_items.status DESC, products.product_description';

        return DB::select(
            "
                SELECT
                    referral_partials.partial_id,
                    referral_partials.dispatch_date,
                    referral_partial_items.referral_type, referral_partial_items.referral_id,
                    products.product_id, products.product_description, referral_partial_items.details,
                    referral_partial_items.quantity, referral_partial_items.received,
                    created.username AS created_by, referral_partials.creation_date,
                    delivered.name AS delivered_by, referral_partials.delivery_date,
                    referral_partials.status
                FROM referral_partial_items
                LEFT JOIN referral_partials ON referral_partials.partial_id=referral_partial_items.partial_id
                LEFT JOIN products ON products.product_id=referral_partial_items.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=referral_partials.created_by
                LEFT JOIN user_data AS delivered ON delivered.user_data_id=referral_partials.delivered_by
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_referral_partial_items($filter=null) {

        $where = self::get_filter_query($filter);
        $order = 'referral_partial_items.status DESC, referral_partial_items.partial_id DESC, products.product_description';

        return DB::select(
            "
                SELECT
                    referral_partials.partial_id,
                    referral_partials.dispatch_date,
                    TRIM(referral_partial_items.referral_type) AS referral_type, referral_partial_items.referral_id,
                    products.product_id, products.product_description, referral_partial_items.details,
                    referral_partial_items.quantity, referral_partial_items.received,
                    created.username AS created_by, referral_partials.creation_date,
                    delivered.name AS delivered_by, referral_partials.delivery_date,
                    referral_partials.status
                FROM referral_partial_items
                LEFT JOIN referral_partials ON referral_partials.partial_id=referral_partial_items.partial_id
                LEFT JOIN products ON products.product_id=referral_partial_items.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=referral_partials.created_by
                LEFT JOIN user_data AS delivered ON delivered.user_data_id=referral_partials.delivered_by
                WHERE $where
                ORDER BY $order
            "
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

            if (isset($filter['partial_id']) && $filter['partial_id']!=='') {
                $where .= " AND referral_partial_items.partial_id=".$filter['partial_id'];
            }

            if (isset($filter['referral_type']) && is_array($filter['referral_type'])) {
                $where .= " AND referral_partial_items.referral_type IN ('".implode("', '", $filter['referral_type'])."')";
            }
            if (isset($filter['referral_id']) && $filter['referral_id']!=='') {
                $where .= " AND referral_partial_items.referral_id LIKE '%".$filter['referral_id']."%'";
            }

            if (isset($filter['referral_date_ini']) && $filter['referral_date_ini']!=='') {
                $where .= " AND referral_partials.dispatch_date>='".$filter['referral_date_ini']."'";
            }
            if (isset($filter['referral_date_end']) && $filter['referral_date_end']!=='') {
                $where .= " AND referral_partials.dispatch_date<='".$filter['referral_date_end']."'";
            }
        }

        return $where;
    }
}
?>