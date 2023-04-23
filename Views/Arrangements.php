<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ArrangementsViews extends View {

    public static function form_add_arrangement($path, $products, $tags) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_arrangement' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo arreglo
                        </span>

                        <br /><label>Foto</label>
                        <span style='vertical-align:top;'>
                            <img class='photo preview' alt='' src='' />
                            <input type='file' accept='image/*' capture='camera' name='photo' />
                        </span>

                        <br /><label class='obligatory'>C&oacute;digo de venta</label>
                        <span class='select search' id='products'>
                            <div class='select-title'>
                                <input type='hidden' id='product_id' name='product_id' value='' />
                                <input id='product_id_visible' type='text' size='50' placeholder='Seleccione &iacute;tem...' autocomplete='off' required />
                            </div>

                            <div class='select-content'>
    ";
    foreach ($products as $product) {
        parent::$html .= "
                                <span class='product_ids' data-value='".$product['product_id']."'>[".$product['product_id']."]<br/>".$product['product_description']."</span>
        ";
    }
    parent::$html .= "
                            </div>
                        </span>

                        <br /><label>Descripci&oacute;n</label>
                        <textarea name='arrangement_description' rows='3' cols='50' placeholder='Descripci&oacute;n...'></textarea>

                        <br /><label class='obligatory'>Categor&iacute;a</label>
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

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_arrangement($path, $arrangement, $tags, $variants) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_arrangement' method='POST' action='$path/edit' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo arreglo
                        </span>

                        <input type='hidden' name='product_id' value='".$arrangement['product_id']."' />

                        <fieldset>
                            <legend>Datos</legend>
                            <br /><label>Foto</label>
                            <span style='vertical-align:top;'>
                                <img class='photo preview' alt='FOTO' src='".$path."/../../".$arrangement['photo']."' />
                                <input type='file' accept='image/*' capture='camera' name='photo' value='".$arrangement['photo']."' />
                            </span>

                            <br /><label class='obligatory'>C&oacute;digo de venta</label>
                            <input type='text' size='50' value='[".$arrangement['product_id']."] ".$arrangement['product_description']."' readonly />

                            <br /><label>Descripci&oacute;n</label>
                            <textarea name='arrangement_description' rows='3' cols='50'>".$arrangement['arrangement_description']."</textarea>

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
        if ($arrangement['tags']!='') {
            foreach (explode(',', $arrangement['tags']) as $tag) {
                $tag = explode('|', $tag);
                parent::$html .= "
                                    <script>add_tag(".$tag[0].", '".$tag[1]."', 'tag');</script>
                ";
            }
        }
        parent::$html .= "
                                </span>
                            </span>

                            <br /><label class='obligatory'>Sustrato</label>
                            <input type='text' name='substratum' size='40' placeholder='Sustrato...' value='".$arrangement['substratum']."' />

                            <br /><label class='obligatory'>Irrigaci&oacute;n</label>
                            <input type='text' name='irrigation' size='40' placeholder='Irrigaci&oacute;n...' value='".$arrangement['irrigation']."' />

                            <br /><label class='obligatory'>Iluminaci&oacute;n</label>
                            <span class='input'>
                                <i class='fas fa-umbrella'></i>
                                <input type='range' name='sunlight' min='0' max='100' step='5' value='".$arrangement['sunlight']."' />
                                <i class='fas fa-sun'></i>
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Variantes</legend>

                            <br /><label class='small'>Foto</label>
                            <input type='file' accept='image/*' capture='camera' name='variant_photo' />

                            <br /><label class='small'>Referencia</label>
                            <input style='width:5em;' type='number' name='variant_id' min='0' max='999999' placeholder='ID...' />
                            <input type='text' name='variant_description' size='40' placeholder='Descripci&oacute;n...' />
                            <button name='action' value='CREATE' title='Crear'><i class='fas fa-plus button create'></i></button>

                            <div class='card-list'>
        ";
        if ($variants!==null) {
            foreach ($variants as $variant) {
                parent::$html .= "
                                <div class='card half-width'>
                                    <span class='card-image'>
                                        <img class='photo x-sm' alt='FOTO' src='".$path."/../../".$variant['variant_photo']."' />
                                    </span>

                                    <span class='card-block'>
                                        <span class='card-line'><i class='fas fa-barcode'></i> ".$variant['variant_id']."</span>
                                        <span class='card-line'>".$variant['variant_description']."</span>
                                        <span class='card-line'></span>
                                    </span>
                                </div>
                ";
            }
        }
        parent::$html .= "
                            </div>
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_arrangement($path, $arrangement, $variants) {

        $r = intval($arrangement['sunlight']*255/100);
        $g = intval($arrangement['sunlight']*220/100);

        $desc = $arrangement['product_description'];
        $posi = strpos($desc, 'REF');

        $name = ($posi!==false ? substr($desc, 0, $posi) : $desc);

        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_arrangement' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver arreglo
                        </span>

                        <input type='hidden' name='product_id' value='".$arrangement['product_id']."' />

                        <fieldset>
                            <legend>Datos</legend>

                            <h1><i class='fas fa-tree label'></i> [".$arrangement['product_id']."] ".$name."</h1>
        ";

        if ($arrangement['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo big' alt='FOTO' src='".$path."/../../".$arrangement['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data' style='width:calc(100% - 5.5cm);'>
                                <span>
                                    <i class='fas fa-seedling label'></i>
                                    <span>
                ";
                if ($arrangement['plants']!="") {
                    foreach (explode(',', $arrangement['plants']) as $plant) {
                        $plant = explode('|', $plant);
                        parent::$html .= "
                                        <span class='item'><a href='$path/../plants/view/".$plant[0]."'>".$plant[1]."</a></span>
                        ";
                    }
                }
                parent::$html .= "
                                    </span>
                                </span>

                                <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:calc(100% - 5em); vertical-align:top;'>".$arrangement['arrangement_description']."</span></span>
                                <span>
                                    <i class='fas fa-umbrella label'></i>
                                    <div class='meter'>
                                        <div style='width:calc(".$arrangement['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                    </div>
                                    <i class='fas fa-sun'></i>
                                </span>
                                <span><i class='fas fa-water label'></i> ".$arrangement['irrigation']."</span>
                                <span><i class='fas fa-bowl-rice label'></i> ".$arrangement['substratum']."</span>
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Variantes</legend>

                            <div class='card-list'>
        ";
        if ($variants!==null) {
            foreach ($variants as $variant) {
                parent::$html .= "
                                <div class='card half-width'>
                                    <span class='card-image'>
                                        <img class='photo x-sm' alt='FOTO' src='".$path."/../../".$variant['variant_photo']."' />
                                    </span>

                                    <span class='card-block'>
                                        <span class='card-line'><i class='fas fa-barcode'></i> ".$variant['variant_id']."</span>
                                        <span class='card-line'>".$variant['variant_description']."</span>
                                    </span>
                                </div>
                ";
            }
        }
        parent::$html .= "
                            </div>
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='PRINT' title='Imprimir ficha'><i class='fas fa-print button print'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }
    public static function form_printable_card($path, $arrangement, $variants) {

        $r = intval($arrangement['sunlight']*255/100);
        $g = intval($arrangement['sunlight']*220/100);

        $desc = $arrangement['product_description'];
        $posi = strpos($desc, 'REF');

        $name = ($posi!==false ? substr($desc, 0, $posi) : $desc);

        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_arrangement' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver arreglo
                        </span>

                        <input type='hidden' name='product_id' value='".$arrangement['product_id']."' />

                        <div class='printable datasheet' id='datasheet-1'>
                            <span style='font-size:2em;'><i class='fas fa-tree label'></i> <strong>".$name."</strong></span><br/>
        ";

        if ($arrangement['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo big' style='width:18em;' alt='FOTO' src='".$path."/../../".$arrangement['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='record-data' style='width:calc(100% - 14em); font-size:1.75em;'>
                                <span>
                                    <i class='fas fa-seedling label'></i>
                                    <span>
                ";
                if ($arrangement['plants']!="") {
                    foreach (explode(',', $arrangement['plants']) as $plant) {
                        $plant = explode('|', $plant);
                        parent::$html .= "
                                        <span class='item'>".$plant[1]."</span>
                        ";
                    }
                }
                parent::$html .= "
                                    </span>
                                </span>
                                <br/>
                                <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:calc(100% - 5em); vertical-align:top;'>".$arrangement['arrangement_description']."</span></span>
                                <br/>
                                <span>
                                    <i class='fas fa-umbrella label'></i>
                                    <div class='meter'>
                                        <div style='width:calc(".$arrangement['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                    </div>
                                    <i class='fas fa-sun'></i>
                                </span>
                                <span><i class='fas fa-water label'></i> ".$arrangement['irrigation']."</span>
                                <span><i class='fas fa-bowl-rice label'></i> ".$arrangement['substratum']."</span>
                                <hr class='separator' />
                                <span class='item-list'>
            ";
            if ($variants!==null) {
                foreach ($variants as $variant) {
                    parent::$html .= "
                                    <span class='item big'>
                                        <img src='".$path."/../../".$variant['variant_photo']."' />
                                        [ <em>".$variant['variant_id']."</em> ]<br/>".$variant['variant_description']."
                                    </span>
                    ";
                }
            }
            parent::$html .= "
                                </span>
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

    public static function form_catalogue($path, $arrangements) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_catalogue' method='POST' action='$path/catalogue'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Cat&aacute;logo de arreglos
                        </span>

                        <div class='printable' style='max-height:50%;'>
        ";
        if ($arrangements != null) {
            $i=0;
            foreach ($arrangements as $arrangement) {
                $i++;
                $r = intval($arrangement['sunlight']*255/100);
                $g = intval($arrangement['sunlight']*239/100);

                $desc = $arrangement['product_description'];
                $posi = strpos($desc, 'REF');

                $name = ($posi!==false ? substr($desc, 0, $posi) : $desc);

                parent::$html .= "

                            <div class='datasheet' id='datasheet-$i'>
                                <h1 class='datasheet-title'><i class='fas fa-tree label'></i> ".$name."</h1>
                ";

                if ($arrangement['photo']!="") {
                    parent::$html .= "
                                    <br /><img class='photo big' style='width:18em;' alt='FOTO' src='".$path."/../../".$arrangement['photo']."' />
                    ";
                }

                parent::$html .= "
                                    <span class='record-data' style='width:calc(100% - 14em); font-size:1.75em;'>
                                        <span>
                                            <i class='fas fa-seedling label'></i>
                                            <span>
                        ";
                        if ($arrangement['plants']!="") {
                            foreach (explode(',', $arrangement['plants']) as $plant) {
                                $plant = explode('|', $plant);
                                parent::$html .= "
                                                <span class='item'>".$plant[1]."</span>
                                ";
                            }
                        }
                        parent::$html .= "
                                            </span>
                                        </span>
                                        <br/>
                                        <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:calc(100% - 5em); vertical-align:top;'>".$arrangement['arrangement_description']."</span></span>
                                        <br/>
                                        <span>
                                            <i class='fas fa-umbrella label'></i>
                                            <div class='meter'>
                                                <div style='width:calc(".$arrangement['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                            </div>
                                            <i class='fas fa-sun'></i>
                                        </span>
                                        <span><i class='fas fa-water label'></i> ".$arrangement['irrigation']."</span>
                                        <span><i class='fas fa-bowl-rice label'></i> ".$arrangement['substratum']."</span>
                                        <hr class='separator' />
                                        <span class='item-list'>
                    ";
                    if ($arrangement['variants']!='') {
                        foreach (explode(',', $arrangement['variants']) as $variant) {
                            $variant = explode('|', $variant);
                            parent::$html .= "
                                            <span class='item big'>
                                                <img src='".$path."/../../".$variant[1]."' />
                                                [ <em>".$variant[0]."</em> ]<br/>".$variant[2]."
                                            </span>
                            ";
                        }
                    }
                    parent::$html .= "
                                        </span>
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

    public static function list_arrangements($path, $arrangements, $actions) {
        parent::$html .= "
                <div class='card-list'>
        ";
        if ($arrangements != null) {
            foreach ($arrangements as $arrangement) {

                $r = intval($arrangement['sunlight']*255/100);
                $g = intval($arrangement['sunlight']*239/100);

                $desc = $arrangement['product_description'];
                $posi = strpos($desc, 'REF');

                $name = ($posi!==false ? substr($desc, 0, $posi) : $desc);

                $arrangement['arrangement_description'] = ($arrangement['arrangement_description']!=='' ? $arrangement['arrangement_description'] : substr($desc, $posi));

                parent::$html .= "
                    <div class='card'>
                        <span class='card-title'>
                            <h1 class='status ".$arrangement['class']."' title='".$arrangement['title']."'><i class='fas fa-tree'></i> ".$name."</h1>
                        </span>

                        <span class='card-block'>
                            <img class='photo md' alt='FOTO' src='".$path."/../../".$arrangement['photo']."' />
                        </span>

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-barcode'></i> ".$arrangement['product_id']."</span>
                            <span class='card-line'>
                                <i class='fas fa-seedling'></i>
                                <span style='display:inline-block; width:192px; white-space:normal; vertical-align:top;'>
                ";
                if ($arrangement['plants']!="") {
                    foreach (explode(',', $arrangement['plants']) as $plant) {
                        $plant = explode('|', $plant);
                        parent::$html .= "
                                        <span class='item'><a href='$path/../plants/view/".$plant[0]."'>".$plant[1]."</a></span>
                        ";
                    }
                }
                else {
                    parent::$html .= "
                                    <span class='item'>N/D</span>
                    ";

                }
                parent::$html .= "
                                </span>
                            </span>
                            <span class='card-line'>
                                <i class='fas fa-table'></i>
                                <span style='display:inline-block; width:192px; white-space:normal; vertical-align:top;'>
                ";
                if ($arrangement['tags']!="") {
                    foreach (explode(',', $arrangement['tags']) as $tag) {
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
                                    <div style='width:calc(".$arrangement['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                </div>
                                <i class='fas fa-sun'></i>
                            </span>
                            <span class='card-line'><i class='fas fa-water'></i>".$arrangement['irrigation']."</span>
                            <span class='card-line'><i class='fas fa-bowl-rice'></i>".$arrangement['substratum']."</span>
                            <span class='card-line' title='".$arrangement['arrangement_description']."'><i class='fas fa-comment-dots'></i>".$arrangement['arrangement_description']."</span>
                        </span>
                ";

                parent::$html .= "
                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($arrangement['status'], $action['if_status']) && $action['type']=='card') {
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
