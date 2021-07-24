<?php
if(!@include_once("Config/DBManager.php")) {
    include_once("../Config/DBManager.php");
}

class PermissionsModel {

    public function _construct() {
    }

    public function get_modules($filter=null, $where="1") {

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
        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    modules.module,
                    modules.path,
                    modules.file,
                    modules.shortname,
                    modules.name,
                    modules.description,
                    modules.icon,
                    modules.access_to,
                    modules.visible_to,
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

            $modules[$row['module']]['icon']            = $row['icon'];
            $modules[$row['module']]['shortname']       = $row['shortname'];
            $modules[$row['module']]['name']            = $row['name'];
            $modules[$row['module']]['description']     = $row['description'];
            $modules[$row['module']]['access_to']       = explode(',', $row['access_to']);
            $modules[$row['module']]['visible_to']      = explode(',', $row['visible_to']);

            $modules[$row['module']]['actions'][$row['action']]['action_path']      = $row['action_path'];
            $modules[$row['module']]['actions'][$row['action']]['action_icon']      = $row['action_icon'];
            $modules[$row['module']]['actions'][$row['action']]['action_class']     = $row['action_class'];
            $modules[$row['module']]['actions'][$row['action']]['action_title']     = $row['action_title'];
            $modules[$row['module']]['actions'][$row['action']]['type']             = $row['type'];
            $modules[$row['module']]['actions'][$row['action']]['if_status']        = explode(',', $row['if_status']);
            $modules[$row['module']]['actions'][$row['action']]['action_access_to'] = explode(',', $row['action_access_to']);

        }

        //file_put_contents("output.log", print_r($modules, true), FILE_APPEND | LOCK_EX);

        return $modules;
    }
}
?>
