<?php
class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Fund.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Users.php");
        include_once("./Views/Fund.php");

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
                            $movement = FundModel::add_movement(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['movement_date'],
                                null,
                                $_POST['quantity'],
                                $_POST['worker_id'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['department_id'],
                                $_POST['cash_reg_id'],
                                $_POST['details']
                            );
                            if ($_POST['action']=='PRINT') {

                                FundViews::open_container($title);
                                FundViews::form_view_ticket($path, $movement);
                                FundViews::close_container();

                                echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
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

                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);

                        $departments = WorkersModel::get_departments();
                        $types = FundModel::get_movement_types();
                        $categories = FundModel::get_movement_categories('fund');

                        FundViews::open_container($title);
                        FundViews::form_add_initial_movement($path, $workers, $departments, $types, $categories);
                        FundViews::close_container();
                    }
                    break;

                case 'users':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            UsersModel::add_user(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['names'],
                                $_POST['surnames'],
                                $_POST['photo'],
                                $_POST['address'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['user_type']
                            );
                        }
                        if ($_POST['action']=='UPDATE') {
                            UsersModel::edit_user(
                                $_POST['user_data_id'],
                                $_POST['names'],
                                $_POST['surnames'],
                                $_POST['photo'],
                                $_POST['address'],
                                $_POST['phone'],
                                $_POST['email']
                            );
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['user_type'] = 'external';
                        $filter['status'] = array(2);
                        $users = UsersModel::get_user_data($filter);

                        $user = null;

                        if (isset($paths[3]) && $paths[3]=='edit') {
                            $filter['user_data_id'] = $paths[4];
                            $user = UsersModel::get_user_data($filter)[0];
                        }

                        FundViews::open_container($title);
                        FundViews::form_add_user($path, $users, $user);
                        FundViews::close_container();
                    }
                    break;

                case 'movement':
                    if (isset($_POST['action'])) {
                        if ($_POST['department_id']!=0) {
                            $movement = FundModel::add_movement(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['movement_date'],
                                $_POST['parent_id'],
                                $_POST['quantity'],
                                $_POST['worker_id'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['department_id'],
                                $_POST['cash_reg_id'],
                                $_POST['details']
                            );
                            if ($_POST['invoice_id']!='') {
                                FundModel::add_fund_invoice(
                                    $_SESSION[$appname]['profile']['id'],
                                    $movement['movement_id'],
                                    $_POST['invoice_id'],
                                    $_POST['invoice_date'],
                                    $_POST['supplier_id'],
                                    $_POST['supplier_name'],
                                    $_POST['city'],
                                    $_POST['phone'],
                                    $_POST['email'],
                                    $_POST['base_value'],
                                    $_POST['taxes']
                                );
                            }
                            if ($_POST['action']=='PRINT') {

                                FundViews::open_container($title);
                                FundViews::form_view_ticket($path, $movement);
                                FundViews::close_container();

                                echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $movement = FundModel::get_movement($paths[3]);

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $workers = WorkersModel::get_workers($filter);
                        $departments = WorkersModel::get_departments();
                        $types = FundModel::get_movement_types();
                        $categories = FundModel::get_movement_categories('fund');

                        FundViews::open_container($title);
                        FundViews::form_add_movement($path, $movement[0], $workers, $departments, $types, $categories);
                        FundViews::close_container();
                    }
                    break;

                case 'print':
                    $movement = FundModel::get_movement($paths[3]);
                    FundViews::open_container($title);
                    FundViews::form_view_ticket($path, $movement[0]);
                    FundViews::close_container();

                    echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                    break;

                case 'pay':
                    FundModel::update_pending_movement(
                        $_SESSION[$appname]['profile']['id'],
                        $paths[3]
                    );
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'invoice':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            FundModel::add_fund_invoice(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['movement_id'],
                                $_POST['invoice_id'],
                                $_POST['invoice_date'],
                                $_POST['supplier_id'],
                                $_POST['supplier_name'],
                                $_POST['city'],
                                $_POST['phone'],
                                $_POST['email'],
                                $_POST['base_value'],
                                $_POST['taxes']
                            );
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $invoices = FundModel::get_invoices($paths[3]);

                        FundViews::open_container($title);
                        FundViews::form_invoice($path, $paths[3], $invoices, null);
                        FundViews::close_container();
                    }
                    break;

                case 'view':
                    $movement = FundModel::get_movement($paths[3]);
                    $reference = FundModel::get_reference($paths[3]);
                    $invoices = FundModel::get_invoices($paths[3]);

                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['parent_id'] = $paths[3];
                    $linked = FundModel::get_movements($filter);

                    FundViews::open_container($title);
                    FundViews::form_view_movement($path, $movement[0], $reference, $linked, $invoices, $actions);
                    FundViews::close_container();
                    break;

                case 'delete':
                    FundModel::delete_movement($paths[3]);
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

            $filter['linked_id']= isset($session[$path]['filter']['linked_id']) ? $session[$path]['filter']['linked_id']: '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [120, 121, 122];
            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';

            $filter['status_options'] = Utilities::get_status_descriptions('all');

            $movements = FundModel::get_movements($filter);
            $totals = FundModel::get_totals($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $movements);
            $movements = $paginator['slice'];

            FundViews::open_container($title);
            FundViews::form_actions($path, $actions);
            FundViews::form_filter($path, $filter);
            FundViews::list_movements($path, $movements, $totals, $actions);
            FundViews::form_pagination($path, $paginator);
            FundViews::close_container();
        }

        return FundViews::output(true);
    }
}
?>
