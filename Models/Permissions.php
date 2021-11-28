<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PermissionsModel {

    public static function execute_sql($command) {

        return DB::execute_sql($command);

    }

    public static function enable_module($module_id, $role) {

        DB::update(
            "
                UPDATE modules
                SET access_to=CONCAT(access_to, ',$role'), visible_to=CONCAT(visible_to, ',$role')
                WHERE access_to NOT LIKE '%$role%' AND module_id=$module_id
            "
        );
    }

    public static function disable_module($module_id, $role) {

        DB::update(
            "
                UPDATE modules
                SET access_to=REPLACE(access_to, ',$role', ''), visible_to=REPLACE(visible_to, ',$role', '')
                WHERE access_to LIKE '%$role%' AND module_id=$module_id
            "
        );

        DB::update(
            "
                UPDATE modules
                SET access_to=REPLACE(access_to, '$role,', '')
                WHERE access_to LIKE '%$role%' AND module_id=$module_id
            "
        );
    }

    public static function enable_action($action_id, $role) {

        DB::update(
            "
                UPDATE module_actions
                SET action_access_to=CONCAT(action_access_to, ',$role')
                WHERE action_access_to NOT LIKE '%$role%' AND action_id=$action_id
            "
        );
    }

    public static function disable_action($action_id, $role) {

        DB::update(
            "
                UPDATE module_actions
                SET action_access_to=REPLACE(action_access_to, ',$role', '')
                WHERE action_access_to LIKE '%$role%' AND action_id=$action_id
            "
        );

        DB::update(
            "
                UPDATE module_actions
                SET action_access_to=REPLACE(action_access_to, '$role,', '')
                WHERE action_access_to LIKE '%$role%' AND action_id=$action_id
            "
        );
    }

    public static function get_modules($filter=null, $where="modules.module_id>1") {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                default:
                    /*$where .= "
                        AND routes.account_id=".$filter['user_id']."
                    ";*/
                break;
            }

            //if (isset($filter['user_role']) && $filter['user_role'] != '') { $where .= " AND access_to LIKE '%$".$filter['user_role']."%'"; }
        }

        $data = DB::select(
            "
                SELECT
                    modules.module_id,
                    modules.module,
                    modules.path,
                    modules.file,
                    modules.shortname,
                    modules.name,
                    modules.description,
                    modules.icon,
                    modules.access_to,
                    modules.visible_to,
                    module_actions.action_id,
                    module_actions.action,
                    module_actions.action_path,
                    module_actions.action_icon,
                    module_actions.action_class,
                    module_actions.action_title,
                    module_actions.type,
                    module_actions.if_status,
                    module_actions.action_access_to
                FROM modules
                LEFT JOIN module_actions ON module_actions.module_id=modules.module_id
                WHERE $where
                ORDER BY modules.module_id, module_actions.action_id
            "
        );

        $modules = array();

        foreach ($data as $row) {

            $modules[$row['module']]['module_id']       = $row['module_id'];
            $modules[$row['module']]['icon']            = $row['icon'];
            $modules[$row['module']]['shortname']       = $row['shortname'];
            $modules[$row['module']]['name']            = $row['name'];
            $modules[$row['module']]['description']     = $row['description'];
            $modules[$row['module']]['access_to']       = explode(',', $row['access_to']);
            $modules[$row['module']]['visible_to']      = explode(',', $row['visible_to']);

            $modules[$row['module']]['actions'][$row['action']]['action_id']        = $row['action_id'];
            $modules[$row['module']]['actions'][$row['action']]['action_path']      = $row['action_path'];
            $modules[$row['module']]['actions'][$row['action']]['action_icon']      = $row['action_icon'];
            $modules[$row['module']]['actions'][$row['action']]['action_class']     = $row['action_class'];
            $modules[$row['module']]['actions'][$row['action']]['action_title']     = $row['action_title'];
            $modules[$row['module']]['actions'][$row['action']]['type']             = $row['type'];
            $modules[$row['module']]['actions'][$row['action']]['if_status']        = explode(',', $row['if_status']);
            $modules[$row['module']]['actions'][$row['action']]['action_access_to'] = explode(',', $row['action_access_to']);

        }

        return $modules;
    }
}
?>
