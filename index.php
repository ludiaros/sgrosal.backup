<!DOCTYPE html>
<?php
include_once("./Config/settings.php");
define('HOME', $_INFO['home']); //Proteger archivos que estan en subdirectorios, de manera que solo puedan llamarse desde el index
?>
<html lang="es-CO">
    <head>
        <meta http-equiv='content-type' content='application/xhtml+xml; charset=utf-8' />
        <meta name='viewport' content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0'>
        <link rel="shorcut icon" type="image/png" href="./Resources/img/logo128px.png" />

        <title>
            <?php
            echo $_INFO['name']." - ".$_INFO['version']." by ";
            foreach ($_INFO['author'] as $author) {
                echo""."$author / ";
            }
            ?>
        </title>
        <!--<link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.4.2/css/all.css' integrity='sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns' crossorigin='anonymous'>-->

        <link rel='stylesheet' type='text/css' media='screen' href='<?php echo $_INFO['ex-path']; ?>/fontawesome/css/all.css' />

        <link rel='stylesheet' type='text/css' media='screen' href='<?php echo $_INFO['css-path']; ?>/reset.css' />
        <link rel='stylesheet' type='text/css' media='screen' href='<?php echo $_INFO['css-path']; ?>/style.css' />
        <link rel='stylesheet' type='text/css' media='print' href='<?php echo $_INFO['css-path']; ?>/print.css' />
        <!--<link rel='stylesheet' type='text/css' media='screen' href='<?php echo $_INFO['css-path']; ?>/debug.css' />-->

        <!--<script src='https://cdn.jsdelivr.net/npm/@shopify/draggable@1.0.0-beta.8/lib/draggable.bundle.js'></script>-->
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/MooTools-Core-1.6.0.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/MooTools-More-1.6.0.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/Chart.bundle.min.js'></script>

        <!--<script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/utils.db.js'></script>-->
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/utils.general.js'></script>
    </head>

    <body id='myPage'>
        <?php //echo "<script>alert(screen.availWidth + ', ' + screen.availHeight);</script>"; ?>
        <?php include_once("Controllers/AppController.php"); ?>
        <br/>
    </body>
</html>
