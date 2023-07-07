<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ReferralsViews extends View {

    public static function form_load_referrals($path, $root, $filter, $colors, $referrals) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_load_referrals.html',
            [
                'path' => $path,
                'root' => $root,
                'filter' => $filter,
                'colors' => $colors,
                'referrals' => $referrals
            ]
        );
        /*parent::$html .= "
                <div class='form-action'>
                    <form style='height:100%;' id='form_view_referral' method='POST' action='$path/upload'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Sincronizar remisiones
                        </span>
                        <label>Fecha de despacho</label>
                        <input type='date' name='dispatch_date' min='".date('Y-m-d')."' value='".date('Y-m-d')."' />

                        <div style='height:calc(100% - 125px); overflow:auto;'>
                            <table class='data'>
                                <thead>
                                    <tr>
                                        <th class='centered'><input id='check_all' type='checkbox' checked/></th>
                                        <th class='quantity'>Remisi&oacute;n</th>
                                        <th class='quantity'>C.V.</th>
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
                                        <td class='quantity'>".$referral['zone_id']."</td>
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
        ";*/
    }

    public static function form_list_comments($path, $comments) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_referral' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Ver historial de observaciones
                        </span>

                        <div style='height:35em; overflow-y:auto;'>
                            <table class='data'>
                                <thead>
                                    <th></th>
                                    <th>Fecha</th>
                                    <th>ID - Zona<br/>Cliente</th>
                                    <th>Jefe de turno<br/>Veh&iacute;culo</th>
                                    <th>Responsable</th>
                                    <th class='quantity'>Mensajes</th>
                                </thead>

                                <tbody>
                ";
                if ($comments!=null) {
                    $i=0;
                    foreach ($comments as $referral) {
                        $i++;
                        parent::$html .= "
                                    <tr class='status ".$referral['class']."'>
                                        <td>$i</td>
                                        <td>".$referral['referral_date']."</td>
                                        <td>".$referral['referral_id']." - ".$referral['zone_id']."<br/>".$referral['client_name']."</td>
                                        <td>".$referral['worker_name']."<br/>".$referral['plate']." - ".$referral['driver']."</td>
                                        <td><span class='observations big' title='".$referral['responsible']."'>".$referral['responsible']."</span></td>
                                        <td class='quantity'>
                                            <a href='$path/edit/".$referral['referral_id']."/".$referral['zone_id']."'>
                                                [ ".$referral['messages']." ]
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
                    </form>
                </div>
        ";
    }

    public static function form_add_item($path, $referral, $products) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_add_item' method='POST' action='$path/add'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Agregar item
                        </span>

                        <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                        <input type='hidden' name='referral_id' value='".$referral['referral_id']."' />
                        <input type='hidden' name='zone_id' value='".$referral['zone_id']."' />

                        <br /><label class='small'>Producto</label>
                        <span class='select search' id='products'>
                            <div class='select-title'>
                                <input type='hidden' id='product_id' name='product_id' />
                                <input id='product_id_visible' type='text' size='50' placeholder='Seleccione producto...' autocomplete='off' required />
                            </div>

                            <div class='select-content'>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                <span class='product_ids' data-value='".$product['product_id']."' data-visible='".$product['product_description']."'>
                                    <span>".$product['product_id']."</span>
                                    <br/>
                                    <span style='width:22.5em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>".$product['product_description']."</span>
                                </span>
            ";
        }
        parent::$html .= "
                            </div>
                        </span>

                        <br /><label class='small'>Cantidad</label>
                        <input type='number' name='quantity' step='0.1' value='1' />

                        <br /><label class='small'>Detalles</label>
                        <input type='text' name='details' size='50' placeholder='Detalles...' />

                        <span class='actions'>
                            <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_edit_referral($path, $user_id, $role, $referral, $workers, $comments) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_edit_referral' method='POST' action='$path/edit'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Editar remisi&oacute;n
                        </span>

                        <fieldset class='width65'>
                            <legend>Remisi&oacute;n</legend>

                            <br/><label>ID Remisi&oacute;n</label>
                            <input type='number' name='referral_id' min='1' max='999999' value='".$referral['referral_id']."' readonly />
                            <input type='text' name='zone_id' size='6' value='".$referral['zone_id']."' readonly />
                            <input type='text' size='20' value='".$referral['zone_name']."' readonly />

                            <br/><label>Fecha</label>
                            <input type='text' size='15' value='".$referral['creation_date']."' readonly />

                            <br/><label>Cliente</label>
                            <input type='text' size='75' value='".$referral['client_name']."' readonly />

                            <br/><label>Ruta [Veh&iacute;culo]</label>
                            <input type='text' size='75' value='".$referral['route_id']." - ".$referral['route_name']." [".$referral['plate']." - ".$referral['driver']."]' readonly />

                            <br/><label>Jefe de turno</label>
                            <input type='text' size='75' value='".$referral['worker_name']."' readonly />

                            <br/><label>Productos</label>
                            <div style='height:17.25em; overflow-y:scroll;'>
                                <table class='data' id='referral-items'>
                                    <thead>
                                        <th>COD.</th>
                                        <th>DESCRIPCI&Oacute;N</th>
                                        <th>SECC.</th>
                                        <th class='quantity'>Ext.</th>
                                        <th class='quantity'>Prep.</th>
                                        <th class='quantity'>Valor</th>
                                    </thead>

                                    <tbody>
                ";
                foreach (explode('!', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                        <tr>
                                            <td>".$referral_items[0]."</td>
                                            <td title='".$referral_items[1]."\n".($referral_items[3]!="" ? "&lt;".$referral_items[3]."&gt;": "")."'>
                    ";
                    if (isset($referral_items[9]) && $referral_items[9]=='21') {
                        parent::$html .= "
                                                <span class='description long enabled'>
                        ";
                    }
                    if (isset($referral_items[9]) && $referral_items[9]=='20') {
                        parent::$html .= "
                                                <span class='description long disabled'>
                        ";
                    }
                    parent::$html .= "
                                                    ".$referral_items[1]."
                                                </span>
                    ";
                    if ($referral_items[3]!="") {
                        parent::$html .= "
                                                <br/>
                                                <span class='details long'>&lt;<em>".$referral_items[3]."</em>&gt;</span>
                        ";
                    }
                    parent::$html .= "
                                            </td>
                                            <td>".$referral_items[2]."</td>
                    ";
                    if ($referral_items[5]<$referral_items[4]) {
                        parent::$html .= "
                                            <td class='outcome'>".$referral_items[5]." <i class='fas fa-circle-info copy' title='".$workers[$referral_items[0]]."'></i></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <td class='income'>".$referral_items[5]." <i class='fas fa-circle-info copy' title='".$workers[$referral_items[0]]."'></i></td>
                        ";
                    }
                    if ($referral_items[6]<$referral_items[4]) {
                        parent::$html .= "
                                            <td class='outcome'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                            <td class='income'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    parent::$html .= "
                                            <td class='quantity'>$ ".number_format($referral_items[8], 0, ',', '.')."</td>
                    ";
                    /*if ($referral_items[7]>0) {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-check-circle status enabled'></i></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-times-circle status disabled'></i></td>
                        ";
                    }*/
                    parent::$html .= "
                                        </tr>
                    ";
                }
                parent::$html .= "
                                    </tbody>
                                </table>
                            </div>
                        </fieldset>

                        <fieldset class='width35'>
                            <legend>Comentarios</legend>
                ";
                parent::$html .= "
                            <div id='add-comment'>
                                <input type='text' name='comment' size='40' placeholder='Comentario...' />
                                <button name='action' value='SEND' title='Enviar'><i class='fas fa-paper-plane button send'></i></button>
                                <button name='action' value='UNDO' title='Deshacer &uacute;ltimo comentario'><i class='fas fa-rotate-left button cancel'></i></button>
                            </div>
                ";
                if ($comments!=null && $comments[count($comments)-1]['status']>2) {
                    if ($role=='AD01' || $role=='AX01' || $role=='devel') {
                        parent::$html .= "
                            <input type='hidden' name='responsible' size='40' placeholder='Responsable...' />
                            &nbsp;
                            <button name='action' value='END' title=''><i class='fas fa-stop button end inactive'></i></button>
                        ";
                    }
                }
                parent::$html .= "
                            <hr/>
                            <div style='height:27.85em; overflow-y:scroll;'>
                ";
                if ($comments!=null) {
                    foreach ($comments as $comment) {
                        $marks = "";
                        $users = [];
                        if ($comment['views']!="") {
                            $views = explode(';', $comment['views']);
                            foreach ($views as $view) {
                                $view = explode('|', $view);
                                $marks .= $view[0].": ".$view[2]."\n";
                                $users[] = $view[1];
                            }
                        }
                        parent::$html .= "
                                <span ".(in_array($user_id, $users) ? "" : "id='new'")." class='comment ".(in_array($user_id, $users) ? "read" : "unread")." ".($comment['user_id']==$user_id ? "own" : "")."'>
                                    <em class='writer ".($comment['status']==4 ? "deleted" : "")."'><i class='fas fa-circle-info' title='$marks'></i> <b>".substr($comment['creation_date'], 0, 16)." ".$comment['username']."</b></em>
                                    <br/>
                                    ".($comment['status']<4 ? $comment['comment'] : "")."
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

    public static function form_delete_referral($path, $referral) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_referral' method='POST' action='$path/delete'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Borrar remisi&oacute;n
                        </span>

                        <br/><label>ID Remisi&oacute;n</label>
                        <input type='number' name='referral_id' min='1' max='999999' value='".$referral['referral_id']."' readonly />
                        <input type='text' name='zone_id' size='6' value='".$referral['zone_id']."' readonly />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$referral['creation_date']."' readonly />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$referral['client_name']."' readonly />

                        <br/><label>Productos</label>
                        <div style='max-height:480px; overflow:auto;' >
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCI&Oacute;N</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Ext.</th>
                                    <th class='quantity'>Prep.</th>
                                    <th class='quantity'>Valor</th>
                                </thead>

                                <tbody>
                ";
                foreach (explode('!', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                    <tr>
                                        <td>".$referral_items[0]."</td>
                                        <td title='".$referral_items[1]."'>
                    ";
                    if (isset($referral_items[9]) && $referral_items[9]=='21') {
                        parent::$html .= "
                                            <span class='enabled'>
                        ";
                    }
                    if (isset($referral_items[9]) && $referral_items[9]=='20') {
                        parent::$html .= "
                                            <span class='disabled'>
                        ";
                    }
                    parent::$html .= "
                                            ".$referral_items[1]."
                    ";
                    if ($referral_items[3]!="") {
                        parent::$html .= "
                                            <br/>(".$referral_items[3].")
                        ";
                    }
                    parent::$html .= "
                                            </span>
                                        </td>
                                        <td>".$referral_items[2]."</td>
                    ";
                    if ($referral_items[5]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[5]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[5]."</td>
                        ";
                    }
                    if ($referral_items[6]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    parent::$html .= "
                                        <td class='quantity'>$ ".number_format($referral_items[8], 0, ',', '.')."</td>
                    ";
                    /*if ($referral_items[7]>0) {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-check-circle status enabled'></i></td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='centered'><i class='fas fa-times-circle status disabled'></i></td>
                        ";
                    }*/
                    parent::$html .= "
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='DELETE' title='Borrar remisi&oacute;n'><i class='fas fa-trash button delete'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $totals, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'totals' => $totals,
                'filter' => $filter
            ]
        );
        /*parent::$html .= "
                <div class='form-filter' style='display:flex; float:left; clear:none;'>
                    Total d&iacute;a:&nbsp;
        ";
        if ($totals['value_ready']<$totals['value_requested']) {
            parent::$html .= "
                    [<span style='color:#800000; font-weight:bold;'>".number_format($totals['ready'], 0, ',', '.')."</span>
                    &nbsp;de&nbsp;
                    <span style='font-weight:bold;'>".number_format($totals['quantity'], 0, ',', '.')."</span>
                    ]&nbsp;&nbsp;
                    <span style='color:#800000; font-weight:bold;'>$ ".number_format($totals['value_ready'], 0, ',', '.')."</span>
                    &nbsp;de&nbsp;
                    <span style='font-weight:bold;'>$ ".number_format($totals['value_requested'], 0, ',', '.')."</span>
            ";
        }
        else {
            parent::$html .= "
                    [<span style='color:#008000; font-weight:bold;'>".number_format($totals['ready'], 0, ',', '.')."</span>
                    &nbsp;de&nbsp;
                    <span style='font-weight:bold;'>".number_format($totals['quantity'], 0, ',', '.')."</span>
                    ]&nbsp;&nbsp;
                    <span style='color:#008000; font-weight:bold;'>$ ".number_format($totals['value_ready'], 0, ',', '.')."</span>
                    &nbsp;de&nbsp;
                    <span style='font-weight:bold;'>$ ".number_format($totals['value_requested'], 0, ',', '.')."</span>
            ";
        }
        parent::$html .= "
                </div>

                <div class='form-filter' style='clear:none;'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='referral_date_ini' value='".$filter['referral_date_ini']."' />
                        <input type='date' name='referral_date_end' value='".$filter['referral_date_end']."' />
                        <input type='text' size='25' name='client' placeholder='Remisi&oacute;n / cliente...' value='".$filter['client']."' />
                        <input type='text' size='10' name='zone' placeholder='Zona...' value='".$filter['zone']."' />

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
        ";*/
    }

    public static function list_referrals($path, $referrals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_referrals.html',
            [
                'path' => $path,
                'referrals' => $referrals,
                'actions' => $actions
            ]
        );
        /*parent::$html .= "
                <div class='card-list'>
        ";
        if ($referrals != null) {
            foreach ($referrals as $referral) {
                parent::$html .= "
                    <div class='card big'>
                        <span class='card-title'>
                            <h1 class='status ".$referral['class']."' title='".$referral['title']."'><i class='fas ".$referral['icon']."'></i> ".$referral['referral_id']." - ".$referral['client_name']."</h1>
                            <i class='fas fa-file-excel'></i> ".$referral['filename']." [".$referral['creation_date']."]<br/>
                            <!--<i class='fas fa-route'></i> ".$referral['zone_name']." [".$referral['route_order']."]<br/>-->
                            <i class='fas fa-dollar-sign'></i> $ ".number_format($referral['value_ready'], 0, ',', '.')." de $ ".number_format($referral['value_total'], 0, ',', '.')."
                        </span>

                        <span class='card-table'>
                            <table class='data small' id='referral-items'>
                                <thead>
                                    <th>Cod.</th>
                                    <th>Descripci&oacute;n</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Valor</th>
                                    <th class='quantity'>Ext.</th>
                                    <th class='quantity'>Prep.</th>
                                </thead>

                                <tbody>
                ";
                if ($referral['items']!='') {
                    foreach (explode('!', $referral['items']) as $item) {
                        $referral_items = explode('|', $item);
                        parent::$html .= "
                                    <tr>
                                        <td><span class='id'>".$referral_items[0]."</span></td>
                                        <td title='".$referral_items[1]."\n".($referral_items[3]!="" ? "&lt;".$referral_items[3]."&gt;": "")."'>
                                            <span class='description'>

                        ";
                        if ($referral_items[9]=='21') {
                            if ($referral_items[6]==0) {
                                parent::$html .= "
                                                <span class='empty'>
                                ";
                            }
                            else if ($referral_items[4]!=$referral_items[6]) {
                                parent::$html .= "
                                                <span class='warning'>
                                ";
                            }
                            else {
                                parent::$html .= "
                                                <span class='enabled'>
                                ";
                            }
                        }
                        elseif ($referral_items[9]=='20') {
                            parent::$html .= "
                                                <span class='disabled'>
                            ";
                        }
                        else {
                            parent::$html .= "
                                                <span>
                            ";
                        }
                        parent::$html .= "
                                                        ".$referral_items[1]."
                                                </span>
                        ";
                        if ($referral_items[3]!="") {
                            parent::$html .= "
                                                &lt;<em>".$referral_items[3]."</em>&gt;
                            ";
                        }
                        parent::$html .= "
                                            </span>
                                        </td>
                                        <td>".$referral_items[2]."</td>
                                        <td class='quantity'>$ ".number_format($referral_items[8], 0, ',', '.')."</td>
                        ";
                        if ($referral_items[5]<$referral_items[4]) {
                            parent::$html .= "
                                        <td class='outcome'>".$referral_items[5]."</td>
                            ";
                        }
                        else {
                            parent::$html .= "
                                        <td class='income'>".$referral_items[5]."</td>
                            ";
                        }
                        if ($referral_items[6]<$referral_items[4]) {
                            parent::$html .= "
                                        <td class='outcome'>".$referral_items[6]." / ".$referral_items[4]."</td>
                            ";
                        }
                        else {
                            parent::$html .= "
                                        <td class='income'>".$referral_items[6]." / ".$referral_items[4]."</td>
                            ";
                        }
                        parent::$html .= "
                                    </tr>
                        ";
                    }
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
        ";*/
    }
}
?>
