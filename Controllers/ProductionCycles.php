<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/ProductionCycles.php");
        include_once("./Models/Plants.php");
        include_once("./Views/ProductionCycles.php");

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
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'page':
                    $_SESSION[$appname][$path]['page'] = $paths[3];
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'add':
                    if (isset($_POST['action'])) {
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        /*$plants = CyclesModel::get_product($paths[3]);

                        $filter['status'] = array(2);
                        $Cycles = CyclesModel::get_Cycles($filter);

                        CyclesViews::open_container($home, $path, $group, $title);
                        CyclesViews::form_add_production_cycle($path);
                        CyclesViews::close_container();*/
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                    }
                    else {
                        $cycle = CyclesModel::get_production_cycle($paths[3]);

                        CyclesViews::open_container($home, $path, $group, $title);
                        CyclesViews::form_edit_production_cycle($path, $cycle);
                        CyclesViews::close_container();
                    }
                    break;

                /*case 'section':
                    CyclesModel::update_section($_POST['product_id'], $_POST['section']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;*/

                default:
                    echo "<script>window.history.go(-1);</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [180];

            $filter['status_options'] = Utilities::get_status_descriptions('cycles');

            $cycles = CyclesModel::get_production_cycles($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $cycles);
            $cycles = $paginator['slice'];

            CyclesViews::open_container($home, $path, $group, $title);
            CyclesViews::form_actions($path, $actions);
            CyclesViews::form_filter($path, $filter);
            CyclesViews::list_production_cycles($path, $cycles, $actions);
            CyclesViews::form_pagination($path, $paginator);
            CyclesViews::close_container();
        }

        return CyclesViews::output(true);
    }
}
?>