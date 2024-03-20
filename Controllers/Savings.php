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
                    if (isset($paths[3]) && $paths[3]=='xls') {
                        $cosos = SavingsModel::load_from_file();
                        foreach ($cosos as $cosito) {
                            if ($cosito['cred']>0) {
                                $investment = SavingsModel::add_savings(
                                    $_SESSION[$appname]['profile']['id'],
                                    3,
                                    $cosito['date'],
                                    $cosito['worker_id'],
                                    26,
                                    $cosito['cred'],
                                    $cosito['details'],
                                    $cosito['tnum']
                                );
                                if ($investment!=null) {
                                    $movement = CashboxModel::add_movement(
                                        $_SESSION[$appname]['profile']['id'],   //created_by
                                        null,                                   //parent_id
                                        $investment['investment_date'],         //movement_date
                                        $investment['user_data_id'],            //worker_id
                                        $investment['account_id'],              //cashbox_id
                                        null,                                   //bank_id
                                        'RCAH',                                 //reference_type
                                        $investment['investment_id'],           //reference_id
                                        1,                                      //department_id
                                        null,                                   //cash_reg_id
                                        null,                                   //as_note
                                        $movements = [                          //movements
                                            [
                                                'type_id'=>3,
                                                'category_id'=>26,
                                                'details'=>html_entity_decode($investment['observations']),
                                                'quantity'=>$investment['income']
                                            ]
                                        ]
                                    );
                                }
                            }
                        }
                        foreach ($cosos as $cosito) {
                            if ($cosito['debi']>0) {
                                $withdraw = SavingsModel::withdraw_savings(
                                    $_SESSION[$appname]['profile']['id'],
                                    3,
                                    $cosito['date'],
                                    $cosito['worker_id'],
                                    27,
                                    $cosito['debi'],
                                    $cosito['details'],
                                    $cosito['tnum']
                                );

                                if ($withdraw!=null) {
                                    $movement = CashboxModel::add_movement(
                                        $_SESSION[$appname]['profile']['id'],   //created_by
                                        null,                                   //parent_id
                                        $withdraw['withdraw_date'],             //movement_date
                                        $withdraw['user_data_id'],              //worker_id
                                        $withdraw['account_id'],                //cashbox_id
                                        null,                                   //bank_id
                                        'CEAH',                                 //reference_type
                                        $withdraw['withdraw_id'],               //reference_id
                                        1,                                      //department_id
                                        null,                                   //cash_reg_id
                                        null,                                   //as_note
                                        $movements = [                          //movements
                                            [
                                                'type_id'=>3,
                                                'category_id'=>27,
                                                'details'=>html_entity_decode($withdraw['observations']),
                                                'quantity'=>$withdraw['quantity']
                                            ]
                                        ]
                                    );
                                }
                            }
                        }
                    }

                    if (isset($_POST['action'])) {
                        $investment = SavingsModel::add_savings(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['account_id'],
                            $_POST['investment_date'],
                            $_POST['worker_id'],
                            $_POST['category_id'],
                            $_POST['quantity'],
                            $_POST['observations'],
                            $_POST['mng_reference']
                        );
                        if ($investment!=null) {
                            $movement = CashboxModel::add_movement(
                                $_SESSION[$appname]['profile']['id'],   //created_by
                                null,                                   //parent_id
                                $investment['investment_date'],         //movement_date
                                $investment['user_data_id'],            //worker_id
                                $investment['account_id'],              //cashbox_id
                                null,                                   //bank_id
                                'RCAH',                                 //reference_type
                                $investment['investment_id'],           //reference_id
                                1,                                      //department_id
                                null,                                   //cash_reg_id
                                null,                                   //as_note
                                $movements = [                          //movements
                                    [
                                        'type_id'=>3,
                                        'category_id'=>26,
                                        'details'=>html_entity_decode($investment['observations']),
                                        'quantity'=>$investment['income']
                                    ]
                                ]
                            );
                            if ($_POST['action']=='PRINT') {
                                SavingsViews::open_container($home, $path, $group, $title);
                                SavingsViews::form_view_ticket(
                                    $path,
                                    $account = str_replace('CAJA ', '', $investment['account_name']),
                                    $type_name = 'RECIBO DE CAJA',
                                    $type = 'RCAH',
                                    $id = $investment['investment_id'],
                                    $date = $investment['investment_date'],
                                    $income = $investment['income'],
                                    $outcome = 0,
                                    $balance = $investment['balance'],
                                    $document_type = $investment['document_type'],
                                    $document_number = $investment['document_number'],
                                    $name = $investment['name'],
                                    $phone = $investment['phone'],
                                    $center = 'AHORRADORES',
                                    $category_description = 'AHORRO',
                                    $details = $investment['observations']
                                );
                                SavingsViews::close_container();

                                echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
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
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['module'] = 'fund';
                        $filter['exemployee'] = 1;
                        $workers = WorkersModel::get_workers($filter);
                        $categories = CashboxModel::get_movement_categories($filter);

                        $filter['fund'] = true;
                        $filter['accounts'] = CashboxModel::get_accounts($filter);
                        $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][1]['cashbox_id'];

                        SavingsViews::open_container($home, $path, $group, $title);
                        SavingsViews::form_add_fund($path, $filter, $workers, $categories);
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
                                $_POST['date_end'],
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
                    $session = $_SESSION[$appname];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $date_end = (isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d', strtotime("-1 DAYS")));
                    $period = SavingsModel::get_current_period($date_end);//date('Y-m-d', strtotime("-1 MONTHS")));
                    $filter['date_ini'] = $period['date_start'];
                    $filter['date_end'] = $period['date_end'];
                    $filter['status'] = 170;

                    $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : 8;

                    $funds = SavingsModel::get_active_funds($filter);
                    $collected = SavingsModel::get_collected_funds($filter);
                    $revenue = SavingsModel::get_revenue($filter, $funds['total'], $collected['total']);
                    $distributions = SavingsModel::get_distributions($filter);

                    SavingsViews::open_container($home, $path, $group, $title);
                    SavingsViews::form_add_revenue($path, $filter, $period, $funds['total'], $funds['nettotal'], $collected, $revenue, $distributions);
                    SavingsViews::close_container();
                    break;

                case 'invest':
                    if (isset($_POST['action'])) {
                        $investment = SavingsModel::add_savings(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['account_id'],
                            $_POST['investment_date'],
                            $_POST['worker_id'],
                            $_POST['category_id'],
                            $_POST['quantity'],
                            $_POST['observations'],
                            $_POST['mng_reference']
                        );

                        if ($investment!=null) {
                            $movement = CashboxModel::add_movement(
                                $_SESSION[$appname]['profile']['id'],   //created_by
                                null,                                   //parent_id
                                $investment['investment_date'],         //movement_date
                                $investment['user_data_id'],            //worker_id
                                $investment['account_id'],              //cashbox_id
                                null,                                   //bank_id
                                'RCAH',                                 //reference_type
                                $investment['investment_id'],           //reference_id
                                1,                                      //department_id
                                null,                                   //cash_reg_id
                                null,                                   //as_note
                                $movements = [                          //movements
                                    [
                                        'type_id'=>3,
                                        'category_id'=>26,
                                        'details'=>html_entity_decode($investment['observations']),
                                        'quantity'=>$investment['income']
                                    ]
                                ]
                            );
                            if ($_POST['action']=='PRINT') {
                                SavingsViews::open_container($home, $path, $group, $title);
                                SavingsViews::form_view_ticket(
                                    $path,
                                    $account = str_replace('CAJA ', '', $investment['account_name']),
                                    $type_name = 'RECIBO DE CAJA',
                                    $type = 'RCAH',
                                    $id = $investment['investment_id'],
                                    $date = $investment['investment_date'],
                                    $income = $investment['income'],
                                    $outcome = 0,
                                    $balance = $investment['balance'],
                                    $document_type = $investment['document_type'],
                                    $document_number = $investment['document_number'],
                                    $name = $investment['name'],
                                    $phone = $investment['phone'],
                                    $center = 'AHORRADORES',
                                    $category_description = 'AHORRO',
                                    $details = $investment['observations']
                                );
                                SavingsViews::close_container();

                                echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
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
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['account'] = $_SESSION[$appname][$path]['filter']['account'] ?? null;

                        $filter['worker_id'] = $paths[3];
                        $investments = SavingsModel::get_investments($filter);

                        $filter['fund'] = true;
                        $filter['accounts'] = CashboxModel::get_accounts($filter);
                        $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][1]['cashbox_id'];

                        SavingsViews::open_container($home, $path, $group, $title);
                        SavingsViews::form_invest_savings($path, $filter, $paths[3], $investments);
                        SavingsViews::close_container();
                    }
                    break;

                case 'withdraw':
                    if (isset($_POST['action'])) {
                        $withdraw = SavingsModel::withdraw_savings(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['account_id'],
                            $_POST['withdraw_date'],
                            $_POST['worker_id'],
                            $_POST['category_id'],
                            $_POST['quantity'],
                            $_POST['observations'],
                            $_POST['mng_reference']
                        );

                        if ($withdraw!=null) {
                            $movement = CashboxModel::add_movement(
                                $_SESSION[$appname]['profile']['id'],   //created_by
                                null,                                   //parent_id
                                $withdraw['withdraw_date'],             //movement_date
                                $withdraw['user_data_id'],              //worker_id
                                $withdraw['account_id'],                //cashbox_id
                                null,                                   //bank_id
                                'CEAH',                                 //reference_type
                                $withdraw['withdraw_id'],               //reference_id
                                1,                                      //department_id
                                null,                                   //cash_reg_id
                                null,                                   //as_note
                                $movements = [                          //movements
                                    [
                                        'type_id'=>3,
                                        'category_id'=>27,
                                        'details'=>html_entity_decode($withdraw['observations']),
                                        'quantity'=>$withdraw['quantity']
                                    ]
                                ]
                            );
                            if ($_POST['action']=='PRINT') {
                                SavingsViews::open_container($home, $path, $group, $title);
                                SavingsViews::form_view_ticket(
                                    $path,
                                    $account = str_replace('CAJA ', '', $withdraw['account_name']),
                                    $type_name = 'COMPROBANTE DE EGRESO',
                                    $type = 'CEAH',
                                    $id = $withdraw['withdraw_id'],
                                    $date = $withdraw['withdraw_date'],
                                    $income = 0,
                                    $outcome = $withdraw['quantity'],
                                    $balance = $withdraw['balance'],
                                    $document_type = $withdraw['document_type'],
                                    $document_number = $withdraw['document_number'],
                                    $name = $withdraw['name'],
                                    $phone = $withdraw['phone'],
                                    $center = 'AHORRADORES',
                                    $category_description = 'REINTEGRO',
                                    $details = $withdraw['observations']
                                );
                                SavingsViews::close_container();

                                echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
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
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['account'] = $_SESSION[$appname][$path]['filter']['account'] ?? null;

                        $filter['worker_id'] = $paths[3];
                        $investments = SavingsModel::get_investments($filter);

                        $filter['fund'] = true;
                        $filter['accounts'] = CashboxModel::get_accounts($filter);
                        $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][1]['cashbox_id'];

                        $income = 0;
                        $outcome = 0;
                        $revenue = 0;

                        if (is_array($investments)) {
                            $income = array_sum(array_column($investments, 'income'));
                            $outcome = array_sum(array_column($investments, 'outcome'));
                            $revenue = array_sum(array_column($investments, 'revenue'));
                        }

                        SavingsViews::open_container($home, $path, $group, $title);
                        SavingsViews::form_withdraw_savings($path, $filter, $paths[3], $income, $outcome, $revenue, $investments);
                        SavingsViews::close_container();
                    }
                    break;

                case 'print':
                    if ($paths[3]=='investment') {
                        $investment = SavingsModel::get_investment($paths[4])[0];

                        SavingsViews::open_container($home, $path, $group, $title);
                        SavingsViews::form_view_ticket(
                            $path,
                            $account = str_replace('CAJA ', '', $investment['account_name']),
                            $type_name = 'RECIBO DE CAJA',
                            $type = 'RCAH',
                            $id = $investment['investment_id'],
                            $date = $investment['investment_date'],
                            $income = $investment['income'],
                            $outcome = 0,
                            $balance = $investment['balance'],
                            $document_type = $investment['document_type'],
                            $document_number = $investment['document_number'],
                            $name = $investment['name'],
                            $phone = $investment['phone'],
                            $center = 'AHORRADORES',
                            $category_description = 'AHORRO',
                            $details = $investment['observations']
                        );
                        SavingsViews::close_container();
                    }
                    if ($paths[3]=='withdraw') {
                        $withdraw = SavingsModel::get_withdraw($paths[4])[0];

                        SavingsViews::open_container($home, $path, $group, $title);
                        SavingsViews::form_view_ticket(
                            $path,
                            $account = str_replace('CAJA ', '', $withdraw['account_name']),
                            $type_name = 'COMPROBANTE DE EGRESO',
                            $type = 'CEAH',
                            $id = $withdraw['withdraw_id'],
                            $date = $withdraw['withdraw_date'],
                            $income = 0,
                            $outcome = $withdraw['quantity'],
                            $balance = $withdraw['balance'],
                            $document_type = $withdraw['document_type'],
                            $document_number = $withdraw['document_number'],
                            $name = $withdraw['name'],
                            $phone = $withdraw['phone'],
                            $center = 'AHORRADORES',
                            $category_description = 'REINTEGRO',
                            $details = $withdraw['observations']
                        );
                        SavingsViews::close_container();
                    }

                    echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                    break;

                case 'view':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $filter['account'] = $_SESSION[$appname][$path]['filter']['account'] ?? null;

                    $filter['worker_id'] = $paths[3];
                    $investments = SavingsModel::get_investments($filter);
                    $withdraws = SavingsModel::get_withdraws($filter);

                    $income = 0;
                    $outcome = 0;
                    $revenue = 0;

                    if (is_array($investments)) {
                        $income = array_sum(array_column($investments, 'income'));
                        $outcome = array_sum(array_column($investments, 'outcome'));
                        $revenue = array_sum(array_column($investments, 'revenue'));
                    }

                    SavingsViews::open_container($home, $path, $group, $title);
                    SavingsViews::form_view_savings($path, $income, $outcome, $revenue, $investments, $withdraws);
                    SavingsViews::close_container();
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [170, 171, 172];

            $filter['status_options'] = Utilities::get_status_descriptions('fund');
            $filter['accounts'] = CashboxModel::get_accounts(array_merge($filter, ['fund'=>true, 'status'=>[2]]));
            $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][1]['cashbox_id'];

            $savings = SavingsModel::get_savings($filter);
            $totals = SavingsModel::get_totals($filter);

            //$page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            //$paginator = Utilities::get_pagination($page, $pages, $savings);
            //$savings = $paginator['slice'];

            SavingsViews::open_container($home, $path, $group, $title);
            SavingsViews::form_actions($path, $actions);
            SavingsViews::form_filter($path, $filter);
            SavingsViews::list_savings($path, $savings, $totals, $actions);
            //SavingsViews::form_pagination($path, $paginator);
            SavingsViews::close_container();
        }

        return SavingsViews::output(true);
    }
}
?>