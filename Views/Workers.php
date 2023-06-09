<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class WorkersViews extends View {

    public static function form_load_workers($path, $workers) {

        $loader = new FilesystemLoader(__DIR__ . '/workers');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_load_workers.html',
            [
                'path' => $path,
                'workers' => $workers
            ]
        );
    }

    public static function form_add_worker($path) {

        $loader = new FilesystemLoader(__DIR__ . '/workers');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_worker.html',
            [
                'path' => $path
            ]
        );
    }

    public static function form_edit_worker($path, $worker, $observations, $studies, $experience) {

        $loader = new FilesystemLoader(__DIR__ . '/workers');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_worker.html',
            [
                'path' => $path,
                'worker' => $worker,
                'observations' => $observations,
                'studies' => $studies,
                'experience' => $experience
            ]
        );
    }

    public static function form_view_worker($path, $worker, $contracts, $observations, $studies, $experience) {

        $loader = new FilesystemLoader(__DIR__ . '/workers');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_worker.html',
            [
                'path' => $path,
                'worker' => $worker,
                'contracts' => $contracts,
                'observations' => $observations,
                'studies' => $studies,
                'experience' => $experience
            ]
        );
    }

    public static function form_contracts($path, $contract, $workers, $contracts, $contract_types, $departments) {
        
        $loader = new FilesystemLoader(__DIR__ . '/workers');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_contracts.html',
            [
                'path' => $path,
                'contract' => $contract,
                'workers' => $workers,
                'contracts' => $contracts,
                'contract_types' => $contract_types,
                'departments' => $departments
            ]
        );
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
                            <input type='number' name='days' min='1' max='15' /> D&iacute;as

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
                                        <td>".$vacation['days']." d&iacute;as</td>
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

                            <br/><label>Tel&eacute;fono</label>
                            <input type='text' name='ref_phone' size='10' placeholder='Tel&eacute;fono...' />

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
                                        <th>Tel&eacute;fono</th>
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
                                        <td>".$reference['ref_phone']." d&iacute;as</td>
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
                                        <th>Edad<br/>Cumplea&ntilde;os</th>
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
                                        <td>".(date('Y') - $birthdate[0])." A&ntilde;os<br/>".$birthdate[2]."-".$birthdate[1]."</td>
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
