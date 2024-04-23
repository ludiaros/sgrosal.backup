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
                    /*if (isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['movements'][$_POST['delete']]);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if ($_POST['type_id']!=0 && $_POST['category_id']!=0) {
                                $_SESSION[$appname][$path]['resume']['movement_date'] = $_POST['movement_date'];
                                $_SESSION[$appname][$path]['resume']['worker_id'] = $_POST['worker_id'];
                                $_SESSION[$appname][$path]['resume']['worker_name'] = $_POST['worker_name'];
                                $_SESSION[$appname][$path]['resume']['cashbox_id'] = $_POST['cashbox_id'];
                                $_SESSION[$appname][$path]['resume']['department_id'] = $_POST['department_id'];
                                $_SESSION[$appname][$path]['resume']['cash_reg_id'] = $_POST['cash_reg_id']??0;
                                $_SESSION[$appname][$path]['resume']['as_note'] = $_POST['as_note']??'off';

                                $_SESSION[$appname][$path]['resume']['last_type'] = $_POST['type_id'];
                                $_SESSION[$appname][$path]['resume']['last_category'] = $_POST['category_id'];

                                $_SESSION[$appname][$path]['movements'][] = [
                                    'type_id'=>$_POST['type_id'],
                                    'category_id'=>$_POST['category_id'],
                                    'details'=>$_POST['details'],
                                    'quantity'=>$_POST['quantity']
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
                                $movements = AccountsModel::add_movement(
                                    $_SESSION[$appname]['profile']['id'],   //created_by
                                    null,                                   //parent_id
                                    $_POST['movement_date'],                //movement_date
                                    $_POST['worker_id'],                    //worker_id
                                    $_POST['cashbox_id'],                   //cashbox_id
                                    $_POST['bank_id'],                      //bank_id
                                    '',                                     //reference_type
                                    '',                                     //reference_id
                                    $_POST['department_id'],                //department_id
                                    $_POST['cash_reg_id'],                  //cash_reg_id
                                    isset($_POST['as_note']) ?? null,       //as_note
                                    $_SESSION[$appname][$path]['movements'] //movements
                                );

                                if ($movements!=null && count($movements)>0) {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Guardado",
                                        "message"=>"Guardado correctamente"
                                    ];

                                    AccountsModel::add_from_movements(
                                        $_SESSION[$appname]['profile']['id'],
                                        $movements
                                    );

                                    if ($_POST['action']=='PRINT') {
                                        if (count($movements)>0) {
                                            AccountsViews::open_container($home, $path, $group, $title);
                                            AccountsViews::form_view_ticket($path, $movements);
                                            AccountsViews::close_container();

                                            unset($_SESSION[$appname][$path]['resume']);
                                            unset($_SESSION[$appname][$path]['movements']);
                                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                                        }
                                        else {
                                            echo "<script>window.history.go(-1);</script>";
                                        }
                                    }
                                    else {
                                        unset($_SESSION[$appname][$path]['resume']);
                                        unset($_SESSION[$appname][$path]['movements']);
                                        echo "<script>window.location.href = '$path';</script>";
                                    }
                                }
                                else {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"danger",
                                        "title"=>"Error al guardar",
                                        "message"=>"Verifique los datos e intente nuevamente"
                                    ];
                                }
                            }
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }*/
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