<?php

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Cashbox.php");
        include_once("./Models/Loans.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Users.php");
        include_once("./Views/Loans.php");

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
                    if (isset($_POST['action']) && in_array($_POST['action'], ['CREATE', 'PRINT'])) {
                        if ($_POST['quantity']>0) {
                            $loan = LoansModel::add_loan(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['loan_date'],
                                $_POST['worker_id'],
                                $_POST['quantity'],
                                $_POST['interest'],
                                $_POST['fees'],
                                $_POST['period']
                            );
                            if ($_POST['action']=='PRINT') {
                                LoansViews::open_container($home, $path, $group, $title);
                                //LoansViews::form_view_ticket($path, $loan);
                                LoansViews::close_container();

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

                        $filter['employee'] = true;
                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);

                        $periods = LoansModel::get_periods();

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_add_loan($path, $workers, $periods);
                        LoansViews::close_container();
                    }
                    break;

                case 'payment':
                    if (isset($_POST['action'])) {
                        if ($_POST['received']>0) {
                            $payment = LoansModel::update_payment(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['payment_id'],
                                $_POST['loan_id'],
                                $_POST['payment_date'],
                                $_POST['received'],
                                $_POST['observations']
                            );
                            if ($payment!=null) {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $date_end = isset($_SESSION[$appname][$path]['filter']['date_end'])  ? $_SESSION[$appname][$path]['filter']['date_end'] : date('Y-m-d');

                        $loan = LoansModel::get_loan($paths[3]);
                        $payments = LoansModel::get_payments($paths[3], $date_end);
                        $periods = LoansModel::get_periods();

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_update_payment($path, $loan[0], $date_end, $payments, $periods);
                        LoansViews::close_container();
                    }
                    break;

                case 'revenue':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                        }
                        if ($_POST['action']=="SAVE") {
                            LoansModel::add_revenue(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['investments'],
                                $_POST['distribution_id'],
                                $_POST['date_ini'],
                                $_POST['date_end'],
                                $_POST['funds'],
                                $_POST['collected'],
                                $_POST['insurance']
                            );
                            //echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $period = LoansModel::get_current_period();
                    $filter['date_ini'] = $period['date_start'];
                    $filter['date_end'] = $period['date_end'];
                    $filter['status'] = 170;

                    $total = LoansModel::get_active_funds($filter);
                    $collected = LoansModel::get_collected_funds($filter);
                    $investments = LoansModel::get_revenue($filter, $total['total'], $collected['total']);
                    $distributions = LoansModel::get_distributions($filter);

                    LoansViews::open_container($home, $path, $group, $title);
                    LoansViews::form_add_revenue($path, $period, $total['total'], $total['nettotal'], $collected, $investments, $distributions);
                    LoansViews::close_container();
                    break;

                case 'wallet':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SAVE") {
                            $investment = LoansModel::add_investment(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['investment_date'],
                                $_POST['worker_id'],
                                $_POST['category_id'],
                                $_POST['observations'],
                                $_POST['quantity']
                            );
                            if ($investment!=null) {
                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                    }
                    else {
                        if (isset($paths[3])) {
                            if ($paths[3]=='group') {
                                $_SESSION[$path][$appname]['group'] = $paths[4];
                                echo ($_SESSION[$path][$appname]['group']);
                                //echo "<script>window.history.go(-1);</script>";
                            }
                        }

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['employee'] = true;
                        $filter['status'] = [2];
                        $filter['group'] = (isset($_SESSION[$path][$appname]['group']) ? $_SESSION[$path][$appname]['group'] : 1);
                        $workers = WorkersModel::get_workers($filter);
                        $categories = CashboxModel::get_movement_categories('fund');
                        $investments = LoansModel::get_investments($filter);

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_add_investment($path, $workers, $categories, $filter['group'], $investments);
                        LoansViews::close_container();
                    }
                    break;

                case 'print':
                    $loan = LoansModel::get_loan($paths[3]);
                    LoansViews::open_container($home, $path, $group, $title);
                    //LoansViews::form_view_ticket($path, $loan[0]);
                    LoansViews::close_container();

                    echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                    break;

                case 'view':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $date_end = isset($_SESSION[$appname][$path]['filter']['date_end'])  ? $_SESSION[$appname][$path]['filter']['date_end'] : date('Y-m-d');

                    $loan = LoansModel::get_loan($paths[3]);
                    $periods = LoansModel::get_periods();
                    $payments = LoansModel::get_payments($paths[3], $date_end);

                    LoansViews::open_container($home, $path, $group, $title);
                    LoansViews::form_view_loan($path, $loan[0], $periods, $payments);
                    LoansViews::close_container();
                    break;

                case 'delete':
                    //LoansModel::delete_loan($paths[3]);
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

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [160];

            $filter['status_options'] = Utilities::get_status_descriptions('loans');

            $loans = LoansModel::get_loans($filter);
            $periods = LoansModel::get_periods();
            $totals = LoansModel::get_totals($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $loans);
            $loans = $paginator['slice'];

            LoansViews::open_container($home, $path, $group, $title);
            LoansViews::form_actions($path, $actions);
            LoansViews::form_filter($path, $filter);
            LoansViews::list_loans($path, $loans, $periods, $totals, $actions);
            LoansViews::form_pagination($path, $paginator);
            LoansViews::close_container();
        }

        return LoansViews::output(true);
    }
}
?>
