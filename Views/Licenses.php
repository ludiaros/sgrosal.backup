<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class LicensesViews extends View {

    public static function form_add_license($path, $workers) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_license' method='POST' action='$path/license' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Reportar licencia
                        </span>

                        <input type='hidden' name='type' value='Licencia' />

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <br /><label class='obligatory'>Trabajador</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' />
                                <input id='worker_id_visible' type='text' size='55' placeholder='Seleccione trabajador...' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                <span class='worker_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."] ".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label>Duraci&oacute;n</label>
                        <input type='date' name='start_date' />
                        <input type='date' name='end_date' />

                        <br /><label class='obligatory'>Motivo</label>
                        <select name='motive'>
                            <option>Personal</option>
                            <option>Familiar</option>
                            <option>Inasistencia no justificada</option>
                            <option>Otros</option>
                        </select>

                        <br /><label class='obligatory'>Remunerada?</label>
                        <input type='radio' name='paid' value='1' /> Si
                        <input type='radio' name='paid' value='0' checked /> No

                        <br /><label>Consecutivo</label>
                        <input type='text' size='20' name='spreadsheet_id' placeholder='Consecutivo...' />

                        <br /><label>Observaciones</label>
                        <textarea name='observations' placeholder='Observaciones...' cols='56'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_add_permit($path, $workers) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_permit' method='POST' action='$path/permit' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Reportar permiso
                        </span>

                        <input type='hidden' name='type' value='Permiso' />

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <br /><label class='obligatory'>Trabajador</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' />
                                <input id='worker_id_visible' type='text' size='55' placeholder='Seleccione trabajador...' />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                <span class='worker_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."] ".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label>Duraci&oacute;n</label>
                        <input type='date' name='start_date' value=".date('Y-m-d')." />
                        <input type='time' name='start_hour' />
                        <input type='time' name='end_hour' />

                        <br /><label class='obligatory'>Motivo</label>
                        <select name='motive'>
                            <option>Personal</option>
                            <option>Familiar</option>
                            <option>Asuntos m&eacute;dicos</option>
                            <option>Tr&aacute;mites personales</option>
                            <option>Inasistencia no justificada</option>
                            <option>Tiempo compensado</option>
                            <option>Tr&aacute;mites empresa</option>
                            <option>Llega tarde</option>
                            <option>Otros</option>
                        </select>

                        <br /><label class='obligatory'>Remunerado?</label>
                        <input type='radio' name='paid' value='1' /> Si
                        <input type='radio' name='paid' value='0' checked /> No

                        <br /><label>Consecutivo</label>
                        <input type='text' size='20' name='spreadsheet_id' placeholder='Consecutivo...' />

                        <br /><label>Observaciones</label>
                        <textarea name='observations' placeholder='Observaciones...' cols='50'></textarea>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_license($path, $license) {
        parent::$html .= "
                <div id='form_editar_license' class='form-action'>
                    <form method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Editar labor
                        </span>

                        <input type='hidden' name='license_id' value='".$license['license_id']."' />

                        <br /><label>Fecha de labor</label>
                        <input type='date' size='15' value='".$license['day']."' readonly />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$license['document_type']." ".$license['document_number']."] ".$license['name']."' readonly />

                        <br /><label>Labor</label>
                        <input type='text' size='50' value='[".$license['internal_code']."] ".$license['job_description']."' readonly />

                        <br /><label>Planta</label>
                        <input type='text' size='50' value='".$license['common_name']." <<".$license['scientific_name'].">>' readonly />

                        <br /><label>Seccion - Lote - Mesa</label>
                        <input type='number' name='seccion' min='0' max='99' value='".$license['seccion']."' />
                        <input type='number' name='lote' min='0' max='99' value='".$license['lote']."' />
                        <input type='number' name='mesa' min='0' max='99' value='".$license['mesa']."' />

                        <br /><label>Cantidad</label>
                        <input type='text' name='cantidad_ingresada' size='15' value='".$license['cantidad_ingresada']."' />

                        <br /><label>Precio unidad</label>
                        <input type='number' name='precio_unidad' value='".$license['price']."' />

                        <br /><label>Observaciones</label>
                        <textarea name='observations' cols='50'>".$license['observations']."</textarea>

                        <br /><label>Eliminar?</label>
                        <input type='checkbox' name='status' value='6' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Abrir'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }


    public static function form_liquidate($path, $date_ini, $date_end, $licenses, $actions) {
        parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_liquidate' method='POST' action='$path/liquidate'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Liquidar permisos y licencias
                        </span>

                        <br /><label>Periodo</label>
                        <input type='date' id='date_ini' name='date_ini' value='".$date_ini."' />
                        <input type='date' id='date_end' name='date_end' value='".$date_end."' />
                        <button name='action' value='SEARCH' title='Buscar licencias'><i class='fas fa-search button search'></i></button>

                        <div style='height:calc(100% - 145px); overflow:auto;' >
                            <table class='data' id='licenses'>
                                <thead>
                                    <tr>
                                        <th style='vertical-align:middle; text-align:center;'><input id='check_all' type='checkbox' checked/></th>
                                        <th>ID</th>
                                        <th>Trabajador</th>
                                        <th>Desde<br/>Hasta</th>
                                        <th>Tiempo<br/>Valor</th>
                                        <th>Consecutivo</th>
                                        <th>Tipo<br/>Motivo</th>
                                        <th>Observaciones</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($licenses!=null && count($licenses)>0) {
            $i=0;
            foreach ($licenses as $license) {
                parent::$html .= "
                                    <tr>
                                        <td style='vertical-align:middle; text-align:center;'><input type='checkbox' name='license_ids[$i]' value='".$license['license_id']."' checked /></td>
                                        <td>".$license['license_id']."</td>
                                        <td>".$license['document_type']." ".$license['document_number']."<br />".$license['name']."</td>
                ";
                if (strpos($license['type'], "Licencia")!==false) {
                    parent::$html .= "
                                        <td>".substr($license['start_date'], 0, 10)."<br />".substr($license['end_date'], 0, 10)."</td>
                                        <td>
                                            ".$license['days']." D&iacute;as
                                            <br/>
                                            <span class='quantity ".($license['value']>0 ? 'income' : 'outcome')."'>$ ".number_format($license['value'], 2, ',', '.')."</span>
                                        </td>
                    ";
                }
                else {
                    parent::$html .= "
                                        <td>".$license['start_date']."<br />".$license['end_date']."</td>
                                        <td>
                                            ".substr($license['time'], 0, 5)." Horas
                                            <br/>
                                            <span class='quantity ".($license['value']>0 ? 'income' : 'outcome')."'>$ ".number_format($license['value'], 2, ',', '.')."</span>
                                        </td>
                    ";
                }
                parent::$html .= "
                                        <td>
                ";
                if ($license['value']>1500) {
                    parent::$html .= "
                                            <input type='text' name='internal_references[$i]' size='10' placeholder='Consecutivo...' />
                    ";
                }
                parent::$html .= "
                                        </td>
                                        <td>".$license['type']."<br />".$license['motive']."</td>
                                        <td><span class='observations' title='".$license['observations']."'>".$license['observations']."</span></td>
                                        <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($license['status'], $action['if_status']) && $action['type']=='card') {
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
                $i++;
            }
        }
        parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Abrir'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_license($path, $license) {
        parent::$html .= "
                <div id='form_add_license' class='form-action'>
                    <form method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Ver labor
                        </span>

                        <br /><label>Fecha de registro</label>
                        <input type='text' size='25' value='".$license['creation_date']."' disabled />

                        <br /><label>Fecha de labor</label>
                        <input type='text' size='15' value='".$license['day']."' disabled />

                        <br /><label>Trabajador</label>
                        <input type='text' size='50' value='[".$license['document_type']." ".$license['document_number']."] ".$license['name']."' disabled />

                        <br /><label>Labor</label>
                        <input type='text' size='50' value='[".$license['internal_code']."] ".$license['job_description']."' disabled />

                        <br /><label>Planta</label>
                        <input type='text' size='50' value='".$license['common_name']." <<".$license['scientific_name'].">>' disabled />

                        <br /><label>Seccion - Lote - Mesa</label>
                        <input type='text' size='15' value='".$license['seccion']." - ".$license['lote']." - ".$license['mesa']."' disabled />

                        <br /><label>Cantidad</label>
                        <input type='text' size='50' value='".$license['cantidad_ingresada']." = ".$license['cantidad_unidades']."' disabled />

                        <br /><label>Precio unidad</label>
                        <input type='text' size='15' value='$ ".number_format($license['price'], 2, ',', '.')."' disabled />

                        <br /><label>Total a pagar</label>
                        <input type='text' size='25' value='$ ".number_format($license['cantidad_unidades']*$license['price'], 2, ',', '.')."' disabled />

                        <br /><label>Observaciones</label>
                        <textarea cols='50' disabled>".$license['observations']."</textarea>
                    </form>
                </div>
        ";
    }

    public static function form_settings($path, $jobs) {
        parent::$html .= "
                <div id='form_settings' class='form-action'>
                    <form method='POST' action='$path/settings'>

                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Configurar labores
                        </span>

                        <fieldset>
                            <legend>Nueva labor</legend>

                            <br /><label>C&oacute;digo interno</label>
                            <input type='text' name='internal_code' size='10' />

                            <br /><label>Descripcion</label>
                            <input type='text' name='job_description' size='40' />

                            <br /><label>Precio por unidad</label>
                            <input type='number' name='price' step='0.1' min='0.1' max='99999999' value='100' />

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Labores</legend>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Descripci&oacute;n</th>
                                        <th class='quantity'>V.U.</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
        ";
        if ($jobs!=null && count($jobs)>0) {
            foreach ($jobs as $job) {
                parent::$html .= "
                                    <tr>
                                        <td>".$job['internal_code']."</td>
                                        <td>".$job['job_description']."</td>
                                        <td class='income'>$ ".number_format($job['price'], 0, ',', '.')."</td>
                                        <td>

                ";
                if ($job['status']=='2') {
                    parent::$html .= "
                                            <a href='$path/disable/".$job['job_id']."'><i class='fas fa-toggle-on action toggle on'></i></a>
                    ";
                }
                else {
                    parent::$html .= "
                                            <a href='$path/enable/".$job['job_id']."'><i class='fas fa-toggle-off action toggle off'></i></a>
                    ";
                }
                parent::$html .= "
                                        </td>
                                    </tr>
                ";
            }
        }
        parent::$html .= "
                                </tbody>

                                <tfoot>
                                </tfoot>
                            </table>
                        </fieldset>

                        <!--
                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                        -->
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />
                        <input type='text' size='20' name='motive' placeholder='Tipo/motivo' value='".$filter['motive']."' />
                        <input type='text' size='20' name='worker' placeholder='ID/Nombre trabajador' value='".$filter['worker']."' />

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
                            <button name='action' value='SEARCH' title='Filter license'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_licenses($path, $role, $licenses, $totals, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data' id='licenses'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>
                                    Report&oacute;
                                    <br/>
                                    Aprob&oacute;
                                </th>
                                <th>Trabajador</th>
                                <th>Desde<br/>Hasta</th>
                                <th>Tiempo<br/>Valor desc.</th>
                                <th>Tipo (Motivo)<br/>Observaciones</th>
                                <th>Planilla</th>
                                <th>Consecutivo</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
        ";
        if ($licenses!=null && count($licenses)>0) {
            foreach ($licenses as $license) {
                parent::$html .= "
                            <tr>
                                <td style='text-align:center;'><h1 class='status ".$license['class']."' title='".$license['title']."'><i class='fas ".$license['icon']."'></i></h1></td>
                                <td class='users'>
                                    <span title='Ingresado: ".$license['creation_date']."'>".$license['created_by']."</span>
                                    <!--
                                    <br/>
                                    <span title='Actualizado: ".$license['update_date']."'>".$license['updated_by']."</span>
                                    -->
                                    <br/>
                                    <span title='Aprobado: ".$license['approval_date']."'>".$license['approved_by']."</span>
                                </td>
                                <td>".$license['document_type']." ".$license['document_number']."<br />".$license['name']."</td>
                ";
                if (strpos($license['type'], "Licencia")!==false) {
                    parent::$html .= "
                                <td>
                                    ".substr($license['start_date'], 0, 10)."
                                    <br />
                                    ".substr($license['end_date'], 0, 10)."
                                </td>
                                <td>
                                    ".$license['days']." D&iacute;as
                                    <br/>
                                    <span class='quantity ".($license['value']>0 ? 'income' : 'outcome')."'>$ ".number_format($license['value'], 2, ',', '.')."</span>
                                </td>
                    ";
                }
                else {
                    parent::$html .= "
                                <td>
                    ";
                    if ($license['end_date']!='') {
                        parent::$html .= "
                                    ".substr($license['start_date'], 0, 16)."
                                    <br />
                                    ".substr($license['end_date'], 0, 16)."
                        ";
                    }
                    else {
                        parent::$html .= "
                                    ".substr($license['start_date'], 0, 10)."
                                    <br/>
                                    <form method='POST' action='$path/time'>
                                        <input type='hidden' name='license_id' value='".$license['license_id']."' />
                                        <input type='hidden' name='start_date' value='".substr($license['start_date'], 0, 10)."' >
                                        <input type='time' name='start_hour' value='".substr($license['start_date'], 11)."' />
                                        <br/>
                                        <input type='time' name='end_hour' min='".substr($license['start_date'], 11)."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                        ";
                    }
                    parent::$html .= "
                                </td>
                                <td>
                                    ".($license['end_date']!='' ? substr($license['time'], 0, 5)." Horas" : "")."
                                    <br/>
                                    <span class='quantity ".($license['value']>0 ? 'income' : 'outcome')."'>$ ".number_format($license['value'], 2, ',', '.')."</span>
                                </td>
                    ";
                }
                parent::$html .= "
                                <td>
                ";
                if ($role=='HR01') {
                    if ($license['status']<42) {
                        $types = array("Permiso", "Permiso pagado", "Licencia", "Licencia remunerada");
                        parent::$html .= "
                                    <form method='POST' action='$path/type'>
                                        <input type='hidden' name='license_id' value='".$license['license_id']."' />
                                        <select name='type'>
                        ";
                        foreach ($types as $type) {
                            if ($license['type']==$type) {
                                parent::$html .= "
                                            <option selected>$type</option>
                                ";
                            }
                            else {
                                parent::$html .= "
                                            <option>$type</option>
                                ";
                            }
                        }
                        parent::$html .= "
                                        </select>
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                        ";

                    }
                }
                else {
                    parent::$html .= "
                                    ".$license['type']."
                    ";
                }
                parent::$html .= "
                                    (".$license['motive'].")
                                    <br/>
                ";
                if ($license['status']>29) {
                    parent::$html .= "
                                    <span class='observations' title='".$license['observations']."'>".$license['observations']."</span>
                    ";
                }
                else {
                    parent::$html .= "
                                    <form method='POST' action='$path/observations'>
                                        <input type='hidden' name='license_id' value='".$license['license_id']."' />
                                        <input type='text' name='observations' size='40' placeholder='Observaciones...' value='".$license['observations']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                    ";
                }
                parent::$html .= "
                                </td>
                                <td>
                ";
                if ($license['status']>29) {
                    parent::$html .= "
                                    <span>".$license['spreadsheet_id']."</span>
                    ";
                }
                else {
                    parent::$html .= "
                                    <form method='POST' action='$path/approve'>
                                        <input type='hidden' name='license_id' value='".$license['license_id']."' />
                                        <input type='text' name='spreadsheet_id' size='4' value='".$license['spreadsheet_id']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                    ";
                }
                parent::$html .= "
                                </td>
                                <td>
                                    <span>".$license['internal_reference']."</span>
                                </td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($license['status'], $action['if_status']) && $action['type']=='card') {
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

                        <tfoot>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>TOTAL</td>
                                <td style='white-space:nowrap;'>
                                    ".$totals['days']." D ".$totals['hours']." H
                                    <br/>
                                    $ ".number_format($totals['value'], 2, ',', '.')."
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
        ";
    }
}
?>
