<?php
error_reporting(-1);

class WorkersViews {

    private $html;

    public function __construct() {

        $html = "";
    }

    public function add($html) {
        $this->html .= $html;
    }

    public function output($return=false) {

        if ($return) {
            return $this->html;
        }
        else {
            echo $this->html;
        }
    }

    public function open_container($title) {
        $this->html .= "
            <h1 class='title'>$title</h1>
        ";
    }

    public function close_container() {
        $this->html .= "
        ";
    }

    public function form_add_worker($path, $created_by) {
        $this->html .= "
                <div class='centered-content block'>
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

    public function form_edit_worker($path, $countries, $states, $data) {
        $this->html .= "
                <div class='centered-content block'>
                    <form id='form_edit_worker' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='worker_data_id' value='".$data['worker_data_id']."' />

                        <br /><label>Identificación</label>
                        <input type='text' size='25' readonly='readonly' value='".$data['document_type']." ".$data['document_number']."' />

                        <br /><label>Nombre del usuario</label>
                        <input type='text' name='name' size='50' value='".$data['name']."' />

                        <br /><label>Género</label>
                        <select name='gender'>
                            <option value='".$data['gender_id']."'>".$data['gender_description']."</option>
                            <option value='2'>Masculino</option>
                            <option value='1'>Femenino</option>
                            <option value='0'>Otro</option>
                        </select>

                        <br /><label>Fecha de nacimiento</label>
                        <input type='date' name='birth_date' value='".$data['birth_date']."' />

                        <br /><label>Teléfono</label>
                        <input type='number' name='phones' size='15' value='".$data['phones']."' />

                        <br /><label>Correo electrónico</label>
                        <input type='text' name='email' size='50' value='".$data['email']."' />

                        <br /><label>Dirección</label>
                        <input type='text' name='address' size='50' value='".$data['address']."' />

                        <br /><label>Localización</label>
                        <select id='country' name='country'>
                            <option>".$data['country']."</option>
        ";
        foreach ($countries as $country) {
            $this->html .= "
                            <option>".$country['country_name']."</option>
            ";
        }
        $this->html .= "
                        </select>
                        <input type='text' name='state' list='states' size='25' value='".$data['state']."' />
                        <datalist id='states'>
        ";
        foreach ($states as $state) {
            $this->html .= "
                            <option value='".$state['state_name']."' />
            ";
        }
        $this->html .= "
                        </datalist>
                        <input type='text' name='location' size='25' value='".$data['city']."' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_view_worker($path, $data) {
        $this->html .= "
                <div class='centered-content block'>
                    <form id='form_edit_worker' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del usuario
                        </span>
        ";

        if ($data['photo']!="") {
            $this->html .= "
                        <br /><label>Foto</label>
                        <img class='photo' alt='Fotografía cliente' src='http://198.50.191.65/mascotas/".$data['photo']."' />
            ";
        }

        $this->html .= "
                        <br /><label>Identificación</label>
                        <input type='text' size='25' readonly='readonly' value='".$data['document_type']." ".$data['document_number']."' />

                        <br /><label>Nombre del usuario</label>
                        <input type='text' readonly='readonly' size='50' value='".$data['name']."' />

                        <br /><label>Género</label>
                        <input type='text'readonly='readonly' size='10' value='".$data['gender_description']."' />

                        <br /><label>Fecha de nacimiento</label>
                        <input type='date' readonly='readonly'  value='".$data['birth_date']."' />

                        <br /><label>Teléfono</label>
                        <input type='number'readonly='readonly' size='15' value='".$data['phones']."' />

                        <br /><label>Correo electrónico</label>
                        <input type='text'readonly='readonly' size='50' value='".$data['email']."' />

                        <br /><label>Dirección</label>
                        <input type='text'readonly='readonly' size='50' value='".$data['address']."' />

                        <br /><label>Localización</label>
                        <input type='text'readonly='readonly' size='50' value='".$data['city'].", ".$data['state'].", ".$data['country']."' />
                    </form>
                </div>
        ";
    }

    public function form_filter($path, $filter) {
        $this->html .= "
                <div class='right-aligned'>
                    <form class='form-filter' method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='Buscar por ID o nombre...' value='".$filter['keyword']."' />

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Estado...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['status_options'] as $option) {
            if (in_array($option['status'], $filter['status'])) {
                $this->html .= "
                                <span>
                                    <input type='checkbox' name='status[]' value='".$option['status']."' checked='checked' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
            else {
                $this->html .= "
                                <span >
                                    <input type='checkbox' name='status[]' value='".$option['status']."' />
                                    <i class='fas ".$option['icon']."'></i>
                                    ".$option['description']."
                                </span>
                ";
            }
        }
        $this->html .= "
                                <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_actions($path, $actions) {
        $this->html .= "
                <div class='left-aligned'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='global') {
                $this->html .= "
                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                    </a>
                ";
            }
        }
        $this->html .= "
                </div>
        ";
    }

    public function list_workers($path, $workers, $actions) {
        $this->html .= "
                <div class='card-list'>
        ";
        if ($workers != null) {
            foreach ($workers as $worker) {
                $this->html .= "
                    <div class='card'>
                        <span class='card-title'>
                            <h1 class='status ".$worker['class']."' title='".$worker['title']."'><i class='fas ".$worker['icon']."'></i> ".$worker['name']."</h1>
                            <i class='fas fa-id-card'></i> ".$worker['document_type']." ".$worker['document_number']."
                        </span>

                        <span class='card-block'>
                            <img class='photo' alt='FOTO' src='http://198.50.191.65/mascotas/".$worker['photo']."' />
                        </span>

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-phone'></i> ".$worker['phones']."</span>
                            <span class='card-line'><i class='fas fa-at'></i> ".$worker['email']."</span>
                        </span>
                ";

                $this->html .= "
                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($worker['status'], $action['if_status']) && $action['type']=='card') {
                        $this->html .= "
                            <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                                <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                            </a>
                        ";
                    }
                }
                $this->html .= "
                        </span>
                    </div>
                ";
            }
        }
        $this->html .= "
                </div>
        ";
    }

    public function form_pagination($path) {
        $this->html .= "
            <div class='footer'>
                <span>
                    <a href=''><i class='fas fa-chevron-left'></i></a>
                    <a href=''>1</a>
                    <a href=''>2</a>
                    <a href=''>3</a>
                    <a href=''>4</a>
                    <a href=''><i class='fas fa-chevron-right'></i></a>
                    Mostrar
                    <select>
                        <option>9</option>
                        <option>12</option>
                        <option>15</option>
                    </select>
                </span>
            </div>
        ";
    }
}
?>