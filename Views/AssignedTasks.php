<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class AssignedTaskViews extends View {

    public static function form_add_assigned_task($path, $workers, $departments, $types) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_assigned_task' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Asignar tarea
                        </span>

                        <br /><label>Fecha de inicio</label>
                        <input type='date' name='start_date' value='".date('Y-m-d')."' />

                        <br /><label>Tiempo estimado</label>
                        <input type='number' name='estimated_time' min='0' max='999' value='0' />
                        <select name='units'>
                            <option>Sin definir</option>
                            <option>Minuto(s)</option>
                            <option>Hora(s)</option>
                            <option>D&iacute;a(s)</option>
                            <option>Semana(s)</option>
                            <option>Mes(es)</option>
                            <option>A&ntilde;o(s)</option>
                        </select>

                        <br /><label>Descripci&oacute;n</label>
                        <input type='text' name='task_description' size='50' placeholder='Descripci&oacute;n de la tarea...' />

                        <br /><label>Concepto</label>
                        <select name='type_id'>
        ";
        foreach ($types as $type) {
            parent::$html .= "
                            <option value='".$type['type_id']."'>".$type['type_description']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label>Responsable</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' />
                                <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' autocomplete='off' />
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

                        <br /><label>&Aacute;rea</label>
                        <select name='department_id'>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label>Observaciones</label>
                        <textarea name ='observations' placeholder='Observaciones...' cols='45'></textarea>

                        <br /><label>Prioridad</label>
                        <input type='number' name='priority' min='1' max='10' value='5' />

                        <br /><label>Calificaci&oacute;n</label>
                        <input type='number' name='score' min='0' max='999' value='0' />

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Crear'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_assigned_task($path, $task, $workers, $departments, $types) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_assigned_task' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Asignar tarea
                        </span>

                        <input type='hidden' name='task_id' value='".$task['task_id']."' />

                        <br /><label>Fecha de inicio</label>
                        <input type='date' name='start_date' value='".$task['start_date']."' />

                        <br /><label>Tiempo estimado</label>
                        <input type='number' name='estimated_time' min='0' max='999' value='".$task['estimated_time']."' />
                        <select name='units'>
                            <option>".$task['units']."</option>
                            <option>Sin definir</option>
                            <option>Minuto(s)</option>
                            <option>Hora(s)</option>
                            <option>D&iacute;a(s)</option>
                            <option>Semana(s)</option>
                            <option>Mes(es)</option>
                            <option>A&ntilde;o(s)</option>
                        </select>

                        <br /><label>Descripci&oacute;n</label>
                        <input type='text' name='task_description' size='50' placeholder='Descripci&oacute;n de la tarea...' value='".$task['task_description']."' />

                        <br /><label>Concepto</label>
                        <select name='type_id'>
                            <option value='".$task['type_id']."'>".$task['type_description']."</option>
        ";
        foreach ($types as $type) {
            parent::$html .= "
                            <option value='".$type['type_id']."'>".$type['type_description']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label>Responsable</label>
                        <span class='select search' id='workers'>
                            <div class='select-title'>
                                <input type='hidden' id='worker_id' name='worker_id' value='".$task['user_data_id']."' />
                                <input id='worker_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' value='[".$task['document_type']." ".$task['document_number']."] ".$task['name']."' />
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

                        <br /><label>&Aacute;rea</label>
                        <select name='department_id'>
                            <option value='".$task['department_id']."'>".$task['department_name']."</option>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                            <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                        </select>

                        <br /><label>Observaciones</label>
                        <textarea name ='observations' placeholder='Observaciones...' cols='45'> ".$task['observations']."</textarea>

                        <br /><label>Prioridad</label>
                        <input type='number' name='priority' min='1' max='10' value='".$task['priority']."' />

                        <br /><label>Calificaci&oacute;n</label>
                        <input type='number' name='score' min='0' max='999' value='".$task['score']."' />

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
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />

                        <span class='select'>
                            <div class='select-title'><i class='fas fa-caret-down'></i> Concepto...</div>
                            <div class='select-content'>
        ";
        foreach ($filter['task_types'] as $type) {
            if (in_array($type['type_id'], $filter['type'])) {
                parent::$html .= "
                                <span>
                                    <input type='checkbox' name='type[]' value='".$type['type_id']."' checked='checked' />
                                    ".$type['type_description']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span >
                                    <input type='checkbox' name='type[]' value='".$type['type_id']."' />
                                    ".$type['type_description']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                                <button name='action' value='SEARCH' title='Filter'><i class='fas fa-search'></i></button>
                            </div>
                        </span>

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

                        <input type='text' size='20' name='worker' placeholder='ID/Nombre trabajador...' value='".$filter['worker']."' />

                        <input type='text' size='25' name='keyword' placeholder='Buscar...' value='".$filter['keyword']."' />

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
                            <button name='action' value='SEARCH' title='Filter meeting'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_assigned_tasks($path, $assigned_tasks, $actions) {
        parent::$html .= "
                <div class='content'>
                    <table class='data' id='licenses'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Report&oacute;</th>
                                <th>ID R.</th>
                                <th>Fecha<br/>Tiempo est.</th>
                                <th>Responsable<br/>&Aacute;rea</th>
                                <th>Descripci&oacute;n<br/>Observaciones</th>
                                <th>Prioridad</th>
                                <th>Calificaci&oacute;n</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
        ";
        if ($assigned_tasks!=null && count($assigned_tasks)>0) {
            foreach ($assigned_tasks as $assigned_task) {
                parent::$html .= "
                            <tr class='".$assigned_task['class']."'>
                                <td style='text-align:center;'><h1 class='status ".$assigned_task['class']."' title='".$assigned_task['title']."'><i class='fas ".$assigned_task['icon']."'></i></h1></td>
                                <td class='users'>
                                    <span title='Ingresado: ".$assigned_task['creation_date']."'>".$assigned_task['created_by']."</span>
                                </td>
                                <td>".($assigned_task['meeting_id']!='' ? "<a href='$path/../meetings/view/".$assigned_task['meeting_id']."'>".$assigned_task['meeting_id']."</a>" : '')."</td>
                                <td>
                                    ".$assigned_task['start_date']."
                                    <br />
                                    ".($assigned_task['estimated_time'] ? $assigned_task['estimated_time'].' ' : '').$assigned_task['units']."</td>
                                <td>".$assigned_task['assigned_to']."<br />".$assigned_task['department_name']."</td>
                                <td>
                                    <b>".$assigned_task['type_description']."</b> - ".$assigned_task['task_description']."
                                    <br />
                                    <span title='".$assigned_task['observations']."'>".$assigned_task['observations']."</span>
                                </td>
                                <td>
                                    <form method='POST' action='$path/priority'>
                                        <input type='hidden' name='task_id' value='".$assigned_task['task_id']."' />
                                        <input type='number' name='priority' min='1' max='10' value='".$assigned_task['priority']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form>
                                </td>
                                <td>
                                    <form method='POST' action='$path/score'>
                                        <input type='hidden' name='task_id' value='".$assigned_task['task_id']."' />
                                        <input type='number' name='score' min='0' max='999' value='".$assigned_task['score']."' />
                                        <button><i class='fas fa-save action table plus'></i></button>
                                    </form></td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($assigned_task['status'], $action['if_status']) && $action['type']=='table') {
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
