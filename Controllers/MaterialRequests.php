<?php
class Controller {
    public function __construct() {

    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Views/MaterialRequests.php");
        include_once("./Models/Products.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if(isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch($paths[2]) {
                
                case 'filter':
                    break;

                case 'page':
                    break;

                case 'add':
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            MaterialRequestsViews::open_container($home, $path, $group, $title);
            MaterialRequestsViews::form_actions($path, $actions);
            MaterialRequestsViews::close_container();
        }

        return MaterialRequestsViews::output(true);
    }
}
?>