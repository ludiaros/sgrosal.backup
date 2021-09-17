<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class ReferralsViews extends View {

    public static function form_view_referral($path, $referral) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_referral' method='POST' action='$path/view'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver datos del usuario
                        </span>

                        <fieldset>
                            <legend>Datos personales</legend>
        ";

        if ($referral['photo']!="") {
            parent::$html .= "
                            <br /><img class='photo' alt='FOTO' src='../../".$referral['photo']."' />
            ";
        }

        parent::$html .= "
                            <span class='data'>
                                <i class='fas fa-id-card label'></i> ".$referral['document_type']." ".$referral['document_number']." - ".$referral['name']."
                                <br/>
                                <i class='fas fa-phone label'></i> ".$referral['phones']."
                                <br/>
                                <i class='fas fa-at label'></i> ".$referral['email']."
                            </span>
                        </fieldset>

                        <fieldset>
                            <legend>Anotaciones</legend>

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
                            <table class='data small'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCIÓN</th>
                                    <th>SECC.</th>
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
                                        <td class='outcome'>".$referral_items[4]." / ".$referral_items[3]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[4]." / ".$referral_items[3]."</td>
                        ";
                    }
                    if ($referral_items[5]>0) {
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