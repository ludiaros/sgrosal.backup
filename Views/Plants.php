<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PlantsViews extends View {

    public static function form_add_plant($path, $tags, $plant_tags) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_plant' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nueva planta
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Informaci&oacute;n general</legend>

                            <br /><label>Foto</label>
                            <input type='file' accept='image/*' capture='camera' name='photo' />

                            <br /><label class='obligatory'>Nombre común</label>
                            <input type='text' name='common_name' size='40' placeholder='Nombre común...' />

                            <br /><label>Nombre científico</label>
                            <input type='text' name='scientific_name' size='40' placeholder='Nombre científico...' />

                            <br /><label class='obligatory'>Altura m&aacute;xima</label>
                            <input type='number' name='height' min='0' max='999' step='0.01' placeholder='Altura...' /> cm

                            <br /><label class='obligatory'>Sustrato</label>
                            <input type='text' name='substratum' size='40' placeholder='Sustrato...' />

                            <br /><label class='obligatory'>Irrigaci&oacute;n</label>
                            <input type='text' name='irrigation' size='40' placeholder='Irrigaci&oacute;n...' />

                            <br /><label class='obligatory'>Iluminaci&oacute;n</label>
                            <input type='number' name='height' min='0' max='100' step='1' value='50' placeholder='Sol (%)...' /> %

                            <br /><label class='obligatory'>Etiquetas</label>
                            <span style='display:inline-block; max-width:70%; vertical-align:top; margin-top:0.75em;'>
                                <span class='select search' id='tags'>
                                    <div class='select-title'>
                                        <input type='hidden' id='tag_id' name='tag_id' value='' />
                                        <input id='tag_id_visible' name='tag_name' type='text' size='20' placeholder='Seleccione categor&iacute;a...' autocomplete='off' />
                                    </div>
                                    <div class='select-content'>
        ";
        foreach ($tags as $tag) {
            parent::$html .= "
                                        <span class='tag_ids' data-value='".$tag['tag_id']."'>".$tag['tag_name']."</span>
            ";
        }
        parent::$html .= "
                                    </div>
                                </span>
                                <br/>
        ";
        if ($plant_tags!=null) {
            foreach ($plant_tags as $tag) {
                parent::$html .= "
                                <span class='item small' style='max-width:10em; margin:0.2em; padding:0.1em 0.5em;'>
                                    <button name='delete' value='".$tag['tag_id']."' title='Clear filter'><i class='fas fa-times-circle'></i></button>
                                    ".$tag['tag_name']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                            </span>

                            <br /><label>Comentarios</label>
                            <textarea name='comments' rows='4' cols='50' placeholder='Comentarios...'></textarea>

                            <br /><label>Indicaciones</label>
                            <textarea name='warning' cols='50' placeholder='Indicaciones...'></textarea>
                        </fieldset>

                        <fieldset>
                            <legend>Informaci&oacute;n de producci&oacute;n</legend>
                        </fieldset>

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
