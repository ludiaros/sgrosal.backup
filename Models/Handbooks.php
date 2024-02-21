<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Models/Utilities.php") ? "Models/Utilities.php" : "../Models/Utilities.php");

class HandbooksModel {

    public static function add_handbook($created_by, $department_id, $position_name, $handbook_title, $handbook_description) {

        $status = DB::insert(
            "
                INSERT INTO handbooks (
                    department_id,
                    position_name,
                    handbook_title,
                    handbook_description,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $department_id,
                    '".htmlentities($position_name)."',
                    '".htmlentities($handbook_title)."',
                    '".htmlentities($handbook_description)."',
                    $created_by,
                    NOW(),
                    110
                )
            "
        );

        return $status;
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

    public static function delete_handbook($handbook_id) {

        return DB::update(
            "
                UPDATE handbooks
                SET status=114
                WHERE handbook_id=$handbook_id
            "
        );
    }

    public static function add_handbook_section($user_id, $section_type, $handbook_id, $chapter_id, $section_id, $section_index, $section_title) {

        DB::update(
            "
                UPDATE handbook_sections
                SET section_index=section_index
                WHERE handbook_id=$handbook_id AND chapter_id=$chapter_id AND section_id=$section_id AND section_type='$section_type' AND section_index>=$section_index
            "
        );

        DB::insert(
            "
                INSERT INTO handbook_sections (handbook_id, chapter_id, section_id, section_type, section_index, section_title, section_content, created_by, creation_date, status)
                VALUES ($handbook_id, $chapter_id, $section_id, '$section_type', $section_index, '".htmlentities($section_title)."', '', $user_id, NOW(), 113)
            "
        );
    }

    public static function delete_handbook_section($user_id, $hb_section_id) {

        $section = DB::select(
            "
                SELECT handbook_id, chapter_id, section_id, section_type, section_index
                FROM handbook_sections
                WHERE hb_section_id=$hb_section_id
            "
        )[0];

        DB::update(
            "
                UPDATE
                    handbook_sections
                SET
                    section_index=section_index-1
                WHERE
                    handbook_id=".$section['handbook_id']."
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
                UPDATE handbook_sections
                SET status=114, updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function update_handbook_section($home, $user_id, $hb_section_id, $content) {

        $file = "handbooks/".$hb_section_id.".html";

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
        file_put_contents(__DIR__."/../Views/handbooks/".$file, $content);

        return DB::update(
            "
                UPDATE handbook_sections
                SET section_content='".addslashes($file)."', updated_by=$user_id
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function edit_section_title($hb_section_id, $section_index, $section_title) {

        $section = DB::select(
            "
                SELECT handbook_id, chapter_id, section_id, section_type
                FROM handbook_sections
                WHERE hb_section_id=$hb_section_id
            "
        )[0];

        DB::update(
            "
                UPDATE
                    handbook_sections
                SET
                    section_index=section_index+1
                WHERE
                    handbook_id=".$section['handbook_id']."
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
                UPDATE handbook_sections
                SET section_index=$section_index, section_title='".htmlentities($section_title)."'
                WHERE hb_section_id=$hb_section_id
            "
        );
    }

    public static function auto_update($user_id, $handbook_id) {

        $sections = DB::select(
            "
                SELECT handbook_sections.hb_section_id, handbook_sections.handbook_id, handbook_sections.section_content
                FROM handbook_sections
                WHERE handbook_id=$handbook_id
            "
        );

        $home = "http://".$_SERVER['HTTP_HOST']."/sgrosal";

        foreach ($sections as $section) {

            self::update_handbook_section($home, $user_id, $section['hb_section_id'], html_entity_decode($section['section_content']));
        }
    }

    public static function export_handbook($home, $handbook, $chapters) {

        require_once __DIR__ . '/../vendor/autoload.php';

        $phpWord = new \PhpOffice\PhpWord\PhpWord();

        $section = $phpWord->addSection();

        $header = $section->addHeader();
        $table = $header->addTable(['borderColor'=>'C0C0C0', 'borderSize'=>5]);
        $table->addRow();
        $table->addCell(1500, ['valign'=>'center'])->addImage(
            "$home/Resources/img/logo.png",
            ['height'=>52, 'align'=>'center']
        );
        $table->addCell(5000, ['valign'=>'center'])->addText(
            "ARTESANÍAS Y VIVERO EL ROSAL S.A.S.<w:br/>NIT.900.485.012-4<w:br/><w:br/>".strtoupper(html_entity_decode($handbook['handbook_title'])),
            ['bold'=>TRUE],
            ['align'=>'center']
        );
        $table->addCell(2500, ['valign'=>'center'])->addText(
            "CÓDIGO: VR-ADM-A00<w:br/>VERSIÓN: 1.0<w:br/><w:br/>FECHA: ".date("d/m/Y", strtotime($handbook['creation_date'])),
            ['bold'=>TRUE]
        );

        $section->addText(
            "MANUAL No. ".$handbook['handbook_id'].": ".strtoupper(html_entity_decode($handbook['handbook_description'])),
            ['bold'=>TRUE],
            ['align'=>'start']
        );

        $section->addTextBreak();

        foreach ($chapters as $chapter) {

            $section->addText($chapter['section_index']." ".$chapter['section_title'], ['bold'=>TRUE]);
            $section->addText($chapter['section_content']!="" ? str_replace(file_get_contents($chapter['section_content']), '<img ', '<img referrerpolicy="no-referrer" ') : "");
        }

        $filename = "files/MANUAL_".$handbook['handbook_id'].".docx";
        // Saving the document as OOXML file...
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filename);

        return $filename;
    }

    public static function get_handbook_sections($handbook_id) {

        $where = "handbook_sections.handbook_id=$handbook_id AND handbook_sections.status=113";

        $data = DB::select(
            "
                SELECT
                    handbook_sections.hb_section_id,
                    handbook_sections.handbook_id, handbook_sections.chapter_id, handbook_sections.section_id,
                    handbook_sections.section_type, handbook_sections.section_index,
                    handbook_sections.section_title, handbook_sections.section_content,
                    handbook_sections.created_by, handbook_sections.creation_date,
                    handbook_sections.approved_by, handbook_sections.approve_date,
                    handbook_sections.status
                FROM handbook_sections
                JOIN handbooks ON handbook_sections.handbook_id=handbooks.handbook_id
                WHERE $where
                ORDER BY handbook_sections.chapter_id, handbook_sections.section_id, handbook_sections.section_index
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
                    $chapters[$row['hb_section_id']]['status'] = $row['status'];
                }
                if ($row['section_type']=='section') {
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['hb_section_id'] = $row['hb_section_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['handbook_id'] = $row['handbook_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['chapter_id'] = $row['chapter_id'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_type'] = $row['section_type'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_index'] = $row['section_index'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_title'] = $row['section_title'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['section_content'] = $row['section_content'];
                    $chapters[$row['chapter_id']]['sections'][$row['hb_section_id']]['status'] = $row['status'];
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
                    $chapters[$row['chapter_id']]['sections'][$row['section_id']]['subsections'][$row['hb_section_id']]['status'] = $row['status'];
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

                case 'devel':
                    $where .= "
                    ";
                break;

                case 'AD01':
                    $where .= "
                    ";
                break;

                case 'AX01':
                    $where .= "
                    ";
                break;

                case 'AX02':
                    $where .= "
                    ";
                break;

                case 'TR01':
                    $where .= "
                        AND handbooks.position_name='AUXILIAR DE TESORERIA'
                    ";
                break;

                case 'BF01':
                    $where .= "
                        AND departments.department_name='BIOFERTIL'
                    ";

                case 'IV01':
                    $where .= "
                        AND handbooks.position_name='AUXILIAR DE INVENTARIO'
                    ";
                break;

                case 'MK01':
                    $where .= "
                        AND departments.department_name='MARKETING'
                    ";
                break;

                case 'PR06':
                    $where .= "
                        AND departments.department_code IN ('".implode("','", $filter['groups'])."')
                    ";
                break;

                case 'PR07':
                    $where .= "
                        AND departments.department_code IN ('".implode("','", $filter['groups'])."')
                    ";
                break;

                default:
                    $where .= "
                        AND handbooks.created_by=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['department']) && $filter['department']!=null && count($filter['department'])>0) {
                $where .= " AND handbooks.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['keyword']) && $filter['keyword']!="") {
                $where .= "
                    AND (
                        LOWER(handbooks.handbook_title) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                        OR
                        LOWER(handbooks.handbook_description) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status']!=null && count($filter['status'])>0) {
                $where .= " AND handbooks.status IN (".implode(',', $filter['status']).")";
            }
        }

        return DB::select(
            "
                SELECT
                    handbooks.handbook_id,
                    handbooks.handbook_title, handbooks.handbook_description,
                    departments.department_name, handbooks.position_name,
                    created.username AS created_by, handbooks.creation_date,
                    updated.username AS updated_by, handbooks.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM handbooks
                LEFT JOIN departments ON departments.department_id=handbooks.department_id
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