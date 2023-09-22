<?php
class Controller {
    public function _construct() {

    }

    public function start($home, $module, $paths, $appname) {
        include_once("./Models/Products.php");
        include_once("./Views/Controls.php");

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
            }
        } else {
            if (in_array($_SESSION[$appname]['profile']['role'], ['devel', 'AD01', 'AX01', 'IV01', 'PR05'])) {

                $filter['status'] = array(2);
                $filter['has_storage'] = true;
                $warehouses = ProductsModel::get_warehouses($filter);

                $filter['status'] = array(2);
                $filter['with_account'] = true;
                $workers = WorkersModel::get_workers($filter);

                $filter['status'] = array(2);
                $products = ProductsModel::get_pg_products();
                $lines = ProductsModel::get_pg_lines();
                $resume = (isset($_SESSION[$appname][$path]['control']['resume']) ? $_SESSION[$appname][$path]['control']['resume'] : null);
                $filter['id'] = (isset($_SESSION[$appname][$path]['control']['items']) ? $_SESSION[$appname][$path]['control']['items'] : []);
                $filter['order'] = "products.product_description";
                $items = ProductsModel::get_products($filter);

                $filter['order'] = "inventory_controls.control_date";
                $controls = ProductsModel::get_inventory_controls($filter);
                ControlsViews::open_container($home, $path, $group, $title);
                ControlsViews::list_controls();
                ControlsViews::close_container();
            }

        }

        return ControlsViews::output(true);

    }
}
?>