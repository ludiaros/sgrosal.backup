<?php
error_reporting(-1);

if (isset($_POST['action'])) {

    if ($_POST['action']=="NOTIFICATION") {

        include_once("../Config/settings.php");
        include_once("../Models/Requests.php");

        $request_model = new RequestsModel();
        $appname = $_INFO['name'];

        if (session_status() === PHP_SESSION_NONE) session_start();

        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
        $filter['user_referrer_id'] = $_SESSION[$appname]['referrer_id'];

        $pending_requests = $request_model->get_requests($filter, $where="requests.status=6");

        echo json_encode($pending_requests);
    }

    if ($_POST['action']=="TERRITORIES") {

        include_once("../Config/settings.php");
        include_once("../Models/Utilities.php");

        $utilities = new Utilities();

        if (session_status() === PHP_SESSION_NONE) session_start();

        /*$territories = array();
        $countries = $utilities->get_countries();
        foreach ($countries as $country) {
            $territories[$country['country_id']]['country_name'] = $country['country_name'];
            $cities = $utilities->get_cities($country['country_id']);
            foreach ($cities as $city) {
                $territories[$country['country_id']]['states'][$city['state']]['state_name'] = $city['state'];
                $territories[$country['country_id']]['states'][$city['state']]['cities'][$city['city_name']] = $city['city_name'];
            }
        }

        echo json_encode($territories);*/
    }

    if ($_POST['action']=="STATES") {

        include_once("../Config/settings.php");
        include_once("../Models/Utilities.php");

        $utilities = new Utilities();

        if (session_status() === PHP_SESSION_NONE) session_start();

        /*$states = $utilities->get_states($_POST['country_id']);

        echo json_encode($states);*/
    }

    if ($_POST['action']=="CITIES") {

        include_once("../Models/Utilities.php");

        $utilities = new Utilities();

        if (session_status() === PHP_SESSION_NONE) session_start();

        /*$cities = $utilities->get_cities($_POST['state']);

        echo json_encode($cities);*/
    }
}
?>
