<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Obligations.php");
        include_once("./Models/Referrals.php");
        include_once("./Views/Obligations.php");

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
                    if (isset($_POST['action']) && $_POST['action']=='UPLOAD') {
                        ObligationsModel::upload_obligations(
                            $_POST['reviewed_by'],
                            $_POST['obligations']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                        $zone_dirs = ReferralsModel::get_zone_dirs($filter);

                        $date_ini = (isset($_POST['date_ini']) ? $_POST['date_ini'] : date('Y-m-d', strtotime(' -1 week')));
                        $date_end = (isset($_POST['date_end']) ? $_POST['date_end'] : date('Y-m-d', strtotime(' -1 day')));

                        $root = "D:/Facturación";
                        $obligations = ObligationsModel::get_exported_obligations($root, $zone_dirs, $date_ini, $date_end);

                        ObligationsViews::open_container($title);
                        ObligationsViews::form_load_obligations($path, $date_ini, $date_end, $root, $obligations, $_SESSION[$appname]['profile']['id']);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'return':
                    if ($_POST['return_code']!="") {
                        ObligationsModel::add_observation($_POST['referral_id'], $_POST['zone_id'], $_POST['return_code']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'observation':
                    if ($_POST['observations']!="") {
                        ObligationsModel::add_observation($_POST['referral_id'], $_POST['zone_id'], $_POST['observations']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'approve':
                    ObligationsModel::approve_obligation($_SESSION[$appname]['profile']['id'], $paths[2], $paths[3], '');
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'review':
                    if (isset($_POST['action'])) {
                        if ($_POST['return_code']!=="") {
                            ObligationsModel::approve_obligation($_SESSION[$appname]['profile']['id'], $_POST['referral_id'], $_POST['zone_id'], $_POST['return_code']);
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $obligation = ObligationsModel::get_obligation($paths[2], $paths[3]);
                        $obligation_items = ObligationsModel::get_obligation_items($paths[2], $paths[3]);

                        ObligationsViews::open_container($title);
                        ObligationsViews::form_review_obligation($path, $obligation[0], $obligation_items);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'view':
                    $obligation = ObligationsModel::get_obligation($paths[2], $paths[3]);
                    $obligation_items = ObligationsModel::get_obligation_items($paths[2], $paths[3]);

                    ObligationsViews::open_container($title);
                    ObligationsViews::form_view_obligation($path, $obligation[0], $obligation_items);
                    ObligationsViews::close_container();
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

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : '';
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['client'] = isset($session[$path]['filter']['client']) ? $session[$path]['filter']['client'] : '';
            $filter['zone'] = isset($session[$path]['filter']['zone']) ? $session[$path]['filter']['zone'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(16,23,24);

            $filter['status_options'] = Utilities::get_status_descriptions('invoicing');

            $obligations = ObligationsModel::get_obligations($filter);

            ObligationsViews::open_container($title);
            ObligationsViews::form_actions($path, $actions);
            ObligationsViews::form_filter($path, $filter);
            ObligationsViews::list_obligations($path, $obligations, $actions);
            //ObligationsViews::form_pagination($path);
            ObligationsViews::close_container();
        }

        return ObligationsViews::output(true);
    }
}
?>