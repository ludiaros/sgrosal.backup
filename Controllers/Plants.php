<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Plants.php");
        include_once("./Views/Plants.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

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
                        if ($_POST['common_name']) {
                            PlantsModel::add_plant(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['common_name'],
                                $_POST['scientific_name'],
                                $_POST['height'],
                                $_POST['substratum'],
                                $_POST['irrigation'],
                                $_POST['sunlight'],
                                $_POST['tags'],
                                $_POST['comments'],
                                $_POST['warning'],
                                $photo_status
                            );
                            if (isset($_SESSION[$appname][$path]['return'])) {
                                unset($_SESSION[$appname][$path]['return']);
                                echo "<script>window.history.go(-2);</script>";
                            }
                            else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {

                        $tags = PlantsModel::get_tags(1);

                        PlantsViews::open_container($home, $path, $group, $title);
                        PlantsViews::form_add_plant($path, $tags);
                        PlantsViews::close_container();

                        if (isset($paths[4]) && $paths[4]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                break;

                case 'edit':
                    if (isset($_POST['tag_id']) && !in_array($_POST['tag_id'], ['', 0])) {
                        PlantsModel::add_plant_tag($_POST['plant_id'], $_POST['tag_id']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['delete'])) {
                        PlantsModel::delete_plant_tag($_POST['plant_id'], $_POST['delete']);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            header('Access-Control-Allow-Origin: *');
                            $photo_status = ($_FILES['photo']['error']==0 ? Utilities::save_photo($_FILES['photo']) : "");
                            if ($_POST['common_name']!='') {
                                PlantsModel::edit_plant(
                                    $_POST['plant_id'],
                                    $_POST['common_name'],
                                    $_POST['scientific_name'],
                                    $_POST['height'],
                                    $_POST['substratum'],
                                    $_POST['irrigation'],
                                    $_POST['sunlight'],
                                    $_POST['comments'],
                                    $_POST['warning'],
                                    $photo_status
                                );
                                if (isset($_SESSION[$appname][$path]['return'])) {
                                    unset($_SESSION[$appname][$path]['return']);
                                    echo "<script>window.history.go(-2);</script>";
                                }
                                else {
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                            }
                            else {
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                    }
                    else {
                        $plant = PlantsModel::get_plant($paths[3]);
                        $tags = PlantsModel::get_tags(1);
                        $plant_tags = PlantsModel::get_plant_tags($paths[3]);

                        PlantsViews::open_container($home, $path, $group, $title);
                        PlantsViews::form_edit_plant($path, $plant[0], $tags, $plant_tags);
                        PlantsViews::close_container();
                    }
                break;

                case 'view':
                    if (isset($_POST['action'])) {
                        $plant = PlantsModel::get_plant($_POST['plant_id']);

                        if ($_POST['action']=="PRINT") {
                            PlantsViews::open_container($home, $path, $group, $title);
                            PlantsViews::form_printable_card($path, $plant[0]);
                            PlantsViews::close_container();
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $plant = PlantsModel::get_plant($paths[3]);
                        $filter['shortname'] = $plant[0]['shortname'];

                        $products = PlantsModel::get_products($filter);

                        PlantsViews::open_container($home, $path, $group, $title);
                        PlantsViews::form_view_plant($path, $plant[0], $products);
                        PlantsViews::close_container();
                    }
                break;

                case 'print':
                    $plant = PlantsModel::get_plant($paths[3]);

                    PlantsViews::open_container($home, $path, $group, $title);
                    PlantsViews::form_printable_card($path, $plant[0]);
                    PlantsViews::close_container();
                break;

                case 'catalogue':

                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
                    $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(2,3);
                    $filter['has_ds'] = 1;

                    $plants = PlantsModel::get_plants($filter);

                    PlantsViews::open_container($home, $path, $group, $title);
                    PlantsViews::form_catalogue($path, $plants);
                    PlantsViews::close_container();
                break;

                case 'enable':
                    PlantsModel::enable_plant($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    PlantsModel::disable_plant($paths[3]);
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

            $plants = PlantsModel::get_plants($filter);

            PlantsViews::open_container($home, $path, $group, $title);
            PlantsViews::form_actions($path, $actions);
            PlantsViews::form_filter($path, $filter);
            PlantsViews::list_plants($path, $plants, $actions);
            //PlantsViews::form_pagination($path);
            PlantsViews::close_container();
        }

        return PlantsViews::output(true);
    }
}
?>
