﻿<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Catalogs.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Catalogs.php");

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
                        if ($_POST['catalog_id']!='') {
                            CatalogsModel::add_image(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['catalog_id'],
                                $photo_status,
                                $_POST['comments']
                            );
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        //$catalog = CatalogsModel::get_catalog($paths[3]);

                        CatalogsViews::open_container($home, $path, $group, $title);
                        CatalogsViews::form_add_catalog($path);
                        CatalogsViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($paths[4]) && $paths[4]=='remove') {
                        CatalogsModel::remove_image($paths[5]);
                        echo "<script>window.history.go(-1);</script>";
                    }

                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = ($_FILES['photo']['error']==0 ? Utilities::save_photo($_FILES['photo']) : "");
                        if ($photo_status!='') {
                            CatalogsModel::add_image(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['catalog_id'],
                                $photo_status,
                                $_POST['comments']
                            );
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $catalog = CatalogsModel::get_catalog($paths[3]);
                        $prices = CatalogsModel::get_catalog_prices($paths[3]);
                        $existences = CatalogsModel::get_catalog_existences($paths[3]);
                        $images = CatalogsModel::get_catalog_images($paths[3]);

                        CatalogsViews::open_container($home, $path, $group, $title);
                        CatalogsViews::form_edit_catalog($path, $catalog[0], $prices, $existences, $images);
                        CatalogsViews::close_container();
                    }
                    break;

                case 'sync':
                    CatalogsModel::sync_pg_catalogs();
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'prices':
                    CatalogsModel::update_prices();
                    break;

                case 'transfer':
                    if (isset($_POST['action'])) {
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = array(2);
                        $catalogs = CatalogsModel::get_catalogs($filter);

                        CatalogsViews::open_container($home, $path, $group, $title);
                        CatalogsViews::form_inventory_transfer($path, $catalogs);
                        CatalogsViews::close_container();
                    }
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
            $filter['status'] = array(2);
            $plants = PlantsModel::get_plants($filter);

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : '';
            $filter['lines']   = isset($session[$path]['filter']['lines'])   ? $session[$path]['filter']['lines']   : ['12', '16', '18', '20', '27', '29', '33', '40'];
            $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [1, 2];

            $filter['status_options'] = Utilities::get_status_descriptions('all');
            $filter['line_options'] = CatalogsModel::get_lines();

            $catalogs = CatalogsModel::get_catalogs($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $catalogs);
            $catalogs = $paginator['slice'];

            CatalogsViews::open_container($home, $path, $group, $title);
            CatalogsViews::form_actions($path, $actions);
            CatalogsViews::form_filter($path, $filter);
            CatalogsViews::list_catalogs($path, $catalogs, $plants, $actions);
            CatalogsViews::form_pagination($path, $paginator);
            CatalogsViews::close_container();
        }

        return CatalogsViews::output(true);
    }
}
?>