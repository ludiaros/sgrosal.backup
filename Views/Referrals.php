<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ReferralsViews extends View {

    public static function form_load_referrals($path, $root, $referrals) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_referral' method='POST' action='$path/upload'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Sincronizar remisiones
                        </span>
                        <label>Fecha de despacho</label>
                        <input type='date' name='dispatch_date' min='".date('Y-m-d')."' value='".date('Y-m-d')."' />

                        <div style='max-height:480px; overflow:auto;' >
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                        <th class='quantity'>Remisión</th>
                                        <th class='quantity'>Fecha</th>
                                        <th class='quantity'>Nit</th>
                                        <th>Cliente</th>
                                        <th>Archivo</th>
                                    </tr>
                                </thead>
                                <tbody>
        ";
        if (count($referrals)>0) {
            foreach ($referrals as $referral) {
                parent::$html .= "
                                    <tr>
                                        <td class='centered'><input type='checkbox' name='referrals[]' value='".htmlentities(json_encode($referral))."' checked/></td>
                                        <td class='quantity'>".$referral['referral_id']."</td>
                                        <td class='quantity'>".$referral['sale_date']->format('Y-m-d')."</td>
                                        <td class='quantity'>".$referral['client_id']."</td>
                                        <td>".$referral['client_name']."</td>
                                        <td>".$referral['file']."</td>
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

    public static function form_delete_referral($path, $referral) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_referral' method='POST' action='$path/delete'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Borrar remisión
                        </span>

                        <br/><label>ID Remisión</label>
                        <input type='number' min='1' max='999999' name='referral_id' value='".$referral['referral_id']."' readonly />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$referral['creation_date']."' readonly />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$referral['client_name']."' readonly />

                        <br/><label>Posición en ruta</label>
                        <input type='text' size='20' value='".$referral['zone_name']."' readonly />
                        <input type='number' min='0' max='999' value='".$referral['route_order']."' readonly />
                        </span>

                        <br/><label>Productos</label>
                        <div style='max-height:480px; overflow:auto;' >
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Ext.</th>
                                    <th class='quantity'>Prep.</th>
                                    <th class='centerd'>Carg.</th>
                                </thead>

                                <tbody>
                ";
                foreach (explode(';', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                    <tr>
                                        <td>".$referral_items[0]."</td>
                                        <td><span class='small_resume' title='".$referral_items[1]."'>".$referral_items[1]."</span></td>
                                        <td>".$referral_items[2]."</td>
                    ";
                    if ($referral_items[4]<$referral_items[3]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[4]."</td>
                        ";
                    }
                    if ($referral_items[5]<$referral_items[3]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[5]." / ".$referral_items[3]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[5]." / ".$referral_items[3]."</td>
                        ";
                    }
                    if ($referral_items[6]>0) {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-check-circle status enabled'></i></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-times-circle status disabled'></i></td>
                        ";
                    }
                    parent::$html .= "
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='DELETE' title='Borrar remisión'><i class='fas fa-trash button delete'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='referral_date' value='".$filter['referral_date']."' />
                        <input type='text' size='25' name='client' placeholder='Remisión / cliente...' value='".$filter['client']."' />
                        <input type='text' size='25' name='zone' placeholder='Zona...' value='".$filter['zone']."' />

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

    public static function list_referrals($path, $referrals, $actions) {
        parent::$html .= "
                <div class='card-list'>
        ";
        if ($referrals != null) {
            foreach ($referrals as $referral) {
                parent::$html .= "
                    <div class='card big'>
                        <span class='card-title'>
                            <h1 class='status ".$referral['class']."' title='".$referral['title']."'><i class='fas ".$referral['icon']."'></i> ".$referral['referral_id']." [".$referral['creation_date']."]</h1>
                            <i class='fas fa-store'></i> ".$referral['client_name']."<br/>
                            <i class='fas fa-route'></i> ".$referral['zone_name']." [".$referral['route_order']."]
                        </span>

                        <span class='card-table'>
                            <table class='data small' id='referral_items'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Ext.</th>
                                    <th class='quantity'>Prep.</th>
                                    <th class='centerd'>Carg.</th>
                                </thead>

                                <tbody>
                ";
                foreach (explode(';', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                    <tr>
                                        <td>".$referral_items[0]."</td>
                                        <td><span class='small_resume' title='".$referral_items[1]."'>".$referral_items[1]."</span></td>
                                        <td>".$referral_items[2]."</td>
                    ";
                    if ($referral_items[4]<$referral_items[3]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[4]."</td>
                        ";
                    }
                    if ($referral_items[5]<$referral_items[3]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[5]." / ".$referral_items[3]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[5]." / ".$referral_items[3]."</td>
                        ";
                    }
                    if ($referral_items[6]>0) {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-check-circle status enabled'></i></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-times-circle status disabled'></i></td>
                        ";
                    }
                    parent::$html .= "
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </span>

                        <span class='card-actions'>
                ";
                foreach ($actions as $action) {
                    if (in_array($referral['status'], $action['if_status']) && $action['type']=='card') {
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