<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Invoicing.php");
        include_once("./Models/Referrals.php");
        include_once("./Views/Invoicing.php");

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

                case 'upload':
                    if (isset($_POST['action']) && $_POST['action']=='UPLOAD') {
                        InvoicingModel::upload_invoices(
                            $_SESSION[$appname]['profile']['id'],
                            //$_POST['reviewed_by'],
                            $_POST['invoices']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $colors = ReferralsModel::get_zone_colors($filter);

                        $filter['date_ini'] = (isset($_POST['date_ini']) ? $_POST['date_ini'] : date('Y-m-d', strtotime("-1 MONTHS")));
                        $filter['date_end'] = (isset($_POST['date_end']) ? $_POST['date_end'] : date('Y-m-d', strtotime("-1 DAYS")));
                        $filter['zones'] = (isset($_POST['zones']) ? $_POST['zones'] : array_column($colors, 'zone'));

                        $invoices = InvoicingModel::pg_get_invoices($filter);

                        InvoicingViews::open_container($title);
                        InvoicingViews::form_load_invoices($path, $filter, $colors, $invoices);
                        InvoicingViews::close_container();

                        /*$filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $zone_dirs = ReferralsModel::get_zone_dirs($filter);

                        $date_ini = (isset($_POST['date_ini']) ? $_POST['date_ini'] : date('Y-m-d', strtotime(' -1 month')));
                        $date_end = (isset($_POST['date_end']) ? $_POST['date_end'] : date('Y-m-d', strtotime(' -1 day')));

                        $root = "D:/Facturación";
                        $invoices = InvoicingModel::get_exported_invoices($root, $zone_dirs, $date_ini, $date_end);

                        InvoicingViews::open_container($title);
                        InvoicingViews::form_load_invoices($path, $date_ini, $date_end, $root, $invoices, $_SESSION[$appname]['profile']['id']);
                        InvoicingViews::close_container();*/
                    }
                    break;

                case 'return':
                    if ($_POST['return_code']!="") {
                        InvoicingModel::add_return_code($_POST['referral_id'], $_POST['zone_id'], $_POST['return_code']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'observation':
                    if ($_POST['observations']!="") {
                        InvoicingModel::add_observation($_POST['referral_id'], $_POST['zone_id'], $_POST['observations']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'approve':
                    InvoicingModel::approve_invoice($_SESSION[$appname]['profile']['id'], $paths[3], $paths[4], '');
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'review':
                    if (isset($_POST['action'])) {
                        if ($_POST['return_code']!=="") {
                            InvoicingModel::approve_invoice($_SESSION[$appname]['profile']['id'], $_POST['referral_id'], $_POST['zone_id'], $_POST['return_code']);
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $invoice = InvoicingModel::get_invoice($paths[3], $paths[4]);
                        $invoice_items = InvoicingModel::get_invoice_items($paths[3], $paths[4]);

                        InvoicingViews::open_container($title);
                        InvoicingViews::form_review_invoice($path, $invoice[0], $invoice_items);
                        InvoicingViews::close_container();
                    }
                    break;

                case 'view':
                    $invoice = InvoicingModel::get_invoice($paths[3], $paths[4]);
                    $invoice_items = InvoicingModel::get_invoice_items($paths[3], $paths[4]);

                    InvoicingViews::open_container($title);
                    InvoicingViews::form_view_invoice($path, $invoice[0], $invoice_items);
                    InvoicingViews::close_container();
                    break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d', strtotime("-1 MONTHS"));
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['client'] = isset($session[$path]['filter']['client']) ? $session[$path]['filter']['client'] : '';
            $filter['zone'] = isset($session[$path]['filter']['zone']) ? $session[$path]['filter']['zone'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(23,24);

            $filter['status_options'] = Utilities::get_status_descriptions('invoicing');

            $invoices = InvoicingModel::get_invoices($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $invoices);
            $invoices = $paginator['slice'];

            InvoicingViews::open_container($title);
            InvoicingViews::form_actions($path, $actions);
            InvoicingViews::form_filter($path, $filter);
            InvoicingViews::list_invoices($path, $invoices, $actions);
            InvoicingViews::form_pagination($path, $paginator);
            InvoicingViews::close_container();
        }

        return InvoicingViews::output(true);
    }
}
?>
