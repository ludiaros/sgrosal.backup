<?php
ini_set('memory_limit', '1024M');
ini_set('max_execution_time ', '240');

$command = "C:\wamp64\bin\mariadb\mariadb10.5.4\bin\mysqldump.exe -usgrosal -pSGRosal.DB.2021";

if (isset($_GET['tables']) && str_contains($_GET['tables'], ',')) {
    $command .= " sgrosal --tables ".str_replace(',', ' ', $_GET['tables']);
}
else {
    $command .= " --databases sgrosal";
}

if (isset($_GET['nodata'])) {
    $command .= " --no-data";
}

$output = shell_exec($command);
header('Content-Type: application/octet-stream');
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=\"sgrosal.sql\"");
echo $output;
exit;
?>
