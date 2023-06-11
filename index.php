<!DOCTYPE html>
<?php
include_once("./Config/settings.php");
define('HOME', $_INFO['home']); //Proteger archivos que estan en subdirectorios, de manera que solo puedan llamarse desde el index
?>
<html lang="es-CO">
    <head>
        <meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0'>
        <link rel='icon' type='image/x-icon' href='<?php echo $_INFO['home'].'/favicon.ico'?>'>

        <title>Vivero El Rosal - SG</title>
        <!--<link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.4.2/css/all.css' integrity='sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns' crossorigin='anonymous'>-->

        <link rel='stylesheet' type='text/css' media='screen' href='<?php echo $_INFO['ex-path']; ?>/fontawesome/6.4.0/css/all.css' />

        <link rel='stylesheet' type='text/css' media='screen' href='<?php echo $_INFO['css-path']; ?>/style.css' />
        <link rel='stylesheet' type='text/css' media='print' href='<?php echo $_INFO['css-path']; ?>/print.css' />
        <!--<link rel='stylesheet' type='text/css' media='screen' href='<?php echo $_INFO['css-path']; ?>/debug.css' />-->

        <!-- Quill.js library -->
        <script src="//cdn.quilljs.com/1.3.6/quill.js"></script>
        <link href="//cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

        <!-- Bootstrap library -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

        <!--<script src='https://cdn.jsdelivr.net/npm/@shopify/draggable@1.0.0-beta.8/lib/draggable.bundle.js'></script>-->
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/MooTools-Core-1.6.0.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/MooTools-More-1.6.0.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/Chart.bundle.min.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/html2canvas.min.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/moment.min.js'></script>

        <!--<script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/utils.db.js'></script>-->
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/utils.editor.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/utils.general.js'></script>
        <script type='text/javascript' src='<?php echo $_INFO['js-path']; ?>/utils.notifications.js'></script>
    </head>

    <body class="container-fluid m-0 p-0">
        <?php //echo "<script>alert(screen.availWidth + ', ' + screen.availHeight);</script>"; ?>
        <?php include_once("Controllers/AppController.php"); ?>
        <br/>
    </body>
</html>
