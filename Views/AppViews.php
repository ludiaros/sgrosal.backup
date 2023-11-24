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
        <main class='vh-100 m-0 px-2 py-1'>
        ";
    }

    public static function close_content_area() {
        self::$html .= "
        </main>
        ";
    }

    public static function form_messages_resume($path, $comment_resume) {

        $loader = new FilesystemLoader(__DIR__ . '/layout');
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'form_messages_resume.html', [
                'path' => $path,
                'comment_resume' => $comment_resume
            ]
        );
    }

    public static function make_header($home, $text, $name=null, $user=null, $role=null, $comment_resume=null) {

        self::form_messages_resume($home, $comment_resume);

        $loader = new FilesystemLoader(__DIR__ . '/layout');
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'header.html', [
                'home' => $home,
                'text' => $text,
                'name' => $name,
                'user' => $user,
                'role' => $role,
                'comment_resume' => $comment_resume
            ]
        );
    }

    public static function make_menu($home, $paths, $groups, $role) {

        $loader = new FilesystemLoader(__DIR__ . '/layout');
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'navigation.html', [
                'home' => $home,
                'paths' => $paths,
                'groups' => $groups,
                'role' => $role
            ]
        );
    }

    public static function _make_menu($home, $paths, $groups, $role) {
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
                        <span>".trim($group['groupname'])."</span>
                    </a>
                    <span class='submenu'>
                    ";
                }
                else {
                    self::$html .= "
                <div class='menu'>
                    <a class='text-decoration-none menu-group' title='".trim($group['groupname'])."'>
                        <i class='fa-solid ".$group['groupicon']."'></i>
                        <span>".trim($group['groupname'])."</span>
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
                            <span>&middot; ".trim($module['shortname'])."</span>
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

        $loader = new FilesystemLoader(__DIR__ . '/layout');
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            '404.html', [
                'home' => $home
            ]
        );
        /*self::$html .= "
            <section class='m-0 p-0'>
                <h1 class='title fs-5 m-0 p-0 pb-1' aria-label='breadcrumb'>
                    <ol class='breadcrumb m-0 p-0 ps-1'>
                        <li class='breadcrumb-item'><a class='link-default text-decoration-none' href='$home'><i class='fas fa-table'></i></a></li>
                    </ol>
                </h1>
                <div class='d-flex flex-row flex-wrap justify-content-around bg-transparent gap-3 m-0 p-5'>
                    <div class='card' style='width: 48em;'>
                        <img src='$home/Resources/img/logoh.png' class='card-img-top p-5' alt='...' />
                        <div class='card-body text-center'>
                            <h5 class='card-title fw-bold'>
                                <a class='btn btn-sm btn-dark back py-0' title='Ir atrás'><i class='fas fa-chevron-left action back'></i></a>
                                ERROR 404
                            </h5>
                            <p class='card-text text-danger fw-bold'>El m&oacute;dulo no existe</p>
                        </div>
                    </div>
                </div>
            </section>
        ";*/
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
                <span style='padding:10px;'>El módulo no es accesible</span>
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
                    <span class='form-title'>Recuperar contraseña</span>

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

        $loader = new FilesystemLoader(__DIR__ . '/layout');
        $twig = new Environment($loader);

        self::$html .= $twig->render(
            'login.html', [
                'path' => $path,
                'error' => $error
            ]
        );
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
                        Al hacer click en Registrarse, aceptas los <a class='standard-link' href='$path/terms'>términos y condiciones</a> y la <a class='standard-link' href='$path/privacy'>política de privacidad</a>.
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
            <h1 class='title'>Contáctenos</h1>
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
}
?>
