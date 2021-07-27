<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PermissionsViews extends View {

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='Descripción...' value='".$filter['keyword']."' />

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_modules($path, $roles, $modules, $actions) {
        parent::$html .= "
                <div class='modules'>
                    <table class='data' id='modules'>
                        <thead>
                            <tr>
                                <th rowspan='2' style='vertical-align:middle;'>Módulo</th>
                                <th colspan='".count($roles)."'>Roles</th>
                            </tr>
                            <tr>
                ";
                foreach ($roles as $role) {
                    parent::$html .= "
                                <th><span style='writing-mode:vertical-lr; transform:rotate(225deg); font-size:8pt;'>".$role['role_description']."</span></th>
                    ";
                }
                parent::$html .= "
                            <tr>
                        </thead>

                        <tbody>
        ";
        if ($modules!=null && count($modules)>0) {
            foreach ($modules as $module) {
                parent::$html .= "
                            <tr class='module'>
                                <td class='module_name'><i class='fas ".$module['icon']."'></i> ".$module['name']."</td>
                ";
                foreach ($roles as $role) {
                    parent::$html .= "
                                <td style='text-align:center;'>
                    ";
                    if (in_array($role['role_name'], $module['access_to'])) {
                        parent::$html .= "
                                    <form method='POST' action='$path/disable/module'>
                                        <input type='hidden' name='role_name' value='".$role['role_name']."' />
                                        <input type='hidden' name='module_id' value='".$module['module_id']."' />
                                        <button><i class='fas fa-toggle-on action toggle on'></i></button>
                                    </form>
                        ";
                    }
                    else {
                        parent::$html .= "
                                    <form method='POST' action='$path/enable/module'>
                                        <input type='hidden' name='role_name' value='".$role['role_name']."' />
                                        <input type='hidden' name='module_id' value='".$module['module_id']."' />
                                        <button><i class='fas fa-toggle-off action toggle off'></i></button>
                                    </form>

                        ";
                    }
                    parent::$html .= "
                                </td>
                    ";
                }
                parent::$html .= "
                            </tr>
                ";
                foreach ($module['actions'] as $module_action) {
                    if (strlen($module_action['action_title'])>2) {
                        parent::$html .= "
                            <tr class='module_action'>
                                <td class='module_action_name'><i class='fas ".$module_action['action_icon']."'></i> ".$module_action['action_title']."</td>
                        ";
                        foreach ($roles as $role) {
                            parent::$html .= "
                                <td style='text-align:center;'>
                            ";
                            if (in_array($role['role_name'], $module_action['action_access_to'])) {
                                parent::$html .= "
                                    <form method='POST' action='$path/disable/action'>
                                        <input type='hidden' name='role_name' value='".$role['role_name']."' />
                                        <input type='hidden' name='action_id' value='".$module_action['action_id']."' />
                                        <button><i class='fas fa-toggle-on action toggle on'></i></button>
                                    </form>
                                ";
                            }
                            else {
                                parent::$html .= "
                                    <form method='POST' action='$path/enable/action'>
                                        <input type='hidden' name='role_name' value='".$role['role_name']."' />
                                        <input type='hidden' name='action_id' value='".$module_action['action_id']."' />
                                        <button><i class='fas fa-toggle-off action toggle off'></i></button>
                                    </form>
                                ";
                            }
                            parent::$html .= "
                                </td>
                            ";
                        }
                        parent::$html .= "
                            </tr>
                        ";
                    }
                }
            }
        }
        parent::$html .= "
                        </tbody>
                    </table>
                </div>
        ";
    }
}
?>
