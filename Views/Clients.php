<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ClientsViews extends View {

    public static function form_add_client($path, $roles, $created_by) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_client' method='POST' action='$path/add' enctype='multipart/form-data'>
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
                            <input type='text' name='clientname' size='25' placeholder='Nombre de usuario...' />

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

    public static function form_edit_client($path, $client) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_client' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar datos del usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>

                            <input type='hidden' name='client_data_id' value='".$client['client_data_id']."' />
        ";

        if ($client['photo']!="") {
            parent::$html .= "
                            <br /><label>Fotografía</label>
                            <img class='photo' alt='FOTO' src='../../".$client['photo']."' />
            ";
        }
        else {
            parent::$html .= "
                            <input type='hidden' name='photo' value='".$client['photo']."' />
            ";
        }

        parent::$html .= "

                            <br /><label>Identificación</label>
                            <input type='text' size='25' readonly='readonly' value='".$client['document_type']." ".$client['document_number']."' />

                            <br /><label>Nombre del usuario</label>
                            <input type='text' name='name' size='50' value='".$client['name']."' />

                            <br /><label>Teléfono</label>
                            <input type='number' name='phones' size='15' value='".$client['phones']."' />

                            <br /><label>Correo electrónico</label>
                            <input type='text' name='email' size='50' value='".$client['email']."' />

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

    public static function form_view_client($path, $client) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_client' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del usuario
                        </span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($client['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$client['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$client['document_type']." ".$client['document_number']." - ".$client['name']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$client['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$client['email']."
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
                        <input type='text' size='25' name='zone' placeholder='Zona...' value='".$filter['zone']."' />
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

    public static function list_clients($path, $clients, $zones, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>NIT</th>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th><i class='fas fa-route'></i> Zona / Sub-zona [Orden]</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($clients!=null) {
            foreach ($clients as $client) {
                parent::$html .= "
                            <tr>
                                <td><h1 class='status ".$client['class']."' title='".$client['title']."'><i class='fas ".$client['icon']."'></i></h1></td>
                                <td>".$client['client_id']."</td>
                                <td>".$client['client_name']."</td>
                                <td>".$client['address']."</td>
                                <td>".$client['phone']."</td>
                                <td>
                                    <form method='POST' action='$path/order'>
                                        <i class='fas fa-route'></i>
                                        <input type='hidden' name='client_id' value='".$client['client_id']."' />
                                        <select name='zone_id'>
                                            <option value='".$client['zone_id']."' selected>".$client['zone_name']."</option>
                ";
                /*foreach ($zones as $zone) {
                    if ($client['zone_id']==$zone['zone_id']) {
                        parent::$html .= "
                                            <option value='".$zone['zone_id']."' selected>".$zone['zone_name']."</option>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <option value='".$zone['zone_id']."'>".$zone['zone_name']."</option>
                        ";
                    }
                }*/
                parent::$html .= "
                                        </select>
                                        /
                                        <input style='width:auto;' type='text' name='subzone' size='20' value='".$client['subzone']."' />
                                        [<input type='text' name='route_order' value='".$client['route_order']."' />]
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <td>
                ";
                foreach ($actions as $action) {
                    if (in_array($client['status'], $action['if_status']) && $action['type']=='card') {
                        parent::$html .= "
                                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                                    </a>
                        ";
                    }
                }
                parent::$html .= "
                                </td>
                            </tr>
                ";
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