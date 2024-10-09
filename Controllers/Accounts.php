<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Accounts.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Accounts.php");
        include_once("./Models/Users.php");
        include_once("./Views/Accounts.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        AccountsViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset ($_SESSION[$appname][$path]['alerts']);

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
                    if (isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['transactions'][$_POST['delete']]);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if ($_POST['account_id']!='' && ($_POST['debit']>0 || $_POST['credit']>0)) {
                                $_SESSION[$appname][$path]['resume']['worker_id'] = $_POST['worker_id'];
                                $_SESSION[$appname][$path]['resume']['worker_name'] = $_POST['worker_name'];
                                $_SESSION[$appname][$path]['resume']['department_id'] = $_POST['department_id'];

                                $_SESSION[$appname][$path]['transactions'][] = [
                                    'transaction_date'=>$_POST['transaction_date'],
                                    'account_id'=>$_POST['account_id'],
                                    'details'=>$_POST['details'],
                                    'debit'=>$_POST['debit'],
                                    'credit'=>$_POST['credit']
                                ];
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error al guardar",
                                    "message"=>"Verifique los datos e intente nuevamente"
                                ];
                            }
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                        if (in_array($_POST['action'],  ['SAVE', 'PRINT'])) {
                            if ($_POST['department_id']!=0) {
                                $transactions = AccountsModel::add_transactions(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['worker_id'],
                                    $_POST['reference_uuid'],
                                    $_POST['department_id'],
                                    $_SESSION[$appname][$path]['transactions']
                                );
                                if ($transactions!=null) {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Guardado",
                                        "message"=>"Guardado correctamente"
                                    ];
                                    unset($_SESSION[$appname][$path]['resume']);
                                    unset($_SESSION[$appname][$path]['transactions']);
                                    echo "<script>window.location.href = '$path';</script>";
                                }
                                else {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"danger",
                                        "title"=>"Error al guardar",
                                        "message"=>"Verifique los datos e intente nuevamente"
                                    ];
                                    echo "<script>window.location.href = '$path/add';</script>";
                                }
                            }
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);

                        $departments = WorkersModel::get_departments();

                        $resume = $_SESSION[$appname][$path]['resume'] ?? [];
                        $transactions = $_SESSION[$appname][$path]['transactions'] ?? [];

                        AccountsViews::open_container($home, $path, $group, $title);
                        AccountsViews::form_add_transaction($path, $workers, $departments, $resume, $transactions);
                        AccountsViews::close_container();
                    }
                    break;

                case 'view':
                    if (isset($_POST['action'])) {
                        /*if ($_POST['action']=='PRINT') {
                            $movements = AccountsModel::json_to_array($_POST['movements']);

                            AccountsViews::open_container($home, $path, $group, $title);
                            AccountsViews::form_print_movements($path, $movements);
                            AccountsViews::close_container();

                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                        }*/
                    }
                    else {
                        /*$transaction = AccountsModel::get_transaction($paths[3]);

                        AccountsViews::open_container($home, $path, $group, $title);
                        AccountsViews::form_view_transaction($path, $transaction[0]);
                        AccountsViews::close_container();*/
                    }
                    break;

                case 'delete':
                    //AccountsModel::delete_movement($paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'xls':
                    $session = $_SESSION[$appname];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

                    $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [2];
                    $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
                    $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : date('Y-m-d');
                    $filter['account']      = isset($session[$path]['filter']['account'])       ? $session[$path]['filter']['account']      : '';
                    $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
                    $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
                    $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : [];
                    $filter['group']        = isset($session[$path]['filter']['group'])         ? $session[$path]['filter']['group']        : 'transactions.document_number';

                    $_SESSION['export']['data'] = AccountsModel::get_transactions($filter);
                    $_SESSION['export']['settings']['columns'] = [
                        ['id'=>'A', 'title'=>'ID', 'field'=>'transaction_id'],
                        ['id'=>'B', 'title'=>'FECHA', 'field'=>'transaction_date'],
                        ['id'=>'C', 'title'=>'VINCULADO', 'field'=>'requested_by'],
                        ['id'=>'D', 'title'=>'CUENTA', 'field'=>'account_id'],
                        ['id'=>'E', 'title'=>'DÉBITO', 'field'=>'debit'],
                        ['id'=>'F', 'title'=>'CRÉDITO', 'field'=>'credit'],
                        ['id'=>'G', 'title'=>'SALDO', 'function'=>'=E%1%-F%1%'],
                        ['id'=>'H', 'title'=>'DETALLES', 'field'=>'details'],
                        ['id'=>'I', 'title'=>'ÁREA', 'field'=>'department_name'],
                        ['id'=>'J', 'title'=>'REPORTÓ', 'field'=>'created_by']
                    ];
                    $_SESSION['export']['filename'] = "ESTADO_CUENTA_";
                    $_SESSION['export']['settings']['title'] = "A1:J1";
                    $_SESSION['export']['settings']['money'] = "E:G";

                    $_SESSION['export']['settings']['totals'] = [
                        'title'=>'D%1%',
                        'columns'=>[
                            'E'=>'=SUM(E2:E%1%)',
                            'F'=>'=SUM(F2:F%1%)',
                            'G'=>'=SUM(G2:G%1%)'
                        ]
                    ];

                    header("Location: ../../export/index.php?type=export");
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {
            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [2];
            $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
            $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : date('Y-m-d');
            $filter['account']      = isset($session[$path]['filter']['account'])       ? $session[$path]['filter']['account']      : '';
            $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
            $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
            $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : [];
            $filter['group']        = isset($session[$path]['filter']['group'])         ? $session[$path]['filter']['group']        : 'transactions.document_number';

            $filter['status_options'] = Utilities::get_status_descriptions('all');
            $filter['departments'] = WorkersModel::get_departments();
            $filter['groups'] = AccountsModel::get_groups();

            $transactions = AccountsModel::get_transactions($filter);
            $totals = AccountsModel::get_totals($filter)[0];

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $transactions);
            $transactions = $paginator['slice'];

            AccountsViews::open_container($title, $path, $group, $title);
            AccountsViews::form_actions($path, $actions);
            AccountsViews::form_filter($path, $filter);
            AccountsViews::list_transactions($path,  $transactions, $totals, $actions);
            AccountsViews::form_pagination($path, $paginator);
            AccountsViews::close_container();
        }

        return AccountsViews::output(true);
    }
}
?>