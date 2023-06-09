<?php
error_reporting(-1);
date_default_timezone_set('America/Bogota');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST,OPTIONS");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization, X-Auth-Token");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") {
    header("HTTP/1.1 200 Ok");
    die();
}

include "./Config/PG.php";
include "./Models/AppModel.php";

$paths = AppModel::getURL();

if (isset($paths[1])) {

    if ($_SERVER['REQUEST_METHOD']=="GET") {

        if ($paths[1]=="ventaspormes") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_sales_by_month()[1]);
        }

        /*if ($paths[1]=="personal") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_personal($paths[2]));
        }*/
    }
}
?>
