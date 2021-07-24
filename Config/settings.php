<?php
session_start();
date_default_timezone_set('America/Bogota');

$_INFO['home']              = "http://".$_SERVER['HTTP_HOST']."/sgrosal";
$_INFO['name']              = "Vivero El Rosal";
$_INFO['description']       = "Vivero El Rosal - Gestion de recursos";
$_INFO['version']           = "V 0.1, 2021-07-09";
$_INFO['author'][]          = "PSI Mobile - LuDiArOs";

$_INFO['img-path']          = $_INFO['home']."/Resources/img";
$_INFO['css-path']          = $_INFO['home']."/Resources/styles";
$_INFO['js-path']           = $_INFO['home']."/Resources/javascript";
$_INFO['ex-path']           = $_INFO['home']."/Resources/vendor";
$_INFO['default-location']  = $_INFO['home']."/login";
$_INFO['error-404']         = $_INFO['home']."/404";
$_INFO['error-503']         = $_INFO['home']."/503";
?>
