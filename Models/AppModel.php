<?php
if(!@include_once("Config/DB.php")) {
    include_once("../Config/DB.php");
}

class AppModel {

    public static function _construct() {
    }

    public static function getURL() {

        $basepath = implode('/', array_slice(explode('/', $_SERVER['SCRIPT_NAME']), 0, -1));

        $basepath .= '/';
        $uri = substr($_SERVER['REQUEST_URI'], strlen($basepath));

        if (strstr($uri, '?')) {
            $uri = substr($uri, 0, strpos($uri, '?'));
        }

        $paths = array();
        $paths = explode('/', $uri);

        return $paths;
    }

    public static function login($user, $pass) {

        $session = array();

        $data = DB::select(
            "
                SELECT
                    user_accounts.user_id, user_accounts.username, user_accounts.password,
                    user_data.name,
                    roles.role_name, roles.role_description, roles.default_path, roles.role_icon
                FROM user_accounts
                INNER JOIN user_data ON user_data.user_data_id = user_accounts.user_data_id
                INNER JOIN roles ON user_accounts.role_id = roles.role_id
                WHERE user_accounts.username='$user' AND (user_accounts.status=0 OR user_accounts.status=2);
            "
        );

        if (count($data)>0) {
            if (sha1($pass) == $data[0]['password']) {
                $session['profile']['id'] = $data[0]['user_id'];

                $session['profile']['user'] = $data[0]['username'];
                $session['profile']['name'] = $data[0]['name'];
                $session['profile']['role'] = $data[0]['role_name'];
                $session['profile']['desc'] = $data[0]['role_description'];

                $session['icon'] = $data[0]['role_icon'];
                $session['path'] = $data[0]['default_path'];

                $session['error'] = 'ok';
            }
            else {
                $session['error'] = 'Contrase&ntilde;a incorrecta';
            }
        }
        else {
            $session['error'] = 'El nombre de usuario no est&aacute; registrado';
        }

        return $session;
    }

    public static function api_login($uid, $pwd) {

        $session = array();

        $data = DB::select(
            "
                SELECT
                    devices.uid, devices.pwd,
                    user_accounts.user_id, user_accounts.username,
                    user_data.name,
                    roles.role_name, roles.role_description
                FROM devices
                INNER JOIN user_accounts ON user_accounts.user_id = devices.user_id
                INNER JOIN user_data ON user_data.user_data_id = user_accounts.user_data_id
                INNER JOIN roles ON user_accounts.role_id = roles.role_id
                WHERE devices.uid='$uid' AND (devices.status=0 OR devices.status=2);
            "
        );

        if (count($data)>0) {
            if (sha1($pwd) == $data[0]['pwd']) {
                $session['profile']['uid'] = $data[0]['uid'];

                $session['profile']['id'] = $data[0]['user_id'];

                $session['profile']['user'] = $data[0]['username'];
                $session['profile']['name'] = $data[0]['name'];
                $session['profile']['role'] = $data[0]['role_name'];
                $session['profile']['desc'] = $data[0]['role_description'];

                $session['error'] = 'ok';
            }
            else {
                $session['error'] = 'Contrase&ntilde;a incorrecta';
            }
        }
        else {
            $session['error'] = 'El nombre de usuario no est&aacute; registrado';
        }

        return $session;
    }

    public static function get_modules($home, $role) {

        $session = array();

        $data = DB::select(
            "
                SELECT
                    modules.module,
                    modules.path,
                    modules.file,
                    modules.shortname,
                    modules.name,
                    modules.description,
                    modules.icon,
                    modules.access_to,
                    modules.visible_to,
                    module_actions.action,
                    module_actions.action_path,
                    module_actions.action_icon,
                    module_actions.action_class,
                    module_actions.action_title,
                    module_actions.type,
                    module_actions.if_status,
                    module_actions.action_access_to
                FROM modules
                LEFT JOIN module_actions ON module_actions.module_id=modules.module_id
                WHERE access_to LIKE '%$role%'
                ORDER BY modules.module_id, module_actions.action_id
            "
        );

        $modules = array();

        foreach ($data as $row) {

            $modules[$row['module']]['path']            = $home.'/'.$row['path'];
            $modules[$row['module']]['file']            = $row['file'];
            $modules[$row['module']]['icon']            = $row['icon'];
            $modules[$row['module']]['shortname']       = utf8_encode($row['shortname']);
            $modules[$row['module']]['name']            = utf8_encode($row['name']);
            $modules[$row['module']]['description']     = utf8_encode($row['description']);
            $modules[$row['module']]['access_to']       = explode(',', $row['access_to']);
            $modules[$row['module']]['visible_to']      = explode(',', $row['visible_to']);

            $modules[$row['module']]['actions'][$row['action']]['action_path']      = $row['action_path'];
            $modules[$row['module']]['actions'][$row['action']]['action_icon']      = $row['action_icon'];
            $modules[$row['module']]['actions'][$row['action']]['action_class']     = $row['action_class'];
            $modules[$row['module']]['actions'][$row['action']]['action_title']     = utf8_encode($row['action_title']);
            $modules[$row['module']]['actions'][$row['action']]['type']             = $row['type'];
            $modules[$row['module']]['actions'][$row['action']]['if_status']        = explode(',', $row['if_status']);
            $modules[$row['module']]['actions'][$row['action']]['action_access_to'] = explode(',', $row['action_access_to']);

            if (!in_array($role, $modules[$row['module']]['actions'][$row['action']]['action_access_to'])) {

                unset($modules[$row['module']]['actions'][$row['action']]);
            }
        }

        //file_put_contents("output.log", print_r($modules, true), FILE_APPEND | LOCK_EX);

        return $modules;
    }

    public static function get_controller($paths, $modules, $role='unlogged') {

        $file = null;

        if (isset($paths[0]) && isset($modules[$paths[0]])) {
            if (in_array($role, $modules[$paths[0]]['access_to'])) {
                $file = $modules[$paths[0]]['file'];
            }
            else {
                return false;
            }
        }

        return $file;
    }

    public static function get_unlogged_menu($home) {

        return array(
            'login' => array(
                'path' => "$home/login",
                'icon' => "fa-sign-in-alt",
                'shortname' => "Ingresar",
                'name' => "Ingresar",
                'description' => "",
                'access_to' => array('unlogged'),
                'visible_to' => array('unlogged')
            )
            /*
            ,
            'register' => array(
                'path' => "$home/register",
                'icon' => "fa-user-plus",
                'shortname' => "Registrarse",
                'name' => "Registrarse",
                'description' => "",
                'access_to' => array('unlogged'),
                'visible_to' => array('unlogged')
            ),
            'contact' => array(
                'path' => "$home/contact",
                'icon' => "fa-envelope",
                'shortname' => "Contáctenos",
                'name' => "Contáctenos",
                'description' => "",
                'access_to' => array('unlogged'),
                'visible_to' => array('unlogged')
            )
            */
        );
    }

    public static function send_mail($name, $subject, $email, $message) {

        $server = "{smtp.gmail.com:465/ssl}";

        $to = "la.ruisu@gmail.com";

        require_once('lib/PHPMailer/PHPMailerAutoload.php');

        $mail = new PHPMailer;

        $mail->charSet = "UTF-8";
        $mail->isSMTP();
        $mail->IsHTML(true);
        $mail->SMTPDebug = 0;//0 = off (for production use), 2 = log client and server
        $mail->Host = 'smtp.gmail.com';
        $mail->Port = 587;
        $mail->SMTPSecure = 'tls';
        $mail->SMTPAuth = true;
        $mail->Username = "ludiarios2006@gmail.com";
        $mail->Password = "t3mp0r4l00";

        $mail->setFrom("ludiarios2006@gmail.com");
        $mail->addAddress($to);
        $mail->addAddress($email, $name);

        $mail->Subject = utf8_decode(subject);
        $mail->msgHTML(utf8_decode($message));

        echo "Resultado: ".$mail->send();
    }
}
?>
