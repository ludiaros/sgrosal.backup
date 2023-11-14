<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Models/Utilities.php") ? "Models/Utilities.php" : "../Models/Utilities.php");

class FundStateModel {

    public static function add_state($created_by, $department_id, $position_name, $state_title, $state_description) {

        DB::insert(
            "
                INSERT INTO states (
                    department_id,
                    position_name,
                    state_title,
                    state_description,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $department_id,
                    '".htmlentities($position_name)."',
                    '".htmlentities($state_title)."',
                    '".htmlentities($state_description)."',
                    $created_by,
                    NOW(),
                    110
                )
            "
        );
    }

    public static function edit_state($user_id, $state_id, $content) {

        /*DB::update(
            "
                UPDATE states
                SET observations='$observations', tracking_code='$tracking_code', status=41
                WHERE report_id=$report_id AND status=40 AND '$tracking_code'!=''
            "
        );*/
    }

    public static function delete_state($state_id) {

        DB::update(
            "
                UPDATE states
                SET status=114
                WHERE state_id=$state_id
            "
        );
    }

    public static function add_state_section($user_id, $section_type, $state_id, $chapter_id, $section_id, $section_index, $section_title) {

        DB::update(
            "
                UPDATE state_sections
                SET section_index=section_index
                WHERE state_id=$state_id AND chapter_id=$chapter_id AND section_id=$section_id AND section_type='$section_type' AND section_index>=$section_index
            "
        );

        DB::insert(
            "
                INSERT INTO state_sections (state_id, chapter_id, section_id, section_type, section_index, section_title, section_content, created_by, creation_date, status)
                VALUES ($state_id, $chapter_id, $section_id, '$section_type', $section_index, '".htmlentities($section_title)."', '', $user_id, NOW(), 113)
            "
        );
    }

    public static function delete_state_section($user_id, $hb_section_id) {

        $section = DB::select(
            "
                SELECT state_id, chapter_id, section_id, section_type, section_index
                FROM state_sections
                WHERE hb_section_id=$hb_section_id
            "
        )[0];

        DB::update(
            "
                UPDATE
                    state_sections
                SET
                    section_index=section_index-1
                WHERE
                    state_id=".$section['state_id']."
                    AND
                    chapter_id=".$section['chapter_id']."
                    AND
                    section_id=".$section['section_id']."
                    AND
                    section_type='".$section['section_type']."'
                    AND
                    section_index>=".$section['section_index']."
            "
        );

        DB::update(
            "
                UPDATE state_sections
                SET status=114, updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function update_state_section($home, $user_id, $hb_section_id, $content) {

        $file = "states/".$hb_section_id.".html";

        if ($content!="") {
            $document = new DOMDocument();
            $document->loadHTML($content);

            $images = $document->getElementsByTagName("img");

            foreach ($images as $image) {

                $old_src = $image->getAttribute("src");
                $new_src = $hb_section_id."_".rand(1000, 9999).".png";

                if (Utilities::base64_to_file($old_src, $new_src, __DIR__."/../uploads")) {

                    $content = str_replace($old_src, "$home/uploads/".$new_src, $content);
                }
            }
        }
        file_put_contents(__DIR__."/../Views/states/".$file, $content);

        return DB::update(
            "
                UPDATE state_sections
                SET section_content='".addslashes($file)."', updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function edit_section_title($hb_section_id, $section_index, $section_title) {

        $section = DB::select(
            "
                SELECT state_id, chapter_id, section_id, section_type
                FROM state_sections
                WHERE hb_section_id=$hb_section_id
            "
        )[0];

        DB::update(
            "
                UPDATE
                    state_sections
                SET
                    section_index=section_index+1
                WHERE
                    state_id=".$section['state_id']."
                    AND
                    chapter_id=".$section['chapter_id']."
                    AND
                    section_id=".$section['section_id']."
                    AND
                    section_type='".$section['section_type']."'
                    AND
                    section_index>=$section_index
            "
        );

        DB::update(
            "
                UPDATE state_sections
                SET section_index=$section_index, section_title='".htmlentities($section_title)."'
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function auto_update($user_id, $state_id) {

        $sections = DB::select(
            "
                SELECT state_sections.hb_section_id, state_sections.state_id, state_sections.section_content
                FROM state_sections
                WHERE state_id=$state_id
            "
        );

        $home = "http://".$_SERVER['HTTP_HOST']."/sgrosal";

        foreach ($sections as $section) {

            self::update_state_section($home, $user_id, $section['hb_section_id'], html_entity_decode($section['section_content']));
        }
    }
    public static function get_state_sections($state_id) {

        $where = "state_sections.state_id=$state_id AND state_sections.status=113";

        $data = DB::select(
            "
                SELECT
                    state_sections.hb_section_id,
                    state_sections.state_id, state_sections.chapter_id, state_sections.section_id,
                    state_sections.section_type, state_sections.section_index,
                    state_sections.section_title, state_sections.section_content,
                    state_sections.created_by, state_sections.creation_date,
                    state_sections.approved_by, state_sections.approve_date,
                    state_sections.status
                FROM state_sections
                JOIN states ON state_sections.state_id=states.state_id
                WHERE $where
                ORDER BY state_sections.chapter_id, state_sections.section_id, state_sections.section_index
            "
        );

        $chapters = array();

        if ($data!=null) {
            foreach ($data as $row) {
                if ($row['section_type']=='chapter') {
                    $chapters[$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['hb_section_id']]['state_id'] = $row['state_id'];
                    $chapters[$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['hb_section_id']]['section_content'] = $row['section_content'];
                    $chapters[$row['hb_section_id']]['status'] = $row['status'];
                }
                if ($row['section_type']=='section') {
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['state_id'] = $row['state_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['chapter_id'] = $row['chapter_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_content'] = $row['section_content'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['status'] = $row['status'];
                }
                if ($row['section_type']=='subsection') {
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['state_id'] = $row['state_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['chapter_id'] = $row['chapter_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_id'] = $row['section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['section_content'] = $row['section_content'];
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['status'] = $row['status'];
                }
            }
        }

        return $chapters;
    }

    public static function get_state($state_id) {

        return DB::select(
            "
                SELECT
                    states.state_id,
                    states.state_title, states.state_description,
                    states.created_by, states.creation_date,
                    departments.department_name,
                    created.username AS created_by,
                    updated.username AS updated_by
                FROM states
                LEFT JOIN departments ON departments.department_id=states.department_id
                LEFT JOIN user_accounts AS created ON created.user_id=states.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=states.updated_by
                WHERE states.state_id=$state_id
            "
        );
    }

    public static function get_states($filter=null) {

        $where_left = "1";
        $where_right= "1";
        $order = "user_data.name ASC";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                /*case 'worker':
                    $where_left .= "
                        AND loans.worker_id=".$filter['user_id']."
                    ";
                break;*/
            }

            if (isset($filter['worker']) && $filter['worker']!='') {
                $where_left .= "
                    AND (
                        LOWER(user_data.document_number) LIKE'%".strtolower($filter['worker'])."%'
                        OR
                        LOWER(user_data.name) LIKE'%".strtolower($filter['worker'])."%'
                    )
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    user_data.document_type, user_data.document_number, user_data.name,
                    (loans.requested - loans.payed + interests.interest) AS total_loans,
                    loans.requested, loans.payed, interests.interest,
                    investments.income, investments.revenue, investments.outcome,
                    (investments.income + investments.revenue - investments.outcome) AS total_investments,
                    170 AS status
                FROM user_data

                INNER JOIN (
                    SELECT
                        worker_id,
                        SUM(loans.quantity) AS requested, SUM(loan_payments.capital) AS payed
                    FROM loans
                    LEFT JOIN loan_payments ON loan_payments.loan_id=loans.loan_id
                    GROUP BY loans.loan_id, loans.worker_id
                ) AS loans ON loans.worker_id=user_data.document_number

                INNER JOIN (
                    SELECT
                        worker_id,
                        SUM(loan_payments.interest+loan_payments.penalty) AS interest
                    FROM loans
                    LEFT JOIN loan_payments ON loan_payments.loan_id=loans.loan_id AND loan_payments.received=0
                    GROUP BY loans.loan_id, loans.worker_id
                ) AS interests ON interests.worker_id=user_data.document_number

                INNER JOIN (
                    SELECT
                        worker_id,
                        SUM(income) AS income, SUM(outcome) AS outcome, SUM(revenue) AS revenue
                    FROM fund_investments
                    GROUP BY worker_id
                ) AS investments ON investments.worker_id=user_data.document_number

                WHERE $where_left
                GROUP BY user_data.document_number
                HAVING (loans.requested - loans.payed + interests.interest)>0
                ORDER BY user_data.name
            "
        );
    }
}
?>