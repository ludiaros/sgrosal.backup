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
                    if (isset($paths[3]) && $paths[3]=='xls') {
                        $cosos = LoansModel::load_loans_from_file();
                        $last_reference = null;
                        foreach ($cosos as $cosito) {
                            if ($cosito['type']=='P') {
                                $loan = LoansModel::add_loan(
                                    $_SESSION[$appname]['profile']['id'],
                                    9,
                                    $cosito['date'],
                                    $cosito['date'],
                                    $cosito['worker_id'],
                                    $cosito['debi'],
                                    0,
                                    0,
                                    0,
                                    '1 MONTH',
                                    $cosito['details']
                                );
                                if ($loan!=null) {
                                    $last_reference = $loan['loan_id'];
                                    $movement = CashboxModel::add_movement(
                                        $_SESSION[$appname]['profile']['id'],   //created_by
                                        null,                                   //parent_id
                                        $loan['loan_date'],                     //movement_date
                                        $loan['user_data_id'],                  //worker_id
                                        $loan['cashbox_id'],                    //cashbox_id
                                        null,                                   //bank_id
                                        'CEPR',                                 //reference_type
                                        $loan['loan_id'],                       //reference_id
                                        1,                                      //department_id
                                        null,                                   //cash_reg_id
                                        null,                                   //as_note
                                        $movements = [                          //movements
                                            [
                                                'type_id'=>3,
                                                'category_id'=>39,
                                                'details'=>$cosito['details'],
                                                'quantity'=>$cosito['debi']
                                            ]
                                        ]
                                    );
                                }
                            }
                            else {
                                $loan = LoansModel::get_loan($last_reference)[0] ?? null;
                                if ($loan!=null) {
                                    $extension = LoansModel::update_loan(
                                        $_SESSION[$appname]['profile']['id'],
                                        $last_reference,
                                        $cosito['date'],
                                        $loan['quantity']-$loan['paid'],
                                        $cosito['debi'],
                                        0,
                                        0,
                                        0,
                                        '1 MONTH',
                                        $cosito['details']
                                    );
                                    if ($extension!=null) {
                                        $movement = CashboxModel::add_movement(
                                            $_SESSION[$appname]['profile']['id'],   //created_by
                                            null,                                   //parent_id
                                            $cosito['date'],                        //movement_date
                                            $extension['user_data_id'],             //worker_id
                                            $extension['cashbox_id'],               //cashbox_id
                                            null,                                   //bank_id
                                            'RCPR',                                 //reference_type
                                            $last_reference,                        //reference_id
                                            1,                                      //department_id
                                            null,                                   //cash_reg_id
                                            null,                                   //as_note
                                            $movements = [                          //movements
                                                [
                                                    'type_id'=>3,
                                                    'category_id'=>39,
                                                    'details'=>$cosito['details'],
                                                    'quantity'=>$cosito['debi']
                                                ]
                                            ]
                                        );
                                    }
                                }
                            }
                        }
                    }
                    if (isset($_POST['action']) && in_array($_POST['action'], ['CREATE', 'PRINT'])) {
                        if ($_POST['quantity']>0) {
                            $loan = LoansModel::add_loan(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['account_id'],
                                $_POST['loan_date'],
                                $_POST['start_date'],
                                $_POST['worker_id'],
                                $_POST['quantity'],
                                $_POST['interest'],
                                $_POST['fees'],
                                $_POST['fee'],
                                $_POST['period'],
                                $_POST['observations']
                            );
                            if ($loan!=null) {
                                $movement = CashboxModel::add_movement(
                                    $_SESSION[$appname]['profile']['id'],   //created_by
                                    null,                                   //parent_id
                                    $loan['loan_date'],                     //movement_date
                                    $loan['user_data_id'],                  //worker_id
                                    $loan['cashbox_id'],                    //cashbox_id
                                    null,                                   //bank_id
                                    'CEPR',                                 //reference_type
                                    $loan['loan_id'],                       //reference_id
                                    1,                                      //department_id
                                    null,                                   //cash_reg_id
                                    null,                                   //as_note
                                    $movements = [                          //movements
                                        [
                                            'type_id'=>3,
                                            'category_id'=>39,
                                            'details'=>$loan['observations'],
                                            'quantity'=>$loan['quantity']
                                        ]
                                    ]
                                );
                                if (isset($_POST['projection'])) {
                                    $path = $path.'/projection/loan/'.$loan['loan_id'];
                                }
                                if ($_POST['action']=='PRINT') {
                                    LoansViews::open_container($home, $path, $group, $title);
                                    LoansViews::form_view_ticket(
                                        $path,
                                        $account = str_replace('CAJA ', '', $loan['account_name']),
                                        $type_name = 'COMPROBANTE DE EGRESO',
                                        $type = 'CEPR',
                                        $id = $loan['loan_id'],
                                        $ref = null,
                                        $date = $loan['loan_date'],
                                        $income = 0,
                                        $outcome = $loan['quantity'],
                                        $balance = $loan['quantity'],
                                        $document_type = $loan['document_type'],
                                        $document_number = $loan['document_number'],
                                        $name = $loan['name'],
                                        $phone = $loan['phone'],
                                        $center = 'DEUDORES',
                                        $category_description = 'PRÉSTAMO',
                                        $details = $loan['observations']
                                    );
                                    LoansViews::close_container();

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
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = [2];
                        $workers = WorkersModel::get_workers($filter);
                        $periods = LoansModel::get_periods();

                        $filter['fund'] = true;
                        $accounts = CashboxModel::get_accounts($filter);
                        $filter['account'] = isset($_SESSION[$appname][$path]['filter']['account']) ? $_SESSION[$appname][$path]['filter']['account'] : $accounts[0]['cashbox_id'];

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_add_loan($path, $filter, $workers, $periods, $accounts);
                        LoansViews::close_container();
                    }
                    break;

                case 'simulate':
                        if (isset($_POST['action'])) {
                            $worker = WorkersModel::get_worker($_POST['worker_id'])[0];
                            $projection = LoansModel::get_manual_projection(
                                $worker['document_type'],
                                $worker['document_number'],
                                $worker['name'],
                                $_POST['loan_date'],
                                $_POST['start_date'],
                                $_POST['period'],
                                $_POST['quantity'],
                                $_POST['interest'],
                                $_POST['fees'],
                                $_POST['fee']
                            );

                            LoansViews::open_container($home, $path, $group, $title);
                            LoansViews::form_view_projection($path, $projection);
                            LoansViews::close_container();

                            //echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                        }
                        else {
                            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                            $filter['status'] = [2];
                            $workers = WorkersModel::get_workers($filter);
                            $periods = LoansModel::get_periods();
                            $accounts = CashboxModel::get_accounts($filter);

                            LoansViews::open_container($home, $path, $group, $title);
                            LoansViews::render(
                                'loans',
                                'form_simulate_loan.html',
                                [
                                    'path' => $path,
                                    'workers' => $workers,
                                    'periods' => $periods,
                                    'accounts' => $accounts
                                ]
                            );
                            LoansViews::close_container();
                        }
                    break;

                case 'payment':
                    if (isset($paths[3]) && $paths[3]=='xls') {
                        $cosos = LoansModel::load_payments_from_file();
                        $loans = [];
                        foreach ($cosos as $cosito) {
                            $loans[$cosito['ref']] = $cosito['ref'];
                            if ($cosito['debi']>0) {
                                $loan = LoansModel::get_loan($cosito['ref']);
                                $payment = LoansModel::add_manual_payment(
                                    $_SESSION[$appname]['profile']['id'],
                                    $cosito['ref'],
                                    $cosito['ndoc'],
                                    $cosito['ultpago'],
                                    $cosito['fecha'],
                                    $cosito['fecha'],
                                    (int)$cosito['saldo']+(int)$cosito['capital'],
                                    0,
                                    $cosito['debi'],
                                    $cosito['capital'],
                                    $cosito['interes'],
                                    $cosito['saldo'],
                                    $cosito['detalle'],
                                );
                                if ($payment!=null) {
                                    $movement = CashboxModel::add_movement(
                                        $_SESSION[$appname]['profile']['id'],   //created_by
                                        null,                                   //parent_id
                                        $payment['payment_date'],               //movement_date
                                        $payment['user_data_id'],               //worker_id
                                        $payment['cashbox_id'],                 //cashbox_id
                                        null,                                   //bank_id
                                        'RCPR',                                 //reference_type
                                        $payment['payment_id'],                 //reference_id
                                        1,                                      //department_id
                                        null,                                   //cash_reg_id
                                        null,                                   //as_note
                                        $movements = [                          //movements
                                            [
                                                'type_id'=>3,
                                                'category_id'=>38,
                                                'details'=>$payment['observations'],
                                                'quantity'=>$payment['received']
                                            ]
                                        ]
                                    );
                                }
                            }
                        }
                        foreach ($loans as $loan) {
                            LoansModel::auto_insert_payment($loan);
                        }
                    }
                    if (isset($_POST['action']) && in_array($_POST['action'], ['SAVE', 'PRINT'])) {
                        if (isset($_POST['mode']) && $_POST['mode']=='manual') {
                            if ($_POST['manual_received']>0) {
                                $payment = LoansModel::add_manual_payment(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['loan_id'],
                                    null,
                                    $_POST['last_payment'],
                                    $_POST['due_date'],
                                    $_POST['payment_date'],
                                    $_POST['debt'],
                                    0,
                                    $_POST['manual_received'],
                                    $_POST['manual_capital'],
                                    $_POST['manual_interest'],
                                    $_POST['debt'] - $_POST['manual_capital'],
                                    $_POST['observations']
                                );
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        else {
                            if ($_POST['received']>0) {
                                $payment = LoansModel::update_payment(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['payment_id'],
                                    $_POST['loan_id'],
                                    $_POST['payment_date'],
                                    $_POST['received'],
                                    $_POST['observations']
                                );
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        if ($payment!=null) {
                            $movement = CashboxModel::add_movement(
                                $_SESSION[$appname]['profile']['id'],   //created_by
                                null,                                   //parent_id
                                $payment['payment_date'],               //movement_date
                                $payment['user_data_id'],               //worker_id
                                $payment['cashbox_id'],                 //cashbox_id
                                null,                                   //bank_id
                                'RCPR',                                 //reference_type
                                $payment['payment_id'],                 //reference_id
                                1,                                      //department_id
                                null,                                   //cash_reg_id
                                null,                                   //as_note
                                $movements = [                          //movements
                                    [
                                        'type_id'=>3,
                                        'category_id'=>38,
                                        'details'=>$payment['observations'],
                                        'quantity'=>$payment['received']
                                    ]
                                ]
                            );
                            if ($_POST['action']=='PRINT') {
                                LoansViews::open_container($home, $path, $group, $title);
                                LoansViews::form_view_ticket(
                                    $path,
                                    $account = str_replace('CAJA ', '', $payment['account_name']),
                                    $type_name = 'RECIBO DE CAJA',
                                    $type = 'RCPR',
                                    $id = $payment['payment_id'],
                                    $reff = $payment['loan_id'],
                                    $date = $payment['payment_date'],
                                    $income = $payment['received'],
                                    $outcome = 0,
                                    $balance = $payment['balance'],
                                    $document_type = $payment['document_type'],
                                    $document_number = $payment['document_number'],
                                    $name = $payment['name'],
                                    $phone = $payment['phone'],
                                    $center = 'DEUDORES',
                                    $category_description = 'ABONO',
                                    $details = $payment['observations']
                                );
                                LoansViews::close_container();

                                echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
                            }
                            else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                        else {
                            //ERROR MESSAGE
                            //echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $date_end = isset($_SESSION[$appname][$path]['filter']['date_end'])  ? $_SESSION[$appname][$path]['filter']['date_end'] : date('Y-m-d');

                        $loan = LoansModel::get_loan($paths[3]);
                        $payments = LoansModel::get_payments($paths[3], $date_end);
                        $periods = LoansModel::get_periods();

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_update_payment($path, $loan[0]??[], $date_end, $payments, $periods);
                        LoansViews::close_container();
                    }
                    break;

                case 'extend':
                    if (isset($_POST['action']) && in_array($_POST['action'], ['UPDATE', 'PRINT'])) {
                        if ($_POST['extension']>0) {
                            $loan = LoansModel::update_loan(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['loan_id'],
                                $_POST['loan_date'],
                                $_POST['debt'],
                                $_POST['extension'],
                                $_POST['interest'],
                                $_POST['fees'],
                                $_POST['fee'],
                                $_POST['period'],
                                $_POST['observations']
                            );
                            if ($loan!=null) {
                                $movement = CashboxModel::add_movement(
                                    $_SESSION[$appname]['profile']['id'],   //created_by
                                    null,                                   //parent_id
                                    $_POST['loan_date'],                    //movement_date
                                    $loan['user_data_id'],                  //worker_id
                                    $loan['cashbox_id'],                    //cashbox_id
                                    null,                                   //bank_id
                                    'RCPR',                                 //reference_type
                                    $_POST['loan_id'],                      //reference_id
                                    1,                                      //department_id
                                    null,                                   //cash_reg_id
                                    null,                                   //as_note
                                    $movements = [                          //movements
                                        [
                                            'type_id'=>3,
                                            'category_id'=>39,
                                            'details'=>$loan['observations'],
                                            'quantity'=>$_POST['extension']
                                        ]
                                    ]
                                );
                                if (isset($_POST['projection'])) {
                                    $path = $path.'/projection/loan/'.$loan['loan_id'];
                                }
                                if ($_POST['action']=='PRINT') {
                                    LoansViews::open_container($home, $path, $group, $title);
                                    LoansViews::form_view_ticket(
                                        $path,
                                        $account = str_replace('CAJA ', '', $loan['account_name']),
                                        $type_name = 'COMPROBANTE DE EGRESO',
                                        $type = 'CEPR',
                                        $id = $_POST['loan_id'],
                                        $ref = $_POST['loan_id'],
                                        $date = $_POST['loan_date'],
                                        $income = 0,
                                        $outcome = $_POST['extension'],
                                        $balance = $loan['balance'],
                                        $document_type = $loan['document_type'],
                                        $document_number = $loan['document_number'],
                                        $name = $loan['name'],
                                        $phone = $loan['phone'],
                                        $center = 'DEUDORES',
                                        $category_description = 'PRÉSTAMO',
                                        $details = $_POST['observations']
                                    );
                                    LoansViews::close_container();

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
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $date_end = isset($_SESSION[$appname][$path]['filter']['date_end'])  ? $_SESSION[$appname][$path]['filter']['date_end'] : date('Y-m-d');

                        $loan = LoansModel::get_loan($paths[3]);
                        $payments = LoansModel::get_payments($paths[3], $date_end);
                        $periods = LoansModel::get_periods();

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_extend_loan($path, $loan[0], $periods);
                        LoansViews::close_container();
                    }
                    break;

                case 'print':
                    if ($paths[3]=='loan') {
                        $loan = LoansModel::get_loan($paths[4]);

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_view_ticket(
                            $path,
                            $account = str_replace('CAJA ', '', $loan[0]['account_name']),
                            $type_name = 'COMPROBANTE DE EGRESO',
                            $type = 'CEPR',
                            $id = $loan[0]['loan_id'],
                            $ref = $loan[0]['loan_id'],
                            $date = $loan[0]['loan_date'],
                            $income = 0,
                            $outcome = $loan[0]['quantity'],
                            $balance = $loan[0]['quantity'],
                            $document_type = $loan[0]['document_type'],
                            $document_number = $loan[0]['document_number'],
                            $name = $loan[0]['name'],
                            $phone = $loan[0]['phone'],
                            $center = 'DEUDORES',
                            $category_description = 'PRÉSTAMO',
                            $details = $loan[0]['observations']
                        );
                        LoansViews::close_container();
                    }
                    if ($paths[3]=='payment') {
                        $payment = LoansModel::get_payment($paths[4])[0];

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_view_ticket(
                            $path,
                            $account = str_replace('CAJA ', '', $payment['account_name']),
                            $type_name = 'RECIBO DE CAJA',
                            $type = 'RCPR',
                            $id = $payment['payment_id'],
                            $reff = $payment['loan_id'],
                            $date = $payment['payment_date'],
                            $income = $payment['received'],
                            $outcome = 0,
                            $balance = $payment['balance'],
                            $document_type = $payment['document_type'],
                            $document_number = $payment['document_number'],
                            $name = $payment['name'],
                            $phone = $payment['phone'],
                            $center = 'DEUDORES',
                            $category_description = 'ABONO',
                            $details = $payment['observations']
                        );
                        LoansViews::close_container();
                    }
                    if ($paths[3]=='extension') {
                        $extension = LoansModel::get_extension($paths[4])[0];

                        LoansViews::open_container($home, $path, $group, $title);
                        LoansViews::form_view_ticket(
                            $path,
                            $account = str_replace('CAJA ', '', $extension['account_name']),
                            $type_name = 'RECIBO DE CAJA',
                            $type = 'RCPR',
                            $id = $extension['loan_id'],
                            $reff = $extension['loan_id'],
                            $date = $extension['extension_date'],
                            $income = 0,
                            $outcome = $extension['extra_quantity'],
                            $balance = $extension['balance'],
                            $document_type = $extension['document_type'],
                            $document_number = $extension['document_number'],
                            $name = $extension['name'],
                            $phone = $extension['phone'],
                            $center = 'DEUDORES',
                            $category_description = 'PRÉSTAMO',
                            $details = $extension['observations']
                        );
                        LoansViews::close_container();
                    }

                    echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                    break;

                case 'projection':
                    if ($paths[3]=='loan') {
                        $loan = LoansModel::get_loan($paths[4]);
                        if ($loan!=null) {
                            $projection = LoansModel::get_projection($loan[0]);

                            LoansViews::open_container($home, $path, $group, $title);
                            LoansViews::form_view_projection($path, $projection);
                            LoansViews::close_container();

                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                        }
                        else {
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
                    if ($paths[3]=='extension') {
                        $loan = LoansModel::get_loan($paths[4]);
                        if ($loan!=null) {
                            $projection = LoansModel::get_projection($loan[0]);

                            LoansViews::open_container($home, $path, $group, $title);
                            LoansViews::form_view_projection($path, $projection);
                            LoansViews::close_container();

                            echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; } </script>";
                        }
                        else {
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
                    break;

                case 'view':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $date_end = isset($_SESSION[$appname][$path]['filter']['date_end'])  ? $_SESSION[$appname][$path]['filter']['date_end'] : date('Y-m-d');

                    $loan = LoansModel::get_loan($paths[3]);
                    $periods = LoansModel::get_periods();
                    $payments = LoansModel::get_payments($paths[3], $date_end);
                    $extensions = LoansModel::get_extensions($paths[3]);

                    LoansViews::open_container($home, $path, $group, $title);
                    LoansViews::form_view_loan($path, $loan[0], $periods, $payments, $extensions);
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

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
            $filter['worker']   = isset($session[$path]['filter']['worker'])    ? $session[$path]['filter']['worker']   : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [160, 161];

            $filter['status_options'] = Utilities::get_status_descriptions('loans');
            $filter['accounts'] = CashboxModel::get_accounts(array_merge($filter, ['fund'=>true, 'status'=>[2]]));
            $filter['account'] = isset($session[$path]['filter']['account']) ? $session[$path]['filter']['account'] : $filter['accounts'][0]['cashbox_id'];

            $loans = LoansModel::get_loans($filter);
            $periods = LoansModel::get_periods();
            $totals = LoansModel::get_totals($filter);

            //$page = isset($session[$path]['page']) ? $session[$path]['page'] : 1;
            //$paginator = Utilities::get_pagination($page, $pages, $loans);
            //$loans = $paginator['slice'];

            LoansViews::open_container($home, $path, $group, $title);
            LoansViews::form_actions($path, $actions);
            LoansViews::form_filter($path, $filter);
            LoansViews::list_loans($path, $loans, $periods, $totals, $actions);
            //LoansViews::form_pagination($path, $paginator);
            LoansViews::close_container();
        }

        return LoansViews::output(true);
    }
}
?>