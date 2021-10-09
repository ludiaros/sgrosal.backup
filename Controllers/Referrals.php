<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Referrals.php");
        include_once("./Views/Referrals.php");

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
                        ReferralsModel::upload_referrals(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['dispatch_date'],
                            $_POST['referrals']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $root = "D:/Despacho";
                        $referrals = ReferralsModel::get_exported_referrals($root);

                        ReferralsViews::open_container($title);
                        ReferralsViews::form_load_referrals($path, $root, $referrals);
                        ReferralsViews::close_container();
                    }
                break;

                case 'delete':
                    if (isset($_POST['action'])) {
                        $referral = ReferralsModel::delete_referral($_POST['referral_id']);
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        if ($paths[3]=='') { $paths[3] = '.'; }
                        $referral = ReferralsModel::get_referral($paths[2], $paths[3]);

                        ReferralsViews::open_container($title);
                        ReferralsViews::form_delete_referral($path, $referral[0]);
                        ReferralsViews::close_container();
                    }
                break;

                case 'enable':
                    ReferralsModel::enable_account($paths[2]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'disable':
                    ReferralsModel::disable_account($paths[2]);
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

            $filter['status_options'] = Utilities::get_status_descriptions('referrals');

            $referrals = ReferralsModel::get_referrals($filter);

            ReferralsViews::open_container($title);
            ReferralsViews::form_actions($path, $actions);
            ReferralsViews::form_filter($path, $filter);
            ReferralsViews::list_referrals($path, $referrals, $actions);
            //ReferralsViews::form_pagination($path);
            ReferralsViews::close_container();
        }

        return ReferralsViews::output(true);
    }
}
?>