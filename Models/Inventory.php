<?php
error_reporting(-1);

if(!@include_once("Config/DB.php")) {
    include_once("../Config/DB.php");
}

class InventoryModel {

    public static function get_plants() {

        return DB::select(
            "
                SELECT plant_id, scientific_name, common_name
                FROM plants
                WHERE 1
            "
        );
    }
}
?>
