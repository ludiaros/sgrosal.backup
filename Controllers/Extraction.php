<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Extraction.php");
        include_once("./Views/Extraction.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
                case 'filter':
                    if (isset($_POST['section'])) {
                        $_SESSION[$appname][$path]['filter']['section'] = $_POST['section'];
                    }
                    if (isset($_POST['worker'])) {
                        if (!isset($_SESSION[$appname][$path]['filter']['workers']) || !in_array($_POST['worker'], $_SESSION[$appname][$path]['filter']['workers'])) {
                            if ($_POST['worker']!="") {
                                $_SESSION[$appname][$path]['filter']['workers'][$_POST['worker']] = $_POST['worker'];
                            }
                        }
                    }
                    if (isset($_POST['delete'])) {
                        if (isset($_SESSION[$appname][$path]['filter']['workers']) || in_array($_POST['delete'], $_SESSION[$appname][$path]['filter']['workers'])) {
                            unset($_SESSION[$appname][$path]['filter']['workers'][$_POST['delete']]);
                        }
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            $_SESSION[$appname][$path]['filter'] = $_POST;
                        }
                        if ($_POST['action']=="CLEAR") {
                            unset($_SESSION[$appname][$path]['filter']['workers']);
                        }
                    }
                    /*ExtractionViews::open_container($title);
                    ExtractionViews::pre(print_r($_POST, true));
                    ExtractionViews::pre(print_r($_SESSION[$appname][$path]['filter'], true));
                    ExtractionViews::close_container();*/
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'add':
                    if (isset($_POST['action'])) {
                        header('Access-Control-Allow-Origin: *');
                        $photo_status = Utilities::save_photo($_FILES['photo']);
                        if ($_POST['document_number']!='' && $_POST['name']!='' && $_POST['username']!='' && $_POST['password']!='') {
                            ExtractionModel::add_user(
                                $_POST['created_by'],
                                $_POST['document_type'],
                                $_POST['document_number'],
                                $_POST['name'],
                                $_POST['phones'],
                                $_POST['email'],
                                $photo_status,
                                $_POST['role_id'],
                                $_POST['username'],
                                $_POST['password']
                            );
                            if (isset($_SESSION[$appname][$path]['return'])) {
                                unset($_SESSION[$appname][$path]['return']);
                                echo "<script>window.history.go(-2);</script>";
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

                        $roles = ExtractionModel::get_roles();

                        ExtractionViews::open_container($title);
                        ExtractionViews::form_add_user($path, $roles, $_SESSION[$appname]['profile']['id']);
                        ExtractionViews::close_container();

                        if (isset($paths[3]) && $paths[3]=='return') {
                            $_SESSION[$appname][$path]['return'] = true;
                        }
                    }
                break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['name']!='') {
                            ExtractionModel::edit_user(
                                $_POST['user_data_id'],
                                $_POST['name'],
                                $_POST['phones'],
                                $_POST['email'],
                                $_POST['photo'],
                            );
                            if (isset($_SESSION[$appname][$path]['return'])) {
                                unset($_SESSION[$appname][$path]['return']);
                                echo "<script>window.history.go(-2);</script>";
                            }
                            else {
                                echo "<script>window.location.href = '$path';</script>";
                            }
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $user = ExtractionModel::get_user($paths[2]);

                        ExtractionViews::open_container($title);
                        ExtractionViews::form_edit_user($path, $user[0]);
                        ExtractionViews::close_container();
                    }
                break;

                case 'print':
                    if (isset($_SESSION[$appname][$path]['filter'])) {

                        $session = $_SESSION[$appname];

                        $filter['section'] = isset($session[$path]['filter']['section']) ? $session[$path]['filter']['section'] : null;
                        $filter['workers'] = isset($session[$path]['filter']['workers']) ? $session[$path]['filter']['workers'] : null;

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        if (($filter['section']!=null) && $filter['workers']!=null && count($filter['workers'])>0) {

                            $products = ReferralsModel::get_referral_items($filter);
                            $workers = WorkersModel::get_workers($filter);

                            ExtractionViews::open_container($title);
                            ExtractionViews::form_view_ticket($path, $products, $workers);
                            ExtractionViews::close_container();

                            ExtractionModel::add_extraction_task($filter['section'], $products, $workers);

                            unset($_SESSION[$appname][$path]['filter']['workers']);

                            echo "<script>window.print();</script>";
                        }
                        else {
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'enable':
                    ExtractionModel::enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    ExtractionModel::disable_account($paths[2]);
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

            $filter['section']  = isset($session[$path]['filter']['section'])   ? $session[$path]['filter']['section']  : null;
            $filter['workers']  = isset($session[$path]['filter']['workers'])   ? $session[$path]['filter']['workers']  : array();

            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

            $filter['status_options'] = Utilities::get_status_descriptions('dispatch');

            $products = ReferralsModel::get_referral_items($filter);
            $workers = WorkersModel::get_workers($filter);
            $sections = ProductsModel::get_sections();
            $extractions = ExtractionModel::get_extraction_tasks($filter);

            ExtractionViews::open_container($title);
            ExtractionViews::form_actions($path, $actions);
            //ExtractionViews::form_filter($path, $filter);
            ExtractionViews::list_extraction_products($path, $products, $filter, $workers, $sections, $extractions, $actions);
            //ExtractionViews::form_pagination($path);
            ExtractionViews::close_container();
        }

        return ExtractionViews::output(true);
    }
}
?>