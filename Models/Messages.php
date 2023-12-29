<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class MessagesModel {

    public static function add_message($created_by, $addressed_to, $message) {

        $inserts = [];

        foreach ($addressed_to as $address) {
            $inserts[] = "
                (
                    '".$address['type']."',
                    '".$address['value']."',
                    '".htmlentities(trim($message))."',
                    $created_by,
                    NOW(),
                    2
                )
            ";
        }

        if (count($inserts)>0) {
            DB::insert(
                "
                    INSERT INTO messages (
                        type,
                        addressed_to,
                        message,
                        created_by,
                        creation_date,
                        status
                    )
                    VALUES ".implode(',', $inserts)."
                "
            );
        }
    }

    public static function update_message_views($user_id, $message_ids) {

        $inserts = [];

        foreach ($message_ids as $message_id) {

            $inserts[] = "($message_id, $user_id, NOW())";
        }

        if (count($inserts)>0) {

            DB::insert(
                "
                    INSERT IGNORE INTO message_views
                    VALUES ".implode(',', $inserts)."
                "
            );
        }
    }

    public static function get_message_count($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT messages.message_id, COUNT(message_views.message_id)
                FROM messages
                LEFT JOIN message_views ON message_views.message_id=messages.message_id AND message_views.user_id=".$filter['user_id']."
                WHERE $where
                GROUP BY messages.message_id
                HAVING COUNT(message_views.message_id)=0
            "
        );
    }

    public static function get_messages($filter=null) {

        $where = self::get_filter_query($filter);
        $order = "messages.creation_date";

        return DB::select(
            "
                SELECT
                    messages.message_id,
                    messages.type,
                    messages.addressed_to AS addressed_id, IFNULL(departments.department_name, user_accounts.username) AS addressed_to,
                    messages.message,
                    GROUP_CONCAT(
                        CONCAT(
                            viewed.username, '|',
                            message_views.view_date
                        )
                        SEPARATOR ';'
                    ) AS views,
                    messages.created_by, created.username, messages.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM messages
                LEFT JOIN message_views ON message_views.message_id=messages.message_id
                LEFT JOIN user_accounts AS viewed ON viewed.user_id=message_views.user_id
                LEFT JOIN user_accounts AS created ON created.user_id=messages.created_by
                LEFT JOIN user_accounts ON user_accounts.user_id=messages.addressed_to AND messages.type='u'
                LEFT JOIN departments ON departments.department_code=messages.addressed_to AND messages.type='d'
                LEFT JOIN status_descriptions ON status_descriptions.status=messages.status
                WHERE $where
                GROUP BY messages.message_id
                ORDER BY $order
            "
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {

            switch ($filter['user_role']) {

                case 'devel':
                    $where .= "
                    ";
                    break;

                case 'AX01':
                    $where .= "
                    ";
                    break;

                case 'AD01':
                    $where .= "
                    ";
                    break;

                default:
                    $where .= "
                        AND (
                            messages.created_by=".$filter['user_id']."
                            OR
                            (messages.type='u' AND messages.addressed_to=".$filter['user_id'].")
                            OR
                            (messages.type='d' AND messages.addressed_to IN ('".implode("','", $filter['groups'])."'))
                        )
                    ";
                    break;
            }
        }

        /*if(isset($filter['date_ini']) && $filter['date_ini']!='') {
            $where .= " AND schedule.date_ini>='".$filter['date_ini']."'";
        }

        if(isset($filter['date_end']) && $filter['date_end']!='') {
            $where .= " AND schedule.date_end<='".$filter['date_end']."'";
        }

        if(isset($filter['review_ini']) && $filter['review_ini']!='') {
            $where .= " AND schedule_reviews.review_date>='".$filter['review_ini']."'";
        }

        if(isset($filter['review_end']) && $filter['review_end']!='') {
            $where .= " AND schedule_reviews.review_date<='".$filter['review_end']."'";
        }

        if (isset($filter['keyword']) && $filter['keyword'] != '') {
            $where .= "
                AND (
                    LOWER(user_data.name) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                    OR
                    user_data.document_number LIKE '%".strtolower($filter['keyword'])."%'
                )
            ";
        }

        if (isset($filter['extra']) && $filter['extra']==true) {
            $where .= " AND schedule_reviews.extra>0";
        }
        if (isset($filter['days']) && $filter['days'] != null && count($filter['days'])>0) {
            $where .= " AND scheduled_workers.day IN ('".implode("','", $filter['days'])."')";
        }

        if (isset($filter['status']) && $filter['status'] != null && count($filter['status'])>0) {
            $where .= " AND schedule_reviews.status IN (".implode(',', $filter['status']).")";
        }*/

        return $where;
    }
}
?>