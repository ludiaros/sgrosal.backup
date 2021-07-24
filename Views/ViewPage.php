<?php
class ViewPage {

    private $html;

    public function __construct() {

        $html = "";
    }

    public function output() {

        echo $this->html;
    }

    public function add($html) {

        $this->html .= $html;
    }

    public function make_header($home, $text, $name=null, $user=null, $role=null) {

        $this->html .= "
        <header>
            <span id='logo'>
                <a href='$home' title='Go to start page'>
                    <img alt='RNM' src='$home/Resources/img/logo.png' />
                </a>
            </span>
        ";

        if ($user!=null) {
            $this->html .= "
            <span id='info'>
                <a>
                    <span id='user'>$name</span>
                    <span id='role'>$user [$role]</span>
                </a>

                <!--
                <a id='notifications' href='$home/requests'><i class='fas fa-envelope action notifications'></i><span id='notification-count'>0</span></a>
                -->

                <a href='$home/logout'><i class='fas fa-power-off action logout'></i></a>
            </span>
            ";
        }
        else {
            if ($text!="") {
                $this->html .= "
            <span id='info'>
                <a id='register' href='http://viveroelrosal.com'>$text</a>
            </span>
                ";
                /*$this->html .= "
            <span id='info'>
                <a id='register' href='$home/register'>$text</a>
            </span>
                ";*/
            }
            else {
                $this->html .= "
            <span id='info'>
                <a href='$home/login'><i class='fas fa-sign-in-alt action login'></i></a>
            </span>
                ";
            }
        }

        $this->html .= "
        </header>
        ";
    }

    public function make_menu($home, $paths, $modules, $role) {
        $this->html .= "
        <nav>
            <span class='menu-toggle'><i class='fas fa-bars' title='Toggle menu'></i></span>
            <div class='menu-items'>
                <a href='$home' title='Go to start page'>
                    <img id='logo' alt='RNM' style='width:128px;' src='$home/Resources/img/logo.png' />
                </a>
        ";
        foreach ($modules as $im=>$module) {
            if (isset($module['description']) && isset($module['shortname'])) {
                if (in_array($role, $module['access_to']) && in_array($role, $module['visible_to'])) {
                    if ($paths[0]==$im) {
                        $this->html .= "
                <a class='menu-item selected' href='".trim($module['path'])."' title='".trim($module['description'])."'>
                        ";
                    }
                    else {
                        $this->html .= "
                <a class='menu-item' href='".trim($module['path'])."' title='".trim($module['description'])."'>
                        ";
                    }
                    $this->html .= "
                    <i class='fas ".$module['icon']."'></i>
                    ".trim($module['shortname'])."
                </a>
                    ";
                }
            }
        }
        $this->html .= "
            </div>
        </nav>
        ";
    }

    public function error404($home) {
        $this->html .= "
        <div class='background'>
            <div id='logo'>
                <img class='logo big' alt='RNM' src='$home/Resources/img/logo.png' />
            </div>

            <div class='centered-content'>
                <form id='404'>
                    <span class='form-title'>
                        <a class='back' href='$home' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                        Error 404
                    </span>
                    <span>Site not found</span>
                </form>
            </div>
        </div>
        ";
    }

    public function error401($home) {
        $this->html .= "
        <div class='background'>
            <div id='logo'>
                <img class='logo big' alt='RNM' src='$home/Resources/img/logo.png' />
            </div>

            <div class='centered-content'>
                <form id='401'>
                    <span class='form-title'>
                        <a class='back' href='$home' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                        Error 401
                    </span>
                    <span>Not authorized</span>
                </form>
            </div>
        </div>
        ";
    }

    public function recover_password($home) {
        $this->html .= "
        <div class='background'>
            <div id='logo'>
                <img class='logo big' alt='RNM' src='$home/Resources/img/logo.png' />
            </div>

            <div class='centered-content'>
                <form method='POST' action='$home/password'>
                    <span class='form-title'>
                        <a class='back' href='$home' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                        Recuperar contrase&ntilde;a
                    </span>

                    <br /><label>Nombre de usuario: </label>
                    <input type='text' name='user' size='50' placeholder='User name...' />

                    <span class='actions'>
                        <button><i class='fas fa-envelope button mail'></i></button>
                    </span>
                </form>
            </div>
        </div>
        ";
    }

    public function form_login($path) {
        $this->html .= "
        <main id='login'>
            <h1 class='title'>&nbsp;</h1>
            <div class='centered-content'>
                <form id='login' method='POST' action='$path/login'>
                    <span class='form-title'>Inicia sesi&oacute;n</span>

                    <label>Nombre de usuario</label>
                    <input type='text' name='user' size='50' placeholder='User name...' />

                    <label>Contrase&ntilde;a</label>
                    <input type='password' name='pass' size='50' placeholder='Password...' />

                    <br/>

                    <!--
                    <span class='form-line'>
                        Mantener sesi&oacute;n abierta&nbsp;
                        <input type='checkbox' name='remember' />
                    </span>

                    <br/>
                    -->

                    <span class='form-line'>
                        <a href='$path/password'>Olvidaste tu contrase&ntilde;a?</a>
                    </span>

                    <span class='actions'>
                        <button name='action' value='LOGIN' title='Ingresar'><i class='fas fa-sign-in-alt button login'></i></button>
                    </span>
                </form>
            </div>
        </main>
        ";
    }

    public function form_register($path, $countries, $states, $created_by) {
        $this->html .= "
        <main>
            <h1 class='title'>Usuarios</h1>
            <div class='centered-content block'>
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

                        <br /><label class='obligatory'>Contraseña</label>
                        <input type='password' name='password1' size='25' placeholder='Contraseña...' />
                        <input type='password' name='password2' size='25' placeholder='Repetir contraseña...' />
                    </fieldset>

                    <fieldset>
                        <legend>Datos personales</legend>

                        <br /><label>Foto</label>
                        <input type='file' accept='image/*' capture='camera' name='photo' />

                        <br /><label class='obligatory'>Documento de identidad</label>
                        <select name='document_type'>
                            <option value='C.C.'>C.C. Cedula de ciudadanía</option>
                            <option value='C.E.'>C.E. Cedula de Extranjería</option>
                            <option value='P.P.'>P.P. Pasaporte</option>
                            <option value='NIT.'>NIT. Identificación Tributaria</option>
                        </select>
                        <input type='text' name='document_number' size='25' placeholder='Número de documento...' />

                        <br /><label class='obligatory'>Nombre</label>
                        <input type='text' name='name' size='50' placeholder='Nombre completo del usuario...' />

                        <br /><label class='obligatory'>Género</label>
                        <input type='radio' name='gender' value='1' /> Femenino
                        <input type='radio' name='gender' value='2' /> Masculino
                        <input type='radio' name='gender' value='0' checked='checked' /> Otro

                        <br /><label>Fecha de nacimiento</label>
                        <input type='date' name='birth_date' placeholder='Fecha de nacimiento...' />

                        <br /><label>Teléfono</label>
                        <input type='number' name='phones' size='15' placeholder='Teléfono' />

                        <br /><label>Correo electrónico</label>
                        <input type='text' name='email' size='50' placeholder='Correo electrónico...' />

                        <br /><label>Dirección</label>
                        <input type='text' name='address' size='50' placeholder='Dirección...' />

                        <br /><label class='obligatory'>Localización</label>
                        <select id='country' name='country'>
        ";
        foreach ($countries as $country) {
            $this->html .= "
                            <option>".$country['country_name']."</option>
            ";
        }
        $this->html .= "
                        </select>
                        <input type='text' name='state' list='states' size='25' placeholder='Departamento...' />
                        <datalist id='states'>
        ";
        foreach ($states as $state) {
            $this->html .= "
                            <option value='".$state['state_name']."' />
            ";
        }
        $this->html .= "
                        </datalist>
                        <input type='text' name='location' list='cities' size='25' placeholder='Ciudad...' />
                        <datalist id='cities'>
                        </datalist>
                    </fieldset>

                    <span class='actions'>
                        Al hacer click en Registrarse, aceptas los <a class='standard-link' href='$path/terms'>términos y condiciones</a> y la <a class='standard-link' href='$path/privacy'>política de privacidad</a>.
                        <br/>
                        <button name='action' value='REGISTER' title='Registrarse'><i class='fas fa-plus button register'></i></button>
                    </span>
                </form>
            </div>
        </main>
        ";
    }

    public function form_contact($path) {
        $this->html .= "
        <main>
            <h1 class='title'>Contáctenos</h1>
            <div class='centered-content block'>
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

                    <br /><label>Correo electrónico</label>
                    <input type='text' name='email' size='50' placeholder='Correo electrónico...' />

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

    public function open_content_area() {
        $this->html .= "
        <main>
        ";
    }

    public function close_content_area() {
        $this->html .= "
        </main>
        ";
    }
}
?>