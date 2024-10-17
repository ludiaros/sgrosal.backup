<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class MeetingsModel {

    public static function add_meeting($created_by, $meeting_date, $start_hour, $department_id, $called_by, $placement, $meeting_description, $topics, $assistants) {

        DB::insert(
            "
                INSERT INTO meetings (
                    meeting_date,
                    start_hour,
                    department_id,
                    called_by,
                    placement,
                    meeting_description,
                    topics,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$meeting_date',
                    '$start_hour',
                    $department_id,
                    $called_by,
                    '".htmlentities($placement)."',
                    '".htmlentities($meeting_description)."',
                    '',
                    $created_by,
                    NOW(),
                    131
                );
            "
        );

        $meeting = DB::select(
            "
                SELECT meeting_id
                FROM meetings
                WHERE meeting_date='$meeting_date' AND meeting_description='".htmlentities($meeting_description)."' AND called_by=$called_by
            "
        );

        if ($meeting!=null) {


            $inserts = [];
            foreach ($topics as $topic) {
                $inserts[] = "(".$meeting[0]['meeting_id'].", '".$topic['topic_type']."', '".htmlentities($topic['comment'])."', $called_by, NOW(), 2)";
            }
            if (count($inserts)>0) {
                DB::insert(
                    "
                        INSERT INTO meeting_topics (meeting_id, type, topic, created_by, creation_date, status)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }

            $inserts = [];
            foreach ($assistants as $assistant) {
                $inserts[] = "(".$meeting[0]['meeting_id'].", ".$assistant['assistant_id'].", NOW(), 2)";
            }
            if (count($inserts)>0) {
                DB::insert(
                    "
                        INSERT INTO meeting_assistants (meeting_id, worker_id, stamp, status)
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
            return true;
        }

        return false;
    }

    public static function edit_meeting($meeting_id, $meeting_date, $start_hour, $department_id, $called_by, $placement, $meeting_description, $topics) {

        return DB::update(
            "
                UPDATE meetings
                SET
                    meeting_date='$meeting_date',
                    start_hour='$start_hour',
                    department_id=$department_id,
                    called_by=$called_by,
                    placement='".htmlentities($placement)."',
                    meeting_description='".htmlentities($meeting_description)."',
                    topics='".htmlentities($topics)."'
                WHERE meeting_id=$meeting_id
            "
        );
    }

    public static function approve_meeting($meeting_id) {

        return DB::update(
            "
                UPDATE meetings
                SET status=133
                WHERE meeting_id=$meeting_id
            "
        );
    }

    public static function delete_meeting($deleted_by, $meeting_id) {

        DB::update(
            "
                UPDATE meetings
                SET status=6, updated_by=$deleted_by, update_date=NOW()
                WHERE meeting_id=$meeting_id;
            "
        );
    }

    public static function add_assigned_task($created_by, $meeting_id, $start_date, $estimated_time, $units, $task_description, $worker_id, $department_id, $observations, $score, $priority) {

        DB::insert(
            "
                INSERT IGNORE INTO assigned_tasks (
                    meeting_id,
                    start_date,
                    estimated_time,
                    units,
                    task_description,
                    assigned_to,
                    department_id,
                    observations,
                    score,
                    priority,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    $meeting_id,
                    '$start_date',
                    $estimated_time,
                    '".htmlentities($units)."',
                    '".htmlentities($task_description)."',
                    ".($worker_id!='' ? $worker_id : 0).",
                    $department_id,
                    '".htmlentities($observations)."',
                    $score,
                    $priority,
                    $created_by,
                    NOW(),
                    ".($worker_id!='' ? 141 : 140)."
                )
            "
        );
    }

    public static function add_assistant($meeting_id, $assistant_id) {

        DB::insert(
            "
                UPDATE IGNORE meeting_assistants
                SET stamp=NOW(), status=2
                WHERE meeting_id=$meeting_id AND worker_id=$assistant_id
            "
        );

        return DB::insert(
            "
                INSERT IGNORE INTO meeting_assistants (meeting_id, worker_id, stamp, status)
                VALUES ($meeting_id, $assistant_id, NOW(), 2)
            "
        );
    }

    public static function get_assistants($meeting_id, $mode=null) {

        return DB::select(
            "
                SELECT
                    meeting_assistants.worker_id as assistant_id,
                    user_data.name AS assistant_name
                FROM meeting_assistants
                LEFT JOIN user_data ON user_data.user_data_id=meeting_assistants.worker_id
                WHERE meeting_assistants.meeting_id=$meeting_id AND meeting_assistants.status=2
            ",
            $mode
        );
    }

    public static function remove_assistant($meeting_id, $assistant_id) {

        DB::update(
            "
                UPDATE IGNORE meeting_assistants
                SET status=1
                WHERE meeting_id=$meeting_id AND worker_id=$assistant_id
            "
        );
    }

    public static function add_topic($created_by, $meeting_id, $topic, $type) {

        return DB::insert(
            "
                INSERT INTO meeting_topics (meeting_id, type, topic, created_by, creation_date, status)
                VALUES ($meeting_id, '$type', '".htmlentities($topic)."', $created_by, NOW(), 2)
            "
        );
    }

    public static function get_topics($meeting_id) {

        return DB::select(
            "
                SELECT
                    meeting_topics.topic_id, meeting_topics.topic, meeting_topics.creation_date, meeting_topics.status, meeting_topics.type,
                    user_accounts.username
                FROM meeting_topics
                LEFT JOIN user_accounts ON user_accounts.user_id=meeting_topics.created_by
                WHERE meeting_topics.meeting_id=$meeting_id
            "
        );
    }

    public static function remove_topic($topic_id) {

        return DB::update(
            "
                UPDATE IGNORE meeting_topics
                SET status=1
                WHERE topic_id=$topic_id
            "
        );
    }

    public static function get_meeting($meeting_id) {

        return DB::select(
            "
                SELECT
                    meetings.meeting_id, meetings.meeting_date, meetings.start_hour, meetings.meeting_description, meetings.placement,
                    GROUP_CONCAT(DISTINCT(meeting_topics.topic) ORDER BY meeting_topics.creation_date SEPARATOR '!') AS topics,
                    departments.department_id, departments.department_name,
                    user_data.user_data_id AS caller_id,
                    CONCAT('[', user_data.document_type, ' ', user_data.document_number, '] ', user_data.name) AS caller_name,
                    meetings.status
                FROM meetings
                LEFT JOIN meeting_topics ON meeting_topics.meeting_id=meetings.meeting_id
                LEFT JOIN departments ON departments.department_id=meetings.department_id
                LEFT JOIN user_data ON user_data.user_data_id=meetings.called_by
                WHERE meetings.meeting_id=$meeting_id
            "
        )[0];
    }

    public static function export_meeting($path, $home, $meeting, $assistants, $topics, $types, $assigned_tasks, $date) {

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
            "ARTESANÍAS Y VIVERO EL ROSAL S.A.S.<w:br/>NIT.900.485.012-4<w:br/><w:br/>ACTA DE REUNIÓN",
            ['bold'=>TRUE],
            ['align'=>'center']
        );
        $table->addCell(2500, ['valign'=>'center'])->addText(
            "CÓDIGO: TH-SST-F06<w:br/>VERSIÓN: 1.0<w:br/><w:br/>FECHA: ".date("d/m/Y", strtotime($meeting['meeting_date'])),
            ['bold'=>TRUE]
        );

        $section->addText(
            "ACTA No. ".$meeting['meeting_id'].": ".strtoupper(html_entity_decode($meeting['meeting_description'])),
            ['bold'=>TRUE],
            ['align'=>'end']
        );

        if ($types!=null) {
            $table = $section->addTable(['borderColor'=>'000000', 'borderSize'=>5]);
            foreach ($types as $type) {
                $table->addRow();
                $table->addCell(7000)->addText(html_entity_decode($type['type_description']), ['valign'=>'center']);
                $table->addCell(2000)->addText("");
            }
        }

        $section->addTextBreak();

        $section->addText("En las instalaciones de la empresa, a los ".$date['day']." días del mes de ".$date['month']." del año ".$date['year']." siendo las ".substr($meeting['start_hour'] ?? '', 0, 5).", se llevó a cabo reunión para tratar el siguiente orden del día:");

        $i=0;
        foreach ($topics as $topic) {
            if ($topic['type'] == 'Orden del dia' && $topic['status']==2) {
                $i++;
                $section->addText("$i. ".html_entity_decode($topic['topic']));
            }
        }

        $section->addTextBreak();

        if ($assistants!=null) {
            $section->addText("Asistentes", ['bold'=>TRUE]);

            $table = $section->addTable(['borderColor'=>'000000', 'borderSize'=>5]);
            $table->addRow();
            $table->addCell(6000)->addText("Nombre", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);
            $table->addCell(3000)->addText("Firma", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);
            foreach ($assistants as $assistant) {
                $table->addRow();
                $table->addCell(6000)->addText(html_entity_decode($assistant['assistant_name']), null, ['spaceAfter' => 150,'spaceBefore' => 150]);
                $table->addCell(3000)->addText("");
            }
        }

        $section->addTextBreak();

        $section->addText("Se socializan los siguientes puntos:", ['bold'=>TRUE, 'italic'=>TRUE]);

        foreach ($topics as $topic) {
            if ($topic['type'] == 'Desarrollo' && $topic['status']==2) {
                $section->addListItem(html_entity_decode($topic['topic']));
            }
        }

        $section->addTextBreak();

        if ($assigned_tasks!=null) {
            $section->addText("Compromisos", ['bold'=>TRUE]);

            $table = $section->addTable(['borderColor'=>'000000', 'borderSize'=>5]);
            $table->addRow();
            $table->addCell(1000)->addText("No.", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);
            $table->addCell(3000)->addText("Actividad", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);
            $table->addCell(3000)->addText("Responsable", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);
            $table->addCell(1000)->addText("Fecha de realización", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);
            $table->addCell(1000)->addText("Fecha de seguimiento", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);
            $table->addCell(1000)->addText("Firma", ['bold'=>TRUE], ['spaceAfter' => 50,'spaceBefore' => 50]);

            $i=0;
            foreach ($assigned_tasks as $task) {
                $i++;
                $table->addRow();
                $table->addCell(1000)->addText("$i");
                $table->addCell(3000)->addText(html_entity_decode($task['task_description'] ?? ''));
                $table->addCell(3000)->addText($task['name'] ?? '');
                $table->addCell(1000)->addText("");
                $table->addCell(1000)->addText("");
                $table->addCell(1000)->addText("");
            }
        }

        $phpWord->getSettings()->setThemeFontLang(new PhpOffice\PhpWord\Style\Language(PhpOffice\PhpWord\Style\Language::ES_ES));

        $filename = "files/ACTA_".$meeting['meeting_id'].".docx";
        // Saving the document as OOXML file...
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filename);

        return $filename;
    }

    public static function get_meeting_types() {

        return DB::select(
            "
                SELECT meeting_types.type_description
                FROM meeting_types
            "
        );
    }

    public static function get_assigned_task($task_id) {

        return DB::select(
            "
                SELECT
                    task_id, meeting_id, start_date, estimated_time, task_description,
                    observations, score, priority,
                    user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name
                FROM assigned_tasks
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                WHERE task_id=$task_id
            "
        );
    }

    public static function get_assigned_tasks_meeting($meeting_id) {

        return DB::select(
            "
                SELECT
                    task_id, meeting_id, start_date, estimated_time, task_description,
                    observations, score, priority,
                    user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name
                FROM assigned_tasks
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                WHERE meeting_id=$meeting_id
            "
        );
    }

    public static function get_assigned_tasks($filter=null) {

        $where = "1";
        $order = "assigned_tasks.status ASC, assigned_tasks.priority ASC";

        if ($filter!=null) {

            if (isset($filter['meeting_id']) && $filter['meeting_id']!='') {
                $where .= " AND assigned_tasks.meeting_id=".$filter['meeting_id'];
            }
        }

        return DB::select(
            "
                SELECT
                    task_id, meeting_id, start_date, estimated_time, units, task_description,
                    observations, score, priority,
                    departments.department_name,
                    user_data.name AS assigned_to,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM assigned_tasks
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                LEFT JOIN departments ON departments.department_id=assigned_tasks.department_id
                LEFT JOIN status_descriptions ON status_descriptions.status=assigned_tasks.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_meetings($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "meetings.status ASC, meetings.meeting_date ASC";

        return DB::select(
            "
                SELECT
                    meetings.meeting_id, meetings.meeting_date, meetings.start_hour, meetings.meeting_description, meetings.placement,
                    GROUP_CONCAT(DISTINCT(meeting_topics.topic) ORDER BY meeting_topics.creation_date SEPARATOR '\n') AS topics,
                    departments.department_name,
                    user_data.name AS called_by,
                    user_accounts.username AS created_by, meetings.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM meetings
                LEFT JOIN meeting_topics ON meeting_topics.meeting_id=meetings.meeting_id
                LEFT JOIN departments ON departments.department_id=meetings.department_id
                LEFT JOIN user_data ON user_data.user_data_id=meetings.called_by
                LEFT JOIN user_accounts ON user_accounts.user_id=meetings.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=meetings.status
                LEFT JOIN meeting_assistants ON meeting_assistants.meeting_id=meetings.meeting_id
                LEFT JOIN user_data AS assistants ON assistants.user_data_id=meeting_assistants.worker_id
                WHERE $where
                GROUP BY meetings.meeting_id
                ORDER BY $order
            "
        );
    }

    public static function get_filter_query($filter=null) {

        $where = "1";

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

                case 'MK01':
                    $where .= "
                        AND (
                            meetings.created_by=".$filter['user_id']."
                            OR
                            meeting_assistants.worker_id IN (SELECT user_data_id FROM user_accounts WHERE role_id IN (27, 34))
                        )
                    ";
                break;

                default:
                    $where .= "
                        AND (
                            meetings.created_by=".$filter['user_id']."
                            OR
                            meeting_assistants.worker_id=(SELECT user_data_id FROM user_accounts WHERE user_id=".$filter['user_id'].")
                        )
                    ";
            }

            if (isset($filter['date_ini']) && $filter['date_ini'] != '') {
                $where .= " AND meetings.meeting_date >= '".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end'] != '') {
                $where .= " AND meetings.meeting_date <= '".$filter['date_end']."'";
            }

            if (isset($filter['department']) && $filter['department']!=null && count($filter['department'])>0) {
                $where .= " AND meetings.department_id IN (".implode(',', $filter['department']).")";
            }

            if (isset($filter['worker']) && $filter['worker'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower(trim(htmlentities($filter['worker'])))."%'
                        OR
                        user_data.document_number LIKE '%".strtolower(trim($filter['worker']))."%'
                        OR
                        LOWER(assistants.name) LIKE '%".strtolower(trim(htmlentities($filter['worker'])))."%'
                        OR
                        assistants.document_number LIKE '%".strtolower(trim($filter['worker']))."%'
                    )
                ";
            }

            if (isset($filter['keyword']) && $filter['keyword']!="") {
                $where .= "
                    AND (
                        LOWER(meetings.meeting_description) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                        OR
                        LOWER(meetings.topics) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                    )
                ";
            }

            if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
                $where .= " AND meetings.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(meetings.meeting_id)) AS quantity
                FROM meetings
                LEFT JOIN meeting_topics ON meeting_topics.meeting_id=meetings.meeting_id
                LEFT JOIN departments ON departments.department_id=meetings.department_id
                LEFT JOIN user_data ON user_data.user_data_id=meetings.called_by
                LEFT JOIN user_accounts ON user_accounts.user_id=meetings.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=meetings.status
                LEFT JOIN meeting_assistants ON meeting_assistants.meeting_id=meetings.meeting_id
                LEFT JOIN user_data AS assistants ON assistants.user_data_id=meeting_assistants.worker_id
                WHERE $where
                GROUP BY meetings.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
        $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : '';
        $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : [];
        $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
        $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
        $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [131, 132, 133];

        return $filter;
    }
}
?>