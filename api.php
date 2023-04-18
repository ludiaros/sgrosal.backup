<?php
mb_internal_encoding('UTF-8');

error_reporting(0);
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

if (isset(apache_request_headers()['Authorization'])) {
    $session = AppModel::api_login(apache_request_headers()['Authorization']);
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
                exit(0);
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo '{"error":"El dispositivo no existe"}';
                exit(0);
            }
            break;

        case 'workers':
            if (isset($session['error']) && $session['error']=="ok") {

                include"./Models/Workers.php";

                if ($_SERVER['REQUEST_METHOD']=='GET') {


                    $filter['user_role'] = $session['profile']['role'];
                    $filter['user_id'] = $session['profile']['id'];

                    $filter['keyword'] = '';
                    $filter['status'] = array(1,2,3);
                    $filter['user_type'] = 'worker';
                    $workers = WorkersModel::get_workers($filter, $mode='INDEXED');

                    header("HTTP/1.1 200 OK");
                    echo json_encode($workers);
                    exit(0);
                }
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo '{"error":"El dispositivo no existe"}';
                exit(0);
            }
            break;

        case 'tasks':
            if (isset($session['error']) && $session['error']=="ok") {

                include"./Models/Tasks.php";

                if ($_SERVER['REQUEST_METHOD']=='GET') {

                    $filter['user_role'] = $session['profile']['role'];
                    $filter['user_id'] = $session['profile']['id'];

                    $filter['date_ini'] = '';
                    $filter['date_end'] = date('Y-m-d');
                    $filter['worker']   = '';
                    $filter['status']   = array(4);
                    $tasks = TasksModel::get_tasks($filter);

                    header("HTTP/1.1 200 OK");
                    echo json_encode($tasks);
                    exit(0);
                }
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo '{"error":"El dispositivo no existe"}';
                exit(0);
            }
            break;

        case 'comments':
            include"./Models/Referrals.php";
            //session_start();
            $filter['user_id'] = $_SESSION[$_INFO['name']]['profile']['id'];
            $filter['user_role'] = $_SESSION[$_INFO['name']]['profile']['role'];
            $data['comments'] = ReferralsModel::get_comments_resume($filter);

            header("HTTP/1.1 200 OK");
            echo json_encode($data);
            exit(0);
            break;

        case 'handbooks':
            include"./Models/Handbooks.php";
            $filter['user_id'] = $_SESSION[$_INFO['name']]['profile']['id'];
            $filter['user_role'] = $_SESSION[$_INFO['name']]['profile']['role'];
            $data['handbooks'] = HandbooksModel::get_handbooks($filter);

            header("HTTP/1.1 200 OK");
            echo json_encode($data);
            exit(0);
            break;

        case 'syncfromserver':
            if (isset($session['error']) && $session['error']=="ok") {
                include"./Models/Utilities.php";
                include"./Models/Workers.php";
                include"./Models/Licenses.php";
                include"./Models/Plants.php";
                include"./Models/Tasks.php";
                include"./Models/Reports.php";

                $filter['user_role'] = $session['profile']['role'];
                $filter['user_id'] = $session['profile']['id'];

                $filter['keyword'] = '';
                $filter['status'] = array(1,2,3);
                $filter['user_type'] = 'worker';
                $data['workers'] = WorkersModel::get_workers($filter, $mode='INDEXED');

                $filter['keyword'] = '';
                $filter['status'] = array(1,2,3);
                $data['plants'] = PlantsModel::get_products($filter, $mode='INDEXED');

                $filter['status'] = array(2);
                $data['jobs'] = TasksModel::get_jobs($filter, $mode='INDEXED');

                $filter['date_ini'] = '';
                $filter['date_end'] = date('Y-m-d');
                $filter['worker']   = '';
                $filter['status']   = array(4);
                $data['tasks'] = TasksModel::get_tasks($filter);

                $filter['date_ini'] = '';
                $filter['date_end'] = '';
                $filter['worker']   = '';
                $filter['status']   = array(29,30,31);
                $data['licenses'] = LicensesModel::get_licenses($filter);

                header("HTTP/1.1 200 OK");
                echo json_encode($data);
                exit(0);
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
                exit(0);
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
                        $data['worker']['phone'],
                        $data['worker']['email'],
                        $data['worker']['photo']
                    );

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                    exit(0);
                }

                if ($paths[2]=='license') {
                    include"./Models/Licenses.php";

                    LicensesModel::add_license(
                        $session['profile']['id'],
                        $data['license']['worker_id'],
                        $data['license']['start_date'],
                        $data['license']['end_date'],
                        $data['license']['type'].($data['license']['payed']==false ? "" : " remunerada"),
                        $data['license']['motive'],
                        "",
                        $data['license']['observations']
                    );

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                    exit(0);
                }

                if ($paths[2]=='permit') {
                    include"./Models/Licenses.php";

                    LicensesModel::add_license(
                        $session['profile']['id'],
                        $data['license']['worker_id'],
                        $data['license']['start_date'],
                        $data['license']['end_date'],
                        $data['license']['type'].($data['license']['payed']==false ? "" : " pagado"),
                        trim($data['license']['motive']),
                        "",
                        $data['license']['observations']
                    );

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                    exit(0);
                }

                if ($paths[2]=='task') {
                    include"./Models/Tasks.php";

                    $result = TasksModel::add_task(
                        $session['profile']['id'],
                        substr($data['task']['day'], 0, 10),
                        $data['task']['worker_id'],
                        $data['task']['job_id'],
                        $data['task']['plant_id'],
                        $data['task']['plant_from_id'],
                        $data['task']['seccion'],
                        $data['task']['lote'],
                        $data['task']['mesa'],
                        $data['task']['cantidad_ingresada'],
                        $data['task']['cantidad_usada'],
                        $data['task']['precio_unidad'],
                        $data['task']['observations']
                    );
                    $data['task']['result'] = $result;

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                    exit(0);
                }
            }
            break;

        case 'delete':
            if (isset($session['error']) && $session['error']=="ok") {
                if ($paths[2]=='task') {
                    include"./Models/Tasks.php";

                    $result = TasksModel::delete_task(
                        $session['profile']['id'],
                        $data['task']['task_id']
                    );
                    $data['task']['result'] = $result;

                    header("HTTP/1.1 200 OK");
                    echo json_encode($data);
                    exit(0);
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
                    exit(0);
                }
            }
            break;

        default:
            header("HTTP/1.1 200 OK");
            echo '{"message":"Server online"}';
            exit(0);
            break;
    }
    exit(0);
}
else {
    header("HTTP/1.1 400 Bad request");
    echo '{"error":"Bad request"}';
    exit(0);
}
?>