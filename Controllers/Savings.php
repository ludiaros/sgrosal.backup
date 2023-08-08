<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Cashbox.php");
        include_once("./Models/Savings.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Users.php");
        include_once("./Views/Savings.php");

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
                        if ($_POST['action']=="CREATE") {
                            $investment = SavingsModel::add_investment(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['investment_date'],
                                $_POST['worker_id'],
                                $_POST['category_id'],
                                $_POST['observations'],
                                $_POST['quantity']
                            );
                            if ($investment!=null) {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['employee'] = true;
                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);
                        $categories = CashboxModel::get_movement_categories('fund');

                        SavingsViews::open_container($home, $path, $group, $title);
                        SavingsViews::form_add_investment($path, $workers, $categories);
                        SavingsViews::close_container();
                    }
                    break;

                case 'revenue':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                        }
                        if ($_POST['action']=="SAVE") {
                            SavingsModel::update_revenue(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['revenue'],
                                $_POST['insurance']
                            );
                            SavingsModel::add_revenue(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['distribution_id'],
                                $_POST['date_ini'],
                                $_POST['date_end'],
                                $_POST['funds'],
                                $_POST['collected'],
                                $_POST['insurance']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $period = SavingsModel::get_current_period();
                    $filter['date_ini'] = $period['date_start'];
                    $filter['date_end'] = $period['date_end'];
                    $filter['status'] = 170;

                    $funds = SavingsModel::get_active_funds($filter);
                    $collected = SavingsModel::get_collected_funds($filter);
                    $revenue = SavingsModel::get_revenue($filter, $funds['total'], $collected['total']);
                    $distributions = SavingsModel::get_distributions($filter);

                    SavingsViews::open_container($home, $path, $group, $title);
                    SavingsViews::form_add_revenue($path, $period, $funds['total'], $funds['nettotal'], $collected, $revenue, $distributions);
                    SavingsViews::close_container();
                    break;

                case 'view':
                    $movement = SavingsModel::get_movement($paths[3]);
                    $reference = SavingsModel::get_reference($paths[3]);
                    $invoices = SavingsModel::get_invoices($paths[3]);

                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['parent_id'] = $paths[3];
                    $linked = SavingsModel::get_movements($filter);

                    SavingsViews::open_container($home, $path, $group, $title);
                    SavingsViews::form_view_movement($path, $movement[0], $reference, $linked, $invoices, $actions);
                    SavingsViews::close_container();
                    break;

                case 'delete':
                    SavingsModel::delete_movement($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [170];

            $filter['status_options'] = Utilities::get_status_descriptions('fund');

            $savings = SavingsModel::get_savings($filter);
            $totals = SavingsModel::get_totals($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $savings);
            $savings = $paginator['slice'];

            SavingsViews::open_container($home, $path, $group, $title);
            SavingsViews::form_actions($path, $actions);
            SavingsViews::form_filter($path, $filter);
            SavingsViews::list_savings($path, $savings, $totals, $actions);
            SavingsViews::form_pagination($path, $paginator);
            SavingsViews::close_container();
        }

        return SavingsViews::output(true);
    }
}
?>
