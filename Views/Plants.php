<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PlantsViews extends View {

    public static function form_add_plant($path, $tags) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_plant' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nueva planta
                        </span>

                        <br /><label>Foto</label>
                        <span style='vertical-align:top;'>
                            <img class='photo preview' alt='' src='' />
                            <input type='file' accept='image/*' capture='camera' name='photo' />
                        </span>

                        <br /><label class='obligatory'>Nombre común</label>
                        <input type='text' name='common_name' size='40' placeholder='Nombre común...' required />

                        <br /><label>Nombre científico</label>
                        <input type='text' name='scientific_name' size='40' placeholder='Nombre científico...' />

                        <br /><label class='obligatory'>Etiquetas</label>
                        <span style='display:inline-block; max-width:70%; vertical-align:top; margin-top:0.75em;'>
                            <span class='select search' id='tags'>
                                <div class='select-title'>
                                    <input type='hidden' id='tag_id' value='' />
                                    <input id='tag_id_visible' type='text' size='20' placeholder='Seleccione categor&iacute;a...' autocomplete='off' />
                                </div>
                                <div class='select-content'>
        ";
        foreach ($tags as $tag) {
            parent::$html .= "
                                    <span class='tag_ids' data-value='".$tag['tag_id']."' data-text='".$tag['tag_name']."'>".$tag['tag_name']."</span>
            ";
        }
        parent::$html .= "
                                </div>
                            </span>
                            <br/>
                            <span id='taglist'>
                            </span>
                        </span>

                        <br /><label class='obligatory'>Altura m&aacute;xima</label>
                        <input type='number' name='height' min='0' max='999' step='0.01' placeholder='Altura...' required /> cm

                        <br /><label class='obligatory'>Sustrato</label>
                        <input type='text' name='substratum' size='40' placeholder='Sustrato...' required />

                        <br /><label class='obligatory'>Irrigaci&oacute;n</label>
                        <input type='text' name='irrigation' size='40' placeholder='Irrigaci&oacute;n...' required />

                        <br /><label class='obligatory'>Iluminaci&oacute;n</label>
                        <span class='input'>
                            <i class='fas fa-umbrella'></i>
                            <input type='range' name='sunlight' min='0' max='100' step='5' value='50' required />
                            <i class='fas fa-sun'></i>
                        </span>

                        <br /><label>Comentarios</label>
                        <textarea name='comments' rows='3' cols='50' placeholder='Comentarios...'></textarea>

                        <br /><label>Indicaciones</label>
                        <textarea name='warning' cols='50' placeholder='Indicaciones...'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_plant($path, $plant, $tags, $plant_tags) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_plant' method='POST' action='$path/edit' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nueva planta
                        </span>

                        <input type='hidden' name='plant_id' value='".$plant['plant_id']."' />

                        <br /><label>Foto</label>
                        <span style='vertical-align:top;'>
                            <img class='photo preview' alt='FOTO' src='".$path."/../../".$plant['photo']."' />
                            <input type='file' accept='image/*' capture='camera' name='photo' />
                        </span>

                        <br /><label class='obligatory'>Nombre común</label>
                        <input type='text' name='common_name' size='40' placeholder='Nombre común...' value='".$plant['common_name']."' />

                        <br /><label>Nombre científico</label>
                        <input type='text' name='scientific_name' size='40' placeholder='Nombre científico...' value='".$plant['scientific_name']."' />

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
                                    <span class='tag_ids' data-value='".$tag['tag_id']."' data-text='".$tag['tag_name']."'>".$tag['tag_name']."</span>
            ";
        }
        parent::$html .= "
                                </div>
                            </span>
                            <br/>
                            <span id='taglist'>
        ";
        if ($plant_tags!=null) {
            foreach ($plant_tags as $tag) {
                parent::$html .= "
                                <script>add_tag(".$tag['tag_id'].", '".$tag['tag_name']."', 'tag');</script>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </span>

                        <br /><label class='obligatory'>Altura m&aacute;xima</label>
                        <input type='number' name='height' min='0' max='999' step='0.01' placeholder='Altura...' value='".$plant['height']."' /> cm

                        <br /><label class='obligatory'>Sustrato</label>
                        <input type='text' name='substratum' size='40' placeholder='Sustrato...' value='".$plant['substratum']."' />

                        <br /><label class='obligatory'>Irrigaci&oacute;n</label>
                        <input type='text' name='irrigation' size='40' placeholder='Irrigaci&oacute;n...' value='".$plant['irrigation']."' />

                        <br /><label class='obligatory'>Iluminaci&oacute;n</label>
                        <span class='input'>
                            <i class='fas fa-umbrella'></i>
                            <input type='range' name='sunlight' min='0' max='100' step='5' value='".$plant['sunlight']."' />
                            <i class='fas fa-sun'></i>
                        </span>

                        <br /><label>Comentarios</label>
                        <textarea name='comments' rows='3' cols='50' placeholder='Comentarios...'>".$plant['comments']."</textarea>

                        <br /><label>Indicaciones</label>
                        <textarea name='warning' cols='50' placeholder='Indicaciones...'>".$plant['warning']."</textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_plant($path, $plant, $products) {
        $r = intval($plant['sunlight']*255/100);
        $g = intval($plant['sunlight']*220/100);
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_plant' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver planta
                        </span>

                        <input type='hidden' name='plant_id' value='".$plant['plant_id']."' />

                        <fieldset>
                            <legend>Datos</legend>

                            <h1><i class='fas fa-seedling label'></i> [".$plant['plant_id']."] ".$plant['common_name']."</h1>
        ";

        if ($plant['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo big' alt='FOTO' src='".$path."/../../".$plant['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data' style='width:calc(100% - 5.5cm);'>
                                <span><i class='fas fa-microscope label'></i> ".$plant['scientific_name']."</span>
                                <span>
                                    <i class='fas fa-table label'></i>
                                    <span>
                ";
                if ($plant['tags']!="") {
                    foreach (explode(',', $plant['tags']) as $tag) {
                        parent::$html .= "
                                        <span class='item'>$tag</span>
                        ";
                    }
                }
                parent::$html .= "
                                    </span>
                                </span>
                                <span>
                                    <i class='fas fa-umbrella label'></i>
                                    <div class='meter'>
                                        <div style='width:calc(".$plant['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                    </div>
                                    <i class='fas fa-sun'></i>
                                </span>
                                <span><i class='fas fa-water label'></i> ".$plant['irrigation']."</span>
                                <span><i class='fas fa-bowl-rice label'></i> ".$plant['substratum']."</span>
                                <span><i class='fas fa-ruler-vertical label'></i> ".$plant['height']." cm</span>
                                <span><i class='fas fa-exclamation-triangle label'></i> ".$plant['warning']."</span>
                                <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:calc(100% - 5em); vertical-align:top;'>".$plant['comments']."</span></span>
                            </span>
                        <span class='actions'>
                            <button name='action' value='PRINT' title='Imprimir ficha'><i class='fas fa-print button print'></i></button>
                        </span>
                        </fieldset>

                        <fieldset>
                            <legend>Variantes en inventario</legend>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>ID</th>
                                        <th>Descripción</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                    <tr>
                                        <td><h1 class='status ".$product['class']."' title='".$product['title']."'><i class='fas ".$product['icon']."'></i></h1></td>
                                        <td>".$product['product_id']."</td>
                                        <td>".$product['product_description']."</td>
                                    </tr>
            ";
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_printable_card($path, $plant) {
        $r = intval($plant['sunlight']*255/100);
        $g = intval($plant['sunlight']*239/100);
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_plant' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ficha informativa
                        </span>

                        <input type='hidden' name='plant_id' value='".$plant['plant_id']."' />
                        <div class='printable datasheet' id='datasheet-1'>
                            <span style='font-size:2em;'><i class='fas fa-seedling label'></i> <strong>".$plant['common_name']."</strong></span><br/>

        ";

        if ($plant['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo big' style='width:18em;' alt='FOTO' src='".$path."/../../".$plant['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='record-data' style='width:calc(100% - 18em); font-size:1.75em;'>

                                <span><i class='fas fa-microscope label'></i> <em>".$plant['scientific_name']."</em></span>
                                <br/>
                                <span>
                                    <i class='fas fa-table label'></i>
                                    <span>
                ";
                if ($plant['tags']!="") {
                    foreach (explode(',', $plant['tags']) as $tag) {
                        parent::$html .= "
                                        <span class='item'>$tag</span>
                        ";
                    }
                }
                parent::$html .= "
                                    </span>
                                </span>
                                <br/>
                                <span>
                                    <i class='fas fa-umbrella label'></i>
                                    <div class='meter'>
                                        <div style='width:calc(".$plant['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                    </div>
                                    <i class='fas fa-sun'></i>
                                </span>
                                <span><i class='fas fa-water label'></i> ".$plant['irrigation']."</span>
                                <span><i class='fas fa-bowl-rice label'></i> ".$plant['substratum']."</span>
                                <span><i class='fas fa-ruler-vertical label'></i> ".$plant['height']." cm</span>
                                <br/>
                                <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:27em; vertical-align:top;'>".$plant['comments']."</span></span>
                                <br/>
                                <span><i class='fas fa-exclamation-triangle label'></i> ".$plant['warning']."</span>
                                <br/>
                                <br/>
                            </span>
                        </div>
                        <script>
                            html2canvas(document.querySelector('#datasheet-1')).then(function(canvas) {
                                document.querySelector('#datasheet-1').innerHTML = '';
                                document.querySelector('#datasheet-1').appendChild(canvas);
                            });
                        </script>
                    </form>
                </div>
        ";
    }

    public static function form_catalogue($path, $plants) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_catalogue' method='POST' action='$path/catalogue'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Cat&aacute;logo de plantas
                        </span>

                        <div class='printable' style='max-height:50%;'>
        ";
        if ($plants != null) {
            $i=0;
            foreach ($plants as $plant) {
                $i++;
                $r = intval($plant['sunlight']*255/100);
                $g = intval($plant['sunlight']*239/100);
                parent::$html .= "

                            <div class='datasheet' id='datasheet-$i'>
                                <h1 class='datasheet-title'><i class='fas fa-seedling label'></i> ".$plant['common_name']."</h1>

                ";
                if ($plant['photo']!="") {
                    parent::$html .= "
                                <br /><img class='photo big' style='width:18em;' alt='FOTO' src='".$path."/../../".$plant['photo']."' />
                    ";
                }
                parent::$html .= "
                                <span class='record-data' style='width:calc(100% - 12em); font-size:1.75em;'>

                                    <span><i class='fas fa-microscope label'></i> <em>".$plant['scientific_name']."</em></span>
                                    <br/>
                                    <span>
                                        <i class='fas fa-table label'></i>
                                        <span>
                ";
                if ($plant['tags']!="") {
                    foreach (explode(',', $plant['tags']) as $tag) {
                        parent::$html .= "
                                            <span class='item'>$tag</span>
                        ";
                    }
                }
                parent::$html .= "
                                        </span>
                                    </span>
                                    <br/>
                                    <span>
                                        <i class='fas fa-umbrella label'></i>
                                        <div class='meter'>
                                            <div style='width:calc(".$plant['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                        </div>
                                        <i class='fas fa-sun'></i>
                                    </span>
                                    <span><i class='fas fa-water label'></i> ".$plant['irrigation']."</span>
                                    <span><i class='fas fa-bowl-rice label'></i> ".$plant['substratum']."</span>
                                    <span><i class='fas fa-ruler-vertical label'></i> ".$plant['height']." cm</span>
                                    <br/>
                                    <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:30em; vertical-align:top;'>".$plant['comments']."</span></span>
                                    <br/>
                                    <span><i class='fas fa-exclamation-triangle label'></i> ".$plant['warning']."</span>
                                    <br/>
                                    <br/>
                                </span>
                            </div>
                            <script>
                                html2canvas(document.querySelector('#datasheet-$i')).then(function(canvas) {
                                    document.querySelector('#datasheet-$i').innerHTML = '';
                                    document.querySelector('#datasheet-$i').appendChild(canvas);
                                });
                            </script>
                ";
            }
        }
        parent::$html .= "
                        </div>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='Nombre...' value='".$filter['keyword']."' />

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

    public static function list_plants($path, $plants, $actions) {
        parent::$html .= "
                <div class='card-list'>
        ";
        if ($plants != null) {
            foreach ($plants as $plant) {
                $r = intval($plant['sunlight']*255/100);
                $g = intval($plant['sunlight']*239/100);
                parent::$html .= "
                    <div class='card'>
                        <span class='card-title'>
                            <h1 class='status ".$plant['class']."' title='".$plant['title']."'><i class='fas fa-seedling'></i> ".$plant['common_name']."</h1>
                        </span>

                        <span class='card-block'>
                            <img class='photo bg' alt='FOTO' src='".$path."/../../".$plant['photo']."' />
                        </span>

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-signature'></i> ".$plant['scientific_name']."</span>
                            <span class='card-line'>
                                <i class='fas fa-table'></i>
                                <span style='display:inline-block; width:192px; white-space:normal; vertical-align:top;'>
                ";
                if ($plant['tags']!="") {
                    foreach (explode(',', $plant['tags']) as $tag) {
                        parent::$html .= "
                                        <span class='item'>$tag</span>
                        ";
                    }
                }
                parent::$html .= "
                                </span>
                            </span>
                            <span class='card-line'>
                                <i class='fas fa-umbrella'></i>
                                <div class='meter'>
                                    <div style='width:calc(".$plant['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                </div>
                                <i class='fas fa-sun'></i>
                            </span>
                            <span class='card-line'><i class='fas fa-water'></i>".$plant['irrigation']."</span>
                            <span class='card-line'><i class='fas fa-bowl-rice'></i>".$plant['substratum']."</span>
                            <span class='card-line'><i class='fas fa-ruler-vertical'></i>".$plant['height']." cm</span>
                            <span class='card-line' title='".$plant['warning']."'><i class='fas fa-exclamation-triangle'></i>".$plant['warning']."</span>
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
