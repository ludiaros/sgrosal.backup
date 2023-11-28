<?php
class Controller {
    public function __construct() {
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
        include_once('./Models/Preselection.php');
        include_once('./Views/Preselection.php');

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    break;
                case 'add':
                    if(isset($_POST['action'])) {

                    } else {
                        $candidates = PreselectionModel::get_candidates();
                        $positions = Utilities::get_deparments_positions();

                        PreselectionViews::open_container($home, $path, $group, $title);
                        PreselectionViews::form_add_candidate($path, $candidates, $positions, null);
                        PreselectionViews::close_container();
                    }
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            PreselectionViews::open_container($home, $path, $group, $title);
            PreselectionViews::form_actions($path, $actions);
            PreselectionViews::close_container();
        }

        return PreselectionViews::output(true);
    }
}
?>