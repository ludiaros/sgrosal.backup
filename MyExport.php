<?php
include_once('Mysqldump.php');

try {
    $dump = new Mysqldump('mysql:host=localhost;dbname=sgrosal', 'root', '');
    $dump->start('sgrosal.sql');
}
catch (\Exception $e) {
    echo 'mysqldump-php error: ' . $e->getMessage();
}
?>