<?php
error_reporting(-1);
date_default_timezone_set('America/Bogota');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST, OPTIONS");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization, X-Auth-Token");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") {
    header("HTTP/1.1 200 Ok");
    die();
}

include "./Models/AppModel.php";

$paths = AppModel::getURL();

$data = json_decode(file_get_contents('php://input'), true);
if (isset($data['uid']) && isset($data['pwd'])) {
    $session = AppModel::api_login($data['uid'], $data['pwd']);
}
else {
    header("HTTP/1.1 403 Forbidden");
    echo '{"error":"Datos vacíos"}';
    die();
}
/*
file_put_contents("api.log", "   Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND);
file_put_contents("api.log", "    URI: ".$_SERVER['REQUEST_URI']."\n", FILE_APPEND);
file_put_contents("api.log", "   Data: ".print_r($data, true)."\n", FILE_APPEND);
*/
if (isset($paths[1])) {
    switch ($paths[1]) {
        case 'login':
            if ($session['error']=="ok") {
                header("HTTP/1.1 200 OK");
            }
            else {
                header("HTTP/1.1 403 Forbidden");
            }

            echo json_encode($session);
            exit(0);
        break;

        case 'syncfromserver':
            if ($session['error']=="ok") {
                include"./Models/Utilities.php";
                include"./Models/Workers.php";
                include"./Models/Plants.php";
                include"./Models/Tasks.php";
                include"./Models/Reports.php";

                $filter['user_role'] = $session['profile']['role'];
                $filter['user_id'] = $session['profile']['id'];

                $filter['keyword'] = '';
                $filter['status'] = array(1,2,3);
                $filter['user_type'] = 'worker';
                $data['workers'] = WorkersModel::get_workers($filter);

                $filter['keyword'] = '';
                $filter['status'] = array(1,2,3);
                $data['plants'] = PlantsModel::get_plants($filter);

                $data['jobs'] = TasksModel::get_jobs();

                $filter['date_ini'] = '';
                $filter['date_end'] = date('Y-m-d');
                $filter['worker']   = '';
                $filter['status']   = array(4);
                $data['tasks'] = TasksModel::get_tasks($filter);

                $filter['date_ini'] = '';
                $filter['date_end'] = date('Y-m-d');
                $filter['worker']   = '';
                $filter['labor']    = '';
                $filter['seccion']  = '';
                $filter['lote']     = '';
                $filter['mesa']     = '';
                $filter['plant']    = '';
                $filter['status']   = array(5);
                $data['reports'] = TasksModel::get_tasks($filter);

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
            if ($paths[2]=='worker') {
                include"./Models/Workers.php";

                WorkersModel::add_worker(
                    $session['profile']['id'],
                    $data['worker']['document_type'],
                    $data['worker']['document_number'],
                    $data['worker']['name'],
                    $data['worker']['phones'],
                    $data['worker']['email'],
                    $data['worker']['photo']
                );

                header("HTTP/1.1 200 OK");
                echo json_encode($data);
                exit(0);
            }
        break;
/*
        case 'syncfrommobile':
            if (!isset($session['error'])) {
                include"./Models/_Payments.php";
                include"./Models/_Clients.php";

                $response = array();

                foreach ($data['payments'] as $payment) {
                    $payment_data = PaymentsModel::get_payment($payment['payment_id'])[0];
                    $status = PaymentsModel::update_payment(
                        $session['id'],
                        $payment_data['cashbox_id'],
                        $payment_data['payment_id'],
                        $payment_data['date_scheduled'],
                        $payment['date_collected'],
                        $payment['hour_collected'],
                        $payment_data['fee'],
                        $payment['debt_collected'],
                        $payment['observation']
                    );
                    if ($status==true) {
                        $response['payments'][] = array($payment['payment_id']=>"accepted");
                    }
                    else {
                        $response['payments'][] = array($payment['payment_id']=>"error");
                    }
                }

                foreach ($data['clients'] as $client) {
                    $status = ClientsModel::add_user(
                        $session['id'],
                        $client['route_id'],
                        $client['document_type'],
                        $client['document_number'],
                        $client['name'],
                        $client['alias'],
                        $client['address'],
                        $client['phone'],
                        '',
                        '',
                        $is_client=1,
                        ''
                    );
                    if ($status==true) {
                        $response['clients'][] = array($client['document_type']." ".$client['document_number']=>"accepted");
                    }
                    else {
                        $response['clients'][] = array($client['document_type']." ".$client['document_number']=>"error");
                    }

                }

                echo json_encode($response);
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
                exit(0);
            }
        break;

        case 'addmanualpayment':
            if (!isset($session['error'])) {
                include"./Models/_Payments.php";

                $payment = $data['payment'];

                $status = PaymentsModel::add_manual_payment(
                    $session['id'],
                    $payment['loan_id'],
                    $payment['date_collected'],
                    $payment['hour_collected'],
                    $payment['debt_collected']
                );
                if ($status===true) {

                    //echo json_encode($loan[0]);
                }
                else {
                    header("HTTP/1.1 403 Forbidden");
                    echo '{"error":"'.$status.'"}';
                    exit(0);
                }
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
                exit(0);
            }
        break;

        case 'addloan':
            if (!isset($session['error'])) {
                include"./Models/_Routes.php";
                include"./Models/_Loans.php";

                $loans = $data['loan'];


                $filter['user_id'] = $session['id'];
                $filter['user_role'] = $session['role'];
                $filter['route_status'] = '4';

                $routes = RoutesModel::get_routes($filter);
                $route = $routes[0];
                $settings = RoutesModel::get_settings($route['route_id']);

                $debt = intval($loans['initial_amount']) * (1 + (intval($loans['interest'])/100));
                $hour = date('H:i:s');

                $status = LoansModel::add_loan(
                    $loans['client_id'],
                    $route['route_id'],
                    $loans['loan_date']." ".$hour,
                    $hour,
                    "1",
                    $loans['interest'],
                    $loans['fees'],
                    $loans['period'],
                    $loans['collection_day'],
                    $loans['initial_amount'],
                    $debt,
                    $debt/intval($loans['fees']),
                    $loans['observations'],
                    $session['id'],
                    $settings
                );

                if ($status!==0) {
                    $filter['loan_date'] = $loans['loan_date'];
                    $filter['client_id'] = $loans['client_id'];

                    $loan = LoansModel::get_loans($filter);

                    if ($status==15) {
                        LoansModel::approve_loan(
                            $settings,
                            $loan[0],
                            $route,
                            $session['id']
                        );
                    }

                    echo json_encode($loan[0]);
                }
                else {

                    header("HTTP/1.1 403 Forbidden");
                    echo '{"error":"'.$status.'"}';
                    exit(0);
                }
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
                exit(0);
            }
        break;

        case 'addrequest':
            if (!isset($session['error'])) {
                include"./Models/_Routes.php";
                include"./Models/_Requests.php";

                $filter['user_id'] = $session['id'];
                $filter['user_role'] = $session['role'];
                $filter['route_status'] = '4';

                $routes = RoutesModel::get_routes($filter);
                $route = $routes[0];

                $status = RequestsModel::add_request(
                    $session['id'],
                    $route['cashbox_id'],
                    $data['request']['time_of_request'],
                    $data['request']['quantity_requested'],
                    $data['request']['movement_type_id'],
                    $data['request']['justification']
                );

                if ($status===0) {
                    $filter['request_date'] = $data['request']['time_of_request'];
                    $filter['quantity'] = $data['request']['quantity_requested'];
                    $filter['requested_by'] = $session['id'];

                    $request = RequestsModel::get_requests($filter);

                    echo json_encode($request[0]);
                }
                else {
                    header("HTTP/1.1 403 Forbidden");
                    echo '{"error":"'.$status.'"}';
                    exit(0);
                }
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
                exit(0);
            }
        break;

        case 'endshift':
            if (!isset($session['error'])) {
                include"./Models/_Routes.php";
                include"./Models/_Requests.php";

                $filter['user_id'] = $session['id'];
                $filter['user_role'] = $session['role'];
                $filter['route_status'] = '4';

                $routes = RoutesModel::get_routes($filter);
                $route = $routes[0];

                $expected_balance_at_closing = $route['balance'];

                $status = RoutesModel::close_route(
                    $route['route_id'],
                    $route['balance'],
                    $data['balance_at_closing'],
                    $data['unreported_expenses']
                );
                if ($status===0) {
                    echo '{"status":"OK"}';
                }
                else {
                    header("HTTP/1.1 403 Forbidden");
                    echo '{"error":"'.$status.'"}';
                    exit(0);
                }
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
                exit(0);
            }
        break;

        case 'sendmessage':
            if (!isset($session['error'])) {
                include"./Models/_Routes.php";
                include"./Models/_Messages.php";

                $filter['user_id'] = $session['id'];
                $filter['user_role'] = $session['role'];

                $routes = RoutesModel::get_routes($filter);
                $route = $routes[0];

                $filter['route_id'] = $route['route_id'];

                $status = false;
                foreach ($data['messages'] as $message) {

                    $status = MessagesModel::send_message(
                        $filter['route_id'],
                        $filter['user_id'],
                        $message['date'],
                        $message['text'],
                        'SENT'
                    );
                    if ($status!=0) {
                        break;
                    }
                }

                if ($status===0) {
                    echo '{"status":"RECIBIDO"}';
                }
                else {
                    header("HTTP/1.1 403 Forbidden");
                    echo '{"error":"'.$status.'"}';
                    exit(0);
                }
            }
            else {
                header("HTTP/1.1 403 Forbidden");
                echo json_encode($session);
                exit(0);
            }
        break;

        case 'syncmessages':
            if (!isset($session['error'])) {
                include"./Models/_Routes.php";
                include"./Models/_Messages.php";

                $filter['user_id'] = $session['id'];
                $filter['user_role'] = $session['role'];

                $routes = RoutesModel::get_routes($filter);
                $route = $routes[0];

                $filter['route_id'] = $route['route_id'];

                $data['messages'] = MessagesModel::get_messages($filter);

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
*/
        default:
            header("HTTP/1.1 400 Bad request");
            echo '{"error":"Bad request"}';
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
