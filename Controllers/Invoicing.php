<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Invoicing.php");
        include_once("./Views/Invoicing.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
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

                case 'upload':
                    if (isset($_POST['action'])) {
                        InvoicingModel::upload_invoices(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['dispatch_date'],
                            $_POST['invoices']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $root = "D:/Facturacion";
                        $invoices = InvoicingModel::get_exported_invoices($root);

                        InvoicingViews::open_container($title);
                        InvoicingViews::form_load_invoices($path, $root, $invoices);
                        InvoicingViews::close_container();
                    }
                break;

                case 'delete':
                    if (isset($_POST['action'])) {
                        $referral = InvoicingModel::delete_referral($_POST['referral_id']);
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $referral = InvoicingModel::get_referral($paths[2]);

                        InvoicingViews::open_container($title);
                        InvoicingViews::form_delete_referral($path, $referral[0]);
                        InvoicingViews::close_container();
                    }
                break;

                case 'enable':
                    InvoicingModel::enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    InvoicingModel::disable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                default:
                    echo "<script>window.history.go(-1);</script>";
                break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $modules[$paths[0]]['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['referral_date'] = isset($session[$path]['filter']['referral_date']) ? $session[$path]['filter']['referral_date'] : date('Y-m-d');
            $filter['client'] = isset($session[$path]['filter']['client']) ? $session[$path]['filter']['client'] : '';
            $filter['zone'] = isset($session[$path]['filter']['zone']) ? $session[$path]['filter']['zone'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(13,14,15,16);

            $filter['status_options'] = Utilities::get_status_descriptions('invoices');

            $invoices = InvoicingModel::get_invoices($filter);

            InvoicingViews::open_container($title);
            InvoicingViews::form_actions($path, $actions);
            InvoicingViews::form_filter($path, $filter);
            InvoicingViews::list_invoices($path, $invoices, $actions);
            //InvoicingViews::form_pagination($path);
            InvoicingViews::close_container();
        }

        return InvoicingViews::output(true);
    }
}
?>