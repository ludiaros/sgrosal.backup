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
                        PreselectionViews::pre($_POST);
                        if ($_POST['names'] != "" &&  $_POST['surnames'] != "" && $_POST['phone'] != "" && $_POST['email'] != "") {
                            PreselectionModel::add_application(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['candidate_id'],
                                $_POST['names'], 
                                $_POST['surnames'],
                                $_POST['address'],
                                $_POST['city'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['position'],
                                $_POST['application_date'],
                                $_POST['preselected']
                            );
                        }
                    } 
                    else {
                        $session = $_SESSION[$appname];
                        if (isset($_POST['candidate_id']) && $_POST['candidate_id'] != "") {
                            $session[$path]['preselection']['resume']['candidate_id'] = $_POST['candidate_id'];
                        }

                        $candidates = PreselectionModel::get_candidates($mode = 'FIRSTCOLUMNASKEY');
                        $positions = Utilities::get_deparments_positions();
                        $resume = isset($session[$path]['preselection']['resume']) ? $session[$path]['preselection']['resume'] : null;

                        PreselectionViews::open_container($home, $path, $group, $title);
                        PreselectionViews::form_add_candidate($path, $candidates, $positions, $resume);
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