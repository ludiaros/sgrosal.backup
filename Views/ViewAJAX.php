<?php
error_reporting(-1);

class RequestsViews {

    private $html;

    public function __construct() {

        $html = "";
    }

    public function add($html) {
        $this->html .= $html;
    }

    public function output($return=false) {

        if ($return) {
            return $this->html;
        }
        else {
            echo $this->html;
        }
    }

    public function open_container($title) {
        $this->html .= "
            <h1>$title</h1>
        ";
    }

    public function close_container() {
        $this->html .= "
        ";
    }

    public function form_add_request($path, $cashboxes, $movement_types) {
        $this->html .= "
                <div id='form_add_request' class='centered-content block'>
                    <form method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Abrir solicitud
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <label>Fecha de solicitud</label>
                        <input type='text' name='time_of_request' size='22' readonly='readonly' value='".date('Y-m-d H:i:s')."' />

                        <label>Motivo de la solicitud <span class='obligatory'>(*)</span></label>
                        <select name='movement_type_id'>
        ";
        if ($movement_types!=null && count($movement_types)>0) {
            foreach ($movement_types as $movement_type) {
                $this->html .= "
                            <option value='".$movement_type['movement_type_id']."'>".$movement_type['movement_type_description']."</option>
                ";
            }
        }
        $this->html .= "
                        </select>
                        <br/>
                        <input type='text' name='justification' size='75' placeholder='Explique detalladamente el motivo de la solicitud' />

                        <label>Desde caja <span class='obligatory'>(*)</span></label>
                        <select name='cashbox_id'>
        ";
        if ($cashboxes!=null && count($cashboxes)>0) {
            foreach ($cashboxes as $cashbox) {
                $this->html .= "
                            <option value='".$cashbox['cashbox_id']."'>".$cashbox['cashbox_name']." ($ ".number_format($cashbox['balance'], 0, ',', '.').")</option>
                ";
            }
        }
        $this->html .= "
                        </select>

                        <label>Cantidad solicitada <span class='obligatory'>(*)</span></label>
                        <input type='number' name='quantity_requested' min='0' value='0' />

                        <span class='actions'>
                            <button name='action' value='CREATE' title='Abrir'><i class='fas fa-plus button create'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_view_request($path, $data) {
        $this->html .= "
                <div id='form_add_request' class='centered-content block'>
                    <form method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos de solicitud
                        </span>

                        <label>Fecha de solicitud</label>
                        <input type='text' name='time_of_request' size='22' readonly='readonly' value='".$data['time_of_request']."' />

                        <label>Fecha de aprobación</label>
                        <input type='text' name='time_of_approving' size='22' readonly='readonly' value='".date('Y-m-d H:i:s')."' />

                        <label>Solicitó</label>
                        <input type='text' name='collector_name' size='50' readonly='readonly' value='".$data['requested_by_name']."' />

                        <label>Aprobó</label>
                        <input type='text' name='collector_name' size='50' readonly='readonly' value='".$data['approved_by_name']."' />

                        <label>Caja</label>
                        <input type='hidden' name='cashbox_id' value='".$data['cashbox_id']."' />
                        <input type='text' name='cashbox_name' size='50' readonly='readonly' value='".$data['cashbox_name']."' />

                        <label>Motivo de la solicitud</label>
                        <input type='text' name='justification' size='75' readonly='readonly' value='".$data['movement_type_description']."' />
                        <br/>
                        <input type='text' name='justification' size='75' readonly='readonly' value='".$data['justification']."' />

                        <label>Cantidad solicitada</label>
                        <input type='number' name='quantity_requested' readonly='readonly' min='0' value='".$data['quantity_requested']."' />

                        <label>Cantidad aprobada</label>
                        <input type='number' name='quantity_approved' readonly='readonly' min='0' value='".$data['quantity_approved']."' />

                        <label>Observaciones</label>
                        <input type='text' name='observations' size='75' readonly='readonly' value='".$data['observations']."'  />
                    </form>
                </div>
        ";
    }

    public function form_approve_request($path, $data) {
        $this->html .= "
                <div id='form_add_request' class='centered-content block'>
                    <form method='POST' action='$path/approve'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Aprobar solicitud
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='request_id' value='".$data['request_id']."' />

                        <label>Fecha de solicitud</label>
                        <input type='text' name='time_of_request' size='22' readonly='readonly' value='".$data['time_of_request']."' />

                        <label>Fecha de aprobación</label>
                        <input type='text' name='time_of_approving' size='22' readonly='readonly' value='".date('Y-m-d H:i:s')."' />

                        <label>Solicitó</label>
                        <input type='hidden' name='requested_by' value='".$data['requested_by']."' />
                        <input type='text' name='requested_by_name' size='50' readonly='readonly' value='".$data['requested_by_name']."' />

                        <label>Caja</label>
                        <input type='hidden' name='cashbox_id' value='".$data['cashbox_id']."' />
                        <input type='text' name='cashbox_name' size='50' readonly='readonly' value='".$data['cashbox_name']."' />

                        <label>Motivo de la solicitud</label>
                        <input type='hidden' name='movement_type_id' value='".$data['movement_type_id']."' />
                        <input type='text' name='movement_type_name' size='75' readonly='readonly' value='".$data['movement_type_description']."' />
                        <br/>
                        <input type='text' name='justification' size='75' readonly='readonly' value='".$data['justification']."' />

                        <label>Cantidad solicitada</label>
                        <input type='text' name='quantity_requested' size='20' readonly='readonly' value='$ ".number_format($data['quantity_requested'], 0, ',', '.')."' />

                        <label>Cantidad aprobada <span class='obligatory'>(*)</span></label>
                        <input type='number' name='quantity_approved' min='0' value='".$data['quantity_requested']."' />

                        <label>Observaciones <span class='obligatory'>(*)</span></label>
                        <input type='text' name='observations' size='75' value='' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Abrir'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_reject_request($path, $data) {
        $this->html .= "
                <div id='form_add_request' class='centered-content block'>
                    <form method='POST' action='$path/reject'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Rechazar solicitud
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='request_id' value='".$data['request_id']."' />

                        <label>Fecha de solicitud</label>
                        <input type='text' name='time_of_request' size='22' readonly='readonly' value='".$data['time_of_request']."' />

                        <label>Fecha de aprobación</label>
                        <input type='text' name='time_of_approving' size='22' readonly='readonly' value='".date('Y-m-d H:i:s')."' />

                        <label>Solicitó</label>
                        <input type='text' name='collector_name' size='50' readonly='readonly' value='".$data['requested_by_name']."' />

                        <label>Caja</label>
                        <input type='hidden' name='cashbox_id' value='".$data['cashbox_id']."' />
                        <input type='text' name='cashbox_name' size='50' readonly='readonly' value='".$data['cashbox_name']."' />

                        <label>Motivo de la solicitud</label>
                        <input type='text' name='movement_type_name' size='75' readonly='readonly' value='".$data['movement_type_description']."' /><br/>
                        <input type='text' name='justification' size='75' readonly='readonly' value='".$data['justification']."' />

                        <label>Cantidad solicitada</label>
                        <input type='text' name='quantity_requested' size='20' readonly='readonly' value='$ ".number_format($data['quantity_requested'], 0, ',', '.')."' />

                        <label>Observaciones <span class='obligatory'>(*)</span></label>
                        <input type='text' name='observations' size='75' value='' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Abrir'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_filter($path, $filter) {
        $options = array('*'=>'-Cualquier estado-', '6'=>'Pendiente', '7'=>'Cancelada', '8'=>'Rechazada', '9'=>'Aprobada');
        $this->html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='text' size='25' id='dashboard' name='keyword' placeholder='Search...' value='".$filter['keyword']."' />
                        <select name='status'>
        ";
        foreach ($options as $value=>$text) {
            if ($value == $filter['status']) {
                $this->html .= "
                            <option value='$value' selected='selected'>$text</option>
                ";
            }
            else {
                $this->html .= "
                            <option value='$value'>$text</option>
                ";
            }
        }
        $this->html .= "
                        </select>

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_actions($path, $actions) {
        $this->html .= "
                <div class='left-aligned'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='global') {
                $this->html .= "
                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                    </a>
                ";
            }
        }
        $this->html .= "
                </div>
        ";
    }

    public function list_requests($requests, $path, $actions) {
        $this->html .= "
                <div class='card-list sortable'>
        ";
        if ($requests != null) {
            foreach ($requests as $request) {
                $this->html .= "
                    <div class='card'>
                        <span class='card-title'>
                            <h1 class='status ".$request['class']."' title='".$request['title']."'><i class='fas ".$request['icon']."'></i> ".$request['time_of_request']."</h1>
                            <i class='fas fa-credit-card'></i> ".$request['cashbox_name']."<br/>
                ";
                if ($request['role_name']=='root') {
                    $this->html .= "
                            <i class='fas fa-unlock-alt'></i>
                    ";
                }
                if ($request['role_name']=='associate') {
                    $this->html .= "
                            <i class='fas fa-briefcase'></i>
                    ";
                }
                if ($request['role_name']=='collector') {
                    $this->html .= "
                            <i class='fas fa-motorcycle'></i>
                    ";
                }

                $this->html .= "
                             ".$request['requested_by_name']."
                        </span>

                        <span class='card-line'>Revisado: ".$request['time_of_approving']."</span>
                        <span class='card-line'>Solicitado: $ ".number_format($request['quantity_requested'], 0, ',', '.')."</span>
                        <span class='card-line'>Aprobado: $ ".number_format($request['quantity_approved'], 0, ',', '.')."</span>
                        <span class='card-line'>Revisó: ".$request['approved_by_name']."</span>
                ";

                $this->html .= "
                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($request['status'], $action['if_status']) && $action['type']=='card') {
                        $this->html .= "
                            <a href='".eval($action['action_path'])."'>
                                <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                            </a>
                        ";
                    }
                }
                $this->html .= "
                        </span>
                    </div>
                ";
            }
        }
        $this->html .= "
                </div>
        ";
    }

    public function form_pagination($path) {
        $this->html .= "
            <div class='footer'>
                <span>
                    <a href=''><i class='fas fa-chevron-left'></i></a>
                    <a href=''>1</a>
                    <a href=''>2</a>
                    <a href=''>3</a>
                    <a href=''>4</a>
                    <a href=''><i class='fas fa-chevron-right'></i></a>
                    Mostrar
                    <select>
                        <option>9</option>
                        <option>12</option>
                        <option>15</option>
                    </select>
                </span>
            </div>
        ";
    }
}
?>