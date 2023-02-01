<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PlantsViews extends View {

    public static function form_add_plant($path) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_plant' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <br /><label>Foto</label>
                        <input type='file' accept='image/*' capture='camera' name='photo' />

                        <br /><label class='obligatory'>Categoría</label>
                        <select name='category'>
                            <option>Planta de interior</option>
                            <option>Planta de exterior</option>
                            <option>Arbusto</option>
                        </select>

                        <br /><label class='obligatory'>Nombre común</label>
                        <input type='text' name='common_name' size='25' placeholder='Nombre común...' />

                        <br /><label>Nombre científico</label>
                        <input type='text' name='scientific_name' size='25' placeholder='Nombre científico...' />

                        <br /><label>Comentarios</label>
                        <input type='text' name='comments' size='50' placeholder='Comentarios...' />

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_plant($path, $plant) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_plant' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar datos del usuario
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>

                            <input type='hidden' name='plant_data_id' value='".$plant['plant_data_id']."' />
        ";

        if ($plant['photo']!="") {
            parent::$html .= "
                            <br /><label>Fotografía</label>
                            <img class='photo' alt='FOTO' src='../../".$plant['photo']."' />
            ";
        }
        else {
            parent::$html .= "
                            <input type='hidden' name='photo' value='".$plant['photo']."' />
            ";
        }

        parent::$html .= "

                            <br /><label>Identificación</label>
                            <input type='text' size='25' readonly='readonly' value='".$plant['document_type']." ".$plant['document_number']."' />

                            <br /><label>Nombre del usuario</label>
                            <input type='text' name='name' size='50' value='".$plant['name']."' />

                            <br /><label>Teléfono</label>
                            <input type='number' name='phones' size='15' value='".$plant['phones']."' />

                            <br /><label>Correo electrónico</label>
                            <input type='text' name='email' size='50' value='".$plant['email']."' />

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

    public static function form_view_plant($path, $plant) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_plant' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver planta
                        </span>

                        <fieldset>
                            <legend>Datos</legend>
        ";

        if ($plant['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo big' alt='FOTO' src='".$path."/../../".$plant['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data' style='width:calc(100% - 5.5cm);'>
                                <span><i class='fas fa-seedling label'></i> ".$plant['common_name']."</span>
                                <span><i class='fas fa-microscope label'></i> ".$plant['scientific_name']."</span>
                                <span>
                                    <i class='fas fa-table label'></i>
                                    <span style='display:inline-block; width:192px; white-space:normal;'>
                                        <span class='item'>Ornamental</span>
                                        <span class='item'>Interior</span>
                                    </span>".$plant['category']."
                                </span>
                                <span>
                                    <i class='fas fa-sun label'></i>
                                    <div style='display:inline-block;width:128px;height:0.5em;vertical-align:middle;border:1px solid grey;'>
                                        <div style='width:calc(".$plant['sunlight']."px * 128 / 100);height:inherit;background:grey;'></div>
                                    </div>
                                </span>
                                <span><i class='fas fa-water label'></i> ".$plant['irrigation']."</span>
                                <span><i class='fas fa-bowl-rice label'></i> ".$plant['substratum']."</span>
                                <span><i class='fas fa-ruler-vertical label'></i> ".$plant['height']." cm</span>
                                <span><i class='fas fa-exclamation-triangle label'></i> ".$plant['warning']."</span>
                                <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:calc(100% - 5em); vertical-align:top;'>".$plant['comments']."</span></span>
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
                        <input type='text' size='25' name='keyword' placeholder='Nombre...' value='".$filter['keyword']."' />

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_plants($path, $plants, $actions) {
        parent::$html .= "
                <div class='card-list'>
        ";
        if ($plants != null) {
            foreach ($plants as $plant) {
                parent::$html .= "
                    <div class='card'>
                        <span class='card-title'>
                            <h1 class='status ".$plant['class']."' title='".$plant['title']."'><i class='fas fa-seedling'></i> ".$plant['common_name']."</h1>
                        </span>

                        <span class='card-block'>
                            <img class='photo big' alt='FOTO' src='".$path."/../../".$plant['photo']."' />
                        </span>

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-signature'></i> ".$plant['scientific_name']."</span>
                            <span class='card-line'>
                                <i class='fas fa-table'></i>
                                <span style='display:inline-block; width:192px; white-space:normal; vertical-align:top;'>
                                        <span class='item'>Herb&aacute;cea</span>
                                        <span class='item'>Ornamental</span>
                                        <span class='item'>Interior</span>
                                </span>
                                ".$plant['category']."
                            </span>
                            <span class='card-line'><i class='fas fa-sun'></i>
                                <div style='display:inline-block;width:128px;height:0.5em;vertical-align:middle;border:1px solid grey;'>
                                    <div style='width:calc(".$plant['sunlight']."px * 128 / 100);height:inherit;background:grey;'></div>
                                </div>
                            </span>
                            <span class='card-line'><i class='fas fa-water'></i>".$plant['irrigation']."</span>
                            <span class='card-line'><i class='fas fa-bowl-rice'></i>".$plant['substratum']."</span>
                            <span class='card-line'><i class='fas fa-ruler-vertical'></i>".$plant['height']." cm</span>
                            <span class='card-line'><i class='fas fa-exclamation-triangle'></i>".$plant['warning']."</span>
                            <span class='card-line' title='".$plant['comments']."'><i class='fas fa-comment-dots'></i>".$plant['comments']."</span>
                        </span>
                ";

                parent::$html .= "
                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($plant['status'], $action['if_status']) && $action['type']=='card') {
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
