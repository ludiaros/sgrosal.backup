<?php
require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class AppViews {

    static $html = "";

    public static function add($html) {

        self::$html .= $html;
    }

    public static function output($return=false) {

        if ($return) {
            return self::$html;
        }
        else {
            echo self::$html;
        }
    }

    public static function open_content_area() {
        self::$html .= "
        <main class='bg-secondary bg-opacity-10 vh-100 m-0 p-2'>
        ";
    }

    public static function close_content_area() {
        self::$html .= "
        </main>
        ";
    }

    public static function form_messages_resume($path, $comment_resume) {
        self::$html .= "
                <div id='modal-box-notifications' class='modal'>
                    <div class='modal-box-content'>
                        <div class='modal-box-header'>
                            <span id='modal-box-close'>&times;</span>
                            <h1 id='modal-box-title'>Notificaciones</h1>
                        </div>

                        <div class='modal-box-body' style='height:32.5em;'>
                            <form class='in-modal' method='POST' action='$path/filter'>
                                <table class='data' id='comments-resume'>
                                    <thead>
                                        <th>Fecha</th>
                                        <th>ID - Zona<br/>Cliente</th>
                                        <th>Jefe de turno<br/>Veh&iacute;culo</th>
                                        <th class='quantity'>Mensajes pendientes</th>
                                        <th></th>
                                    </thead>

                                    <tbody>
        ";
        if ($comment_resume!=null) {
            foreach ($comment_resume as $referral) {
                self::$html .= "
                                        <tr>
                                            <td>".$referral['referral_date']."</td>
                                            <td>".$referral['referral_id']." - ".$referral['zone_id']."<br/>".$referral['client_name']."</td>
                                            <td>".$referral['worker_name']."<br/>".$referral['plate']." - ".$referral['driver']."</td>
                                            <td class='quantity'>".($referral['messages']-$referral['viewed'])." / ".$referral['messages']."</td>
                                            <td class='actions'>
                                                <a href='$path/sales/referrals/edit/".$referral['referral_id']."/".$referral['zone_id']."'>
                                                    <i class='fas fa-eye view'></i>
                                                </a>
                                            </td>
                                        </tr>
                ";
            }
        }
        self::$html .= "
                                    </tbody>
                                </table>
                            </form>
                        </div>
                        </div>
                    </div>
                </div>
        ";
    }

    public static function make_header($home, $text, $name=null, $user=null, $role=null, $comment_resume=null) {

        self::form_messages_resume($home, $comment_resume);

        self::$html .= "
        <header>
            <span id='logo'>
                <a href='$home' title='Go to start page'>
                    <img alt='RNM' src='$home/Resources/img/logoh.png' />
                </a>
            </span>
        ";

        if ($user!=null) {
            self::$html .= "
            <span id='info'>
                <a>
                    <span id='user'>$name</span>
                    <span id='role'>$user [$role]</span>
                </a>
            ";
            if (in_array($role, ['devel', 'AX01', 'SI01'])) {
                self::$html .= "
                <a id='settings' href='$home/devel/permissions'><i class='fas fa-gears action admin'></i></a>
                ";
            }
            if ($comment_resume!=null) {
                self::$html .= "
                <a id='notifications'><i class='fas fa-triangle-exclamation action notifications'></i><span id='notification-count'>".count($comment_resume)."</span></a>
                ";
            }
            else  {
                self::$html .= "
                <a id='notifications'><i class='fas fa-triangle-exclamation action notifications'></i><span id='notification-count'>0</span></a>
                ";
            }
            self::$html .= "
                <!--
                <a id='notifications' href='$home/requests'><i class='fas fa-envelope action notifications'></i><span id='notification-count'>0</span></a>
                -->

                <a href='$home/reload'><i class='fas fa-rotate action logout'></i></a>

                <a href='$home/logout'><i class='fas fa-power-off action logout'></i></a>
            </span>
            ";
        }
        else {
            if ($text!="") {
                self::$html .= "
            <span id='info'>
                <a id='register' href='http://viveroelrosal.com'>$text</a>
            </span>
                ";
                /*self::$html .= "
            <span id='info'>
                <a id='register' href='$home/register'>$text</a>
            </span>
                ";*/
            }
            else {
                self::$html .= "
            <span id='info'>
                <a href='$home/login'><i class='fas fa-sign-in-alt action login'></i></a>
            </span>
                ";
            }
        }

        self::$html .= "
        </header>
        ";
    }

    public static function _make_menu($home, $paths, $groups, $role) {

        $loader = new FilesystemLoader(__DIR__ . '/layout');
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'navigation.html', [
                'home' => $home,
                'paths' => $paths,
                'groups' => $groups,
                'role' => $role
            ]);
    }

    public static function make_menu($home, $paths, $groups, $role) {
        self::$html .= "
        <nav class='nav shadow'>
            <span class='menu-toggle'><i class='fas fa-bars' title='Toggle menu'></i></span>
            <div class='menu-items'>
                <a href='$home' title='Go to start page'>
                    <img id='logo' alt='RNM' src='$home/Resources/img/logo.png' />
                </a>
        ";
        foreach ($groups as $ig=>$group) {
            if (in_array($role, $group['visible_to'])) {
                if ($paths[0]==$ig) {
                    self::$html .= "
                <div class='menu selected'>
                    <a class='text-decoration-none menu-group selected' title='".trim($group['groupname'])."'>
                        <i class='fa-solid ".$group['groupicon']."'></i>
                        <span>".utf8_decode(trim($group['groupname']))."</span>
                    </a>
                    <span class='submenu'>
                    ";
                }
                else {
                    self::$html .= "
                <div class='menu'>
                    <a class='text-decoration-none menu-group' title='".trim($group['groupname'])."'>
                        <i class='fa-solid ".$group['groupicon']."'></i>
                        <span>".utf8_decode(trim($group['groupname']))."</span>
                    </a>
                    <span class='submenu'>
                    ";
                }
                foreach ($group as $im=>$module) {
                    if (isset($module['description']) && isset($module['shortname'])) {
                        if (in_array($role, $module['access_to']) && in_array($role, $module['visible_to'])) {
                            if (isset($paths[1]) && $paths[1]==$im) {
                                self::$html .= "
                        <a class='text-decoration-none menu-item selected' href='".trim($module['path'])."' title='".trim($module['description'])."'>
                                ";
                            }
                            else {
                                self::$html .= "
                        <a class='text-decoration-none menu-item' href='".trim($module['path'])."' title='".trim($module['description'])."'>
                                ";
                            }
                            self::$html .= "
                            <span>&middot; ".utf8_decode(trim($module['shortname']))."</span>
                        </a>
                            ";
                        }
                    }
                }
                self::$html .= "
                    </span>
                </div>
                ";
            }
        }
        self::$html .= "
            </div>
        </nav>
        ";
    }

    public static function error404($home) {
        self::$html .= "
        <main class='unlogged'>
            <div id='logo'>
                <img class='logo big' alt='RNM' src='$home/Resources/img/logo.png' />
            </div>

            <div class='form-action inline'>
                <form id='404'>
                    <span class='form-title'>
                        <a class='back' href='$home' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                        Error 404
                    </span>
                    <span class='error'>El m&oacute;dulo no existe</span>
                </form>
            </div>
        </main>
        ";
    }

    public static function error401($home) {
        self::$html .= "
        <main class='unlogged'>
            <div id='logo'>
                <img class='logo big' alt='RNM' src='$home/Resources/img/logo.png' />
            </div>

            <div class='form-action inline'>
                <form id='401'>
                    <span class='form-title'>
                        <a class='back' href='$home' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                        Error 401
                    </span>
                <span style='padding:10px;'>El m�dulo no es accesible</span>
                </form>
            </div>
        </main>
        ";
    }

    public static function recover_password($path) {
        self::$html .= "
        <main class='unlogged'>
            <h1 class='title'>&nbsp;</h1>
            <div class='form-action inline'>
                <form id='login' method='POST' action='$path/password'>
                    <span class='form-title'>Recuperar contrase�a</span>

                    <label>Nombre de usuario</label>
                    <input type='text' name='user' size='50' placeholder='User name...' />

                    <span class='actions'>
                        <button name='action' value='RECOVER' title='Ingresar'><i class='fas fa-envelope button mail'></i></button>
                    </span>
                </form>
            </div>
        </main>
        ";
    }

    public static function form_login($path, $error) {
        self::$html .= "
        <main class='unlogged'>
            <h1 class='title'>&nbsp;</h1>
            <div class='form-action inline'>
                <form id='login' method='POST' action='$path/login'>
                    <span class='form-title'>Inicia sesi&oacute;n</span>

                    <label>Nombre de usuario</label>
                    <input type='text' name='user' size='50' placeholder='User name...' />

                    <label>Contrase&ntilde;a</label>
                    <input type='password' name='pass' size='50' placeholder='Password...' />

                    <br/>
        ";
        if ($error!=="") {
            self::$html .= "
                    <span class='form-line message warning'>Error: $error</span>
            ";
        }
        self::$html .= "
                    <!--
                    <span class='form-line'>
                        Mantener sesi&oacute;n abierta&nbsp;
                        <input type='checkbox' name='remember' />
                    </span>

                    <br/>

                    <span class='form-line'>
                        <a href='$path/password'>Olvidaste tu contrase&ntilde;a?</a>
                    </span>
                    -->

                    <span class='actions'>
                        <button name='action' value='LOGIN' title='Ingresar'><i class='fas fa-sign-in-alt button login'></i></button>
                    </span>
                </form>
            </div>
        </main>
        ";
    }

    public static function form_register($path, $countries, $states, $created_by) {
        self::$html .= "
        <main class='unlogged'>
            <h1 class='title'>Usuarios</h1>
            <div class='form-action inline'>
                <form id='form_register' method='POST' action='$path/register' enctype='multipart/form-data'>
                    <span class='form-title'>
                        <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                        Registrarse
                    </span>

                    <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                    <input type='hidden' name='created_by' value='$created_by' />

                    <fieldset>
                        <legend>Cuenta de usuario</legend>

                        <br /><label class='obligatory'>Nombre de usuario</label>
                        <input type='text' name='username' size='25' placeholder='Nombre de usuario...' />

                        <br /><label class='obligatory'>Contrase�a</label>
                        <input type='password' name='password1' size='25' placeholder='Contrase�a...' />
                        <input type='password' name='password2' size='25' placeholder='Repetir contrase�a...' />
                    </fieldset>

                    <fieldset>
                        <legend>Datos personales</legend>

                        <br /><label>Foto</label>
                        <input type='file' accept='image/*' capture='camera' name='photo' />

                        <br /><label class='obligatory'>Documento de identidad</label>
                        <select name='document_type'>
                            <option value='C.C.'>C.C. Cedula de ciudadan�a</option>
                            <option value='C.E.'>C.E. Cedula de Extranjer�a</option>
                            <option value='P.P.'>P.P. Pasaporte</option>
                            <option value='NIT.'>NIT. Identificaci�n Tributaria</option>
                        </select>
                        <input type='text' name='document_number' size='25' placeholder='N�mero de documento...' />

                        <br /><label class='obligatory'>Nombre</label>
                        <input type='text' name='name' size='50' placeholder='Nombre completo del usuario...' />

                        <br /><label class='obligatory'>G�nero</label>
                        <input type='radio' name='gender' value='1' /> Femenino
                        <input type='radio' name='gender' value='2' /> Masculino
                        <input type='radio' name='gender' value='0' checked='checked' /> Otro

                        <br /><label>Fecha de nacimiento</label>
                        <input type='date' name='birth_date' placeholder='Fecha de nacimiento...' />

                        <br /><label>Tel�fono</label>
                        <input type='number' name='phones' size='15' placeholder='Tel�fono' />

                        <br /><label>Correo electr�nico</label>
                        <input type='text' name='email' size='50' placeholder='Correo electr�nico...' />

                        <br /><label>Direcci�n</label>
                        <input type='text' name='address' size='50' placeholder='Direcci�n...' />

                        <br /><label class='obligatory'>Localizaci�n</label>
                        <select id='country' name='country'>
        ";
        foreach ($countries as $country) {
            self::$html .= "
                            <option>".$country['country_name']."</option>
            ";
        }
        self::$html .= "
                        </select>
                        <input type='text' name='state' list='states' size='25' placeholder='Departamento...' />
                        <datalist id='states'>
        ";
        foreach ($states as $state) {
            self::$html .= "
                            <option value='".$state['state_name']."' />
            ";
        }
        self::$html .= "
                        </datalist>
                        <input type='text' name='location' list='cities' size='25' placeholder='Ciudad...' />
                        <datalist id='cities'>
                        </datalist>
                    </fieldset>

                    <span class='actions'>
                        Al hacer click en Registrarse, aceptas los <a class='standard-link' href='$path/terms'>t�rminos y condiciones</a> y la <a class='standard-link' href='$path/privacy'>pol�tica de privacidad</a>.
                        <br/>
                        <button name='action' value='REGISTER' title='Registrarse'><i class='fas fa-plus button register'></i></button>
                    </span>
                </form>
            </div>
        </main>
        ";
    }

    public static function form_contact($path) {
        self::$html .= "
        <main class='unlogged'>
            <h1 class='title'>Cont�ctenos</h1>
            <div class='form-action inline'>
                <form id='form_contact' method='POST' action='$path/contact'>
                    <span class='form-title'>
                        <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                        Enviar mensaje
                    </span>

                    <span class='message obligatory'>Los campos marcados con (*) son obligatorios</span>

                    <br /><label class='obligatory'>Tu nombre</label>
                    <input type='text' name='name' size='50' placeholder='Nombre...' />

                    <br /><label class='obligatory'>Asunto</label>
                    <input type='text' name='subject' size='50' placeholder='Asunto...' />

                    <br /><label>Correo electr�nico</label>
                    <input type='text' name='email' size='50' placeholder='Correo electr�nico...' />

                    <br /><label class='obligatory'>Mensaje</label>
                    <textarea name='message' cols='50' placeholder='Mensaje...'></textarea>

                    <span class='actions'>
                        <button name='action' value='SEND' title='Enviar mensaje'><i class='fas fa-envelope button mail'></i></button>
                    </span>
                </form>
            </div>
        </main>
        ";
    }
}
?>
