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
                            Sincronizar empleados
                        </span>

                        <div style='height:33.85em; overflow-y:scroll;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                        <th>#</th>
                                        <th>Documento<br/>Nombre</th>
                                        <th>Dirección<br/>Ciudad</th>
                                        <th>Teléfono<br/>Email</th>
                                        <th>Ingreso<br/>F. Nac.</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if (count($workers)>0) {
            $i = 0;
            foreach ($workers as $worker) {
                $i++;
                parent::$html .= "
                                    <tr>
                                        <td class='centered'><input type='checkbox' name='workers[]' value='".htmlentities(json_encode($worker))."' checked/></td>
                                        <td>$i <i class='fas fa-circle-info' title='".$worker['vinmodfec']."'></i></td>
                                        <td>
                                            ".$worker['document_type']." ".$worker['document_number']."
                                            <br/>
                                            <span class='lg'>".$worker['name']."</span>
                                        </td>
                                        <td>".$worker['address']."<br/>".$worker['city']."</td>
                                        <td>".$worker['phone']."<br/>".$worker['email']."</td>
                                        <td>".$worker['hiring_date']."<br/>".$worker['birth_date']."</td>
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

                            <br /><label class='obligatory'>Identificaci&oacute;n</label>
                            <select name='document_type'>
                                <option value='C.C.'>C.C.</option>
                                <option value='C.E.'>C.E.</option>
                                <option value='P.P.'>P.P.</option>
                                <option value='NIT.'>NIT.</option>
                            </select>
                            <input type='text' name='document_number' size='20' placeholder='Número de documento...' required />

                            <br /><label class='obligatory'>Nombre</label>
                            <input type='text' name='names' size='20' placeholder='Nombres completos...' required />
                            <input type='text' name='surnames' size='20' placeholder='Apellidos completos...' required />

                            <br /><label>Direcci&oacute;n</label>
                            <input type='text' name='address' size='50' placeholder='Direcci&oacute;n...' />

                            <br /><label>Teléfono</label>
                            <input type='number' name='phone' size='15' placeholder='Teléfono' />

                            <br /><label>Correo electr&oacute;nico</label>
                            <input type='text' name='email' size='50' placeholder='Correo electr&oacute;nico...' />
                        </fieldset>

                        <fieldset>
                            <legend>Contrato</legend>

                            <br /><label>Periodo</label>
                            <input type='date' name='start_date' />
                            <input type='date' name='end_date' />

                            <br /><label class='obligatory'>&Aacute;rea</label>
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

    public static function form_edit_worker($path, $worker, $observations) {
        parent::$html .= "
                <div id='form_edit_worker' class='form-action'>
                    <form method='POST' action='$path/edit' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar datos de trabajador
                        </span>

                        <input type='hidden' name='user_data_id' value='".$worker['user_data_id']."' />

                        <fieldset>
                            <legend>Datos personales</legend>

                            <span class='photo'>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                                <img class='photo' alt='FOTO' src='../../../".$worker['photo']."' />
                                <input type='file' name='photo' />
            ";
        }

        parent::$html .= "
                            </span>

                            <span class='data'>
                                <i class='fas fa-id-card label'></i>
                                <input type='text' name='document_type' size='4' value='".$worker['document_type']."' />
                                <input type='text' name='document_number' size='15' value='".$worker['document_number']."' />
                                <br/>
                                <i class='fas fa-file-signature label'></i>
                                <input type='text' name='name' size='35' value='".$worker['name']."' /> 
                                <br/>
                                <i class='fas fa-map-location label'></i>
                                <input type='text' name='address' size='25' value='".$worker['address']."' />
                                <br/>
                                <i class='fas fa-location-dot label'></i>
                                <input type='text' name='city' size='25' value='".$worker['city']."' />
                                <br/>
                                <i class='fas fa-phone label'></i>
                                <input type='text' name='phones' size='10' value='".$worker['phones']."' /> 
                                <br/>
                                <i class='fas fa-at label'></i>
                                <input type='text' name='email' size='25' value='".$worker['email']."' />
                            </span>

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Anotaciones</legend>

                            <input type='text' name='observation' size='50' placeholder='Observaciones...' />
                            <button name='action' value='SEND' title='Enviar'><i class='fas fa-paper-plane button send'></i></button>

                            <div style='height:32.95em; overflow-y:scroll;'>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th>Report&oacute;</th>
                                            <th>Observaciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
        ";
        if ($observations!=null) {
            foreach($observations as $observation) {
                parent::$html .= "
                                        <tr>
                                            <td title='Ingresado: ".$observation['creation_date']."'>".$observation['username']."</td>
                                            <td>".$observation['observation']."</td>
                                        </tr>
                ";
            }
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_contracts($path, $contract, $workers, $contracts, $contract_types, $departments, $overtime_types) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_contracts' method='POST' action='$path/contracts' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Listar contratos
                        </span>

                        <fieldset class='width40'>
                            <legend>Contrato</legend>

                            <br /><label class='small'>Trabajador</label>
        ";
        if ($contract!=null) {
            parent::$html .= "
                            <input type='hidden' name='contract_id' value='".$contract['contract_id']."' />
                            <input type='text' size='40' value='[".$contract['document_type']." ".$contract['document_number']."] ".$contract['name']."' readonly />
                            <a href='$path/contracts'><i class='fas fa-eraser action table clear'></i></a>
            ";
        }
        else {
            parent::$html .= "
                            <span class='select search' id='workers'>
                                <div class='select-title'>
                                    <input type='hidden' id='worker_id' name='worker_id' value='' />
                                    <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' autocomplete='off' required />
                                </div>

                                <div class='select-content'>
            ";
            foreach ($workers as $worker) {
                parent::$html .= "
                                    <span class='worker_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."]<br/>".$worker['name']."</span>
                ";
            }
            parent::$html .= "
                                </div>
                            </span>
            ";
        }
        parent::$html .= "
                            <br /><label class='small'>Periodo</label>
                            <input type='date' name='start_date' value='".($contract!=null ? $contract['start_date'] : '')."' />
                            <input type='date' name='end_date' value='".($contract!=null ? $contract['end_date'] : '')."' />

                            <br /><label class='small'>&Aacute;rea</label>
                            <select name='department_id'>
        ";
        foreach ($departments as $department) {
            if ($contract!=null && $contract['department_id']==$department['department_id']) {
                parent::$html .= "
                                <option value='".$department['department_id']."' selected>".$department['department_name']."</option>
                ";
            }
            else {
                parent::$html .= "
                                <option value='".$department['department_id']."'>".$department['department_name']."</option>
                ";
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small'>Cargo</label>
                            <input type='text' name='position_name' size='50' placeholder='Cargo...' value='".($contract!=null ? $contract['position_name'] : '')."' />

                            <br /><label class='small'>Contrato</label>
                            <select name='contract_type'>
        ";
        foreach ($contract_types as $contract_type) {
            if ($contract!=null && $contract['contract_type_id']==$contract_type['type_id']) {
                parent::$html .= "
                                <option value='".$contract_type['type_id']."' selected>".$contract_type['contract_type']."</option>
                ";
            }
            else {
                parent::$html .= "
                                <option value='".$contract_type['type_id']."'>".$contract_type['contract_type']."</option>
                ";
            }
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small'>Salario/Ext.</label>
                            <input type='number' name='wage' min='0' max='99999999' value='".($contract!=null ? $contract['wage'] : '1160000')."' />

                            <br /><label class='small'>EPS</label>
                            <input type='text' name='eps' size='25' placeholder='Promotora de salud...' value='".($contract!=null ? $contract['eps'] : '')."' />

                            <br /><label class='small'>AFP</label>
                            <input type='text' name='afp' size='25' placeholder='Fondo de pensiones...' value='".($contract!=null ? $contract['afp'] : '')."' />

                            <br /><label class='small'>CCF</label>
                            <input type='text' name='ccf' size='25' placeholder='Caja de compensación...' value='".($contract!=null ? $contract['ccf'] : 'COMFANDI')."' />

                            <br /><label class='small'>ARP</label>
                            <input type='text' name='arp' size='25' placeholder='Riesgos laborales...' value='".($contract!=null ? $contract['arp'] : 'SURA')."' />
                            <select name='risk_level'>
        ";
        if ($contract!=null) {
            parent::$html .= "
                                <option value='".$contract['risk_level']."'>".$contract['risk_level']."</option>
            ";
        }
        parent::$html .= "
                                <option value='NIVEL 1'>NIVEL 1</option>
                                <option value='NIVEL 2'>NIVEL 2</option>
                                <option value='NIVEL 3'>NIVEL 3</option>
                                <option value='NIVEL 4'>NIVEL 4</option>
                                <option value='NIVEL 5'>NIVEL 5</option>
                            </select>

                            <span class='actions'>
        ";
        if ($contract!=null) {
            parent::$html .= "
                                <button name='action' value='UPDATE' title='Actualizar'><i class='fas fa-redo button update'></i></button>
            ";
        }
        else {
            parent::$html .= "
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
            ";
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset class='width60'>
                            <legend>Contratos</legend>
                            <div style='height:35.55em;'>
                                <table class='data small'>
                                    <thead>
                                        <tr>
                                            <th>Empleado</th>
                                            <th>Desde<br/>Hasta</th>
                                            <th>&Aacute;rea<br/>Cargo<br/>Contrato<br/>Salario</th>
                                            <th>EPS<br/>AFP<br/>CCF<br/>ARL</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
        ";
        if ($contracts!=null) {
            foreach($contracts as $contract_information) {
                parent::$html .= "
                                        <tr>
                                            <td>
                                                ".$contract_information['document_type']." ".$contract_information['document_number']."
                                                <br/>
                                                ".$contract_information['name']."
                                            </td>

                                            <td>
                                                ".$contract_information['start_date']."
                                                <br/>
                                                ".$contract_information['end_date']."
                                            </td>

                                            <td>
                                                ".$contract_information['department_name']."
                                                <br/>
                                                <span class='md' title='".$contract_information['position_name']."'>".$contract_information['position_name']."</span>
                                                <br/>
                                                ".$contract_information['contract_type']."
                                                <br/>
                                                $ ".number_format($contract_information['wage'], 0, ',', '.')."
                                            </td>

                                            <td>
                                                ".$contract_information['eps']."
                                                <br/>
                                                ".$contract_information['afp']."
                                                <br/>
                                                ".$contract_information['ccf']."
                                                <br/>
                                                ".$contract_information['arp']." ".$contract_information['risk_level']."
                                            </td>

                                            <td>
                                                <a href='$path/contracts/".$contract_information['contract_id']."' title='Editar contrato'>
                                                    <i class='fas fa-edit action table edit'></i>
                                                </a>
                                            </td>
                                        </tr>
                ";
            }
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_vacations($path, $worker, $vacations) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/vacations' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo trabajador
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='worker_id' value='".$worker['user_data_id']."' />

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../../".$worker['photo']."' />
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

                            <br/><label>Fecha</label>
                            <input type='date' name='date_ini' />

                            <br/><label>Periodo</label>
                            <select name='period'>
                                <option>".(date('Y')+0)."-".explode('-', $worker['hiring_date'])[1]."/".(date('Y')+1)."-".explode('-', $worker['hiring_date'])[1]."</option>
                                <option>".(date('Y')+1)."-".explode('-', $worker['hiring_date'])[1]."/".(date('Y')+2)."-".explode('-', $worker['hiring_date'])[1]."</option>
                            </select>

                            <br/><label>Tiempo</label>
                            <input type='number' name='days' min='1' max='15' /> D�as

                            <br/><label>Estado</label>
                            <select name='status'>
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
                                        <th>Fecha</th>
                                        <th>Periodo</th>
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
                                        <td>".$vacation['date_ini']."</td>
                                        <td>".$vacation['period']."</td>
                                        <td>".$vacation['days']." d�as</td>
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
                    <form id='form_add_worker' method='POST' action='$path/references' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo trabajador
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='worker_id' value='".$worker['user_data_id']."' />

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../../".$worker['photo']."' />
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
                            <input type='text' name='ref_name' size='50' placeholder='Nombre...' />

                            <br/><label>Direcci&oacute;n</label>
                            <input type='text' name='ref_address' size='50' placeholder='Direcci&oacute;n...' />

                            <br/><label>Tel�fono</label>
                            <input type='text' name='ref_phone' size='10' placeholder='Tel�fono...' />

                            <br/><label>Tipo</label>
                            <select name='type'>
                                <option>Familiar</option>
                                <option>Personal</option>
                                <option>Recomendaci&oacute;n</option>
                            </select>
                            <input type='text' name='details' size='25' placeholder='Detalles...' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Direcci&oacute;n</th>
                                        <th>Tel�fono</th>
                                        <th>Tipo</th>
                                        <th>Detalles</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($references!=null) {
            foreach ($references as $reference) {
                parent::$html .= "
                                    <tr>
                                        <td>".$reference['ref_name']."</td>
                                        <td>".$reference['ref_address']."</td>
                                        <td>".$reference['ref_phone']." d�as</td>
                                        <td>".$reference['type']."</td>
                                        <td>".$reference['details']."</td>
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

    public static function form_relatives($path, $worker, $relatives) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_worker' method='POST' action='$path/relatives' enctype='multipart/form-data'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar nuevo trabajador
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='worker_id' value='".$worker['user_data_id']."' />

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../../".$worker['photo']."' />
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
                            <input type='text' name='rel_name' size='30' placeholder='Nombre...' />

                            <br/><label>Parentesco</label>
                            <input type='text' name='relationship' size='10' placeholder='Parentesco...' />

                            <br/><label>Fecha de nacimiento</label>
                            <input type='date' name='birthdate' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                            </span>

                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Parentesco</th>
                                        <th>Edad<br/>Cumplea�os</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($relatives!=null) {
            foreach ($relatives as $relative) {
                $birthdate = explode('-', $relative['birthdate']);
                parent::$html .= "
                                    <tr>
                                        <td>".$relative['rel_name']."</td>
                                        <td>".$relative['relationship']."</td>
                                        <td>".(date('Y') - $birthdate[0])." A�os<br/>".$birthdate[2]."-".$birthdate[1]."</td>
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

    public static function form_view_worker($path, $worker, $contracts, $observations) {
        parent::$html .= "
                <div id='form_view_worker' class='form-action'>
                    <form method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del trabajador
                        </span>
                        <fieldset class='width40'>
                            <legend>Datos personales</legend>
        ";

        if ($worker['photo']!="") {
            parent::$html .= "
                            <span class='photo'>
                                <img class='photo' alt='FOTO' src='../../../".$worker['photo']."' />
                            </span>
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$worker['document_type']." ".$worker['document_number']."
                                <br/>
                                <i class='fas fa-signature label'></i> ".$worker['name']."
                                <br/>
                                <i class='fas fa-map-marked label'></i> ".$worker['address']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$worker['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$worker['email']."
                            </span>
                        </fieldset>
                        <fieldset class='width33'>
                            <legend>Contratos</legend>
                            <div>
                                <table class='data small'>
                                    <thead>
                                        <tr>
                                            <th>Desde<br/>Hasta</th>
                                            <th>&Aacute;rea<br/>Cargo<br/>Contrato (Salario)</th>
                                            <th>EPS<br/>AFP<br/>ARL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
        ";
        if ($contracts!=null) {
            foreach($contracts as $contract_information) {
                parent::$html .= "
                                        <tr>
                                            <td>
                                                ".$contract_information['start_date']."
                                                <br/>
                                                ".$contract_information['end_date']."
                                            </td>
                                            <td>
                                                ".$contract_information['department_name']."
                                                <br/>
                                                ".$contract_information['position_name']."
                                                <br/>
                                                ".$contract_information['contract_type']." ($ ".number_format($contract_information['wage'], 0, ',', '.').")
                                            </td>
                                            <td>
                                                ".$contract_information['eps']."
                                                <br/>
                                                ".$contract_information['afp']."
                                                <br/>
                                                ".$contract_information['arl']." RIESGO ".$contract_information['risk_score']."
                                            </td>
                                        </tr>
                ";
            }
        }
        parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>
                        <fieldset class='width33'>
                            <legend>Anotaciones</legend>
                            <input type='hidden' name='worker_id' value='".$worker['worker_id']."' />
                            <input type='text' name='observation' size='40' placeholder='Observaciones...' />
                            <button name='action' value='CREATE' title='Guardar cambios'><i class='fas fa-plus button create'></i></button>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>Report&oacute;</th>
                                        <th>Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if ($observations!=null) {
            foreach($observations as $observation) {
                parent::$html .= "
                                    <tr>
                                        <td class='users'>
                                            <span title='Ingresado: ".$observation['creation_date']."'>".$observation['username']."</span>
                                        </td>
                                        <td>".$observation['observation']."</td>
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
                            <img class='photo' alt='FOTO' src='../".$worker['photo']."' />
                        </span>

                        <span class='card-block'>
                            <span class='card-line'><i class='fas fa-warehouse'></i> ".$worker['department_name']." (".$worker['position_name'].")</span>
                            <span class='card-line'><i class='fas fa-map-marked'></i> ".$worker['address']."</span>
                            <span class='card-line'><i class='fas fa-phone'></i> ".$worker['phones']."</span>
                            <span class='card-line'><i class='fas fa-at'></i> ".$worker['email']."</span>
                            <span class='card-line'><i class='fas fa-notes-medical'></i> ".$worker['eps']." / ".$worker['afp']." / ".$worker['arp']." - ".$worker['risk_level']."</span>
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
