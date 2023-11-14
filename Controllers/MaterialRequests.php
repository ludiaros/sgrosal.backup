<?php
class Controller {
    public function __construct() {

    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Views/MaterialRequests.php");
        include_once("./Models/MaterialRequests.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");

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

                case 'page':
                    break;

                case 'add':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if(isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['material_requests']['materials'][$_POST['delete']]);
                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action'] == 'CREATE') {
                            if (isset($_SESSION[$appname][$path]['material_requests']['materials']) && count($_SESSION[$appname][$path]['material_requests']['materials']) > 0 && !empty($_POST['worker_id'])) {
                                $status = MaterialRequestsModel::add_material_request(
                                    $_POST['worker_id'],
                                    $_POST['observations'],
                                    $_SESSION[$appname]['profile']['id'],
                                    $_SESSION[$appname][$path]['material_requests']['materials']
                                );

                                if ($status) {
                                    unset($_SESSION[$appname][$path]['material_requests']['materials']);
                                    unset($_SESSION[$appname][$path]['material_requests']['resume']);
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                            }
                        }

                        if ($_POST['action'] == 'CLEAR') {
                            unset($_SESSION[$appname][$path]['material_requests']);
                            echo "<script>window.location.href = '$path/add';</script>";
                        }

                        if ($_POST['action'] == 'ADD') {
                            $_SESSION[$appname][$path]['material_requests']['resume']['worker_id'] = $_POST['worker_id'];
                            $_SESSION[$appname][$path]['material_requests']['resume']['worker_name'] = $_POST['worker_name'];
                            $_SESSION[$appname][$path]['material_requests']['resume']['observations'] = $_POST['observations'];

                            if (isset($_POST['product_id']) && $_POST['product_id'] != '') {
                                $_SESSION[$appname][$path]['material_requests']['materials'][$_POST['product_id']]['product_id'] = $_POST['product_id'];
                                $_SESSION[$appname][$path]['material_requests']['materials'][$_POST['product_id']]['quantity'] = $_POST['quantity'];
                                $_SESSION[$appname][$path]['material_requests']['materials'][$_POST['product_id']]['details'] = $_POST['details'];
                            }

                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    } 
                    else {

                        $session = $_SESSION[$appname];

                        $filter['employee'] = true;
                        $workers = WorkersModel::get_workers($filter);
                        $products = ProductsModel::get_products(null, $mode = 'FIRSTCOLUMNASKEY');

                        $resume = isset($session[$path]['material_requests']['resume']) ? $session[$path]['material_requests']['resume'] : null;
                        $items = isset($session[$path]['material_requests']['materials']) ? $session[$path]['material_requests']['materials'] : null;

                        MaterialRequestsViews::open_container($home, $path, $group, $title);
                        MaterialRequestsViews::form_add_request($path, $workers, $products, $items, $resume);
                        MaterialRequestsViews::close_container();
                    }

                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $loaned_materials = MaterialRequestsModel::get_loaned_materials();
            MaterialRequestsViews::pre($loaned_materials);
            MaterialRequestsViews::open_container($home, $path, $group, $title);
            MaterialRequestsViews::list_loaned_material($path, $loaned_materials);
            MaterialRequestsViews::form_actions($path, $actions);
            MaterialRequestsViews::close_container();
        }

        return MaterialRequestsViews::output(true);
    }
}
?>