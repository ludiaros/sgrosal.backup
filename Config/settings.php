<?php
session_start();
date_default_timezone_set('America/Bogota');
ini_set('memory_limit', '2048M');
ini_set("xdebug.mode", "off");

$_INFO['home']              = "http://".$_SERVER['HTTP_HOST']."/sgrosal";
$_INFO['name']              = "Vivero El Rosal";
$_INFO['description']       = "Vivero El Rosal - Sistema de Gestión";
$_INFO['version']           = "V 1.1, 2021-10-04";
$_INFO['author'][]          = "LuDiArOs";

$_INFO['img-path']          = $_INFO['home']."/Resources/img";
$_INFO['css-path']          = $_INFO['home']."/Resources/styles";
$_INFO['js-path']           = $_INFO['home']."/Resources/javascript";
$_INFO['ex-path']           = $_INFO['home']."/vendor";
$_INFO['default-location']  = $_INFO['home']."/login";
$_INFO['error-404']         = $_INFO['home']."/404";
$_INFO['error-503']         = $_INFO['home']."/503";
?>