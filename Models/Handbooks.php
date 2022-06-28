<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class HandbooksModel {

    public static function add_handbook($created_by, $worker_id, $event_type, $start_date, $days, $diagnosis_code, $diagnosis_description, $observations) {

        $smdlv = 1000000/30;

        $contract = DB::select(
            "
                SELECT wage, eps, arl
                FROM contract_information
                WHERE worker_id=$worker_id
            "
        );

        if ($event_type=='A.T.') {
            $days_debt = $days;
            $payment = $contract[0]['wage']/30;
            $payroll = 0;
            $eps = $contract[0]['arl'];
        }
        else {
            $days_debt = ($days>2 ? $days-2: 0);
            $payment = ($contract[0]['wage']*2/3/30>$smdlv ? $contract[0]['wage']*2/3/30 : $smdlv);
            $payroll = ($days>2 ? 2: $days);
            $eps = $contract[0]['eps'];
        }

        DB::insert(
            "
                INSERT INTO handbooks (
                    worker_id,
                    event_type,
                    start_date,
                    end_date,
                    diagnosis_code,
                    diagnosis_description,
                    observations,
                    eps,
                    tracking_code,
                    value,
                    payroll,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $worker_id,
                    '$event_type',
                    '$start_date',
                    DATE_ADD('$start_date', INTERVAL ".($days-1)." DAY),
                    '$diagnosis_code',
                    '$diagnosis_description',
                    '$observations',
                    '$eps',
                    '',
                    $days_debt*$payment,
                    $payroll*$payment,
                    $created_by,
                    NOW(),
                    40
                )
            "
        );
    }

    public static function edit_handbook($user_id, $handbook_id, $content) {

        /*DB::update(
            "
                UPDATE handbooks
                SET observations='$observations', tracking_code='$tracking_code', status=41
                WHERE report_id=$report_id AND status=40 AND '$tracking_code'!=''
            "
        );*/
    }

    public static function add_handbook_section($user_id, $section_type, $handbook_id, $chapter_id, $section_id, $section_index, $section_title) {

        DB::insert(
            "
                INSERT INTO handbook_sections (handbook_id, chapter_id, section_id, section_type, section_index, section_title, section_content, created_by, creation_date, status)
                VALUES ($handbook_id, $chapter_id, $section_id, '$section_type', $section_index, '$section_title', '', $user_id, NOW(), 113)
            "
        );
    }

    public static function delete_handbook_section($user_id, $hb_section_id) {

        DB::update(
            "
                UPDATE handbook_sections
                SET status=114, updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function update_handbook_section($user_id, $hb_section_id, $content) {

        return DB::update(
            "
                UPDATE handbook_sections
                SET section_content='".$content."', updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function get_handbook_sections($handbook_id) {

        $where = "handbook_sections.handbook_id=$handbook_id";

        $data = DB::select(
            "
                SELECT
                    handbook_sections.hb_section_id,
                    handbook_sections.handbook_id, handbook_sections.chapter_id, handbook_sections.section_id,
                    handbook_sections.section_type, handbook_sections.section_index,
                    handbook_sections.section_title, handbook_sections.section_content,
                    handbook_sections.created_by, handbook_sections.creation_date,
                    handbook_sections.approved_by, handbook_sections.approve_date,
                    status
                FROM handbook_sections
                WHERE $where
            "
        );

        $chapters = array();

        if ($data!=null) {
            foreach ($data as $row) {
                if ($row['section_type']=='chapter') {
                    $chapters[$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['hb_section_id']]['handbook_id'] = $row['handbook_id'];
                    $chapters[$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['hb_section_id']]['section_content'] = $row['section_content'];
                }
                if ($row['section_type']=='section') {
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['handbook_id'] = $row['handbook_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['chapter_id'] = $row['chapter_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_content'] = $row['section_content'];
                }
                if ($row['section_type']=='subsection') {
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['handbook_id'] = $row['handbook_id'];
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

    public static function get_handbook($handbook_id) {

        return DB::select(
            "
                SELECT
                    handbooks.handbook_id,
                    handbooks.handbook_title, handbooks.handbook_description,
                    handbooks.created_by, handbooks.creation_date,
                    departments.department_name,
                    created.username AS created_by,
                    updated.username AS updated_by
                FROM handbooks
                LEFT JOIN departments ON departments.department_id=handbooks.department_id
                LEFT JOIN user_accounts AS created ON created.user_id=handbooks.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=handbooks.updated_by
                WHERE handbooks.handbook_id=$handbook_id
            "
        );
    }

    public static function get_handbooks($filter=null) {

        $where = "1";
        $order = "handbooks.handbook_id";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where .= "
                        AND handbooks.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND handbooks.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    handbooks.handbook_id,
                    handbooks.handbook_title, handbooks.handbook_description,
                    departments.department_name, department_positions.position_name,
                    created.username AS created_by, handbooks.creation_date,
                    updated.username AS updated_by, handbooks.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM handbooks
                LEFT JOIN departments ON departments.department_id=handbooks.department_id
                LEFT JOIN department_positions ON department_positions.position_id=handbooks.position_id
                LEFT JOIN user_accounts AS created ON created.user_id=handbooks.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=handbooks.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=handbooks.status
                WHERE $where
                ORDER BY $order
            "
        );
    }
}
?>