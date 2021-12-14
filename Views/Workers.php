<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class WorkersViews extends View {

    public static function form_load_workers($path, $root, $workers) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_view_referral' method='POST' action='$path/upload'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Sincronizar remisiones
                        </span>

                        <div style='height:calc(100% - 84px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                        <th class='quantity'>ID</th>
                                        <th>Nombre</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if (count($workers)>0) {
            foreach ($workers as $worker) {
                parent::$html .= "
                                    <tr>
                                        <td class='centered'><input type='checkbox' name='workers[]' value='".htmlentities(json_encode($worker))."' checked/></td>
                                        <td class='quantity'>".number_format($worker['worker_id'], 0, ',', '.')."</td>
                                        <td>".$worker['contract']['cargo']."</td>
                                        <td>".$worker['contract']['area']."</td>
                                        <td>".$worker['contract']['eps']."</td>
                                        <td>".$worker['contract']['afp']."</td>
                                        <td>".$worker['contract']['riesgo']."</td>
                                        <td>".$worker['contract']['ingreso']."</td>
                                    </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='UPLOAD' title='Guardar cambios'><i class='fas fa-upload button upload'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_add_worker($path, $created_by, $departments, $overtime_types) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo trabajador
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='created_by' value='$created_by' />

                        <fieldset>
                            <legend>Datos personales</legend>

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

                            <br /><label class='obligatory'>Nombre</label>
                            <input type='text' name='names' size='20' placeholder='Nombres completos...' required />
                            <input type='text' name='surnames' size='20' placeholder='Apellidos completos...' required />

                            <br /><label>Dirección</label>
                            <input type='text' name='address' size='50' placeholder='Dirección...' />

                            <br /><label>Teléfono</label>
                            <input type='number' name='phone' size='15' placeholder='Teléfono' />

                            <br /><label>Correo electrónico</label>
                            <input type='text' name='email' size='50' placeholder='Correo electrónico...' />
                        </fieldset>

                        <fieldset>
                            <legend>Contrato</legend>

                            <br /><label>Periodo</label>
                            <input type='date' name='start_date' />
                            <input type='date' name='end_date' />

                            <br /><label class='obligatory'>Área</label>
                            <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                                <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label>Cargo</label>
                            <input type='text' name='department_position' size='50' placeholder='Cargo...' />

                            <br /><label>Salario / Extras</label>
                            <input type='number' name='wage' min='1' max='99999999' />
                            <select name='overtime_type_id'>
        ";
        foreach ($overtime_types as $overtime_type) {
            parent::$html .= "
                                <option value='".$overtime_type['overtime_type_id']."'>".$overtime_type['overtime_type']."</option>
            ";
        }
        parent::$html .= "
                            </select>
                            <input type='number' name='overtime' min='0' max='99' value='0' />

                            <br /><label>EPS</label>
                            <input type='text' name='eps' size='25' placeholder='EPS...' />
                            <select name='risk_level'>
                                <option value='I'>RIESGO I</option>
                                <option value='II'>RIESGO II</option>
                                <option value='III'>RIESGO III</option>
                                <option value='IIII'>RIESGO IIII</option>
                            </select>

                            <br /><label>Fondo de pensiones</label>
                            <input type='text' name='afp' size='25' placeholder='AFP...' />
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_worker($path, $worker, $departments, $overtime_types) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar datos
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>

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

                            <br /><label class='obligatory'>Nombre</label>
                            <input type='text' name='names' size='20' placeholder='Nombres completos...' required />
                            <input type='text' name='surnames' size='20' placeholder='Apellidos completos...' required />

                            <br /><label>Dirección</label>
                            <input type='text' name='address' size='50' placeholder='Dirección...' />

                            <br /><label>Teléfono</label>
                            <input type='number' name='phone' size='15' placeholder='Teléfono' />

                            <br /><label>Correo electrónico</label>
                            <input type='text' name='email' size='50' placeholder='Correo electrónico...' />
                        </fieldset>

                        <fieldset>
                            <legend>Anotaciones</legend>

                            <input type='text' name='observation' size='50' placeholder='Observación...' />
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

                        <fieldset>
                            <legend>Contrato</legend>

                            <br /><label>Periodo</label>
                            <input type='date' name='start_date' />
                            <input type='date' name='end_date' />

                            <br /><label class='obligatory'>Área</label>
                            <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                                <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label>Cargo</label>
                            <input type='text' name='department_position' size='50' placeholder='Cargo...' />

                            <br /><label>Salario / Extras</label>
                            <input type='number' name='payment' min='1' max='99999999' />
                            <select name='contract_type_id'>
        ";
        foreach ($overtime_types as $overtime_type) {
            parent::$html .= "
                                <option value='".$overtime_type['overtime_type_id']."'>".$overtime_type['overtime_type']."</option>
            ";
        }
        parent::$html .= "
                            </select>
                            <input type='number' name='extras' min='0' max='99' value='0' />

                            <br /><label>EPS</label>
                            <input type='text' name='eps' size='25' placeholder='EPS...' />
                            <select name='risk_score'>
                                <option value='I'>RIESGO I</option>
                                <option value='II'>RIESGO II</option>
                                <option value='III'>RIESGO III</option>
                                <option value='IIII'>RIESGO IIII</option>
                            </select>

                            <br /><label>Fondo de pensiones</label>
                            <input type='text' name='afp' size='25' placeholder='AFP...' />
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_vacations($path, $worker, $vacations) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo trabajador
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$worker['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$worker['document_type']." ".$worker['document_number']." - ".$worker['name']."
                                <br/>
                                <i class='fas fa-warehouse label'></i> ".$worker['department_name']." (".$worker['position_id'].")
                                <br/>
                                <i class='fas fa-notes-medical label'></i> ".$worker['eps']." / ".$worker['afp']." - RIESGO ".$worker['risk_score']."
                                <br/>
                                <i class='fas fa-map-marked label'></i> ".$worker['address']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$worker['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$worker['email']."
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Vacaciones</legend>

                            <br/><label>Periodo</label>
                            <select name='period'>
                                <option>".(date('Y')+0)."-".explode('-', $worker['date_ini'])[1]."/".(date('Y')+1)."-".explode('-', $worker['date_ini'])[1]."</option>
                                <option>".(date('Y')+1)."-".explode('-', $worker['date_ini'])[1]."/".(date('Y')+2)."-".explode('-', $worker['date_ini'])[1]."</option>
                            </select>

                            <br/><label>Fecha</label>
                            <input type='date' name='date_ini' />

                            <br/><label>Tiempo</label>
                            <input type='number' name='days' min='1' max='15' /> Días

                            <br/><label>Estado</label>
                            <select>
                                <option value='1'>Disfrutadas</option>
                                <option value='2'>Adelantadas</option>
                                <option value='3'>Laboradas</option>
                            </select>

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Periodo</th>
                                        <th>Fecha</th>
                                        <th>Tiempo</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($vacations!=null) {
            foreach ($vacations as $vacation) {
                parent::$html .= "
                                    <tr>
                                        <td>".$vacation['period']."</td>
                                        <td>".$vacation['date_ini']."</td>
                                        <td>".$vacation['days']."</td>
                                        <td>".$vacation['status']."</td>
                                    </tr>
                ";
            }
    }
        parent::$html .= "
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_references($path, $worker, $references) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo trabajador
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$worker['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$worker['document_type']." ".$worker['document_number']." - ".$worker['name']."
                                <br/>
                                <i class='fas fa-warehouse label'></i> ".$worker['department_name']." (".$worker['position_id'].")
                                <br/>
                                <i class='fas fa-notes-medical label'></i> ".$worker['eps']." / ".$worker['afp']." - RIESGO ".$worker['risk_score']."
                                <br/>
                                <i class='fas fa-map-marked label'></i> ".$worker['address']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$worker['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$worker['email']."
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Referencias</legend>

                            <br/><label>Nombre</label>
                            <input type='text' name='personal_reference_name' size='25' placeholder='Nombre...' />

                            <br/><label>Dirección</label>
                            <input type='text' name='personal_reference_address' size='25' placeholder='Dirección...' />

                            <br/><label>Teléfono</label>
                            <input type='text' name='personal_reference_phone' size='10' placeholder='Teléfono...' />

                            <br/><label>Recomendación?</label>
                            <input type='checkbox' name='personal_reference_phone' />
                            <input type='text' name='personal_reference_phone' size='10' placeholder='Cargo...' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Dirección</th>
                                        <th>Teléfono</th>
                                        <th>Tipo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_relatives($path, $worker, $relatives) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/add' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo trabajador
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$worker['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$worker['document_type']." ".$worker['document_number']." - ".$worker['name']."
                                <br/>
                                <i class='fas fa-warehouse label'></i> ".$worker['department_name']." (".$worker['position_id'].")
                                <br/>
                                <i class='fas fa-notes-medical label'></i> ".$worker['eps']." / ".$worker['afp']." - RIESGO ".$worker['risk_score']."
                                <br/>
                                <i class='fas fa-map-marked label'></i> ".$worker['address']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$worker['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$worker['email']."
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Familiares a cargo</legend>

                            <br/><label>Nombre</label>
                            <input type='text' name='relative_name' size='30' placeholder='Nombre...' />

                            <br/><label>Parentesco</label>
                            <input type='text' name='relative_rel' size='10' placeholder='Parentesco...' />

                            <br/><label>Fecha de nacimiento</label>
                            <input type='date' name='relative_birthdate' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Parentesco</th>
                                        <th>Edad<br/>Cumpleaños</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td><br/></td>
                                    </tr>
                                </tbody>
                            </table>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_view_worker($path, $worker) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_worker' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del trabajador
                        </span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$worker['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$worker['document_type']." ".$worker['document_number']." - ".$worker['name']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$worker['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$worker['email']."
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Contrato</legend>

                            <br /><label>Periodo</label>
                            <input type='date' name='start_date' />
                            <input type='date' name='end_date' />

                            <br /><label class='obligatory'>Área</label>
                            <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                                <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label>Cargo</label>
                            <input type='text' name='department_position' size='50' placeholder='Cargo...' />

                            <br /><label>Salario / Extras</label>
                            <input type='number' name='payment' min='1' max='99999999' />
                            <select name='contract_type_id'>
        ";
        foreach ($overtime_types as $overtime_type) {
            parent::$html .= "
                                <option value='".$overtime_type['overtime_type_id']."'>".$overtime_type['overtime_type']."</option>
            ";
        }
        parent::$html .= "
                            </select>
                            <input type='number' name='extras' min='0' max='99' value='0' />

                            <br /><label>EPS</label>
                            <input type='text' name='eps' size='25' placeholder='EPS...' />
                            <select name='risk_score'>
                                <option value='I'>RIESGO I</option>
                                <option value='II'>RIESGO II</option>
                                <option value='III'>RIESGO III</option>
                                <option value='IIII'>RIESGO IIII</option>
                            </select>

                            <br /><label>Fondo de pensiones</label>
                            <input type='text' name='afp' size='25' placeholder='AFP...' />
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

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='ID/Nombre trabajador' value='".$filter['keyword']."' />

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

                            <i style='float:right; color:#990000;' class='fas fa-umbrella-beach'></i>
                        </span>

                        <span class='card-block'>
                            <img class='photo' alt='FOTO' src='".$worker['photo']."' />
                        </span>

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-warehouse'></i> ".$worker['department_name']." (".$worker['position_id'].")</span>
                            <span class='card-line'><i class='fas fa-map-marked'></i> ".$worker['address']."</span>
                            <span class='card-line'><i class='fas fa-phone'></i> ".$worker['phones']."</span>
                            <span class='card-line'><i class='fas fa-at'></i> ".$worker['email']."</span>
                            <span class='card-line'><i class='fas fa-notes-medical'></i> ".$worker['eps']." / ".$worker['afp']." - RIESGO ".$worker['risk_score']."</span>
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