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
        
        OrganizatonialStructureViews::open_container($home, $path, $group, $title);
        OrganizatonialStructureViews::show_organigram($home, $path);
        OrganizatonialStructureViews::close_container();
        
        return OrganizatonialStructureViews::output(true);
    }

}

?>