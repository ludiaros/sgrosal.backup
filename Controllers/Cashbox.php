<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Cashbox.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Cashbox.php");

        $path = $module['path'];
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
                        if ($_POST['department_id']!=0) {
                            $movement = CashboxModel::add_movement(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['movement_date'],
                                $_POST['quantity'],
                                $_POST['worker_id'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['department_id'],
                                $_POST['cash_reg_id'],
                                $_POST['details']
                            );
                            if ($_POST['action']=='PRINT') {

                                CashboxViews::open_container($title);
                                CashboxViews::form_view_ticket($path, $movement);
                                CashboxViews::close_container();

                                echo "<script>window.print();</script>";
                                echo "<script>window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                            }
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

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $categories = CashboxModel::get_movement_categories();
                        $types = CashboxModel::get_movement_types();

                        CashboxViews::open_container($title);
                        CashboxViews::form_add_movement($path, $workers, $departments, $categories, $types);
                        CashboxViews::close_container();
                    }
                    break;

                case 'print':
                    $movement = CashboxModel::get_movement($paths[3]);
                    CashboxViews::open_container($title);
                    CashboxViews::form_view_ticket($path, $movement[0]);
                    CashboxViews::close_container();

                    echo "<script>window.print();</script>";
                    //echo "<script>window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                    break;

                case 'override':
                    if (isset($_POST['action'])) {
                        if ($_POST['quantity']>0) {
                            CashboxModel::override_movement(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['movement_id'],
                                $_POST['quantity'],
                                $_POST['details']
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $movement = CashboxModel::get_movement($paths[3]);

                        CashboxViews::open_container($title);
                        CashboxViews::form_override_movement($path, $movement[0]);
                        CashboxViews::close_container();
                    }
                    break;

                case 'invoice':
                    if (isset($_POST['action'])) {
                        if ($_POST['base_value']>0) {
                            CashboxModel::add_cashbox_invoice(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['movement_id'],
                                $_POST['invoice_date'],
                                $_POST['invoice_id'],
                                $_POST['supplier_id'],
                                $_POST['supplier_name'],
                                $_POST['city'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['base_value']/*,
                                $_POST['details']*/
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $movement = CashboxModel::get_movement($paths[3]);

                        CashboxViews::open_container($title);
                        CashboxViews::form_invoice($path, $movement[0], null);
                        CashboxViews::close_container();
                    }
                    break;

                case 'view':
                    $chapters = CashboxModel::get_cashbox_sections($paths[3]);

                    CashboxViews::open_container($title);
                    CashboxViews::form_view_cashbox($path, $chapters, $actions);
                    CashboxViews::close_container();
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

            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : array(120,121);
            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';

            $filter['status_options'] = Utilities::get_status_descriptions('cashbox');
            $filter['workers'] = CashboxModel::get_workers_used($filter);
            $filter['departments'] = CashboxModel::get_departments_used($filter);
            $filter['categories'] = CashboxModel::get_categories_used($filter);
            $filter['types'] = CashboxModel::get_types_used($filter);

            $movements = CashboxModel::get_movements($filter);
            $totals = CashboxModel::get_totals($filter)[0];

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $movements);
            $movements = $paginator['slice'];

            CashboxViews::open_container($title);
            CashboxViews::form_actions($path, $actions);
            CashboxViews::form_filter($path, $filter);
            CashboxViews::list_movements($path, $movements, $totals, $actions);
            CashboxViews::form_pagination($path, $paginator);
            CashboxViews::close_container();
        }

        return CashboxViews::output(true);
    }
}
?>
