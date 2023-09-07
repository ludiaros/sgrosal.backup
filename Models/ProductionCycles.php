<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class CyclesModel {

    public static function get_product($id) {

        return DB::select(
            "
                SELECT
                    products.product_id, products.product_description, products.price, products.section, products.packing,
                    GROUP_CONCAT(CONCAT(plants.plant_id, ',', plants.common_name) SEPARATOR '|') as plants
                FROM products
                LEFT JOIN plant_products ON plant_products.product_id=products.product_id
                LEFT JOIN plants ON plants.plant_id=plant_products.plant_id
                WHERE products.product_id=$id
            "
        );
    }

    public static function get_production_cycle($cycle_id) {

        $cycle = DB::select(
            "
                SELECT
                    production_cycles.cycle_id,
                    production_cycles.plant_name, production_cycles.details,
                    user_accounts.username, production_cycles.creation_date
                FROM production_cycles
                LEFT JOIN user_accounts ON user_accounts.user_id=production_cycles.created_by
                WHERE cycle_id=$cycle_id
            "
        );

        return (is_array($cycle) ? $cycle[0] : null);
    }

    public static function get_production_cycles($filter) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order']) ? $filter['order'] : "production_cycles.cycle_id ASC");

        return DB::select(
            "
                SELECT
                    production_cycles.cycle_id,
                    production_cycles.plant_name, production_cycles.details,
                    user_accounts.username, production_cycles.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM production_cycles
                LEFT JOIN user_accounts ON user_accounts.user_id=production_cycles.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=production_cycles.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'product':
                    $where .= "
                        AND product_accounts.product_data_id=".$filter['product_id']."
                    ";
                break;*/
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        production_cycles.cycle_id LIKE '%".strtoupper($filter['keyword'])."%'
                        OR
                        LOWER(production_cycles.plant_name) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['status']) && is_array($filter['status'])) {
                $where .= " AND production_cycles.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }
}
?>