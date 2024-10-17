<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class DashboardModel {

    public static function get_module_notifications(string $home, string $appname, array $filter, array $session): array {

        $modules = DB::select(
            "
                SELECT
                    groups.path AS grouppath,
                    modules.module,
                    modules.path,
                    modules.file,
                    modules.model,
                    modules.pages,
                    modules.shortname,
                    modules.name,
                    modules.description,
                    modules.icon
                FROM modules
                INNER JOIN groups ON groups.group_id=modules.group_id
                WHERE modules.visible_to LIKE '%".$filter['user_role']."%' AND model IS NOT NULL
                ORDER BY groups.order_by, modules.order_by
            "
        );

        $data = [];
        foreach ($modules as $row) {
            include_once('./Models/'.str_replace('Model', '.php', $row['model']));
            $filter = $row['model']::get_default_filter($row['path'], $filter, $session);
            $status = $row['model']::get_status($filter);

            $data[$row['module']]['code']            = $row['module'];
            $data[$row['module']]['path']            = $home.'/'.$row['grouppath'].'/'.$row['path'];
            $data[$row['module']]['file']            = $row['file'];
            $data[$row['module']]['model']           = $row['model'];
            $data[$row['module']]['pages']           = $row['pages'];
            $data[$row['module']]['icon']            = $row['icon'];
            $data[$row['module']]['name']            = $row['name'];
            $data[$row['module']]['shortname']       = $row['shortname'];
            $data[$row['module']]['description']     = $row['description'];
            $data[$row['module']]['status']          = $status;
        }
        return $data;
    }
}
?>
