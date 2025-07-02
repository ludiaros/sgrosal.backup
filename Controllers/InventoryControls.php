<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Models/InventoryControls.php");
        include_once("./Views/InventoryControls.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch($paths[2]) {
                case 'filter':
                    ControlsViews::pre($_POST);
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
                                $status = InventoryControlsModel::add_inventory_control(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['control_date'],
                                    $_POST['warehouse_id'],
                                    $_POST['worker_id'],
                                    $_POST['observations'],
                                    $_SESSION[$appname][$path]['control']['items']
                                );
                                if ($status) {
                                    unset($_SESSION[$appname][$path]['control']['resume']);
                                    echo "<script>window.location.href = '$path';</script>";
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
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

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
                    $controls = InventoryControlsModel::get_inventory_controls($filter);

                    ControlsViews::open_container($home, $path, $group, $title);
                    ControlsViews::form_add_inventory_control($path, $warehouses, $workers, $products, $lines, $resume, $items, $filter['status']);
                    ControlsViews::close_container();
                    break;

                case 'update':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['filter']['control_date_ini'] = $_POST['date_ini'];
                            $_SESSION[$appname][$path]['filter']['control_date_end'] = $_POST['date_end'];
                            $_SESSION[$appname][$path]['filter']['control_warehouse'] = $_POST['warehouse_id'];
                            $_SESSION[$appname][$path]['filter']['control_product'] = $_POST['control_product'];
                        }
                        if ($_POST['action']=='CLEAR') {
                            unset($_SESSION[$appname][$path]['filter']['control_date_ini']);
                            unset($_SESSION[$appname][$path]['filter']['control_date_end']);
                            unset($_SESSION[$appname][$path]['filter']['control_warehouse']);
                            unset($_SESSION[$appname][$path]['filter']['control_product']);
                        }
                    }

                    if(isset($_POST['items']) && isset($_POST['index'])) {
                        $item = $_POST['items'][$_POST['index']];

                        InventoryControlsModel::update_inventory_control_item(
                            $_SESSION[$appname]['profile']['id'],
                            $item['control_id'],
                            $item['product_id'],
                            $item['reported'],
                            $item['details']
                        );

                        echo "<script>window.location.href = '$path/update';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['warehouses'] = ProductsModel::get_warehouses($filter);

                        $filter['control_date_ini'] = $_SESSION[$appname][$path]['filter']['control_date_ini'] ?? '';
                        $filter['control_date_end'] = $_SESSION[$appname][$path]['filter']['control_date_end'] ?? date('Y-m-d');
                        $filter['control_warehouse'] = $_SESSION[$appname][$path]['filter']['control_warehouse'] ?? '';
                        $filter['control_product'] = $_SESSION[$appname][$path]['filter']['control_product'] ?? '';

                        $filter['order'] = "inventory_control_items.status, inventory_controls.control_date";
                        $items = InventoryControlsModel::get_inventory_control_items($filter);

                        ControlsViews::open_container($home, $path, $group, $title);
                        ControlsViews::form_update_inventory_control($path, $filter, $items);
                        ControlsViews::close_container();

                    }
                    break;

                case 'review':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    InventoryControlsModel::update_inventory_control(
                        $_SESSION[$appname]['profile']['id'],
                        $paths[3]
                    );
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'copy':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['control_id'] = $paths[3];
                    $items = InventoryControlsModel::get_inventory_control_items($filter);

                    foreach ($items as $item) {
                        $_SESSION[$appname][$path]['control']['items'][$item['product_id']] = "'".$item['product_id']."'";
                    }
                    echo "<script>window.location.href = '$path/add';</script>";
                    break;

                case 'print':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $full = (isset($paths[4]) ? $paths[4]: null);
                    $filter['control_id'] = $paths[3];
                    $control_items = InventoryControlsModel::get_inventory_control_items($filter);

                    ControlsViews::open_container($home, $path, $group, $title);
                    ControlsViews::form_print_inventory_control($path, $control_items, $full);
                    ControlsViews::close_container();
                    echo "
                        <script>
                            window.onafterprint = function(event) { window.history.go(-1); }
                            window.print();
                        </script>
                    ";
                    break;

                case 'view':
                    if (isset($_POST['index'])) {
                        $item = $_POST['items'][$_POST['index']];

                        InventoryControlsModel::add_control_item_observation(
                            $_SESSION[$appname]['profile']['id'],
                            $item['control_id'],
                            $item['product_id'],
                            $item['observations']
                        );

                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['control_id'] = $paths[3];
                        $control_items = InventoryControlsModel::get_inventory_control_items($filter);

                        ControlsViews::open_container($home, $path, $group, $title);
                        ControlsViews::form_view_inventory_control($path,$control_items);
                        ControlsViews::close_container();
                    }
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {
            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            if (in_array($_SESSION[$appname]['profile']['role'], ['VD03', 'CL01'])) {
                echo "<script>window.location.href = '$path/update';</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter = InventoryControlsModel::get_default_filter($path, $filter, $session);

            $filter['warehouse_options'] = ProductsModel::get_warehouses($filter);
            $filter['status_options'] = Utilities::get_status_descriptions('controls');

            $controls = InventoryControlsModel::get_inventory_controls($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $controls);
            $controls = $paginator['slice'];

            ControlsViews::open_container($home, $path, $group, $title);
            ControlsViews::form_actions($path, $actions);
            ControlsViews::form_filter($path, $filter);
            ControlsViews::list_controls($path,$controls);
            ControlsViews::form_pagination($path, $paginator);
            ControlsViews::close_container();
        }

        return ControlsViews::output(true);
    }
}
?>