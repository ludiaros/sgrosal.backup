<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class HandbooksViews extends View {

    public static function form_add_handbook($path, $departments) {
        parent::$html .= "
                <div id='form_add_handbook' class='form-action'>
                    <form method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Reportar incapacidad
                        </span>

                        <br /><label class='small'>&Aacute;rea</label>
                        <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label class='small'>Cargo</label>
                        <input type='text' name='position_name' size='30' placeholder='Cargo...' required />

                        <br /><label class='small'>T&iacute;tulo</label>
                        <input type='text' name='handbook_title' size='40' placeholder='T&iacute;tulo...' required />

                        <br /><label class='small'>Descripci&oacute;n</label>
                        <textarea name='handbook_description' placeholder='Descripci&oacute;n...' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_handbook($path, $handbook_id, $chapters, $actions) {
        parent::$html .= "
                <div class='card-list full-height-no-borders'>
                    <div class='card complete' style='width:calc(25% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>
                                <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                                Secciones
                            </h1>
                            <!--
                            <br/>
                            <div class='form-action'>
                                <form>
                                    <br /><label class='small'>Titulo</label>
                                    <input type='text' size='40' />

                                    <br /><label class='small'>Cap&iacute;tulo</label>
                                    <select style='max-width:60%;'>
        ";
        if (count($chapters)>0) {
            foreach ($chapters as $chapter) {
                parent::$html .= "
                                        <option>".$chapter['section_index'].". ".$chapter['section_title']."</option>
                ";
            }
        }
        parent::$html .= "
                                    </select>

                                    <br /><label class='small'>Secci&oacute;n</label>
                                    <select style='max-width:60%;'>
        ";
        if (count($chapters)>0) {
            foreach ($chapters as $chapter) {
                if (isset($chapter['sections'])) {
                    foreach ($chapter['sections'] as $section) {
                        parent::$html .= "
                                        <option>".$chapter['section_index'].".".$section['section_index'].". ".$section['section_title']."</option>
                        ";
                    }
                }
            }
        }
        parent::$html .= "
                                    </select>

                                    <br /><label class='small'>Posici&oacute;n</label>
                                    <input type='number' min='1' max='9999' />
                                </form>
                            </div>
                            -->
                        </span>

                        <span class='card-block'>
                            <input type='hidden' name='handbook_id' id='handbook_id' value='$handbook_id' />
                            <div class='handbook-sections edit'>
        ";
        if (count($chapters)>0) {
            foreach ($chapters as $chapter) {
                if ($chapter['status']==113) {
                    parent::$html .= "
                                <section class='chapter'>
                                    <span>
                                        <a class='hb-section' id='".$chapter['hb_section_id']."' href='#".$chapter['section_type'].$chapter['hb_section_id']."' title='".$chapter['section_title']."'>
                                            ".$chapter['section_index'].". ".$chapter['section_title']."
                                        </a>
                                        <form class='edit' method='POST' action='$path/section'>
                                            <input type='hidden' name='hb_section_id' value='".$chapter['hb_section_id']."' />
                                            <input type='number' name='section_index' min='0' max='999' value='".$chapter['section_index']."' />
                                            <input type='text' name='section_title' size='20' value='".$chapter['section_title']."' />
                                            <button name='action' value='EDIT'><i class='fas fa-save action small save'></i></button>
                                            <button name='action' value='DELETE'><i class='fas fa-trash action small delete'></i></button>
                                        </form>
                                    </span>
                    ";
                    if (isset($chapter['sections'])) {
                        foreach ($chapter['sections'] as $section) {
                            if ($section['status']==113) {
                                parent::$html .= "
                                    <section class='section'>
                                        <span>
                                            <a class='hb-section' id='".$section['hb_section_id']."' href='#".$section['section_type'].$section['hb_section_id']."' title='".$section['section_title']."'>
                                                ".$chapter['section_index'].".".$section['section_index'].". ".$section['section_title']."
                                            </a>
                                            <form class='edit' method='POST' action='$path/section'>
                                                <input type='hidden' name='hb_section_id' value='".$section['hb_section_id']."' />
                                                <input type='number' name='section_index' min='0' max='999' value='".$section['section_index']."' />
                                                <input type='text' name='section_title' size='20' value='".$section['section_title']."' />
                                                <button name='action' value='EDIT'><i class='fas fa-save action small save'></i></button>
                                                <button name='action' value='DELETE'><i class='fas fa-trash action small delete'></i></button>
                                            </form>
                                        </span>
                                ";
                                if (isset($section['subsections'])) {
                                    foreach ($section['subsections'] as $subsect) {
                                        parent::$html .= "
                                        <section class='subsection'>
                                            <span>
                                                <a class='hb-section' id='".$subsect['hb_section_id']."' href='#".$subsect['section_type'].$subsect['hb_section_id']."' title='".$subsect['section_title']."'>
                                                    ".$chapter['section_index'].".".$section['section_index'].".".$subsect['section_index'].". ".$subsect['section_title']."
                                                </a>
                                                <form class='edit' method='POST' action='$path/section'>
                                                    <input type='hidden' name='hb_section_id' value='".$subsect['hb_section_id']."' />
                                                    <input type='number' name='section_index' min='0' max='999' value='".$subsect['section_index']."' />
                                                    <input type='text' name='section_title' size='20' value='".$subsect['section_title']."' />
                                                    <button name='action' value='EDIT'><i class='fas fa-save action small save'></i></button>
                                                    <button name='action' value='DELETE'><i class='fas fa-trash action small delete'></i></button>
                                                </form>
                                            </span>
                                        </section>
                                        ";
                                    }
                                    parent::$html .= "
                                    ";
                                }
                                parent::$html .= "
                                        <span class='add subsect'>
                                            <form class='add subsect' style='' method='POST' action='$path/section'>
                                                <input type='hidden' name='section_type' value='subsection' />
                                                <input type='hidden' name='handbook_id' value='".$handbook_id."' />
                                                <input type='hidden' name='chapter_id' value='".$section['chapter_id']."' />
                                                <input type='hidden' name='section_id' value='".$section['hb_section_id']."' />
                                                <input type='number' name='section_index' min='1' max='999' placeholder='&Iacute;ndice' />
                                                <input type='text' name='section_title' size='20' placeholder='T&iacute;tulo' />
                                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                                            </form>
                                            <i class='fas fa-plus button small add subsect'></i>
                                        </span>
                                    </section>
                                ";
                            }
                        }
                        parent::$html .= "
                        ";
                    }
                    parent::$html .= "
                                    <span class='add section'>
                                        <form class='add section' style='' method='POST' action='$path/section'>
                                            <input type='hidden' name='section_type' value='section' />
                                            <input type='hidden' name='handbook_id' value='".$handbook_id."' />
                                            <input type='hidden' name='chapter_id' value='".$chapter['hb_section_id']."' />
                                            <input type='hidden' name='section_id' value='0' />
                                            <input type='number' name='section_index' min='1' max='999' placeholder='&Iacute;ndice' />
                                            <input type='text' name='section_title' size='20' placeholder='T&iacute;tulo' />
                                            <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                                        </form>
                                        <i class='fas fa-plus button small add section'></i>
                                    </span>
                                </section>
                    ";
                }
                parent::$html .= "
                ";
            }
        }
        parent::$html .= "
                                <span class='add chapter'>
                                    <form class='add chapter' style='' method='POST' action='$path/section'>
                                        <input type='hidden' name='section_type' value='chapter' />
                                        <input type='hidden' name='handbook_id' value='".$handbook_id."' />
                                        <input type='hidden' name='chapter_id' value='0' />
                                        <input type='hidden' name='section_id' value='0' />
                                        <input type='number' name='section_index' min='0' max='999' placeholder='&Iacute;ndice' />
                                        <input type='text' name='section_title' size='20' placeholder='T&iacute;tulo' />
                                        <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                                    </form>
                                    <i class='fas fa-plus button small add chapter'></i>
                                </span>
                            </div>
                        </span>
                    </div>

                    <div class='card complete' style='width:calc(75% - 20px);'>
                        <span class='card-block'>
                            <div class='handbook-content'>
        ";
        if (count($chapters)>0) {
            foreach ($chapters as $chapter) {
                parent::$html .= "
                                <section class='chapter' id='".$chapter['section_type'].$chapter['hb_section_id']."'>
                                    <span class='editable'>
                                    <h1>
                                        ".($chapter['section_index'] ? $chapter['section_index'].". " : "").$chapter['section_title']."
                                    </h1>
                                    <article data-id='".$chapter['hb_section_id']."' id='".$chapter['section_type'].$chapter['hb_section_id']."-content'>
                                        ".($chapter['section_content']!="" ? file_get_contents(__DIR__.$chapter['section_content']) : "")."
                                    </article>
                                    </span>
                ";
                if (isset($chapter['sections'])) {
                    foreach ($chapter['sections'] as $section) {
                        parent::$html .= "
                                    <section class='section' id='".$section['section_type'].$section['hb_section_id']."'>
                                        <span class='editable'>
                                        <h2>
                                            ".$chapter['section_index'].".".$section['section_index'].". ".$section['section_title']."
                                        </h2>
                                        <article data-id='".$section['hb_section_id']."' id='".$section['section_type'].$section['hb_section_id']."-content'>
                                            ".($section['section_content']!="" ? file_get_contents(__DIR__.$section['section_content']) : "")."
                                        </article>
                                        </span>
                        ";
                        if (isset($section['subsections'])) {
                            foreach ($section['subsections'] as $subsect) {
                                parent::$html .= "
                                        <section class='subsection' id='".$subsect['section_type'].$subsect['hb_section_id']."'>
                                            <span class='editable'>
                                            <h3>
                                                ".$chapter['section_index'].".".$section['section_index'].".".$subsect['section_index'].". ".$subsect['section_title']."
                                            </h3>
                                            <article data-id='".$subsect['hb_section_id']."' id='".$subsect['section_type'].$subsect['hb_section_id']."-content'>
                                                ".($subsect['section_content']!="" ? file_get_contents(__DIR__.$subsect['section_content']) : "")."
                                            </article>
                                            </span>
                                        </section>
                                ";
                            }
                        }
                        parent::$html .= "
                                    </section>
                        ";
                    }
                }
                parent::$html .= "
                                </section>
                ";
            }
        }
        parent::$html .= "
                            </div>
                        </span>
                    </div>
                </div>
        ";
    }

    public static function form_view_handbook($path, $chapters, $actions) {
        parent::$html .= "
                <div class='card-list full-height-no-borders'>
                    <div class='card complete' style='width:calc(25% - 20px);'>
                        <span class='card-title'>
                            <h1 class='title'>
                                <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                                Secciones
                            </h1>
                        </span>

                        <span class='card-block'>
                            <div class='handbook-sections'>
        ";
        if (count($chapters)>0) {
            foreach ($chapters as $chapter) {
                parent::$html .= "
                                <section class='chapter'>
                                    <span>
                                        <a class='hb-section' href='#".$chapter['section_type'].$chapter['hb_section_id']."' title='".$chapter['section_title']."'>
                                            ".$chapter['section_index'].". ".$chapter['section_title']."
                                        </a>
                                    </span>
                ";
                if (isset($chapter['sections'])) {
                    foreach ($chapter['sections'] as $section) {
                        parent::$html .= "
                                    <section class='section'>
                                        <span>
                                            <a class='hb-section' href='#".$section['section_type'].$section['hb_section_id']."' title='".$section['section_title']."'>
                                                ".$chapter['section_index'].".".$section['section_index'].". ".$section['section_title']."
                                            </a>
                                        </span>
                        ";
                        if (isset($section['subsections'])) {
                            foreach ($section['subsections'] as $subsect) {
                                parent::$html .= "
                                        <section class='subsection'>
                                            <span>
                                                <a class='hb-section' href='#".$subsect['section_type'].$subsect['hb_section_id']."' title='".$subsect['section_title']."'>
                                                    ".$chapter['section_index'].".".$section['section_index'].".".$subsect['section_index'].". ".$subsect['section_title']."
                                                </a>
                                            </span>
                                        </section>
                                ";
                            }
                            parent::$html .= "
                            ";
                        }
                        parent::$html .= "
                                    </section>
                        ";
                    }
                    parent::$html .= "
                    ";
                }
                parent::$html .= "
                                </section>
                ";
            }
            parent::$html .= "
            ";
        }
        parent::$html .= "
                            </div>
                        </span>
                    </div>

                    <div class='card complete' style='width:calc(75% - 20px);'>
                        <span class='card-block'>
                            <div class='handbook-content'>
        ";
        if (count($chapters)>0) {
            foreach ($chapters as $chapter) {
                parent::$html .= "
                                <section class='chapter' id='".$chapter['section_type'].$chapter['hb_section_id']."'>
                                    <h1>
                                        ".$chapter['section_index'].". ".$chapter['section_title']."
                                    </h1>
                                    <article id='".$chapter['section_type'].$chapter['hb_section_id']."-content'>
                                        ".($chapter['section_content']!="" ? file_get_contents(__DIR__.$chapter['section_content']) : "")."
                                    </article>
                ";
                if (isset($chapter['sections'])) {
                    foreach ($chapter['sections'] as $section) {
                        parent::$html .= "
                                    <section class='section' id='".$section['section_type'].$section['hb_section_id']."'>
                                        <h2>
                                            ".$chapter['section_index'].".".$section['section_index'].". ".$section['section_title']."
                                        </h2>
                                        <article id='".$section['section_type'].$section['hb_section_id']."-content'>
                                            ".($section['section_content']!="" ? file_get_contents(__DIR__.$section['section_content']) : "")."
                                        </article>
                        ";
                        if (isset($section['subsections'])) {
                            foreach ($section['subsections'] as $subsect) {
                                parent::$html .= "
                                        <section class='subsection' id='".$subsect['section_type'].$subsect['hb_section_id']."'>
                                            <h3>
                                                ".$chapter['section_index'].".".$section['section_index'].".".$subsect['section_index'].". ".$subsect['section_title']."
                                            </h3>
                                            <article id='".$subsect['section_type'].$subsect['hb_section_id']."-content'>
                                                ".($subsect['section_content']!="" ? file_get_contents(__DIR__.$subsect['section_content']) : "")."
                                            </article>
                                        </section>
                                ";
                            }
                        }
                        parent::$html .= "
                                    </section>
                        ";
                    }
                }
                parent::$html .= "
                                </section>
                ";
            }
        }
        parent::$html .= "
                            </div>
                        </span>
                    </div>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='Buscar...' value='".$filter['keyword']."' />

                        <span class='select big'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> &Aacute;rea...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['departments'] as $department) {
            if (in_array($department['department_id'], $filter['department'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='department[]' value='".$department['department_id']."' checked='checked' />
                                    ".$department['department_name']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='department[]' value='".$department['department_id']."' />
                                    ".$department['department_name']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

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
                            <button name='action' value='SEARCH' title='Filter handbook'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_handbooks($path, $handbooks, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cre&oacute;</th>
                                <th>Modific&oacute;</th>
                                <th>&Aacute;rea<br/>Cargo</th>
                                <th>T&iacute;tulo<br/>Descripci&oacute;n</th>
                                <th class='actions'></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($handbooks!=null) {
            foreach ($handbooks as $handbook) {
                parent::$html .= "
                            <tr>
                                <td>".$handbook['handbook_id']."</td>
                                <td>".$handbook['created_by']."<br/>".$handbook['creation_date']."</td>
                                <td>".$handbook['updated_by']."<br/>".$handbook['update_date']."</td>
                                <td>".$handbook['department_name']."<br/>".$handbook['position_name']."</td>
                                <td>".$handbook['handbook_title']."<br/>".$handbook['handbook_description']."</td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($handbook['status'], $action['if_status']) && $action['type']=='table') {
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
