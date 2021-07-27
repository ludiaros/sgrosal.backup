<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class WorkersViews extends View {

    public static function form_add_worker($path, $created_by) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_user' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='created_by' value='$created_by' />

                        <br /><label>Foto</label>
                        <input type='file' accept='image/*' capture='camera' name='photo' />

                        <br /><label class='obligatory'>Documento de identidad</label>
                        <select name='document_type'>
                            <option value='C.C.'>C.C. Cedula de ciudadanía</option>
                            <option value='C.E.'>C.E. Cedula de Extranjería</option>
                            <option value='P.P.'>P.P. Pasaporte</option>
                            <option value='NIT.'>NIT. Identificación Tributaria</option>
                        </select>
                        <input type='text' name='document_number' size='25' placeholder='Número de documento...' />

                        <br /><label class='obligatory'>Nombre del usuario</label>
                        <input type='text' name='name' size='50' placeholder='Nombre completo del usuario...' />

                        <br /><label class='obligatory'>Teléfono</label>
                        <input type='number' name='phones' size='15' placeholder='Teléfono' />

                        <br /><label>Correo electrónico</label>
                        <input type='text' name='email' size='50' placeholder='Correo electrónico...' />

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_worker($path, $worker) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_worker' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='user_data_id' value='".$worker['user_data_id']."' />
                        <input type='hidden' name='photo' value='".$worker['photo']."' />

                        <br /><label>Identificación</label>
                        <input type='text' size='25' readonly='readonly' value='".$worker['document_type']." ".$worker['document_number']."' />

                        <br /><label>Nombre del usuario</label>
                        <input type='text' name='name' size='50' value='".$worker['name']."' />

                        <br /><label>Teléfono</label>
                        <input type='number' name='phones' size='15' value='".$worker['phones']."' />

                        <br /><label>Correo electrónico</label>
                        <input type='text' name='email' size='50' value='".$worker['email']."' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_worker($path, $worker) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_worker' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del usuario
                        </span>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                        <br /><label>Foto</label>
                        <img class='photo' alt='FOTO' src='../../".$worker['photo']."' />
            ";
        }

        parent::$html .= "
                        <br /><label>Identificación</label>
                        <input type='text' size='25' value='".$worker['document_type']." ".$worker['document_number']."' disabled />

                        <br /><label>Nombre del usuario</label>
                        <input type='text' size='50' value='".$worker['name']."' disabled />

                        <br /><label>Teléfono</label>
                        <input type='number' size='15' value='".$worker['phones']."' disabled />

                        <br /><label>Correo electrónico</label>
                        <input type='text' size='50' value='".$worker['email']."' disabled />

                        <br /><label>Anotaciones</label>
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

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='ID/Nombre trabajador...' value='".$filter['keyword']."' />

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
                                <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_workers($path, $workers, $actions) {
        parent::$html .= "
                <div class='card-list'>
        ";
        if ($workers != null) {
            foreach ($workers as $worker) {
                parent::$html .= "
                    <div class='card'>
                        <span class='card-title'>
                            <h1 class='status ".$worker['class']."' title='".$worker['title']."'><i class='fas ".$worker['icon']."'></i> ".$worker['name']."</h1>
                            <i class='fas fa-id-card'></i> ".$worker['document_type']." ".$worker['document_number']."
                        </span>

                        <span class='card-block'>
                            <img class='photo' alt='FOTO' src='".$worker['photo']."' />
                        </span>

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-phone'></i> ".$worker['phones']."</span>
                            <span class='card-line'><i class='fas fa-at'></i> ".$worker['email']."</span>
                        </span>
                ";

                parent::$html .= "
                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($worker['status'], $action['if_status']) && $action['type']=='card') {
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