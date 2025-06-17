﻿<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Laboratory.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Laboratory.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if (!in_array($paths[2], ['filter', 'page']) && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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

                case 'section':
                    LaboratoryModel::update_section($_POST['product_id'], $_POST['section']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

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

            $filter['order'] = "plants.common_name ASC";
            $filter['status'] = [2];
            $plants = PlantsModel::get_plants($filter);

            $filter = LaboratoryModel::get_default_filter($path, $filter, $session);

            $filter['status_options'] = Utilities::get_status_descriptions('all');
            $filter['line_options'] = LaboratoryModel::get_lines();

            $filter['order'] = "products.status DESC, products.product_id ASC";
            $products = LaboratoryModel::get_products($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $products);
            $products = $paginator['slice'];

            LaboratoryViews::open_container($home, $path, $group, $title);
            LaboratoryViews::form_actions($path, $actions);
            LaboratoryViews::form_filter($path, $filter);
            LaboratoryViews::list_products($path, $products, $plants, $actions);
            LaboratoryViews::form_pagination($path, $paginator);
            LaboratoryViews::close_container();
        }

        return LaboratoryViews::output(true);
    }
}
?>