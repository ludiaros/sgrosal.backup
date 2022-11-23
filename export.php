<?php
ini_set('memory_limit', '1024M');

$output = shell_exec("C:\wamp64\bin\mariadb\mariadb10.5.4\bin\mysqldump.exe -usgrosal -pSGRosal.DB.2021 --databases sgrosal");

header('Content-Type: application/octet-stream');
header("Content-Transfer-Encoding: Binary");
header("Content-disposition: attachment; filename=\"sgrosal.sql\"");
echo $output;
exit;
?>
