<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class DispatchModel {

    public static function get_dispatch_resume($filter=null, $where="1", $order_by='products.section ASC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'user':
                    $where .= "
                        AND user_accounts.referrals_id=".$filter['user_id']."
                    ";
                break;*/
            }
            if (isset($filter['product']) && $filter['product'] != '') {
                $where .= " AND LOWER(products.product_description) LIKE '%".strtolower($filter['product'])."%'";
            }
            if (isset($filter['sections']) && $filter['sections'] != null) {
                $where .= " AND products.section IN (".implode(',', $filter['sections']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    SUM(referral_items.quantity) AS quantity,
                    SUM(referral_items.ready) AS ready,
                    SUM(referral_items.loaded) AS loaded,
                    products.product_description, products.section
                FROM referral_items
                LEFT JOIN products ON products.product_id=referral_items.product_id
                WHERE $where
                GROUP BY referral_items.product_id
                ORDER BY $order_by
            "
        );
    }
}
?>
