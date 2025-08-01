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
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ejecutar SQL
                        </span>
                        <br /><label>SQL</label>
                        <textarea name='command' placeholder='Comandos SQL...' cols='75' rows='10'>$command</textarea>
                        <br /><label></label>
                        <button style='margin-left:5px;' name='action' value='EXECUTE' title='Ejecutar'><i class='fas fa-play button execute'></i></button>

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
                    </form>
                </div>
        ";
    }

    public static function form_add_module($path, $groups, $roles, $permissions) {
        parent::$html .= "
                <div id='form_add_module' class='form-action'>
                    <form method='POST' action='$path/add/module'>
                        <span class='form-title'>
                            <a class='back' title='Ir atr�s'><i class='fas fa-chevron-left action back'></i></a>
                            Crear m&oacute;dulo
                        </span>

                        <fieldset>
                            <legend>M&oacute;dulo</legend>

                            <br /><label class='small obligatory'>Grupo</label>
                            <select name='group_id'>
        ";
        if ($groups!=null) {
            foreach ($groups as $group) {
                parent::$html .= "
                                <option value='".$group['group_id']."'>".$group['group_id']." - ".$group['name']."</option>
                ";
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small obligatory'>Routing</label>
                            <input type='text' name='module' size='15' placeholder='Segmento URL...' />

                            <br /><label class='small obligatory'>Archivo</label>
                            <input type='text' name='file' size='25' placeholder='Controllers/?.php...' />

                            <br /><label class='small'>Paginaci&oacute;n</label>
                            <input type='number' name='pages' min='0' max='100' value='10' />

                            <br /><label class='small'>Icono</label>
                            <input type='text' id='icon' name='icon' size='15' placeholder='Icono...' />
                            <span class='pseudo-input' id='icon-preview'></span>

                            <br /><label class='small obligatory'>Nombre</label>
                            <input type='text' name='name' size='25' placeholder='Nombre...' />

                            <br /><label class='small'>Descripci&oacute;n</label>
                            <input type='text' name='description' size='40' placeholder='Descripci&oacute;n...' />
                        </fieldset>

                        <fieldset>
                            <legend>Permisos</legend>
                            <input type='hidden' name='access_to[]' value='devel' />
        ";
        if ($roles!=null) {
            foreach ($roles as $role) {
                parent::$html .= "
                            <span class='pseudo-input' style='width:calc(12.5em - 20px);'>
                                <input type='checkbox' name='access_to[]' value='".$role['role_name']."' />
                                <i class='fas ".$role['role_icon']."'></i>
                                ".$role['role_description']."
                            </span>
                ";
            }
        }
        parent::$html .= "
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Crear'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_module($path, $module, $groups, $roles, $permissions) {
        parent::$html .= "
                <div id='form_edit_module' class='form-action'>
                    <form method='POST' action='$path/edit/module'>
                        <span class='form-title'>
                            <a class='back' title='Ir atr�s'><i class='fas fa-chevron-left action back'></i></a>
                            Actualizar m&oacute;dulo
                        </span>

                        <input type='hidden' name='module_id' value='".$module['module_id']."' />

                        <fieldset>
                            <legend>M&oacute;dulo</legend>

                            <br /><label class='small obligatory'>Grupo</label>
                            <select name='group_id'>
        ";
        if ($groups!=null) {
            foreach ($groups as $group) {
                if ($group['group_id']==$module['group_id']) {
                    parent::$html .= "
                                <option value='".$group['group_id']."' selected>".$group['group_id']." - ".$group['name']."</option>
                    ";
                }
                else {
                    parent::$html .= "
                                <option value='".$group['group_id']."'>".$group['group_id']." - ".$group['name']."</option>
                    ";
                }
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small obligatory'>Routing</label>
                            <input type='text' name='module' size='15' value='".$module['module']."' />

                            <br /><label class='small obligatory'>Archivo</label>
                            <input type='text' name='file' size='25' value='".$module['file']."' />

                            <br /><label class='small'>Paginaci&oacute;n</label>
                            <input type='number' name='pages' min='0' max='100' value='".$module['pages']."' />

                            <br /><label class='small'>Icono</label>
                            <input type='text' id='icon' name='icon' size='15' value='".$module['icon']."' />
                            <span class='pseudo-input' id='icon-preview'></span>

                            <br /><label class='small obligatory'>Nombre</label>
                            <input type='text' name='name' size='25' value='".$module['name']."' />

                            <br /><label class='small'>Descripci&oacute;n</label>
                            <input type='text' name='description' size='40' value='".$module['description']."' />
                        </fieldset>

                        <fieldset>
                            <legend>Permisos</legend>
                            <input type='hidden' name='access_to[]' value='devel' />
        ";
        if ($roles!=null) {
            $access_to = explode(',', $module['access_to']);
            foreach ($roles as $role) {
                if (in_array($role['role_name'], $access_to)) {
                    parent::$html .= "
                            <span class='pseudo-input' style='display:inline-block; width:15em !important;'>
                                <input type='checkbox' name='access_to[]' value='".$role['role_name']."' checked />
                                <i class='fas ".$role['role_icon']."'></i>
                                [".$role['role_name']."] ".$role['role_description']."
                            </span>
                    ";
                }
                else {
                    parent::$html .= "
                            <span class='pseudo-input' style='display:inline-block; width:15em !important;'>
                                <input type='checkbox' name='access_to[]' value='".$role['role_name']."' />
                                <i class='fas ".$role['role_icon']."'></i>
                                [".$role['role_name']."] ".$role['role_description']."
                            </span>
                    ";
                }
            }
        }
        parent::$html .= "
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='UPDATE' title='Actualizar'><i class='fas fa-rotate-right button update'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_add_action($path, $modules, $roles, $permissions) {
        parent::$html .= "
                <div id='form_add_action' class='form-action'>
                    <form method='POST' action='$path/add/action'>
                        <span class='form-title'>
                            <a class='back' title='Ir atr�s'><i class='fas fa-chevron-left action back'></i></a>
                            Crear acci&oacute;n
                        </span>

                        <fieldset>
                            <legend>Acci&oacute;n</legend>

                            <br /><label class='small obligatory'>M&oacute;dulo</label>
                            <select name='module_id'>
        ";
        if ($modules!=null) {
            foreach ($modules as $module) {
                parent::$html .= "
                                <option value='".$module['module_id']."'>".$module['module_id']." - ".$module['name']."</option>
                ";
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small obligatory'>Routing</label>
                            <input type='text' name='action_name' size='15' placeholder='Segmento URL...' />

                            <br /><label class='small obligatory'>Comando</label>
                            <input type='text' name='action_path' size='50' placeholder='return \$path/action + /row[id];' />

                            <br /><label class='small obligatory'>Texto</label>
                            <input type='text' name='action_title' size='50' placeholder='T&iacute;tulo html...' />

                            <br /><label class='small'>Bot&oacute;n</label>
                            <input type='text' id='action_icon' name='action_icon' size='15' placeholder='Icono...' />
                            <input type='text' id='action_class' name='action_class' size='15' placeholder='Clase...' />
                            <span id='button-preview'></span>

                            <br /><label class='small'>Tipo</label>
                            <select name='type'>
                                <option value='' selected>- Sin definir -</option>
                                <option value='card'>Tarjeta</option>
                                <option value='table'>Tabla</option>
                                <option value='global'>Global</option>
                                <option value='form'>Formulario</option>
                            </select>

                            <br /><label class='small'>Estados</label>
                            <input type='text' name='if_status' size='25' placeholder='Estados (X,Y,Z)...'/>
                        </fieldset>

                        <fieldset>
                            <legend>Permisos</legend>
                            <input type='hidden' name='action_access_to[]' value='devel' />
        ";
        if ($roles!=null) {
            foreach ($roles as $role) {
                parent::$html .= "
                            <span class='pseudo-input' style='width:calc(12.5em - 20px);'>
                                <input type='checkbox' name='action_access_to[]' value='".$role['role_name']."' />
                                <i class='fas ".$role['role_icon']."'></i>
                                ".$role['role_description']."
                            </span>
                ";
            }
        }
        parent::$html .= "
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Crear'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_action($path, $action, $modules, $roles, $permissions) {
        parent::$html .= "
                <div id='form_edit_action' class='form-action'>
                    <form method='POST' action='$path/edit/action'>
                        <span class='form-title'>
                            <a class='back' title='Ir atr�s'><i class='fas fa-chevron-left action back'></i></a>
                            Actualizar acci&oacute;n
                        </span>

                        <input type='hidden' name='action_id' value='".$action['action_id']."' />

                        <fieldset>
                            <legend>Acci&oacute;n</legend>

                            <br /><label class='small obligatory'>M&oacute;dulo</label>
                            <select name='module_id'>
        ";
        if ($modules!=null) {
            foreach ($modules as $module) {
                if ($module['module_id']==$action['module_id']) {
                    parent::$html .= "
                                <option value='".$module['module_id']."' selected>".$module['module_id']." - ".$module['name']."</option>
                    ";
                }
                else {
                    parent::$html .= "
                                <option value='".$module['module_id']."'>".$module['module_id']." - ".$module['name']."</option>
                    ";
                }
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small obligatory'>Routing</label>
                            <input type='text' name='action_name' size='15' value='".$action['action']."' />

                            <br /><label class='small obligatory'>Comando</label>
                            <input type='text' name='action_path' size='50' value=\"".htmlentities($action['action_path'])."\" />

                            <br /><label class='small obligatory'>Texto</label>
                            <input type='text' name='action_title' size='50' value='".$action['action_title']."'/>

                            <br /><label class='small'>Bot&oacute;n</label>
                            <input type='text' id='action_icon' name='action_icon' size='15' value='".$action['action_icon']."' />
                            <input type='text' id='action_class' name='action_class' size='15' value='".$action['action_class']."' />
                            <span id='button-preview'></span>

                            <br /><label class='small'>Tipo</label>
                            <select name='type'>
                                <option value='".$action['type']."' selected>".$action['type']."</option>
                                <option value=''>- Sin definir -</option>
                                <option value='card'>Tarjeta</option>
                                <option value='table'>Tabla</option>
                                <option value='global'>Global</option>
                                <option value='form'>Formulario</option>
                            </select>

                            <br /><label class='small'>Estados</label>
                            <input type='text' name='if_status' size='25' value='".$action['if_status']."'/>
                        </fieldset>

                        <fieldset>
                            <legend>Permisos</legend>
                            <input type='hidden' name='action_access_to[]' value='devel' />
        ";
        if ($roles!=null) {
            $access_to = explode(',', $action['action_access_to']);
            foreach ($roles as $role) {
                if (in_array($role['role_name'], $access_to)) {
                    parent::$html .= "
                            <span class='pseudo-input' style='display:inline-block; width:15em !important;'>
                                <input type='checkbox' name='action_access_to[]' value='".$role['role_name']."' checked />
                                <i class='fas ".$role['role_icon']."'></i>
                                [".$role['role_name']."] ".$role['role_description']."
                            </span>
                    ";
                }
                else {
                    parent::$html .= "
                            <span class='pseudo-input' style='display:inline-block; width:15em !important;'>
                                <input type='checkbox' name='action_access_to[]' value='".$role['role_name']."' />
                                <i class='fas ".$role['role_icon']."'></i>
                                [".$role['role_name']."] ".$role['role_description']."
                            </span>
                    ";
                }
            }
        }
        parent::$html .= "
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='UPDATE' title='Actualizar'><i class='fas fa-rotate-right button update'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='Descripci&oacute;n...' value='".$filter['keyword']."' />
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
                    <!--
                    <div class='card complete users'>
                        <span class='card-title'>
                            <h1 class='title'>Usuarios</h1>
                        </span>

                        <span class='card-table users'>
                            <table class='data small'>
                                <thead>
                                    <tr>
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
                                        <td>
                                            <img style='height:4em !important;' alt='FOTO' src='../".$user['photo']."' />
                                            <h1 class='status ".$user['class']."'>".$user['user_id']." - ".$user['username']."</h1>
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
                    -->
                    <div class='card complete permissions'>
                        <span class='card-title'>
                            <h1 class='title'>
                                Permisos
                                <span class='pseudo-input'><a href='$path/add/module'>CREAR MODULO</a></span>
                                <span class='pseudo-input'><a href='$path/add/action'>CREAR ACCI&Oacute;N</a></span>
                            </h1>
                        </span>

                        <span class='card-table permissions'>
                            <table class='data small' id='modules'>
                                <thead>
                                    <tr>
                                        <th rowspan='2' class='module_name'>M&oacute;dulo</th>
                                        <th colspan='".count($roles)."'>Roles</th>
                                    </tr>
                                    <tr>
                ";
                /*foreach ($roles as $role) {
                    parent::$html .= "
                                        <th><i class='fas ".$role['role_icon']."'></i><br/><span>".$role['role_description']."</span></th>
                    ";
                }*/
                parent::$html .= "
                                    <tr>
                                </thead>
                                <tbody>
        ";
        if ($modules!=null && count($modules)>0) {
            foreach ($modules as $module) {
                parent::$html .= "
                                    <tr class='module'>
                                        <td class='module_name'>
                                            <a href='$path/edit/module/".$module['module_id']."'>
                                                <i class='fas ".$module['icon']."'></i> ".$module['name']."
                                            </a>
                                        </td>
                ";
                /*foreach ($roles as $role) {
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
                }*/
                parent::$html .= "
                                    </tr>
                ";
                foreach ($module['actions'] as $module_action) {
                    if (strlen($module_action['action_title'] ?? '')>2) {
                        parent::$html .= "
                                    <tr class='module_action'>
                                        <td class='module_action_name'>
                                            <a href='$path/edit/action/".$module_action['action_id']."'>
                                                <i class='fas ".$module_action['action_icon']."'></i> ".$module_action['action_title']."
                                            </a>
                                        </td>
                        ";
                        /*foreach ($roles as $role) {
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
                        }*/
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