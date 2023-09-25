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

                case 'section':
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

                        ProductsViews::open_container($home, $path, $group, $title);
                        ProductsViews::form_edit_product($path, $product[0]);//, $products);
                        ProductsViews::close_container();
                    }
                    break;

                case 'control':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $session = (isset($_SESSION[$appname][$path]) ? $_SESSION[$appname][$path] : null);
                    $filter['control_status'] = (isset($session['filter']['control_status']) && is_numeric($session['filter']['control_status']) ? $session['filter']['control_status'] : 3);

                    if (isset($paths[3])) {

                        if ($paths[3]=='filter') {
                            $_SESSION[$appname][$path]['filter']['control_status'] = $paths[4];
                            echo "<script>window.location.href = '$path/control';</script>";
                        }

                        if ($paths[3]=='view') {
                            if (isset($_POST['index'])) {
                                $item = $_POST['items'][$_POST['index']];

                                ProductsModel::add_control_item_observation(
                                    $_SESSION[$appname]['profile']['id'],
                                    $item['control_id'],
                                    $item['product_id'],
                                    $item['observations']
                                );

                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                $filter['control_id'] = $paths[4];
                                $control_items = ProductsModel::get_inventory_control_items($filter);

                                ProductsViews::open_container($home, $path, $group, $title);
                                ProductsViews::form_view_inventory_control($path, $control_items);
                                ProductsViews::close_container();
                            }
                        }

                        if ($paths[3]=='print') {

                            if (isset($_POST['index'])) {
                                $item = $_POST['items'][$_POST['index']];

                                ProductsModel::add_control_item_observation(
                                    $_SESSION[$appname]['profile']['id'],
                                    $item['control_id'],
                                    $item['product_id'],
                                    $item['observations']
                                );

                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                $full = (isset($paths[5]) ? $paths[5] : false);
                                $filter['control_id'] = $paths[4];
                                $control_items = ProductsModel::get_inventory_control_items($filter);

                                ProductsViews::open_container($home, $path, $group, $title);
                                ProductsViews::form_print_inventory_control($path, $control_items, $full);
                                ProductsViews::close_container();



                                echo "
                                    <script>
                                        window.onafterprint = function(event) { window.history.go(-1); }
                                        window.print();
                                    </script>
                                ";
                            }
                        }

                        if ($paths[3]=='copy') {
                            unset($_SESSION[$appname][$path]['control']['items']);

                            $filter['control_id'] = $paths[4];
                            $control_items = ProductsModel::get_inventory_control_items($filter);

                            foreach ($control_items as $item) {
                                $_SESSION[$appname][$path]['control']['items'][$item['product_id']] = "'".$item['product_id']."'";
                            }

                            echo "<script>window.location.href = '$path/control';</script>";
                        }

                        if ($paths[3]=='review') {
                            ProductsModel::update_inventory_control(
                                $_SESSION[$appname]['profile']['id'],
                                $paths[4]
                            );

                            echo "<script>window.location.href = '$path/control';</script>";
                        }

                        if ($paths[3]=='update') {
                            $item = $_POST['items'][$_POST['index']];

                            ProductsModel::update_inventory_control_item(
                                $_SESSION[$appname]['profile']['id'],
                                $item['control_id'],
                                $item['product_id'],
                                $item['reported'],
                                $item['details']
                            );

                            echo "<script>window.location.href = '$path/control';</script>";
                        }
                    }
                    else {
                        if (isset($_POST['product_id']) && !isset($_POST['action'])) {
                            $_SESSION[$appname][$path]['control']['resume']['control_date'] = $_POST['control_date'];
                            $_SESSION[$appname][$path]['control']['resume']['warehouse_id'] = $_POST['warehouse_id'];
                            $_SESSION[$appname][$path]['control']['resume']['worker_id'] = $_POST['worker_id'];
                            $_SESSION[$appname][$path]['control']['resume']['worker_name'] = $_POST['worker_name'];
                            $_SESSION[$appname][$path]['control']['resume']['observations'] = $_POST['observations'];

                            if ($_POST['product_id']!='') {
                                $_SESSION[$appname][$path]['control']['items'][trim($_POST['product_id'])] = "'".trim($_POST['product_id'])."'";
                            }
                            if ($_POST['line_id']!='') {
                                $_SESSION[$appname][$path]['control']['items'] = ProductsModel::get_product_ids_by_line($_POST['line_id']);
                            }
                        }

                        if (isset($_POST['action'])) {
                            if ($_POST['action']=="CREATE") {
                                if (isset($_SESSION[$appname][$path]['control']['items']) && count($_SESSION[$appname][$path]['control']['items'])>0) {
                                    $status = ProductsModel::add_inventory_control(
                                        $_SESSION[$appname]['profile']['id'],
                                        $_POST['control_date'],
                                        $_POST['warehouse_id'],
                                        $_POST['worker_id'],
                                        $_POST['observations'],
                                        $_SESSION[$appname][$path]['control']['items']
                                    );
                                    if ($status) {
                                        unset($_SESSION[$appname][$path]['control']['resume']);
                                        echo "<script>window.location.href = '$path/control';</script>";
                                    }
                                }
                            }
                            if ($_POST['action']=="CLEAR") {
                                unset($_SESSION[$appname][$path]['control']);
                            }
                        }
                        if (isset($_POST['delete'])) {
                            unset($_SESSION[$appname][$path]['control']['items'][$_POST['delete']]);
                        }

                        if (in_array($_SESSION[$appname]['profile']['role'], ['devel', 'AD01', 'AX01', 'IV01', 'PR05'])) {

                            $filter['status'] = array(2);
                            $filter['has_storage'] = true;
                            $warehouses = ProductsModel::get_warehouses($filter);

                            $filter['status'] = array(2);
                            $filter['with_account'] = true;
                            $workers = WorkersModel::get_workers($filter);

                            $filter['status'] = array(2);
                            //$products = ProductsModel::get_products($filter);
                            $products = ProductsModel::get_pg_products();
                            $lines = ProductsModel::get_pg_lines();

                            $resume = (isset($_SESSION[$appname][$path]['control']['resume']) ? $_SESSION[$appname][$path]['control']['resume'] : null);
                            $filter['id'] = (isset($_SESSION[$appname][$path]['control']['items']) ? $_SESSION[$appname][$path]['control']['items'] : ["''"]);
                            $filter['id'] = (count($filter['id'])>0 ? $filter['id'] : ["''"]);
                            $filter['order'] = "products.product_description";
                            $items = ProductsModel::get_products($filter);

                            $filter['order'] = "inventory_controls.control_date";
                            $controls = ProductsModel::get_inventory_controls($filter);

                            ProductsViews::open_container($home, $path, $group, $title);
                            ProductsViews::form_add_inventory_control($path, $warehouses, $workers, $products, $lines, $resume, $items, $filter['control_status'], $controls);
                            ProductsViews::close_container();
                        }
                        else {
                            $filter['order'] = "inventory_control_items.status, inventory_controls.control_date";
                            $control_items = ProductsModel::get_inventory_control_items($filter);

                            ProductsViews::open_container($home, $path, $group, $title);
                            ProductsViews::form_update_inventory_control($path, $control_items);
                            ProductsViews::close_container();
                        }
                    }
                    break;

                case 'sync':
                    ProductsModel::sync_pg_products();
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'prices':
                    ProductsModel::update_prices();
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
            $filter['status'] = array(2);
            $plants = PlantsModel::get_plants($filter);

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : '';
            $filter['lines']   = isset($session[$path]['filter']['lines'])   ? $session[$path]['filter']['lines']   : ['12', '16', '18', '20', '27', '29', '33', '40'];
            $filter['status']  = isset($session[$path]['filter']['status'])  ? $session[$path]['filter']['status']  : [1, 2];

            $filter['status_options'] = Utilities::get_status_descriptions('all');
            $filter['line_options'] = ProductsModel::get_lines();

            $products = ProductsModel::get_products($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $products);
            $products = $paginator['slice'];

            ProductsViews::open_container($home, $path, $group, $title);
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
