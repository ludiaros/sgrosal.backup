﻿<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Products.php");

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

                /*case 'section':
                    ProductsModel::update_section($_POST['product_id'], $_POST['section']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'category':
                    ProductsModel::update_category($_POST['product_id'], $_POST['category_id']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'packing':
                    ProductsModel::update_packing($_POST['product_id'], $_POST['packing']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;*/

                case 'add':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            header('Access-Control-Allow-Origin: *');
                            $photo_status = ($_FILES['photo']['error']==0 ? Utilities::save_photo($_FILES['photo']) : "");
                            if ($photo_status!='') {
                                ProductsModel::add_image(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['product_id'],
                                    $photo_status,
                                    $_POST['comments']
                                );
                            }
                        }
                        if ($_POST['action']=='DELETE') {
                            ProductsModel::remove_image($_POST['image_id']);
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $lines = ProductsModel::get_pg_lines();
                        $plants = PlantsModel::get_plants();

                        ProductsViews::open_container($home, $path, $group, $title);
                        ProductsViews::form_add_product($path, $lines, $plants);
                        ProductsViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            header('Access-Control-Allow-Origin: *');
                            $photo_status = ($_FILES['photo']['error']==0 ? Utilities::save_photo($_FILES['photo']) : "");
                            if ($photo_status!='') {
                                ProductsModel::add_image(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['product_id'],
                                    $photo_status,
                                    $_POST['comments']
                                );
                            }
                        }
                        if ($_POST['action']=='DELETE') {
                            ProductsModel::remove_image($_POST['image_id']);
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $product = ProductsModel::get_product($paths[3]);
                        $prices = ProductsModel::get_product_prices($paths[3]);
                        $existences = ProductsModel::get_product_existences($paths[3]);
                        $images = ProductsModel::get_product_images($paths[3]);

                        ProductsViews::open_container($home, $path, $group, $title);
                        ProductsViews::form_edit_product($path, $product[0], $prices, $existences, $images);
                        ProductsViews::close_container();
                    }
                    break;

                case 'sync':
                    ProductsModel::sync_pg_products();
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'prices':
                    ProductsModel::update_prices();
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'transfer':
                    if (isset($_POST['action'])) {
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = array(2);
                        $products = ProductsModel::get_products($filter);

                        ProductsViews::open_container($home, $path, $group, $title);
                        ProductsViews::form_inventory_transfer($path, $products);
                        ProductsViews::close_container();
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
            $filter['status'] = [2];
            $plants = PlantsModel::get_plants($filter);

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : '';
            $filter['lines']   = isset($session[$path]['filter']['lines'])   ? $session[$path]['filter']['lines']   : ['12', '16', '18', '20', '27', '29', '33', '40'];
            $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [2, 3];

            $filter['status_options'] = Utilities::get_status_descriptions('all');
            $filter['line_options'] = ProductsModel::get_lines();

            $filter['order'] = "products.status DESC, products.product_id ASC";
            $products = ProductsModel::get_products($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $products);
            $products = $paginator['slice'];

            ProductsViews::open_container($home, $path, $group, $title);
            ProductsViews::form_actions($path, $actions);
            ProductsViews::form_filter($path, $filter);
            ProductsViews::list_products($path, $products, $plants, $actions);
            ProductsViews::form_pagination($path, $paginator);
            ProductsViews::close_container();
        }

        return ProductsViews::output(true);
    }
}
?>