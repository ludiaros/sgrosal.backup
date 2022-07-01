<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class CashboxModel {

    public static function add_movement($created_by, $department_id, $position_name, $movement_title, $movement_description) {

        DB::insert(
            "
                INSERT INTO movements (department_id, position_name, movement_title, movement_description, created_by, creation_date, status)
                VALUES ($department_id, '$position_name', '$movement_title', '$movement_description', $created_by, NOW(), 110)
            "
        );
    }

    public static function edit_movement($user_id, $movement_id, $content) {

        /*DB::update(
            "
                UPDATE movements
                SET observations='$observations', tracking_code='$tracking_code', status=41
                WHERE report_id=$report_id AND status=40 AND '$tracking_code'!=''
            "
        );*/
    }

    public static function add_movement_section($user_id, $section_type, $movement_id, $chapter_id, $section_id, $section_index, $section_title) {

        DB::insert(
            "
                INSERT INTO movement_sections (movement_id, chapter_id, section_id, section_type, section_index, section_title, section_content, created_by, creation_date, status)
                VALUES ($movement_id, $chapter_id, $section_id, '$section_type', $section_index, '$section_title', '', $user_id, NOW(), 113)
            "
        );
    }

    public static function delete_movement_section($user_id, $hb_section_id) {

        DB::update(
            "
                UPDATE movement_sections
                SET status=114, updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function update_movement_section($user_id, $hb_section_id, $content) {

        DB::update(
            "
                UPDATE movement_sections
                SET section_content='".htmlentities($content)."', updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
        return true;
    }

    public static function get_movement_sections($movement_id) {

        $where = "movement_sections.movement_id=$movement_id";

        $data = DB::select(
            "
                SELECT
                    movement_sections.hb_section_id,
                    movement_sections.movement_id, movement_sections.chapter_id, movement_sections.section_id,
                    movement_sections.section_type, movement_sections.section_index,
                    movement_sections.section_title, movement_sections.section_content,
                    movement_sections.created_by, movement_sections.creation_date,
                    movement_sections.approved_by, movement_sections.approve_date,
                    status
                FROM movement_sections
                WHERE $where
            "
        );

        $chapters = array();

        if ($data!=null) {
            foreach ($data as $row) {
                if ($row['section_type']=='chapter') {
                    $chapters[$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['hb_section_id']]['movement_id'] = $row['movement_id'];
                    $chapters[$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['hb_section_id']]['section_content'] = $row['section_content'];
                }
                if ($row['section_type']=='section') {
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['movement_id'] = $row['movement_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['chapter_id'] = $row['chapter_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_content'] = $row['section_content'];
                }
                if ($row['section_type']=='subsection') {
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['movement_id'] = $row['movement_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['chapter_id'] = $row['chapter_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_id'] = $row['section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_content'] = $row['section_content'];
                }
            }
        }

        return $chapters;
    }

    public static function get_movement($movement_id) {

        return DB::select(
            "
                SELECT
                    movements.movement_id,
                    movements.movement_title, movements.movement_description,
                    movements.created_by, movements.creation_date,
                    departments.department_name,
                    created.username AS created_by,
                    updated.username AS updated_by
                FROM movements
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                WHERE movements.movement_id=$movement_id
            "
        );
    }

    public static function get_movements($filter=null) {

        $where = "1";
        $order = "movements.movement_id";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where .= "
                        AND movements.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND movements.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    movements.movement_id,
                    movements.movement_title, movements.movement_description,
                    departments.department_name, movements.position_name,
                    created.username AS created_by, movements.creation_date,
                    updated.username AS updated_by, movements.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM movements
                LEFT JOIN departments ON departments.department_id=movements.department_id
                LEFT JOIN user_accounts AS created ON created.user_id=movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=movements.status
                WHERE $where
                ORDER BY $order
            "
        );
    }
}
?>