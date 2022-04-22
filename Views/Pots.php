<?php
if(!@include_once("Views/View.php")) {
    include_once("../Views/View.php");
}

class PotsViews extends View {

    public static function menu_steps($path, $actions, $current) {
        parent::$html .= "
                <div class='global-actions steps-menu'>
        ";
        $i=0;
        foreach ($actions as $index=>$action) {
            if ($action['type']=='step') {
                $i++;
                if ($action['action_title']==$current) {
                    parent::$html .= "
                        <a class='step selected' href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                            <i class='fas ".$action['action_icon']."'></i>
                            ".$action['action_title']."
                        </a>
                        <i class='fas fa-angles-right selected'></i>
                    ";
                }
                else {
                    parent::$html .= "
                        <a class='step' href='".eval($action['action_path'])."' title='".$action['action_title']."'>".$action['action_title']."</a>
                        <i class='fas fa-angles-right'></i>
                    ";
                }
            }
        }
        parent::$html .= "
                </div>
        ";
    }

    public static function form_filter($path, $filter) {
        parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='referral_date_ini' value='".$filter['referral_date_ini']."' />
                        <input type='date' name='referral_date_end' value='".$filter['referral_date_end']."' />
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function list_requests($path, $products, $requests, $actions) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_settings' method='POST' action='$path/requests'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Configurar labores
                        </span>

                        <fieldset id='job'>
                            <legend>Solicitar producto</legend>

                            <br /><label>Producto</label>
                            <span class='select search' id='products'>
                                <div class='select-title'>
                                    <input type='hidden' id='product_id' name='product_id' />
                                    <input id='product_id_visible' type='text' size='50' placeholder='Seleccione producto...' />
                                </div>

                                <div class='select-content'>
        ";
        foreach ($products as $product) {
            parent::$html .= "
                                    <div class='product_ids' value='".$product['product_id']."'>
                                        [".$product['product_id']."]
                                        <br/>
                                        ".$product['product_description']."
                                    </div>
            ";
        }
        parent::$html .= "
                                </div>
                            </span>

                            <br /><label>Cantidad</label>
                            <input type='number' name='quantity' min='1' max='999999' value='1' />

                            <br /><label>Observaciones</label>
                            <textarea name='observaciones' cols='50'></textarea>

                            <span class='actions'>
                                <button name='action' value='SAVE' title='Guardar cambios'><i class='fas fa-save button save'></i></button>
                            </span>
                        </fieldset>

                        <fieldset id='jobs'>
                            <legend>Pedidos</legend>
                            <div>
                                <table class='data small' id='referral_items'>
                                    <thead>
                                        <th>Fecha<br/>Solicitó</th>
                                        <th>C&oacute;digo<br/>Descripci&oacute;n</th>
                                        <th class='quantity'>Valor</th>
                                        <th class='quantity'>Prod.</th>
                                        <th class='quantity'>Comp.</th>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>
                                                2022-02-21 10:45:12
                                                <br/>
                                                YHON JAWER TABORDA SERNA
                                            </td>
                                            <td>
                                                <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                                    <a class='warning'>97220000000000<br/>JARDINERA 100x40x40 (detalles)</a>
                                                </span>
                                            </td>
                                            <td class='quantity'>$ 39.600</td>
                                            <td class='income'>2</td>
                                            <td class='outcome'>4 / 6</td>
                                        </tr>

                                        <tr>
                                            <td>
                                                2022-02-21 10:46:01
                                                <br/>
                                                YHON JAWER TABORDA SERNA
                                            </td>
                                            <td>
                                                <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                                    <a class='enabled'>1620000000000<br/>MATERA CUADRADA CEMENTO N.04 (78X37X26)</a>
                                                </span>
                                            </td>
                                            <td class='quantity'>$ 58.300</td>
                                            <td class='outcome'>0</td>
                                            <td class='income'>6 / 6</td>
                                        </tr>

                                        <tr>
                                            <td>
                                                2022-02-21 10:46:01
                                                <br/>
                                                YHON JAWER TABORDA SERNA
                                            </td>
                                            <td>
                                                <span style='width:20em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;'>
                                                    <a class='disabled'>1644000000000<br/>PAILA LISA  CEMENTO N.01</a>
                                                </span>
                                            </td>
                                            <td class='quantity'>$ 24.900</td>
                                            <td class='outcome'>0</td>
                                            <td class='outcome'>0 / 23</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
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

    public static function list_production_orders($path, $action, $filter, $workers, $workers_assigned, $actions) {
        parent::$html .= "
                <div class='card-list full-height'>
                    <div class='card complete pot-sections'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
                                <fieldset>
                                    <legend>Tipo</legend>
                                    <button class='section pots enabled' name='uncheck' value='JARD'><i class='fas fa-check-square'></i> Jardineras</button>
                                    <button class='section pots enabled' name='uncheck' value='BOMB'><i class='fas fa-check-square'></i> Bomboneras</button>
                                    <button class='section pots enabled' name='uncheck' value='PEDE'><i class='fas fa-check-square'></i> Pedestales</button>
                                    <button class='section pots enabled' name='uncheck' value='MATE'><i class='fas fa-check-square'></i> Materas</button>
                                </fieldset>
                            </form>

                            <!--
                            <form id='form_assign_worker' method='POST' action='$path/filter' autocomplete='off'>
                                <fieldset>
                                    <legend>Empleados asignados</legend>
                                    <span class='select workers' id='workers'>
                                        <div class='select-title'>
                                            <input type='hidden' id='worker_id' name='worker_id' />
                                            <input id='worker_id_visible' type='text' size='45' placeholder='Seleccione trabajador...' />
                                        </div>
                                        <div class='select-content'>
        ";
        foreach ($workers as $worker) {
            parent::$html .= "
                                            <option class='worker_ids' value='".$worker['user_data_id']."'>".$worker['name']."</option>
            ";
        }
        parent::$html .= "
                                        </div>
                                    </span>
                                    <button name='action' value='ADD' title='Filter'><i class='fas fa-plus action filter add'></i></button>
                                    <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                                    <br/>
        ";
        if ($workers_assigned!=null) {
            foreach ($workers_assigned as $worker) {
                parent::$html .= "
                                    <span class='item'>
                                        <button name='delete' value='".$worker['user_data_id']."' title='Clear filter'><i class='fas fa-times-circle'></i></button>
                                        ".$worker['name']."
                                    </span>
                ";
            }
        }
        parent::$html .= "
                                </fieldset>
                            </form>
                            -->
                        </span>

                        <span class='card-table pot-sections'>
                            <table class='data small' id='production-items'>
                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Producto<br/>(Detalles)</th>
                                        <th class='quantity'>Cant.</th>
                                        <th class='actions'>Asignado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>JARD</td>
                                        <td>JARDINERA MEDIA LUNA #3</td>
                                        <td class='quantity'>10</td>
                                        <td class='actions'>
                                            <form>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <button name='action' value='SAVE' title='Guardar'><i class='fas fa-save button save'></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>JARD</td>
                                        <td>JARDINERA 104X35X50</td>
                                        <td class='quantity'>10</td>
                                        <td class='actions'>
                                            <form>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button></div>
                                            </form>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>BOMB</td>
                                        <td>BOMBONERA CEMENTO N.1</td>
                                        <td class='quantity'>10</td>
                                        <td class='actions'>
                                            <form>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button></div>
                                            </form>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>PEDE</td>
                                        <td>PEDESTAL CEMENTO N.01 (59X30)</td>
                                        <td class='quantity'>10</td>
                                        <td class='actions'>
                                            <form>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search'></i></button></div>
                                            </form>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>MATE</td>
                                        <td>MATERA CUADRADA 80X40X40</td>
                                        <td class='quantity'>10</td>
                                        <td class='actions'>
                                            <form>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><span>AAAAAAAA BBBBBBBB CCCCCCCC DDDDDDDD</span><input type='number' min='0' max='99' value='0' /> de 2</div>
                                                <div><button name='action' value='SAVE' title='Filter shift'><i class='fas fa-save'></i></button></div>
                                            </form>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </span>
                        <span class='card-actions'>
        ";
        foreach ($actions as $action) {
            if (/*in_array($item['status'], $action['if_status']) && */$action['type']=='card') {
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
                    <div class='card complete extractions'>
                        <span class='card-table extractions'>
                            <table class='data small' id='extraction_tasks'>
                                <thead>
                                    <tr>
                                        <th>Sección<br/>Items</th>
                                        <th>Responsables</th>
                                        <th>Hora inicio<br/>Hora fin</th>
                                        <th class='actions'></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class='actions'></td>
                                    </tr>
                                </tbody>
                            </table>
                        </span>
                    </div>
                </div>
        ";
    }
}
?>