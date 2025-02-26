<?php
error_reporting(-1);
date_default_timezone_set('America/Bogota');

ini_set('post_max_size', '128M');
ini_set('upload_max_filesize', '20M');

/*
error_reporting(E_ALL); // Error/Exception engine, always use E_ALL
ini_set('ignore_repeated_errors', TRUE); // always use TRUE
ini_set('display_errors', FALSE); // Error/Exception display, use FALSE only in production environment or real server. Use TRUE in development environment
ini_set('log_errors', TRUE); // Error/Exception file logging engine.
ini_set('error_log', 'api.log'); // Logging file path
*/
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST,OPTIONS");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization, X-Auth-Token");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") {
    header("HTTP/1.1 200 Ok");
    die();
}

include "./Config/settings.php";
include "./Models/AppModel.php";

$paths = AppModel::getURL();

$data = json_decode(file_get_contents('php://input'), true);
if (isset($data['uid']) && isset($data['pwd'])) {
    $session = AppModel::api_login($data['uid'], $data['pwd']);
}
/*
file_put_contents("api.log", "   Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND);
file_put_contents("api.log", "    URI: ".$_SERVER['REQUEST_URI']."\n", FILE_APPEND);
file_put_contents("api.log", "   Data: ".print_r($data, true)."\n", FILE_APPEND);
*/
if (isset($paths[1])) {
    switch ($paths[1]) {
        case 'login':
            if (isset($session['error']) && $session['error']=="ok") {
                header("HTTP/1.1 200 OK");
                echo json_encode($session['profile']);
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo '{"error":"El dispositivo no existe"}';
            }
            break;

        case 'comments':
            include_once("./Models/Referrals.php");
            $filter['user_id'] = $_SESSION[$_INFO['name']]['profile']['id'];
            $filter['user_role'] = $_SESSION[$_INFO['name']]['profile']['role'];

            $data['comments'] = null;//ReferralsModel::get_comments_resume($filter);

            header("HTTP/1.1 200 OK");
            echo json_encode($data);
            break;

        case 'messages':
            include_once("./Models/Messages.php");
            $filter['user_id'] = $_SESSION[$_INFO['name']]['profile']['id'] ?? 0;
            $filter['user_role'] = $_SESSION[$_INFO['name']]['profile']['role'] ?? '';
            $filter['groups'] = $_SESSION[$_INFO['name']]['profile']['departments'] ?? '';
            $filter['unread'] = true;

            $data['count'] = MessagesModel::get_message_count($filter);

            header("HTTP/1.1 200 OK");
            echo json_encode($data);
            break;

        case 'handbooks':
            include"./Models/Handbooks.php";
            $filter['user_id'] = $_SESSION[$_INFO['name']]['profile']['id'];
            $filter['user_role'] = $_SESSION[$_INFO['name']]['profile']['role'];

            $data['handbooks'] = HandbooksModel::get_handbooks($filter);

            header("HTTP/1.1 200 OK");
            echo json_encode($data);
            break;

        case 'syncfromserver':
            if (isset($session['error']) && $session['error']=="ok") {
                include"./Models/Utilities.php";
                include"./Models/Workers.php";
                include"./Models/Licenses.php";
                include"./Models/Plants.php";
                include"./Models/Tasks.php";

                $filter['user_role'] = $session['profile']['role'];
                $filter['user_id'] = $session['profile']['id'];

                $filter['keyword'] = '';
                $filter['status'] = array(2,3);
                $filter['employee'] = true;
                $data['workers'] = WorkersModel::get_workers($filter, $mode='INDEXED');

                $filter['keyword'] = '';
                $filter['status'] = array(1,2,3);
                //$data['plants'] = PlantsModel::get_products($filter, $mode='INDEXED');
                $data['plants'] = PlantsModel::pg_get_plants();

                $filter['status'] = array(2);
                $data['jobs'] = TasksModel::get_jobs($filter, $mode='INDEXED');

                $filter['date_ini'] = '';
                $filter['date_end'] = date('Y-m-d');
                $filter['worker']   = '';
                $filter['status']   = array(4, 7);
                $data['tasks'] = TasksModel::get_tasks($filter);

                $filter['date_ini'] = '';
                $filter['date_end'] = '';
                $filter['worker']   = '';
                $filter['status']   = array(29,30,31);
                $data['licenses'] = LicensesModel::get_licenses($filter);

                header("HTTP/1.1 200 OK");
                echo json_encode($data);
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
            }
            break;

        case 'add':
            if (isset($session['error']) && $session['error']=="ok") {
                if ($paths[2]=='worker') {
                    include"./Models/Workers.php";

                    WorkersModel::add_worker(
                        $session['profile']['id'],
                        $data['worker']['document_type'],
                        $data['worker']['document_number'],
                        $data['worker']['names'],
                        $data['worker']['surnames'],
                        $data['worker']['address'],
                        '',
                        $data['worker']['phone'],
                        $data['worker']['email'],
                        '',
                        '',
                        $data['worker']['photo']
                    );

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                }

                if ($paths[2]=='license') {
                    include"./Models/Licenses.php";

                    LicensesModel::add_license(
                        $session['profile']['id'],
                        $data['license']['worker_id'],
                        $data['license']['start_date'],
                        $data['license']['end_date'],
                        0,
                        $data['license']['type'].($data['license']['payed']==false ? "" : " remunerada"),
                        $data['license']['motive'],
                        "",
                        $data['license']['observations']
                    );

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                }

                if ($paths[2]=='permit') {
                    include"./Models/Licenses.php";

                    LicensesModel::add_license(
                        $session['profile']['id'],
                        $data['license']['worker_id'],
                        $data['license']['start_date'],
                        $data['license']['end_date'],
                        0,
                        $data['license']['type'].($data['license']['payed']==false ? "" : " pagado"),
                        trim($data['license']['motive']),
                        "",
                        $data['license']['observations']
                    );

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                }

                if ($paths[2]=='task') {
                    include"./Models/Tasks.php";

                    //$result = TasksModel::add_task(
                    TasksModel::add_task(
                        $session['profile']['id'],
                        substr($data['task']['day'], 0, 10),
                        $data['task']['worker_id'],
                        $data['task']['job_id'],
                        $data['task']['plant_id'],
                        $data['task']['plant_from_id'],
                        $data['task']['seccion'],
                        $data['task']['seccion_origen'],
                        $data['task']['mesa'],
                        $data['task']['cantidad_ingresada'],
                        $data['task']['cantidad_usada'],
                        $data['task']['precio_unidad'],
                        $data['task']['observations'],
                        $data['task']['calification']
                    );
                    //$data['task']['result'] = $result;

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                }
            }
            break;

        case 'delete':
            if (isset($session['error']) && $session['error']=="ok") {
                if ($paths[2]=='task') {
                    include"./Models/Tasks.php";

                    //$result = TasksModel::delete_task(
                    TasksModel::delete_task(
                        $session['profile']['id'],
                        $data['task']['task_id']
                    );
                    //$data['task']['result'] = $result;

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                }
            }
            break;

        case 'update':
            if ($paths[2]=='handbooks') {
                include"./Models/Handbooks.php";
                $user_id = (isset($_SESSION[$_INFO['name']]['profile']['id']) ? $_SESSION[$_INFO['name']]['profile']['id'] : null);
                if ($user_id!==null) {
                    $data['status'] = HandbooksModel::update_handbook_section(
                        $_INFO['home'],
                        $user_id,
                        $data['hb_section_id'],
                        $data['content']
                    );
                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                }
            }

            if ($paths[2]=='reports') {
                include"./Models/Reports.php";
                $user_id = (isset($_SESSION[$_INFO['name']]['profile']['id']) ? $_SESSION[$_INFO['name']]['profile']['id'] : null);
                if ($user_id!==null) {
                    $data['status'] = ReportsModel::update_report_section(
                        $_INFO['home'],
                        $user_id,
                        $data['section_id'],
                        $data['content']
                    );
                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                }
            }
            break;

        default:
            header("HTTP/1.1 200 OK");
            echo '{"message":"Server online"}';
            break;
    }
}
else {
    header("HTTP/1.1 400 Bad request");
    echo '{"error":"Bad request"}';
}
exit(0);
?>