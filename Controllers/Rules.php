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

        if (isset($paths[2])) {

            switch($paths[2]) {
                case "1":
                    OrganizatonialStructureViews::open_container($home, $path, $group, $title);
                    OrganizatonialStructureViews::show_rules_SST($home, $path);
                    OrganizatonialStructureViews::close_container();
                break;

                case "2":
                    OrganizatonialStructureViews::open_container($home, $path, $group, $title);
                    OrganizatonialStructureViews::show_rules_2($home, $path);
                    OrganizatonialStructureViews::close_container();
                break;

                case "3":
                    OrganizatonialStructureViews::open_container($home, $path, $group, $title);
                    OrganizatonialStructureViews::show_regulation($home, $path);
                    OrganizatonialStructureViews::close_container();
                break;
            }
        } 
        else {
            OrganizatonialStructureViews::open_container($home, $path, $group, $title);
            OrganizatonialStructureViews::show_rules_SST($home, $path);
            OrganizatonialStructureViews::close_container();
        }

        return OrganizatonialStructureViews::output(true);
    }
}
?>