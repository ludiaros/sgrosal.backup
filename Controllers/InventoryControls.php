<?php
class Controller {
    public function _construct() {

    }

    public function start($home, $module, $paths, $appname) {
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Controls.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];
        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
        if(isset($paths[2])) {
            /*if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }*/

            switch($paths[2]) {
                case "view":
                    if(isset($_POST['index'])) {
                        $item = $_POST['items'][$_POST['index']];
                        ProductsModel::add_control_item_observation(
                            $_SESSION[$appname]['profile']['id'],
                            $item['control_id'],
                            $item['product_id'],
                            $item['observations']
                        );
                        echo "<script>window.history.go(-1);</script>";
                    } else {
                        $filter['control_id'] = $paths[3];
                        $control_items = ProductsModel::get_inventory_control_items($filter);
                        ControlsViews::open_container($home, $path, $group, $title);
                        ControlsViews::form_view_inventory_control($path,$control_items);
                        ControlsViews::close_container();
                    }
                break;

                case "print":
                    $full = (isset($paths[4]) ? $paths[4]: null);
                    $filter['control_id'] = $paths[3];
                    $control_items = ProductsModel::get_inventory_control_items($filter);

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
            }
        } else {
            if (in_array($_SESSION[$appname]['profile']['role'], ['devel', 'AD01', 'AX01', 'IV01', 'PR05'])) {
                $filter['order'] = "inventory_controls.control_date";
                $controls = ProductsModel::get_inventory_controls($filter);
                ControlsViews::open_container($home, $path, $group, $title);
                ControlsViews::list_controls($path,$controls);
                ControlsViews::close_container();
            }

        }

        return ControlsViews::output(true);

    }
}
?>