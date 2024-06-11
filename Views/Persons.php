<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PersonsViews extends View {

    public static function form_add_person($path, $roles, $created_by) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_user' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>
                            <input type='hidden' name='created_by' value='$created_by' />

                            <br /><label>Foto</label>
                            <input type='file' accept='image/*' capture='camera' name='photo' />

                            <br /><label class='obligatory'>Identificación</label>
                            <select name='document_type'>
                                <option value='C.C.'>C.C.</option>
                                <option value='C.E.'>C.E.</option>
                                <option value='P.P.'>P.P.</option>
                                <option value='NIT.'>NIT.</option>
                            </select>
                            <input type='text' name='document_number' size='25' placeholder='Número de documento...' required />

                            <br /><label class='obligatory'>Nombre del usuario</label>
                            <input type='text' name='name' size='50' placeholder='Nombre completo del usuario...' required />

                            <br /><label>Teléfono</label>
                            <input type='number' name='phones' size='15' placeholder='Teléfono' />

                            <br /><label>Correo electrónico</label>
                            <input type='text' name='email' size='50' placeholder='Correo electrónico...' />
                        </fieldset>

                        <fieldset>
                            <legend>Cuenta de usuario</legend>

                            <br /><label>Rol del usuario</label>
                            <select name='role_id'>
        ";
        foreach ($roles as $role) {
            parent::$html .= "
                                <option value='".$role['role_id']."'>".$role['role_description']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label class='obligatory'>Nombre de usuario</label>
                            <input type='text' name='username' size='25' placeholder='Nombre de usuario...' />

                            <br /><label class='obligatory'>Contraseña</label>
                            <input type='text' name='password' size='25' placeholder='Contraseña...' />
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_user($path, $user) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_user' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar datos del usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>

                            <input type='hidden' name='user_data_id' value='".$user['user_data_id']."' />
        ";

        if ($user['photo']!="") {
            parent::$html .= "
                            <br /><label>Fotografía</label>
                            <img class='photo' alt='FOTO' src='../../".$user['photo']."' />
            ";
        }
        else {
            parent::$html .= "
                            <input type='hidden' name='photo' value='".$user['photo']."' />
            ";
        }

        parent::$html .= "

                            <br /><label>Identificación</label>
                            <input type='text' size='25' readonly='readonly' value='".$user['document_type']." ".$user['document_number']."' />

                            <br /><label>Nombre del usuario</label>
                            <input type='text' name='name' size='50' value='".$user['name']."' />

                            <br /><label>Teléfono</label>
                            <input type='number' name='phones' size='15' value='".$user['phones']."' />

                            <br /><label>Correo electrónico</label>
                            <input type='text' name='email' size='50' value='".$user['email']."' />

                            <br /><label>Actualizar contraseña</label>
                            <input type='text' name='password' size='50' placeholder='Nueva contraseña' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Anotaciones</legend>

                            <input type='text' name='observation' size='50' placeholder='Observaciones...' />
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Reportó</th>
                                        <th>Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2021-07-25</td>
                                        <td>ludiaros</td>
                                        <td>Testing...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_view_user($path, $user) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_user' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del usuario
                        </span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($user['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$user['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$user['document_type']." ".$user['document_number']." - ".$user['name']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$user['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$user['email']."
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Anotaciones</legend>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Reportó</th>
                                        <th>Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2021-07-25</td>
                                        <td>ludiaros</td>
                                        <td>Testing...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='ID/Nombre usuario...' value='".$filter['keyword']."' />

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Estado...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['status_options'] as $option) {
            if (in_array($option['status'], $filter['status'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='status[]' value='".$option['status']."' checked='checked' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='status[]' value='".$option['status']."' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_users($path, $users, $actions) {
        parent::$html .= "
                <div class='card-list'>
        ";
        if ($users != null) {
            foreach ($users as $user) {
                parent::$html .= "
                    <div class='card'>
                        <span class='card-title'>
                            <h1 class='status ".$user['class']."' title='".$user['title']."'><i class='fas ".$user['icon']."'></i> ".$user['name']."</h1>
                            <i class='fas fa-id-card'></i> ".$user['document_type']." ".$user['document_number']."
                        </span>

                        <!--
                        <span class='card-block'>
                            <img class='photo' alt='FOTO' src='".$user['photo']."' />
                        </span>
                        -->

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-key'></i> ".$user['username']." [".$user['role_description']."]</span>
                            <span class='card-line'><i class='fas fa-phone'></i> ".$user['phones']."</span>
                            <span class='card-line'><i class='fas fa-at'></i> ".$user['email']."</span>
                        </span>
                ";

                parent::$html .= "
                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($user['status'], $action['if_status']) && $action['type']=='card') {
                        parent::$html .= "
                            <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                            </a>
                        ";
                    }
                }
                parent::$html .= "
                        </span>
                    </div>
                ";
            }
        }
        parent::$html .= "
                </div>
        ";
    }
}
?>