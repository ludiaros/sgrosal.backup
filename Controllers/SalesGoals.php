<?php
class Controller {
    public function __construct() {
        
    }

    public function start($home, $module, $paths, $appname) {

        include_once('./Models/Utilities.php');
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

                        SalesGoalsViews::pre($_POST);
                        
                    } else {


                        $filter['lines'] = ['20', '27', '29', '33', '40'];
                        $filter['status'] = 2;

                        $products = ProductsModel::get_products();
                        $salesmen = SalesGoalsModel::get_selasmen();
                        $warehouses = ProductsModel::get_warehouses();

                        $_SESSION[$appname][$path]['add_pages']['total'] = ceil(count($products)/100);
                        $_SESSION[$appname][$path]['add_pages']['current_page'] = 1;

                        $total_pages = isset($_SESSION[$appname][$path]['add_pages']['total']) ? $_SESSION[$appname][$path]['add_pages']['total'] : 0;
                        $current_page = isset($_SESSION[$appname][$path]['add_pages']['current_page']) ? $_SESSION[$appname][$path]['add_pages']['current_page'] : 0;
                        SalesGoalsViews::pre($total_pages);
                        SalesGoalsViews::pre($current_page);
                        $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
                        $paginator = Utilities::get_pagination($page, 100, $products);

                        $products = $paginator['slice'];
                        SalesGoalsViews::open_container($home, $path, $group, $title);
                        SalesGoalsViews::form_add_sale_goal($path, $products, $salesmen);
                        SalesGoalsViews::close_container();
                    }

                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        SalesGoalsModel::edit_sale_goal(
                            $paths[3],
                            $_POST['min_stock'],
                            $_POST['max_stock']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    } else {
                        $sale_goal = SalesGoalsModel::get_sale_goal($paths[3])[0];

                        SalesGoalsViews::open_container($home, $path, $group, $title);
                        SalesGoalsViews::form_upadte_sale_goal($path, $sale_goal);
                        SalesGoalsViews::close_container();
                    }
                    break;
                case 'delete':
                    SalesGoalsModel::delete_sale_goal($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';

            $sales_goals = SalesGoalsModel::get_sale_goals($filter);
            
            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $sales_goals);

            $sales_goals = $paginator['slice'];

            SalesGoalsViews::open_container($home, $path, $group, $title);
            SalesGoalsViews::form_actions($path, $actions);
            SalesGoalsViews::form_filter($path, $filter);
            SalesGoalsViews::list_sales_goals($path, $sales_goals, $actions);
            SalesGoalsViews::form_pagination($path, $paginator);
            SalesGoalsViews::close_container();
        }

        return SalesGoalsViews::output(true);
    }
}