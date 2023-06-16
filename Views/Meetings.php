<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class MeetingViews extends View {

    public static function form_add_meeting($path, $meeting, $workers, $departments, $assistants) {
        parent::$html .= "
                <div class='form-action'>
                    <form method='POST' id='form_add_meeting' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Convocar reuni&oacute;n
                        </span>

                        <fieldset>
                            <legend>Resumen</legend>

                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='meeting_date' value='".($meeting!=null ? $meeting['meeting_date'] : date('Y-m-d'))."' />

                            <br /><label class='small'>Hora</label>
                            <input type='time' name='start_hour' value='".($meeting!=null ? $meeting['start_hour'] : '')."' />

                            <br /><label class='small'>Convoc&oacute;</label>
                            <span class='select search' id='callers'>
                                <div class='select-title'>
                                    <input type='hidden' id='caller_id' name='caller_id' value='".($meeting!=null ? $meeting['caller_id'] : '')."' />
                                    <input id='caller_id_visible' name='caller_name' type='text' size='50' placeholder='Seleccione trabajador...' value='".($meeting!=null ? $meeting['caller_name'] : '')."' autocomplete='off' />
                                </div>

                                <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                    <span class='caller_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."]<br/>".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                                </div>
                            </span>

                            <br /><label class='small'>Lugar</label>
                            <input type='text' name='placement' size='50' placeholder='Lugar de la reuni&oacute;n...' value='".($meeting!=null ? $meeting['placement'] : '')."' />

                            <br /><label class='small'>&Aacute;rea</label>
                            <select name='department_id'>
        ";
        foreach ($departments as $department) {
            $selected = ($meeting!=null && $meeting['department_id']==$department['department_id'] ? 'selected' : '');
            parent::$html .= "
                                <option value='".$department['department_id']."' $selected>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small'>Descripci&oacute;n</label>
                            <input type='text' name='meeting_description' size='50' placeholder='Descripci&oacute;n de la reuni&oacute;n...' value='".($meeting!=null ? $meeting['meeting_description'] : '')."' />

                            <br /><label class='small'>Asistentes</label>
                            <span style='display:inline-block; max-width:50%; vertical-align:top; margin-top:0.75em;'>
                                <span class='select search' id='assistants'>
                                    <div class='select-title'>
                                        <input type='hidden' id='assistant_id' name='assistant_id' value='' />
                                        <input id='assistant_id_visible' name='assistant_name' type='text' size='50' placeholder='Seleccione trabajador asistente...' />
                                    </div>
                                    <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                        <span class='assistant_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."]<br/>".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                                    </div>
                                </span>
                            <br/>

        ";
        if ($assistants!=null) {
            foreach ($assistants as $assistant) {
                parent::$html .= "
                            <span class='item big' style='max-width:25em; font-size:1em; margin:0.2em; padding:0.1em 0.5em;'>
                                <button name='delete' value='".$assistant['assistant_id']."' title='Clear filter'><i class='fas fa-times-circle' style='font-size:1em;'></i></button>
                                ".$assistant['assistant_name']."
                            </span>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Orden del d&iacute;a</legend>
                            <textarea name='topics' placeholder='Invitados (Opcional)...\nOrden del d&iacute;a...' rows='25' cols='70'>".($meeting!=null ? $meeting['topics'] : '')."</textarea>
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_meeting($path, $meeting, $workers, $departments, $assistants, $topics) {
        parent::$html .= "
                <div class='form-action'>
                    <form method='POST' id='form_edit_meeting' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Editar reuni&oacute;n
                        </span>

                        <input type='hidden' name='meeting_id' value='".$meeting['meeting_id']."' />

                        <fieldset>
                            <legend>Resumen</legend>

                            <br /><label class='small'>Fecha</label>
                            <input type='date' name='meeting_date' value='".$meeting['meeting_date']."' />

                            <br /><label class='small'>Hora</label>
                            <input type='time' name='start_hour' value='".$meeting['start_hour']."' />

                            <br /><label class='small'>Convoc&oacute;</label>
                            <span class='select search' id='callers'>
                                <div class='select-title'>
                                    <input type='hidden' id='caller_id' name='caller_id' value='".$meeting['worker_id']."' />
                                    <input id='caller_id_visible' type='text' size='50' placeholder='Seleccione trabajador...' value='[".$meeting['document_type']." ".$meeting['document_number']."] ".$meeting['name']."' autocomplete='off' />
                                </div>

                                <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                    <span class='caller_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."]<br/>".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                                </div>
                            </span>

                            <br /><label class='small'>Lugar</label>
                            <input type='text' name='placement' size='50' value='".$meeting['placement']."' />

                            <br /><label class='small'>&Aacute;rea</label>
                            <select name='department_id'>
                                <option value='".$meeting['department_id']."'>".$meeting['department_name']."</option>
        ";
        foreach ($departments as $department) {
            parent::$html .= "
                                <option value='".$department['department_id']."'>".$department['department_name']."</option>
            ";
        }
        parent::$html .= "
                            </select>

                            <br /><label class='small'>Descripci&oacute;n</label>
                            <input type='text' name='meeting_description' size='50' placeholder='Descripci&oacute;n de la reuni&oacute;n...' value='".$meeting['meeting_description']."' />

                            <br /><label class='small'>Asistentes</label>

        ";
        if ($assistants!=null) {
            foreach ($assistants as $assistant) {
                parent::$html .= "
                            <span class='item big' style='max-width:25em; font-size:1em; margin:0.2em; padding:0.1em 0.5em;'>
                                ".$assistant['assistant_name']."
                            </span>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Orden del d&iacute;a</legend>
                            <input type='text' name='comment' size='40' placeholder='Comentario...' />
                            <button name='action' value='SEND' title='Enviar'><i class='fas fa-paper-plane button send'></i></button>

                            <div style='height:27.85em; overflow-y:scroll;'>

        ";
        foreach ($topics as $topic) {
            if ($topic['status']==2) {
                parent::$html .= "
                                <span class='comment'>
                ";
                if ($meeting['status']<133) {
                    parent::$html .= "
                                    <button name='delete' value='".$topic['topic_id']."' title='Borrar comentario'><i class='fas fa-times-circle'></i></button>
                    ";
                }
                parent::$html .= "
                                    ".$topic['topic']."
                                </span>
                ";
            }
            else {
                parent::$html .= "
                                <span class='comment deleted'>
                                    ".$topic['topic']."
                                </span>
                ";

            }
        }
        parent::$html .= "
                            </div>
                        </fieldset>

                        <span class='actions'>
                            <button name='action' value='UPDATE' title='Actualizar'><i class='fas fa-rotate-right button update'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_view_meeting($path, $meeting, $assistants, $topics) {
        parent::$html .= "
                <div class='form-action'>
                    <form method='POST' id='form_edit_meeting' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Ver reuni&oacute;n
                        </span>

                        <fieldset>
                            <legend>Resumen</legend>

                            <br /><label>ID</label>
                            <input type='text' size='4' value='".$meeting['meeting_id']."' readonly />

                            <br /><label>Fecha</label>
                            <input type='date' value='".$meeting['meeting_date']."' disabled />

                            <br /><label>Convoc&oacute;</label>
                            <input type='text' size='50' value='[".$meeting['document_type']." ".$meeting['document_number']."] ".$meeting['name']."' disabled />

                            <br /><label>&Aacute;rea</label>
                            <input type='text' size='20' value='".$meeting['department_name']."' disabled />

                            <br /><label>Descripci&oacute;n</label>
                            <input type='text' size='50' value='".$meeting['meeting_description']."' disabled />

                            <br /><label>Asistentes</label>
                            <span style='display:inline-block; max-width:50%; vertical-align:top;'>

        ";
        if ($assistants!=null) {
            foreach ($assistants as $assistant) {
                parent::$html .= "
                                <span class='item big' style='max-width:25em; font-size:1em; margin:0.2em; padding:0.1em 0.5em;'>
                                    ".$assistant['assistant_name']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Orden del d&iacute;a</legend>
                            <div style='height:34em; overflow-y:scroll;'>

        ";
        foreach ($topics as $topic) {
            if ($topic['status']==2) {
                parent::$html .= "
                                <span class='comment read'>
                                    ".$topic['topic']."
                                </span>
                ";
            }
        }
        parent::$html .= "
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_add_assistants($path, $meeting, $workers, $assistants) {
        parent::$html .= "
                <div class='form-action'>
                    <form method='POST' id='form_add_assistant' action='$path/assistants' autocomplete='off'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Listar asistentes
                        </span>

                        <input type='hidden' name='meeting_id' value='".$meeting['meeting_id']."' />

                        <fieldset>
                            <legend>Resumen</legend>

                            <br /><label>Fecha</label>
                            <input type='date' value='".$meeting['meeting_date']."' disabled />

                            <br /><label>Convoc&oacute;</label>
                            <input type='text' size='50' value='".$meeting['name']."' disabled />

                            <br /><label>&Aacute;rea</label>
                            <input type='text' size='50' value='".$meeting['department_name']."' disabled />

                            <br /><label>Descripci&oacute;n</label>
                            <input type='text' size='50' value='".$meeting['meeting_description']."' disabled />

                            <br /><label>Asistentes</label>
                            <span style='display:inline-block; max-width:50%; vertical-align:top; margin-top:0.75em;'>
                                <span class='select search' id='assistants'>
                                    <div class='select-title'>
                                        <input type='hidden' id='assistant_id' name='assistant_id' value='' />
                                        <input id='assistant_id_visible' name='assistant_name' type='text' size='50' placeholder='Seleccione trabajador asistente...' />
                                    </div>
                                    <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                        <span class='assistant_ids' data-value='".$worker['user_data_id']."'>[".$worker['document_type']." ".$worker['document_number']."]<br/>".$worker['name']."</span>
            ";
        }
        parent::$html .= "
                                    </div>
                                </span>
                            <br/>

        ";
        if ($assistants!=null) {
            foreach ($assistants as $assistant) {
                parent::$html .= "
                            <span class='item big' style='max-width:25em; font-size:1em; margin:0.2em; padding:0.1em 0.5em;'>
                                <button name='delete' value='".$assistant['assistant_id']."' title='Clear filter'><i class='fas fa-times-circle' style='font-size:1em;'></i></button>
                                ".$assistant['assistant_name']."
                            </span>
                ";
            }
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Orden del d&iacute;a</legend>
                            <textarea placeholder='Orden del d&iacute;a...' rows='25' cols='75' disabled>".$meeting['topics']."</textarea>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_add_assigned_tasks($path, $meeting, $task, $assigned_tasks, $departments, $workers) {
        parent::$html .= "
                <div class='form-action'>
                    <form method='POST' id='form_add_assigned_task' action='$path/tasks'>
                        <span class='form-title'>
                            <a class='back' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                            Listar tareas asignadas
                        </span>

                        <fieldset style='width:calc(35% - 10px);'>
        ";
        if ($task!=null) {
            parent::$html .= "
                            <legend>Actualizar tarea</legend>
                            <input type='hidden' name=task_id' value='".$task['task_id']."' />
            ";
        }
        else {
            parent::$html .= "
                            <legend>Nueva tarea</legend>
            ";
        }
        parent::$html .= "
        ";
        if ($meeting!=null) {
            parent::$html .= "
                            <br /><label class='small'>Reuni&oacute;n</label>
                            <input type='hidden' name='meeting_id' value='".$meeting['meeting_id']."' />
                            <input type='text' size='40' value='".$meeting['meeting_id']." - [".$meeting['meeting_date']."] ".$meeting['meeting_description']."' disabled />
            ";
        }
        parent::$html .= "
                            <br /><label class='small'>Fecha inicio</label>
                            <input type='date' name='start_date'value='".($task!=null ? $task[''] : date('Y-m-d'))."'  />

                            <br /><label class='small'>Tiempo est.</label>
                            <input type='number' name='estimated_time' min='0' max='999' value='".($task!=null ? $task['estimated_time'] : 0)."' />
                            <select name='units'>
                                ".($task!=null ? "<option>".$task['estimated_time']."</option>" : '')."'
                                <option selected>Sin definir</option>
                                <option>Minuto(s)</option>
                                <option>Hora(s)</option>
                                <option>D&iacute;a(s)</option>
                                <option>Semana(s)</option>
                                <option>Mes(es)</option>
                            </select>

                            <br /><label class='small'>Descripci&oacute;n</label>
                            <input type='text' name='task_description' size='35' value='".($task!=null ? $task['task_description'] : '')."' />

                            <br /><label class='small'>Asignado a</label>
                            <span class='select search' id='workers'>
                                <div class='select-title'>
                                    <input type='hidden' id='worker_id' name='worker_id' value='".($task!=null ? $task['user_data_id'] : '')."' />
                                    <input id='worker_id_visible' name='worker_name' type='text' size='35' placeholder='Seleccione trabajador...' value='".($task!=null ? "adasdas" : '')."' autocomplete='off' />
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

                            <br /><label class='small'>Observaciones</label>
                            <textarea name ='observations' placeholder='Observaciones...' cols='30'>".($task!=null ? $task['observations'] : '')."</textarea>

                            <br /><label class='small'>Calificaci&oacute;n</label>
                            <input type='number' name='score' min='0' max='100' value='".($task!=null ? $task['score'] : 0)."' />

                            <br /><label class='small'>Prioridad</label>
                            <input type='number' name='priority' min='1' max='10' value='".($task!=null ? $task['priority'] : 5)."' />

                            <span class='actions'>
        ";
        if ($task!=null) {
            parent::$html .= "
                                <button name='action' value='UPDATE' title='Actualizar'><i class='fas fa-redo button update'></i></button>
            ";
        }
        else {
            parent::$html .= "
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
            ";
        }
        parent::$html .= "
                            </span>
                        </fieldset>

                        <fieldset style='width:calc(65% - 10px);'>
                            <legend>Tareas asignadas</legend>
                            <div>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>Fecha<br/>Tiempo est.</th>
                                            <th>Responsable<br/>&Aacute;rea</th>
                                            <th>Descripci&oacute;n<br/>Observaciones</th>
                                            <th>Prio<br/>Puntaje</th>
                                        </tr>
                                    </thead>

                                    <tbody>
        ";
        if ($assigned_tasks!=null && count($assigned_tasks)>0) {
            foreach ($assigned_tasks as $task) {
                parent::$html .= "
                                        <tr class='".$task['class']."'>
                                            <td style='text-align:center;'><h1 class='status ".$task['class']."' title='".$task['title']."'><i class='fas ".$task['icon']."'></i></h1></td>
                                            <td>".$task['start_date']."<br/>".$task['estimated_time']." ".$task['units']."</td>
                                            <td>".$task['assigned_to']."<br/>".$task['department_name']."</td>
                                            <td>
                                                <span title='".$task['task_description']."'>".$task['task_description']."</span>
                                                <br/>
                                                <span title='".$task['observations']."'>".$task['observations']."</span>
                                            </td>
                                            <td>
                                                <form method='POST' action='$path/priority'>
                                                    <input type='hidden' name='task_id' value='".$task['task_id']."' />
                                                    <input type='number' name='priority' min='1' max='10' value='".$task['priority']."' />
                                                    <button><i class='fas fa-save action table plus'></i></button>
                                                </form>
                                                <br/>
                                                <form method='POST' action='$path/score'>
                                                    <input type='hidden' name='task_id' value='".$task['task_id']."' />
                                                    <input type='number' name='score' min='0' max='100' value='".$task['score']."' />
                                                    <button><i class='fas fa-save action table plus'></i></button>
                                                </form>
                                            </td>
                                            <td>
                                                <a href='$path/tasks/".($meeting!=null ? $meeting['meeting_id'] : "")."/edit/".$task['task_id']."'><i class='fas fa-edit action table edit'></i></a>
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
                            </div>
                        </fieldset>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
        /*parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='date_ini' value='".$filter['date_ini']."' />
                        <input type='date' name='date_end' value='".$filter['date_end']."' />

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
        ";*/
    }

    public static function list_meetings($path, $meetings, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/meetings');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_meetings.html',
            [
                'path' => $path,
                'meetings' => $meetings,
                'actions' => $actions
            ]
        );
        /*parent::$html .= "
                <div class='content'>
                    <table class='data'>
                        <thead>
                            <tr>
                                <th></th>
                                <th>Report&oacute;</th>
                                <th>Fecha - Lugar<br/>Convoc&oacute;</th>
                                <th>&Aacute;rea<br/>Descripci&oacute;n</th>
                                <th>Orden del d&iacute;a</th>
                                <th>Asistentes</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
        ";
        if ($meetings!=null && count($meetings)>0) {
            foreach ($meetings as $meeting) {
                parent::$html .= "
                            <tr class='".$meeting['class']."'>
                                <td style='text-align:center;'><h1 class='status ".$meeting['class']."' title='".$meeting['title']."'><i class='fas ".$meeting['icon']."'></i></h1></td>
                                <td class='users'>
                                    <span title='Ingresado: ".$meeting['creation_date']."'>".$meeting['created_by']."</span>
                                </td>
                                <td>".$meeting['meeting_date']." <em>".substr(strval($meeting['start_hour']), 0, 5)."</em> - ".$meeting['placement']."<br/>".$meeting['called_by']."</td>
                                <td>".$meeting['department_name']."<br />".$meeting['meeting_description']."</td>
                                <td><span title='".$meeting['topics']."'>".implode('<br/>', explode('\n', $meeting['topics']))."</span></td>
                                <td></td>
                                <td class='actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($meeting['status'], $action['if_status']) && $action['type']=='table') {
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
        ";*/
    }
}
?>