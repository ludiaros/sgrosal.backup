<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Arrangements.php");
        include_once("./Models/Products.php");
        include_once("./Models/Plants.php");
        include_once("./Models/Utilities.php");
        include_once("./Views/Arrangements.php");

        $path = $module['path'];
        $title = $module['name'];
        $actions = $module['actions'];

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[2]) {
                case 'filter':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            if ($_POST['keyword']!='') { $_SESSION[$appname][$path]['filter']['keyword'] = $_POST['keyword']; }
                            if ($_POST['status']!='*') { $_SESSION[$appname][$path]['filter']['status'] = $_POST['status']; }
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']);
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'add':
                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = ($_FILES['photo']['error']==0 ? Utilities::save_photo($_FILES['photo']) : "");
                        if ($_POST['arrangement_description']!="") {
                            ArrangementsModel::add_arrangement(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['product_id'],
                                $_POST['arrangement_description'],
                                $_POST['tags'],
                                $_POST['substratum'],
                                $_POST['irrigation'],
                                $_POST['sunlight'],
                                $photo_status
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = array(2);
                        $filter['packing'] = array("'BONSAI'", "'KOKEDAMA'", "'TERRARIO'");
                        $products = ProductsModel::get_products($filter);

                        $tags = PlantsModel::get_tags(2);

                        ArrangementsViews::open_container($title);
                        ArrangementsViews::form_add_arrangement($path, $products, $tags);
                        ArrangementsViews::close_container();

                        if (isset($paths[4]) && $paths[4]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SAVE") {
                            header('Access-Control-Allow-Origin: *');
                            $photo_status = ($_FILES['photo']['error']==0 ? Utilities::save_photo($_FILES['photo']) : "");
                            if ($_POST['arrangement_description']!='') {
                                ArrangementsModel::edit_arrangement(
                                    $_POST['product_id'],
                                    $_POST['arrangement_description'],
                                    $_POST['tags'],
                                    $_POST['substratum'],
                                    $_POST['irrigation'],
                                    $_POST['sunlight'],
                                    $photo_status
                                );
                                echo "<script>window.location.href = '$path';</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        if ($_POST['action']=="CREATE") {
                            /*
CREATE TABLE `plant_arrangement_variants` (
  `product_id` varchar(20) NOT NULL,
  `variant_id` int(11) NOT NULL,
  `variant_photo` varchar(100) DEFAULT NULL,
  `variant_description` varchar(50) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `plant_arrangement_variants`
  ADD PRIMARY KEY (`product_id`,`variant_id`,`status`);
COMMIT;
*/
                            header('Access-Control-Allow-Origin: *');
                            $photo_status = ($_FILES['variant_photo']['error']==0 ? Utilities::save_photo($_FILES['variant_photo']) : "");
                            ArrangementsModel::add_variant(
                                $_POST['product_id'],
                                $_POST['variant_id'],
                                $_POST['variant_description'],
                                $photo_status
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $arrangement = ArrangementsModel::get_arrangement($paths[3]);
                        $variants = ArrangementsModel::get_variants($paths[3]);
                        $tags = PlantsModel::get_tags(2);

                        ArrangementsViews::open_container($title);
                        ArrangementsViews::form_edit_arrangement($path, $arrangement[0], $tags, $variants);
                        ArrangementsViews::close_container();
                    }
                break;

                case 'view':
                    if (isset($_POST['action'])) {
                        $arrangement = ArrangementsModel::get_arrangement($_POST['product_id']);
                        $variants = ArrangementsModel::get_variants($_POST['product_id']);

                        if ($_POST['action']=="PRINT") {
                            ArrangementsViews::open_container($title);
                            ArrangementsViews::form_printable_card($path, $arrangement[0], $variants);
                            ArrangementsViews::close_container();
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['arrangement_id'] = $paths[3];

                        $arrangement = ArrangementsModel::get_arrangement($paths[3]);
                        $variants = ArrangementsModel::get_variants($paths[3]);

                        ArrangementsViews::open_container($title);
                        ArrangementsViews::form_view_arrangement($path, $arrangement[0], $variants);
                        ArrangementsViews::close_container();
                    }
                break;

                case 'print':
                    $arrangement = ArrangementsModel::get_arrangement($paths[3]);
                    $variants = ArrangementsModel::get_variants($paths[3]);

                    ArrangementsViews::open_container($title);
                    ArrangementsViews::form_printable_card($path, $arrangement[0], $variants);
                    ArrangementsViews::close_container();
                break;

                case 'catalogue':

                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
                    $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(2,3);
                    $filter['has_ds'] = 1;

                    $arrangements = ArrangementsModel::get_arrangements($filter);

                    ArrangementsViews::open_container($title);
                    ArrangementsViews::form_catalogue($path, $arrangements);
                    ArrangementsViews::close_container();
                break;

                case 'enable':
                    ArrangementsModel::enable_arrangement($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    ArrangementsModel::disable_arrangement($paths[3]);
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

            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(2,3);

            $filter['status_options'] = Utilities::get_status_descriptions('all');

            $arrangements = ArrangementsModel::get_arrangements($filter);

            ArrangementsViews::open_container($title);
            ArrangementsViews::form_actions($path, $actions);
            ArrangementsViews::form_filter($path, $filter);
            ArrangementsViews::list_arrangements($path, $arrangements, $actions);
            //ArrangementsViews::form_pagination($path);
            ArrangementsViews::close_container();
        }

        return ArrangementsViews::output(true);
    }
}
?>
