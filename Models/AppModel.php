<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class AppModel {

    public static function getURL(): array {

        $basepath = implode('/', array_slice(explode('/', $_SERVER['SCRIPT_NAME']), 0, -1));

        $basepath .= '/';
        $uri = substr($_SERVER['REQUEST_URI'], strlen($basepath));

        if (strstr($uri, '?')) {
            $uri = substr($uri, 0, strpos($uri, '?'));
        }

        $paths = [];
        $paths = explode('/', $uri);

        return is_array($paths) ? $paths : [];
    }

    public static function login(string $user, string $pass): array {

        $session = [];

        $data = DB::select(
            "
                SELECT
                    user_accounts.user_id, user_accounts.username, user_accounts.password,
                    user_data.name,
                    user_accounts.client_id, user_accounts.zone_id,
                    user_accounts.departments,
                    roles.role_name, roles.role_description, roles.group_path, roles.default_path, roles.role_icon
                FROM user_accounts
                INNER JOIN user_data ON user_data.user_data_id = user_accounts.user_data_id
                INNER JOIN roles ON user_accounts.role_id = roles.role_id
                WHERE user_accounts.username='$user' AND (user_accounts.status=0 OR user_accounts.status=2);
            "
        );

        if ($data!==null) {
            if (sha1($pass) == $data[0]['password']) {
                $session['profile']['id'] = $data[0]['user_id'];

                $session['profile']['user'] = $data[0]['username'];
                $session['profile']['name'] = $data[0]['name'];
                $session['profile']['role'] = $data[0]['role_name'];
                $session['profile']['desc'] = $data[0]['role_description'];

                $session['profile']['client_id'] = $data[0]['client_id'];
                $session['profile']['zone_id'] = $data[0]['zone_id'];

                $session['profile']['departments'] = explode(',', $data[0]['departments']);

                $session['icon'] = $data[0]['role_icon'];
                $session['path'] = $data[0]['group_path'].'/'.$data[0]['default_path'];

                $session['error'] = 'ok';

                DB::insert(
                    "
                        INSERT INTO logs (user_id, role_name, log_date, log_time, request_uri, source_ip)
                        VALUES ('".$data[0]['user_id']."', '".$data[0]['role_name']."', DATE(NOW()), TIME(NOW()), '".$_SERVER['REQUEST_URI']."', '".$_SERVER['REMOTE_ADDR']."')
                    "
                );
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

    public static function api_login(string $uid, string $pwd): array {

        $session = [];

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

        if ($data!=null) {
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

    public static function get_modules(string $home, string $role): array {

        $data = DB::select(
            "
                SELECT
                    groups.path AS grouppath,
                    groups.icon AS groupicon,
                    groups.shortname AS groupname,
                    groups.access_to AS group_access_to,
                    groups.visible_to AS group_visible_to,
                    modules.module,
                    modules.path,
                    modules.file,
                    modules.pages,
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
                FROM groups
                INNER JOIN modules ON modules.group_id=groups.group_id
                LEFT JOIN module_actions ON module_actions.module_id=modules.module_id
                WHERE modules.access_to LIKE '%$role%'
                ORDER BY groups.order_by, modules.order_by, module_actions.order_by
            "
        );

        $modules = [];
        foreach ($data as $row) {

            $modules[$row['grouppath']]['grouppath']    = $row['grouppath'];
            $modules[$row['grouppath']]['groupicon']    = $row['groupicon'];
            $modules[$row['grouppath']]['groupname']    = $row['groupname'];
            $modules[$row['grouppath']]['access_to']    = explode(',', $row['group_access_to']);
            $modules[$row['grouppath']]['visible_to']   = explode(',', $row['group_visible_to']);

            $modules[$row['grouppath']][$row['module']]['code']            = $row['module'];
            $modules[$row['grouppath']][$row['module']]['path']            = $home.'/'.$row['grouppath'].'/'.$row['path'];
            $modules[$row['grouppath']][$row['module']]['file']            = $row['file'];
            $modules[$row['grouppath']][$row['module']]['pages']           = $row['pages'];
            $modules[$row['grouppath']][$row['module']]['icon']            = $row['icon'];
            $modules[$row['grouppath']][$row['module']]['group']           = $row['groupname'];
            $modules[$row['grouppath']][$row['module']]['name']            = $row['name'];
            $modules[$row['grouppath']][$row['module']]['shortname']       = $row['shortname'];
            $modules[$row['grouppath']][$row['module']]['description']     = $row['description'];
            $modules[$row['grouppath']][$row['module']]['access_to']       = explode(',', $row['access_to']);
            $modules[$row['grouppath']][$row['module']]['visible_to']      = explode(',', $row['visible_to']);

            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['action']           = $row['action'];
            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['action_path']      = $row['action_path'];
            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['action_icon']      = $row['action_icon'];
            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['action_class']     = $row['action_class'];
            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['action_title']     = $row['action_title'];
            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['type']             = $row['type'];
            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['if_status']        = ($row['if_status']!=null ? explode(',', $row['if_status']) : []);
            $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['action_access_to'] = ($row['action_access_to']!=null ? explode(',', $row['action_access_to']) : []);

            if (!in_array($role, $modules[$row['grouppath']][$row['module']]['actions'][$row['action']]['action_access_to'])) {

                unset($modules[$row['grouppath']][$row['module']]['actions'][$row['action']]);
            }
        }

        return $modules;
    }

    public static function get_controller(array $paths, array $modules, string $role='unlogged'): string {

        $file = "";

        if (isset($paths[1]) && isset($modules[$paths[0]][$paths[1]])) {
            if (in_array($role, $modules[$paths[0]][$paths[1]]['access_to'])) {
                $file = $modules[$paths[0]][$paths[1]]['file'] ?? "";
            }
        }

        return $file;
    }

    public static function get_unlogged_menu($home) {

        return array(
            'login'=> array(
                'grouppath' => '',
                'groupicon' => 'fa-sign-in',
                'groupname' => 'Ingresar',
                'access_to' => array('unlogged'),
                'visible_to' => array('unlogged'),
                'login' => array(
                    'path' => "$home/login",
                    'icon' => "fa-sign-in-alt",
                    'shortname' => "Ingresar",
                    'name' => "Ingresar",
                    'description' => "",
                    'access_to' => array('unlogged'),
                    'visible_to' => array('unlogged')
                )
            ),
            'mission'=> array(
                'grouppath' => '',
                'groupicon' => 'fa-sign-in',
                'groupname' => 'Organizacional',
                'access_to' => array('unlogged'),
                'visible_to' => array('unlogged'),
                'login' => array(
                    'path' => "$home/organizational/mission",
                    'icon' => "fa-sign-in-alt",
                    'shortname' => "Misión",
                    'name' => "Misión",
                    'description' => "",
                    'access_to' => array('unlogged'),
                    'visible_to' => array('unlogged')
                )
            )
        );
    }

    /*public static function send_mail($name, $subject, $email, $message) {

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
    }*/
}
?>
