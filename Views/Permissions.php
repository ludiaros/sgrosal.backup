<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PermissionsViews extends View {

    public static function form_execute_sql($path, $command, $result) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_execute_sql' method='POST' action='$path/sql'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Reportar labor
                        </span>
                        <br /><label>SQL</label>
                        <textarea name='command' placeholder='Comandos SQL...' cols='75' rows='10'>$command</textarea>
                        <br /><label>Resultados</label>
                        <div>
                            <table class='data small'>
        ";
        if (!is_array($result)) {
            parent::$html .= "
                                <thead>
                                    <tr>
                                        <th><span>MySQL return: $result</span></th>
                                    </tr>
                                </thead>
            ";
        }
        else {
            parent::$html .= "
                                <thead>
                                    <tr>
            ";
            foreach ($result[0] as $key=>$value) {
                parent::$html .= "
                                        <th>$key</th>
                ";
            }
            parent::$html .= "
                                    </tr>
                                </thead>
                                <tbody>
            ";
            foreach ($result as $row) {
                parent::$html .= "
                                    <tr>
                ";
                foreach ($row as $value) {
                    parent::$html .= "
                                        <td>$value</td>
                    ";
                }
                parent::$html .= "
                                    </tr>
                ";
            }
            parent::$html .= "
                                </tbody>
            ";
        }
        parent::$html .= "
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='EXECUTE' title='Ejecutar'><i class='fas fa-play button execute'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }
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

    public static function list_modules($path, $users, $roles, $modules, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete workers'>
                        <span class='card-title'>
                        </span>
                        <span class='card-table workers'>
                            <table class='data small'>
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>ID - Username<br/>Rol<br/>Nombre</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($users != null) {
            foreach ($users as $user) {
                parent::$html .= "
                                    <tr>
                                        <!--
                                        <span class='card-block'>
                                            <img class='photo' alt='FOTO' src='".$user['photo']."' />
                                        </span>
                                        -->
                                        <td style='text-align:center;'><h1 class='status ".$user['class']."' title='".$user['title']."'><i class='fas ".$user['icon']."'></i></h1></td>
                                        <td>
                                            ".$user['user_id']." - ".$user['username']."
                                            <br/>
                                            ".$user['role_description']."
                                            <br/>
                                            ".$user['name']."
                                        </td>
                                        <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($user['status'], $action['if_status']) && $action['type']=='card') {
                        parent::$html .= "
                                            <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                                <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                                            </a><br/>
                        ";
                    }
                }
                parent::$html .= "
                                        </td>
                                    </tr>
                ";
            }
        }
        parent::$html .="
                                </tbody>
                            </table>
                        </span>
                    </div>
                    <div class='card complete permissions'>
                        <span class='card-title'>
                        </span>
                        <span class='card-table permissions'>
                            <table class='data small' id='modules'>
                                <thead>
                                    <tr>
                                        <th rowspan='2' class='module_name'>Módulo</th>
                                        <th colspan='".count($roles)."'>Roles</th>
                                    </tr>
                                    <tr>
                ";
                foreach ($roles as $role) {
                    parent::$html .= "
                                        <th><i class='fas ".$role['role_icon']."'></i><br/><span>".$role['role_description']."</span></th>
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
                                        <td class='module_name'><i class='fas ".$module['icon']."'></i> [".$module['module_id']."] ".$module['name']."</td>
                ";
                foreach ($roles as $role) {
                    parent::$html .= "
                                        <td style='text-align:center;'>
                    ";
                    if (in_array($role['role_name'], $module['access_to'])) {
                        parent::$html .= "
                                            <form method='POST' action='$path/off/module'>
                                                <input type='hidden' name='role_name' value='".$role['role_name']."' />
                                                <input type='hidden' name='module_id' value='".$module['module_id']."' />
                                                <button><i class='fas fa-toggle-on action toggle on'></i></button>
                                            </form>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <form method='POST' action='$path/on/module'>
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
                                            <form method='POST' action='$path/off/action'>
                                                <input type='hidden' name='role_name' value='".$role['role_name']."' />
                                                <input type='hidden' name='action_id' value='".$module_action['action_id']."' />
                                                <button><i class='fas fa-toggle-on action toggle on'></i></button>
                                            </form>
                                ";
                            }
                            else {
                                parent::$html .= "
                                            <form method='POST' action='$path/on/action'>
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
                        </span>
                    </div>
                </div>
        ";
    }
}
?>