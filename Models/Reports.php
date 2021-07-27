<?php
error_reporting(-1);

if(!@include_once("Config/DB.php")) {
    include_once("../Config/DB.php");
}

class ReportModel {

    public static function get_movement_types($filter=null, $where="1") {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'associate':
                    $where .= "
                        AND can_create LIKE '%".$filter['user_role']."%'
                    ";
                break;

                case 'collector':
                    $where .= "
                        AND can_create LIKE '%".$filter['user_role']."%'
                    ";
                break;
            }

            if (isset($filter['module']) && $filter['module']!='') { $where .= " AND module='".$filter['module']."'"; }
        }

        return DB::select(
            "
                SELECT movement_type_id, movement_type_description, module
                FROM movement_types
                WHERE $where
            "
        );
    }
}
?>