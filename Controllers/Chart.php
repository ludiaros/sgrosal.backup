<?php
class Controller {
    public function __construct() {

    }

    public function start($home, $module, $paths, $appname) {
        
        include_once("./Views/OrganizatonialStructure.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];

        if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
            echo "<script>window.history.go(-1);</script>";
        }
        
    }

}

?>