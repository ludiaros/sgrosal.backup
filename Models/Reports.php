<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Models/Utilities.php") ? "Models/Utilities.php" : "../Models/Utilities.php");

class ReportsModel {

    public static function add_report($created_by, $department_id, $position_name, $report_title, $report_description) {

        return DB::insert(
            "
                INSERT INTO reports (
                    department_id,
                    position_name,
                    report_title,
                    report_description,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $department_id,
                    '".htmlentities($position_name)."',
                    '".htmlentities($report_title)."',
                    '".htmlentities($report_description)."',
                    $created_by,
                    NOW(),
                    250
                )
            "
        );
    }

    public static function delete_report($report_id) {

        return DB::update(
            "
                UPDATE reports
                SET status=252
                WHERE report_id=$report_id
            "
        );
    }

    public static function review_report($report_id) {

        return DB::update(
            "
                UPDATE reports
                SET status=251
                WHERE report_id=$report_id
            "
        );
    }

    public static function add_report_section($user_id, $report_id, $section_title) {

        DB::insert(
            "
                INSERT INTO report_sections (report_id, section_title, section_content, created_by, creation_date, status)
                VALUES ($report_id, '".htmlentities($section_title)."', '', $user_id, NOW(), 253)
            "
        );
    }
    public static function delete_report_section($user_id, $section_id) {

        DB::select(
            "
                SELECT report_id, section_id
                FROM report_sections
                WHERE section_id=$section_id
            "
        );

        DB::update(
            "
                UPDATE report_sections
                SET status=254, updated_by=$user_id
                WHERE section_id=$section_id
            "
        );
    }

    public static function update_report_section($home, $user_id, $section_id, $content) {

        $file = "reports/".$section_id.".html";

        if ($content!="") {
            $document = new DOMDocument();
            $document->loadHTML($content);

            $images = $document->getElementsByTagName("img");

            foreach ($images as $image) {

                $old_src = $image->getAttribute("src");
                $new_src = $section_id."_".rand(1000, 9999).".png";

                if (Utilities::base64_to_file($old_src, $new_src, __DIR__."/../uploads")) {

                    $content = str_replace($old_src, "$home/uploads/".$new_src, $content);
                }
            }
        }
        file_put_contents(__DIR__."/../Views/reports/".$file, $content);

        return DB::update(
            "
                UPDATE report_sections
                SET section_content='".addslashes($file)."', updated_by=$user_id
                WHERE section_id=$section_id
            "
        );
    }

    public static function edit_section_title($section_id, $section_title) {

        DB::select(
            "
                SELECT report_id, section_type
                FROM report_sections
                WHERE section_id=$section_id
            "
        )[0];

        DB::update(
            "
                UPDATE report_sections
                SET section_title='".htmlentities($section_title)."'
                WHERE section_id=$section_id
            "
        );
    }

    public static function auto_update($user_id, $report_id) {

        $sections = DB::select(
            "
                SELECT report_sections.section_id, report_sections.report_id, report_sections.section_content
                FROM report_sections
                WHERE report_id=$report_id
            "
        );

        $home = "http://".$_SERVER['HTTP_HOST']."/sgrosal";

        foreach ($sections as $section) {

            self::update_report_section($home, $user_id, $section['section_id'], html_entity_decode($section['section_content']));
        }
    }

    public static function get_report_sections($report_id) {

        $where = "report_sections.report_id=$report_id AND report_sections.status=253";

        $data = DB::select(
            "
                SELECT
                    report_sections.section_id, report_sections.report_id,
                    report_sections.section_title, report_sections.section_content,
                    report_sections.created_by, report_sections.creation_date,
                    report_sections.reviewed_by, report_sections.review_date, report_sections.status
                FROM report_sections
                JOIN reports ON report_sections.report_id=reports.report_id
                WHERE $where
                ORDER BY report_sections.section_id
            "
        );

        $sections = array();

        if ($data!=null) {
            foreach ($data as $row) {
                if ($row['section_id']!="") {
                    $sections[$row['section_id']]['section_id'] = $row['section_id'];
                    $sections[$row['section_id']]['section_title'] = $row['section_title'];
                    $sections[$row['section_id']]['section_content'] = $row['section_content'];
                    $sections[$row['section_id']]['created_by'] = $row['created_by'];
                    $sections[$row['section_id']]['creation_date'] = $row['creation_date'];
                    $sections[$row['section_id']]['reviewed_by'] = $row['reviewed_by'];
                    $sections[$row['section_id']]['review_date'] = $row['review_date'];
                    $sections[$row['section_id']]['status'] = $row['status'];
                }
            }
        }
        return $sections;
    }

    public static function get_report($report_id) {

        return DB::select(
            "
                SELECT
                    reports.report_id,
                    reports.report_title, reports.report_description,
                    reports.created_by, reports.creation_date,
                    departments.department_name,
                    created.username AS created_by,
                    updated.username AS updated_by
                FROM reports
                LEFT JOIN departments ON departments.department_id=reports.department_id
                LEFT JOIN user_accounts AS created ON created.user_id=reports.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=reports.updated_by
                WHERE reports.report_id=$report_id
            "
        );
    }

    public static function get_reports($filter=null) {

        $where = "1";

        return DB::select(
            "
                SELECT
                    reports.report_id,
                    reports.report_title, reports.report_description,
                    departments.department_name, reports.position_name,
                    created.username AS created_by, reports.creation_date,
                    updated.username AS updated_by, reports.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM reports
                LEFT JOIN departments ON departments.department_id=reports.department_id
                LEFT JOIN user_accounts AS created ON created.user_id=reports.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=reports.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=reports.status
                WHERE $where
            "
        );
    }
}
?>