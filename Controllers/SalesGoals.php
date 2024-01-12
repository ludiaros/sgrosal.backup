<?php
class Controller {
    public function __construct() {
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Products.php');
        include_once('./Models/SalesGoals.php');
        include_once('./Views/SalesGoals.php');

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

                        if($_POST['salesman_id'] != "Seleccione un vendedor") {

                            SalesGoalsModel::add_sale_goal(
                                $_POST['product_id'],
                                $_POST['salesman_id'],
                                $_POST['min_stock'],
                                $_POST['max_stock']
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }

                        echo "<script>window.location.href = '$path/add';</script>";
                        
                    } else {
                        $products = ProductsModel::get_products();
                        $salesmen = SalesGoalsModel::get_selasmen();
                
                        SalesGoalsViews::open_container($home, $path, $group, $title);
                        SalesGoalsViews::form_add_sale_goal($path, $products, $salesmen);
                        SalesGoalsViews::close_container();
                    }
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            SalesGoalsViews::open_container($home, $path, $group, $title);
            SalesGoalsViews::form_actions($path, $actions);
            SalesGoalsViews::close_container();
        }

        return SalesGoalsViews::output(true);
    }
}