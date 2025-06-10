<?php
class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Cashbox.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Accounts.php");
        include_once("./Models/Users.php");
        include_once("./Views/Cashbox.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        CashboxViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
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
                        unset($_SESSION[$appname][$path]['movements'][$_POST['delete']]);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SEARCH') {
                            $movement = CashboxModel::pg_get_movement($_POST['reference_type'], $_POST['reference_id']);

                            if ($movement!=null) {
                                $worker = WorkersModel::get_worker_by_document($movement[0]['document_number']);
                                $worker_name = "[".($worker[0]['document_type'] ?? '')." ".($worker[0]['document_number'] ?? '')."] ".($worker[0]['name'] ?? '');

                                $_SESSION[$appname][$path]['resume']['movement_date'] = $movement[0]['movement_date'];
                                $_SESSION[$appname][$path]['resume']['worker_id'] = $worker[0]['worker_id'] ?? null;
                                $_SESSION[$appname][$path]['resume']['worker_name'] = $worker_name;
                                $_SESSION[$appname][$path]['resume']['cashbox_id'] = $movement[0]['cashbox_id'];
                                $_SESSION[$appname][$path]['resume']['cash_reg_id'] = 0;
                                $_SESSION[$appname][$path]['resume']['as_note'] = 'off';

                                $_SESSION[$appname][$path]['resume']['last_type'] = 1;

                                var_dump($_SESSION[$appname][$path]['resume']);
                            }
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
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
                                    'quantity'=>$_POST['quantity'],
                                    'accounts'=>(isset($_POST['with_account']) ? $_POST['value_type'].":".$_POST['account_id'] : '')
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
                                $movements = CashboxModel::add_movement(
                                    $_SESSION[$appname]['profile']['id'],           //created_by
                                    null,                                           //parent_id
                                    $_POST['movement_date'],                        //movement_date
                                    $_POST['worker_id'],                            //worker_id
                                    $_POST['cashbox_id'],                           //cashbox_id
                                    $_POST['bank_id'],                              //bank_id
                                    '',                                             //reference_type
                                    '',                                             //reference_id
                                    $_POST['department_id'],                        //department_id
                                    $_POST['cash_reg_id'],                          //cash_reg_id
                                    isset($_POST['as_note']) ?? null,               //as_note
                                    $_SESSION[$appname][$path]['movements'] ?? []   //movements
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
                                            CashboxViews::open_container($home, $path, $group, $title);
                                            CashboxViews::form_view_ticket($path, $movements);
                                            CashboxViews::close_container();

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
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['module'] = 'cashbox';
                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);

                        $departments = WorkersModel::get_departments();
                        $cash_regs = CashboxModel::get_cash_regs();
                        $types = CashboxModel::get_movement_types();
                        $categories = CashboxModel::get_movement_categories($filter);
                        $accounts = CashboxModel::get_accounts($filter);
                        $banks = CashboxModel::get_banks($filter);

                        $resume = $_SESSION[$appname][$path]['resume'] ?? [];
                        $movements = $_SESSION[$appname][$path]['movements'] ?? [];

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_add_initial_movement($path, $filter['user_role'], $workers, $accounts, $banks, $departments, $cash_regs, $types, $categories, $resume, $movements);
                        CashboxViews::close_container();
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
                                $_POST['with_fund'] ?? false,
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
                                $_POST['email'],
                                $_POST['with_fund'] ?? false
                            );
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['user_type'] = 'external';
                        $filter['status'] = [2];
                        $filter['order'] = "user_data.creation_date DESC";

                        $users = UsersModel::get_user_data($filter);

                        $document_types = UsersModel::get_document_types();

                        $user = null;

                        if (isset($paths[3]) && $paths[3]=='edit') {
                            $filter['user_data_id'] = $paths[4];
                            $user = UsersModel::get_user_data($filter)[0];
                        }

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_add_user($path, $user, $document_types, $users);
                        CashboxViews::close_container();
                    }
                    break;

                case 'allowance':

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SYNC') {
                            $movements = CashboxModel::sync_allowances(
                                $_POST['allowances'],
                                $_POST['department'],
                                $_POST['type'],
                                $_POST['category'],
                                $_POST['details']
                            );

                            CashboxViews::pre($movements);
                            //CashboxModel::update_allowance_movements($_SESSION[$appname]['profile']['id'], $movements);
                        }
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['filter']['allowance_date_ini'] = $_POST['allowance_date_ini'];
                            $_SESSION[$appname][$path]['filter']['allowance_date_end'] = $_POST['allowance_date_end'];
                            $_SESSION[$appname][$path]['filter']['allowance_department_id'] = $_POST['allowance_department_id'];
                            $_SESSION[$appname][$path]['filter']['allowance_type_id'] = $_POST['allowance_type_id'];
                            $_SESSION[$appname][$path]['filter']['allowance_category_id'] = $_POST['allowance_category_id'];
                        }
                        if ($_POST['action']=='CLEAR') {
                            unset($_SESSION[$appname][$path]['filter']['allowance_date_ini']);
                            unset($_SESSION[$appname][$path]['filter']['allowance_date_end']);
                            unset($_SESSION[$appname][$path]['filter']['allowance_department_id']);
                            unset($_SESSION[$appname][$path]['filter']['allowance_type_id']);
                            unset($_SESSION[$appname][$path]['filter']['allowance_category_id']);
                        }
                        echo "<script>window.location.href = '$path/allowance';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['module'] = 'cashbox';
                        $filter['status'] = [2];
                        $departments = WorkersModel::get_departments();
                        $types = CashboxModel::get_movement_types();
                        $categories = CashboxModel::get_movement_categories($filter);

                        $filter['allowance_date_ini'] = $_SESSION[$appname][$path]['filter']['allowance_date_ini'] ?? '';
                        $filter['allowance_date_end'] = $_SESSION[$appname][$path]['filter']['allowance_date_end'] ?? '';
                        $filter['allowance_department_id'] = $_SESSION[$appname][$path]['filter']['allowance_department_id'] ?? '';
                        $filter['allowance_type_id'] = $_SESSION[$appname][$path]['filter']['allowance_type_id'] ?? '';
                        $filter['allowance_category_id'] = $_SESSION[$appname][$path]['filter']['allowance_category_id'] ?? '';
                        $allowances = CashboxModel::get_reviewed_allowance($filter);

                        CashboxViews::form_sync_allowance(
                            $path,
                            $filter,
                            $departments,
                            $types,
                            $categories,
                            $allowances
                        );
                    }
                    break;

                case 'query':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if (isset($_POST['account'])) {
                        $_SESSION[$appname][$path]['filter']['account'] = $_POST['account'];
                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SEARCH') {
                            if ($_POST['quantity']>0) {
                                $balance = CashboxModel::pg_get_cashbox_balance(
                                    $_POST['account'],
                                    $_POST['date_end'],
                                    $_POST['quantity']
                                );

                                if (is_array($balance) && count($balance)>0) {
                                    CashboxModel::log_balance_query(
                                        $_SESSION[$appname]['profile']['id'],
                                        $_POST['account'],
                                        $_POST['date_end'],
                                        $_POST['quantity'],
                                        $balance[0]['balance']
                                    );
                                }

                                $cashboxes = CashboxModel::get_accounts($filter);
                                $cashbox_id = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $cashboxes[0]['cashbox_id'];

                                $queries = CashboxModel::get_queries($filter);

                                CashboxViews::open_container($home, $path, $group, $title);
                                CashboxViews::form_query($path, $filter['user_role'], $cashboxes, $queries, $cashbox_id, $_POST['date_end'], $balance);
                                CashboxViews::close_container();
                            }
                            else {
                                echo "<script>window.location.href = '$path/query';</script>";
                            }
                        }
                    }
                    else {
                        $cashboxes = CashboxModel::get_accounts($filter);
                        $cashbox_id = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $cashboxes[0]['cashbox_id'];

                        $date_end = date('Y-m-d');

                        $queries = CashboxModel::get_queries($filter);

                        $balance = CashboxModel::pg_get_cashbox_balance(
                            $cashbox_id,
                            $date_end,
                            0
                        );

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_query($path, $filter['user_role'], $cashboxes, $queries, $cashbox_id, $date_end, $balance);
                        CashboxViews::close_container();
                    }
                    break;

                case 'transfer':
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if (isset($_POST['account'])) {
                        $_SESSION[$appname][$path]['filter']['account'] = $_POST['account'];
                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            if ($_POST['quantity']>0) {
                                CashboxModel::add_transfer(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['transfer_date'],
                                    $_POST['account_from'],
                                    $_POST['account_to'],
                                    $_POST['quantity'],
                                    $_POST['details']
                                );
                            }
                            echo "<script>window.location.href = '$path/transfer';</script>";
                        }
                        if ($_POST['action']=='SEARCH') {
                            if ($_POST['quantity']>0) {
                                $balance = CashboxModel::pg_get_cashbox_balance(
                                    $_POST['account'],
                                    $_POST['date_end'],
                                    $_POST['quantity']
                                );

                                if (is_array($balance) && count($balance)>0) {
                                    CashboxModel::log_balance_query(
                                        $_SESSION[$appname]['profile']['id'],
                                        $_POST['account'],
                                        $_POST['date_end'],
                                        $_POST['quantity'],
                                        $balance[0]['balance']
                                    );
                                }

                                $cashboxes = CashboxModel::get_accounts($filter);
                                $queries = CashboxModel::get_queries($filter);
                                $transfers = CashboxModel::get_transfers($filter);

                                $cashbox_id = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $cashboxes[0]['cashbox_id'];

                                CashboxViews::open_container($home, $path, $group, $title);
                                CashboxViews::form_transfer($path, $filter['user_role'], $cashboxes, $queries, $cashbox_id, $_POST['date_end'], $transfers, $balance);
                                CashboxViews::close_container();
                            }
                            else {
                                echo "<script>window.location.href = '$path/transfer';</script>";
                            }
                        }
                    }
                    else {
                        $cashboxes = CashboxModel::get_accounts($filter);
                        $queries = CashboxModel::get_queries($filter);
                        $transfers = CashboxModel::get_transfers($filter);

                        $cashbox_id = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $cashboxes[0]['cashbox_id'];
                        $date_end = date('Y-m-d');

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_transfer($path, $filter['user_role'], $cashboxes, $queries, $cashbox_id, $date_end, $transfers, $query=null);
                        CashboxViews::close_container();
                    }
                    break;

                case 'sync':
                    if (isset($_POST['action']) && $_POST['action']=='SYNC') {
                        CashboxModel::sync_movements(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['date_end'],
                            $_POST['cashbox_id'],
                            $_POST['movements']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['date_end'] = (isset($_POST['date_end']) ? $_POST['date_end'] :  date('Y-m-d', strtotime("-1 DAYS")));

                        $filter['accounts'] = CashboxModel::get_accounts($filter);
                        $cashbox_id = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][0]['cashbox_id'];

                        $cashbox = CashboxModel::get_cashbox($cashbox_id);
                        $movements = CashboxModel::pg_get_movements($cashbox_id, $filter['date_end']);

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_sync_movements($path, $filter['date_end'], $cashbox[0], $movements);
                        CashboxViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if (in_array($_POST['action'], ['SAVE', 'PRINT'])) {
                            $movement = CashboxModel::edit_movement(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['movement_id'],
                                $_POST['movement_date'],
                                $_POST['cashbox_id'],
                                $_POST['bank_id'],
                                $_POST['reference_type'],
                                $_POST['reference_id'],
                                $_POST['quantity'],
                                (isset($_POST['as_note']) ? $_POST['as_note'] : null),
                                $_POST['worker_id'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['department_id'],
                                $_POST['cash_reg_id'],
                                $_POST['details']
                            );
                            if ($_POST['action']=='PRINT') {

                                CashboxViews::open_container($home, $path, $group, $title);
                                CashboxViews::form_view_ticket($path, $movement);
                                CashboxViews::close_container();

                                echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                            }
                            else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                        if (in_array($_POST['action'], ['ADD'])) {

                            AccountsModel::add_transaction(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['transaction_date'],
                                $_POST['account_id'],
                                $_POST['reference_uuid'],
                                $_POST['department_id'],
                                $_POST['document_number'],
                                $_POST['debit'],
                                $_POST['credit'],
                                $_POST['details']??''
                            );

                            CashboxViews::open_container($home, $path, $group, $title);
                            CashboxViews::post();
                            CashboxViews::close_container();
                        }
                        //echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $movement = CashboxModel::get_movement($paths[3]);

                        $filter['module'] = 'cashbox';
                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);

                        $departments = WorkersModel::get_departments();
                        $cash_regs = CashboxModel::get_cash_regs();
                        $types = CashboxModel::get_movement_types();
                        $accounts = CashboxModel::get_accounts($filter);
                        $banks = CashboxModel::get_banks($filter);

                        $filter['status'] = [1, 2];
                        $categories = CashboxModel::get_movement_categories($filter);

                        $filter['reference_uuid'] = $movement[0]['uuid'];
                        $filter['order'] = "transactions.account_id";
                        $transactions = AccountsModel::get_transactions($filter);

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_edit_movement($path, $movement[0], $workers, $accounts, $banks, $departments, $cash_regs, $types, $categories, $transactions);
                        CashboxViews::close_container();
                    }
                    break;

                case 'movement':
                    if (isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['movements'][$_POST['delete']]);
                        echo "<script>window.history.go(-1);</script>";
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if ($_POST['type_id']!=0 && $_POST['category_id']!=0 && $_POST['quantity']!=0) {
                                $_SESSION[$appname][$path]['resume']['movement_date'] = $_POST['movement_date'];
                                $_SESSION[$appname][$path]['resume']['worker_id'] = $_POST['worker_id'];
                                $_SESSION[$appname][$path]['resume']['worker_name'] = $_POST['worker_name'];
                                $_SESSION[$appname][$path]['resume']['cashbox_id'] = $_POST['cashbox_id'];
                                $_SESSION[$appname][$path]['resume']['department_id'] = $_POST['department_id'];
                                $_SESSION[$appname][$path]['resume']['cash_reg_id'] = $_POST['cash_reg_id']??0;
                                $_SESSION[$appname][$path]['resume']['as_note'] = $_POST['as_note']??'off';

                                $_SESSION[$appname][$path]['resume']['last_type'] = $_POST['type_id'];
                                $_SESSION[$appname][$path]['resume']['last_category'] = $_POST['category_id'];

                                if ($_POST['quantity']!=0) {
                                    $_SESSION[$appname][$path]['movements'][] = [
                                        'type_id'=>$_POST['type_id'],
                                        'category_id'=>$_POST['category_id'],
                                        'details'=>$_POST['details'],
                                        'quantity'=>$_POST['quantity']
                                    ];
                                }
                            }
                            echo "<script>window.location.href = '$path/movement/".$paths[3]."';</script>";
                        }
                        if (in_array($_POST['action'],  ['SAVE', 'PRINT'])) {
                            if ($_POST['department_id']!=0) {
                                $movements = CashboxModel::add_movement(
                                    $_SESSION[$appname]['profile']['id'],   //created_by
                                    $_POST['parent_id'],                    //parent_id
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
                                            CashboxViews::open_container($home, $path, $group, $title);
                                            CashboxViews::form_view_ticket($path, $movements);
                                            CashboxViews::close_container();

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
                    }
                    else {
                        $reference = CashboxModel::get_movement($paths[3]);

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['module'] = 'cashbox';
                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);

                        $departments = WorkersModel::get_departments();
                        $cash_regs = CashboxModel::get_cash_regs();
                        $types = CashboxModel::get_movement_types();
                        $categories = CashboxModel::get_movement_categories($filter);
                        $accounts = CashboxModel::get_accounts($filter);
                        $banks = CashboxModel::get_banks($filter);

                        $resume = $_SESSION[$appname][$path]['resume'] ?? [];
                        $movements = $_SESSION[$appname][$path]['movements'] ?? [];

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_add_movement($path, $filter['user_role'], $reference[0], $workers, $accounts, $banks, $departments, $cash_regs, $types, $categories, $resume, $movements);
                        CashboxViews::close_container();
                    }
                    break;

                case 'print':
                    $movement = CashboxModel::get_movement($paths[3]);
                    CashboxViews::open_container($home, $path, $group, $title);
                    CashboxViews::form_view_ticket($path, $movement);
                    CashboxViews::close_container();

                    echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                    break;

                case 'pay':
                    CashboxModel::update_pending_movement(
                        $_SESSION[$appname]['profile']['id'],
                        $paths[3]
                    );
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'review':
                    CashboxModel::review_movement(
                        $_SESSION[$appname]['profile']['id'],
                        $paths[3]
                    );
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'invoice':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            CashboxModel::add_cashbox_invoice(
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
                        $invoices = CashboxModel::get_invoices($paths[3]);

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_invoice($path, $paths[3], $invoices, null);
                        CashboxViews::close_container();

                        $movement = CashboxModel::get_movement($paths[3]);
                        AccountsModel::add_from_movements(
                            $_SESSION[$appname]['profile']['id'],
                            $movement
                        );
                    }
                    break;

                case 'view':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='PRINT') {
                            $movements = CashboxModel::json_to_array($_POST['movements']);

                            CashboxViews::open_container($home, $path, $group, $title);
                            CashboxViews::form_print_movements($path, $movements);
                            CashboxViews::close_container();

                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                        }
                    }
                    else {
                        $movement = CashboxModel::get_movement($paths[3]);
                        $reference = CashboxModel::get_reference($paths[3]);
                        $reference = ($reference!=null ? $reference[0] : null);
                        $invoices = CashboxModel::get_invoices($paths[3]);

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $filter['parent_id'] = $paths[3];
                        $filter['status'] = [120,121,122];
                        $linked = CashboxModel::get_movements($filter);

                        CashboxViews::open_container($home, $path, $group, $title);
                        CashboxViews::form_view_movement($path, $movement[0], $reference, $linked, $invoices);
                        CashboxViews::close_container();
                    }
                    break;

                case 'delete':
                    CashboxModel::delete_movement($_SESSION[$appname]['profile']['id'], $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'report':
                    $session = $_SESSION[$appname];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

                    $filter['linked_id']    = isset($session[$path]['filter']['linked_id'])     ? $session[$path]['filter']['linked_id']    : '';
                    $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
                    $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : date('Y-m-d');
                    $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
                    $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
                    $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : [];
                    $filter['type']         = isset($session[$path]['filter']['type'])          ? $session[$path]['filter']['type']         : [];
                    $filter['status']       = [120, 121, 122];
                    //$filter['includes']     = [43375];
                    $filter['showall']      = false;

                    $filter['order'] = "cashbox_accounts.priority";
                    $filter['accounts'] = CashboxModel::get_accounts($filter);
                    $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][0]['cashbox_id'];

                    $cashbox = CashboxModel::get_cashbox($filter['account'])[0];
                    $balance = CashboxModel::get_cashbox_balance($filter['account'], $filter['date_ini']);

                    $filter['order'] = "movements.movement_date, movements.creation_date";
                    $movements = CashboxModel::get_movements($filter);

                    CashboxViews::open_container($home, $path, $group, $title);
                    CashboxViews::form_report($path, $filter, $cashbox, $balance, $movements);
                    CashboxViews::close_container();

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='PRINT') {
                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                        }
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['filter']['date_ini'] = $_POST['date_ini'];
                            $_SESSION[$appname][$path]['filter']['date_end'] = $_POST['date_end'];
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    break;

                case 'xls':
                    $session = $_SESSION[$appname];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

                    $filter['linked_id']    = isset($session[$path]['filter']['linked_id'])     ? $session[$path]['filter']['linked_id']    : '';
                    $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [120, 121, 122];
                    $filter['date_ini']     = isset($session[$path]['filter']['date_ini'])      ? $session[$path]['filter']['date_ini']     : '';
                    $filter['date_end']     = isset($session[$path]['filter']['date_end'])      ? $session[$path]['filter']['date_end']     : date('Y-m-d');
                    $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
                    $filter['worker']       = isset($session[$path]['filter']['worker'])        ? $session[$path]['filter']['worker']       : '';
                    $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : [];
                    $filter['type']         = isset($session[$path]['filter']['type'])          ? $session[$path]['filter']['type']         : [];
                    $filter['showall']      = isset($session[$path]['filter']['showall'])       ? $session[$path]['filter']['showall']      : false;

                    $filter['accounts'] = CashboxModel::get_accounts($filter);
                    $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][0]['cashbox_id'];

                    $_SESSION['export']['data'] = CashboxModel::get_movements($filter);
                    $_SESSION['export']['settings']['columns'] = [
                        ['id'=>'A', 'title'=>'ID', 'field'=>'movement_id'],
                        ['id'=>'B', 'title'=>'FECHA', 'field'=>'movement_date'],
                        ['id'=>'C', 'title'=>'REPORTÓ', 'field'=>'created_by'],
                        ['id'=>'D', 'title'=>'TIPO', 'field'=>'type_description'],
                        ['id'=>'E', 'title'=>'MOTIVO', 'field'=>'category_description'],
                        ['id'=>'F', 'title'=>'DETALLES', 'field'=>'details'],
                        ['id'=>'G', 'title'=>'ÁREA', 'field'=>'department_name'],
                        ['id'=>'H', 'title'=>'VINCULADO', 'field'=>'requested_by'],
                        ['id'=>'I', 'title'=>'DÉBITO', 'field'=>'income'],
                        ['id'=>'J', 'title'=>'CRÉDITO', 'field'=>'outcome'],
                        ['id'=>'K', 'title'=>'SALDO', 'function'=>'=I%1%-J%1%']
                    ];
                    $_SESSION['export']['settings']['title'] = "A1:K1";
                    $_SESSION['export']['settings']['money'] = "I:K";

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

            $filter = CashboxModel::get_default_filter($path, $filter, $session);

            $filter['status_options'] = Utilities::get_status_descriptions('cashbox');
            $filter['workers'] = CashboxModel::get_workers_used($filter);
            $filter['departments'] = WorkersModel::get_departments();
            //$filter['categories'] = CashboxModel::get_categories_used($filter);
            $filter['types'] = CashboxModel::get_types_used($filter);
            $filter['accounts'] = CashboxModel::get_accounts($filter);
            $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][0]['cashbox_id'];

            $movements = CashboxModel::get_movements($filter);
            $totals = CashboxModel::get_totals($filter)[0];

            $page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            $paginator = Utilities::get_pagination($page, $pages, $movements);
            $movements = $paginator['slice'];

            CashboxViews::open_container($title, $path, $group, $title);
            CashboxViews::form_actions($path, $actions);
            CashboxViews::form_filter($path, $filter);
            CashboxViews::list_movements($path, $filter['user_role'], $movements, $totals, $actions);
            CashboxViews::form_pagination($path, $paginator);
            CashboxViews::close_container();
        }

        return CashboxViews::output(true);
    }
}
?>