<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PermissionsModel {

    public static function execute_sql($command) {

        return DB::execute_sql($command);

    }

    public static function add_account($created_by, $username, $password, $user_data_id, $role_id) {

        $module = DB::insert(
            "
                INSERT INTO user_accounts (





                )
                VALUES (
                    '$username'
                    sha1('".$password."')
            "
        );
    }

    public static function add_module($group_id, $module, $file, $pages, $icon, $name, $description, $access_to) {

        $module = DB::insert(
            "
                INSERT INTO modules (
                    group_id,
                    module,
                    path,
                    file,
                    pages,
                    shortname,
                    name,
                    description,
                    icon,
                    access_to,
                    visible_to
                )
                VALUES (
                    $group_id,
                    '".strtolower($module)."',
                    '".strtolower($module)."',
                    '$file',
                    $pages,
                    '".htmlentities($name)."',
                    '".htmlentities($name)."',
                    '".htmlentities($description)."',
                    '$icon',
                    '".implode(',', $access_to)."',
                    '".implode(',', $access_to)."'
                )
            "
        );
        $mensaje = ($module) ? "Se añadió el módulo correctamente" : "No se pudo agregar el módulo";
        $_SESSION['mensaje'] = $mensaje;
        return $module;
    }

    public static function edit_module($module_id, $group_id, $module, $file, $pages, $icon, $name, $description, $access_to) {

        DB::insert(
            "
                UPDATE
                    modules
                SET
                    group_id=$group_id,
                    module='".strtolower($module)."',
                    path='".strtolower($module)."',
                    file='$file',
                    pages=$pages,
                    shortname='".htmlentities($name)."',
                    name='".htmlentities($name)."',
                    description='".htmlentities($description)."',
                    icon='$icon',
                    access_to='".implode(',', $access_to)."',
                    visible_to='".implode(',', $access_to)."'
                WHERE module_id=$module_id
            "
        );
    }

    public static function enable_module($module_id, $role) {

        DB::update(
            "
                UPDATE modules
                SET access_to=CONCAT(access_to, ',$role'), visible_to=CONCAT(visible_to, ',$role')
                WHERE access_to NOT LIKE '%$role%' AND module_id=$module_id
            "
        );

        DB::update(
            "
                UPDATE groups
                SET access_to=CONCAT(access_to, ',$role'), visible_to=CONCAT(visible_to, ',$role')
                WHERE access_to NOT LIKE '%$role%' AND group_id=(SELECT group_id FROM modules WHERE module_id=$module_id)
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

    public static function add_action($module_id, $action_name, $action_path, $action_title, $action_icon, $action_class, $type, $if_status, $action_access_to) {

        $action = DB::insert(
            "
                INSERT INTO module_actions (
                    module_id,
                    action,
                    action_path,
                    action_title,
                    action_icon,
                    action_class,
                    type,
                    if_status,
                    action_access_to
                )
                VALUES (
                    $module_id,
                    '".strtolower($action_name)."',
                    \"".$action_path."\",
                    '".htmlentities($action_title)."',
                    '$action_icon',
                    '$action_class',
                    '$type',
                    '$if_status',
                    '".implode(',', $action_access_to)."'
                )
            "
        );

        return $action;
    }

    public static function get_action($action_id) {

        $module = DB::select(
            "
                SELECT
                    module_actions.action_id, module_actions.module_id,
                    module_actions.action, module_actions.action_path,
                    module_actions.action_icon, module_actions.action_class, module_actions.action_title,
                    module_actions.type, module_actions.if_status, module_actions.action_access_to,
                    modules.path AS module_path, modules.icon AS module_icon, modules.name AS module_name
                FROM module_actions
                LEFT JOIN modules ON modules.module_id=module_actions.module_id
                WHERE module_actions.action_id=$action_id
            "
        );

        return $module;
    }

    public static function get_actions() {

        $actions = DB::select(
            "
                SELECT
                    module_actions.action_id, module_actions.module_id,
                    module_actions.action, module_actions.action_path,
                    module_actions.action_icon, module_actions.action_class, module_actions.action_title,
                    module_actions.type, module_actions.if_status, module_actions.action_access_to
                FROM module_actions
                WHERE module_actions.module_id > 1
                ORDER BY module_actions.module_id
            "
        );

        return $actions;
    }

    public static function edit_action($action_id, $module_id, $action_name, $action_path, $action_title, $action_icon, $action_class, $type, $if_status, $action_access_to) {

        DB::insert(
            "
                UPDATE
                    module_actions
                SET
                    module_id=$module_id,
                    action='".strtolower($action_name)."',
                    action_path=\"".$action_path."\",
                    action_title='".htmlentities($action_title)."',
                    action_icon='$action_icon',
                    action_class='$action_class',
                    type='$type',
                    if_status='$if_status',
                    action_access_to='".implode(',', $action_access_to)."'
                WHERE action_id=$action_id
            "
        );
    }

    public static function enable_action($action_id, $role) {

        DB::update(
            "
                UPDATE
                    module_actions
                SET
                    action_access_to=CONCAT(action_access_to, ',$role')
                WHERE
                    action_access_to NOT LIKE '%$role%'
                    AND
                    action_id=$action_id
            "
        );

        DB::update(
            "
                UPDATE
                    modules
                SET
                    access_to=CONCAT(access_to, ',$role')
                WHERE
                    access_to NOT LIKE '%$role%'
                    AND
                    module_id=(SELECT module_id FROM module_actions WHERE action_id=$action_id)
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

    public static function get_groups() {

        $groups = DB::select(
            "
                SELECT groups.group_id, groups.icon, groups.name
                FROM groups
            "
        );

        return $groups;
    }

    public static function get_module($module_id) {

        $module = DB::select(
            "
                SELECT
                    modules.module_id, modules.group_id,
                    modules.module, modules.path, modules.file,
                    modules.shortname, modules.name, modules.description, modules.icon, modules.pages,
                    modules.access_to, modules.visible_to,
                    groups.path AS group_path, groups.icon AS group_icon, groups.name AS group_name
                FROM modules
                LEFT JOIN groups ON groups.group_id=modules.module_id
                WHERE modules.module_id=$module_id
            "
        );

        return $module;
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
            $modules[$row['module']]['actions'][$row['action']]['if_status']        = !empty($row['if_status']) ? explode(',', $row['if_status']) : [];
            $modules[$row['module']]['actions'][$row['action']]['action_access_to'] = !empty($row['action_access_to']) ? explode(',', $row['action_access_to']) : [];

        }

        return $modules;
    }
}
?>
