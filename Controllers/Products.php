﻿<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Products.php");

        $path = $module['path'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    //ProductsModel::update_prices("./files/prices");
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
                    ProductsModel::update_section($_POST['product_id'], $_POST['section']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'category':
                    ProductsModel::update_category($_POST['product_id'], $_POST['category_id']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'plant':
                    ProductsModel::update_plant($_POST['product_id'], $_POST['plant_id']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'packing':
                    ProductsModel::update_packing($_POST['product_id'], $_POST['packing']);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $product = ProductsModel::get_product($paths[3]);

                        $filter['status'] = array(2);
                        $products = ProductsModel::get_products($filter);

                        ProductsViews::open_container($title);
                        ProductsViews::form_edit_product($path, $product[0], $products);
                        ProductsViews::close_container();
                    }
                    break;

                case 'control':

                    if (isset($_POST['product_id'])) {
                        $_SESSION[$appname][$path]['control']['resume']['control_date'] = $_POST['control_date'];
                        $_SESSION[$appname][$path]['control']['resume']['department_id'] = $_POST['department_id'];
                        $_SESSION[$appname][$path]['control']['resume']['observations'] = $_POST['observations'];
                        $_SESSION[$appname][$path]['control']['items'][$_POST['product_id']] = $_POST['product_id'];

                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='CREATE') {
                            /*ProductsModel::add_inventory_control(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['control_date'],
                                $_POST['department_id'],
                                $_POST['observations'],
                                $_SESSION[$appname][$path]['control']['items']
                            );*/
                        }
                        unset($_SESSION[$appname][$path]['control']);
                    }

                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['status'] = array(2);
                    $departments = WorkersModel::get_departments();
                    $products = ProductsModel::get_products($filter);

                    $filter['id'] = (isset($_SESSION[$appname][$path]['control']['items']) ? $_SESSION[$appname][$path]['control']['items'] : array());
                    $resume = (isset($_SESSION[$appname][$path]['control']['resume']) ? $_SESSION[$appname][$path]['control']['resume'] : null);
                    $items = ProductsModel::get_products($filter);

                    ProductsViews::open_container($title);
                    ProductsViews::form_inventory_control($path, $departments, $products, $resume, $items);
                    ProductsViews::close_container();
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

                        ProductsViews::open_container($title);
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
            $filter['status'] = array(2);
            $plants = PlantsModel::get_plants($filter);

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(0,1,2,3);

            $filter['status_options'] = Utilities::get_status_descriptions('products');

            $products = ProductsModel::get_products($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $products);
            $products = $paginator['slice'];

            ProductsViews::open_container($title);
            ProductsViews::form_actions($path, $actions);
            ProductsViews::form_filter($path, $filter);
            ProductsViews::list_products($path, $products, $categories=null, $plants, $actions);
            ProductsViews::form_pagination($path, $paginator);
            ProductsViews::close_container();
        }

        return ProductsViews::output(true);
    }
}
?>