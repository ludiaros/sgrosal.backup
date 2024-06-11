<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Products.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Utilities.php");
        include_once("./Views/Referrals.php");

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

                case 'upload':
                    if (isset($_POST['action']) && $_POST['action']=='UPLOAD') {
                        ReferralsModel::upload_referrals(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['dispatch_date'],
                            $_POST['referrals']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $colors = ReferralsModel::get_zone_colors($filter);
                        $colors = (is_array($colors) ? $colors : []);

                        $filter['date_ini'] = (isset($_POST['date_ini']) ? $_POST['date_ini'] : date('Y-m-d'));
                        $filter['date_end'] = (isset($_POST['date_end']) ? $_POST['date_end'] : date('Y-m-d'));
                        $filter['zones'] = (isset($_POST['zones']) ? $_POST['zones'] : array_column($colors, 'zone'));

                        $referrals = ReferralsModel::pg_get_referrals($filter);
                        $orders = ReferralsModel::pg_get_orders($filter);
                        $referrals = array_merge($referrals, $orders);

                        ReferralsViews::open_container($home, $path, $group, $title);
                        ReferralsViews::form_load_referrals($path, $filter, $colors, $referrals);
                        ReferralsViews::close_container();
                    }
                    break;

                case 'review':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='SAVE') {
                            ReferralsModel::update_received_items(
                                $_POST['items'],
                                $_POST['received']
                            );
                            //echo "<script>window.location.href = '$path/review';</script>";
                        }
                        echo "<script>window.location.href = '$path/review';</script>";
                    }
                    else {
                        $filter = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['client_id'] = $_SESSION[$appname]['profile']['client_id'];
                        $filter['zone_id'] = $_SESSION[$appname]['profile']['zone_id'];

                        $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d', strtotime(date('Y-m-d').' -1 WEEKS'));
                        $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');

                        $items = ReferralsModel::get_pending_items($filter);

                        ReferralsViews::open_container($home, $path, $group, $title);
                        ReferralsViews::form_review_items($path, $items);
                        ReferralsViews::close_container();
                    }
                    break;

                case 'add':
                    if (isset($_POST['action'])) {
                        ReferralsModel::add_item(
                            $_POST['referral_type'],
                            $_POST['referral_id'],
                            $_POST['zone_id'],
                            $_POST['product_id'],
                            $_POST['quantity'],
                            $_POST['details']
                        );
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        if ($paths[5]=='') { $paths[5] = '.'; }
                        $referral = ReferralsModel::get_referral($paths[3], $paths[4], $paths[5]);
                        $products = ProductsModel::get_pg_products();//ProductsModel::get_products();

                        ReferralsViews::open_container($home, $path, $group, $title);
                        ReferralsViews::form_add_item($path, $referral[0], $products);
                        ReferralsViews::close_container();
                    }
                    break;

                case 'comments':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    $comments = ReferralsModel::get_all_comments($filter);

                    ReferralsViews::open_container($home, $path, $group, $title);
                    ReferralsViews::form_list_comments($path, $comments);
                    ReferralsViews::close_container();
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {
                        if ($_POST['action']==='SEND') {
                            if ($_POST['comment']!='') {
                                ReferralsModel::add_comment(
                                    $_POST['referral_id'],
                                    $_POST['zone_id'],
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['comment']
                                );
                            }
                            echo "<script>window.history.go(-1);</script>";
                        }
                        if ($_POST['action']==='UNDO') {
                            ReferralsModel::undo_last_comment(
                                $_POST['referral_id'],
                                $_POST['zone_id'],
                                $_SESSION[$appname]['profile']['id']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                        if ($_POST['action']==='END') {
                            ReferralsModel::end_incidence(
                                $_POST['referral_id'],
                                $_POST['zone_id'],
                                $_POST['responsible']
                            );
                            echo "<script>window.location.href = '$path';</script>";
                        }
                    }
                    else {
                        if (isset($paths[5]) && $paths[5]=='') { $paths[5] = '.'; }
                        $referral = ReferralsModel::get_referral($paths[3], $paths[4], $paths[5]);
                        $workers = ReferralsModel::get_extraction_workers_by_referral($paths[4], $paths[5]);
                        $comments = ReferralsModel::get_comments_by_referral($paths[4], $paths[5]);

                        ReferralsViews::open_container($home, $path, $group, $title);
                        ReferralsViews::form_edit_referral($path, $_SESSION[$appname]['profile']['id'], $_SESSION[$appname]['profile']['role'], $referral[0], $workers, $comments);
                        ReferralsViews::close_container();

                        $comment_ids = array_column(($comments!=null ? $comments : []), 'comment_id');
                        ReferralsModel::insert_read_marks($_SESSION[$appname]['profile']['id'], $comment_ids);
                    }
                    break;

                case 'delete':
                    if (isset($_POST['action'])) {
                        ReferralsModel::delete_referral($_POST['referral_id'], $_POST['zone_id']);
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        if ($paths[5]=='') { $paths[5] = '.'; }
                        $referral = ReferralsModel::get_referral($paths[3], $paths[4], $paths[5]);

                        ReferralsViews::open_container($home, $path, $group, $title);
                        ReferralsViews::form_delete_referral($path, $referral[0]);
                        ReferralsViews::close_container();
                    }
                    break;

                case 'print':
                    if ($paths[5]=='') { $paths[5] = '.'; }
                    $referral = ReferralsModel::get_referral($paths[3], $paths[4], $paths[5]);

                    ReferralsViews::open_container($home, $path, $group, $title);
                    ReferralsViews::form_print_referral($path, $referral[0]);
                    ReferralsViews::close_container();

                    echo "<script>window.print(); window.onafterprint = function(event) { window.location.href = '$path'; }</script>";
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

            $filter['client_id'] = $_SESSION[$appname]['profile']['client_id'];
            $filter['zone_id'] = $_SESSION[$appname]['profile']['zone_id'];

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d');
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $filter['referral'] = isset($session[$path]['filter']['referral']) ? $session[$path]['filter']['referral'] : '';
            $filter['client'] = isset($session[$path]['filter']['client']) ? $session[$path]['filter']['client'] : '';
            $filter['zone'] = isset($session[$path]['filter']['zone']) ? $session[$path]['filter']['zone'] : '';
            $filter['status'] = isset($session[$path]['filter']['status']) ? $session[$path]['filter']['status'] : array(13,14,15,16);

            $filter['status_options'] = Utilities::get_status_descriptions('referrals');

            $referrals = ReferralsModel::get_referrals($filter);
            $totals = ReferralsModel::get_totals($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $referrals);
            //$referrals = $paginator['slice'];

            ReferralsViews::open_container($home, $path, $group, $title);
            ReferralsViews::form_actions($path, $actions);
            ReferralsViews::form_filter($path, $totals[0], $filter);
            ReferralsViews::list_referrals($path, $referrals, $actions);
            //ReferralsViews::form_pagination($path, $paginator);
            ReferralsViews::close_container();
        }

        return ReferralsViews::output(true);
    }
}
?>