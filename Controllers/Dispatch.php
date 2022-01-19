﻿<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($server, $modules, $paths, $title, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Products.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Dispatch.php");
        include_once("./Views/Dispatch.php");

        $path = $modules[$paths[0]]['path'];
        $actions = $modules[$paths[0]]['actions'];

        if (isset($paths[1])) {

            if ($paths[1]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[1]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch ($paths[1]) {
                case 'filter':
                    if (isset($_POST['checkall'])) {
                        foreach (explode(',', $_POST['checkall']) as $section) {
                            $_SESSION[$appname][$path]['filter'][$_POST['index']]['sections'][$section] = $section;
                            $_SESSION[$appname][$path]['filter'][$_POST['index']]['checkall'] = true;
                        }
                    }
                    if (isset($_POST['uncheckall'])) {
                        foreach (explode(',', $_POST['uncheckall']) as $section) {
                            unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['sections'][$section]);
                            unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['checkall']);
                        }
                    }
                    if (isset($_POST['check'])) {
                        $_SESSION[$appname][$path]['filter'][$_POST['index']]['sections'][$_POST['check']] = $_POST['check'];
                    }
                    if (isset($_POST['uncheck'])) {
                        unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['sections'][$_POST['uncheck']]);
                    }
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=="SEARCH") {
                            if (isset($_POST['referral_date_ini'])) {
                                if ($_POST['referral_date_ini']!="") {
                                    $_SESSION[$appname][$path]['filter']['referral_date_ini'] = $_POST['referral_date_ini'];
                                }
                                if ($_POST['referral_date_end']!="") {
                                    $_SESSION[$appname][$path]['filter']['referral_date_end'] = $_POST['referral_date_end'];
                                }
                            }
                            else {
                                $_SESSION[$appname][$path]['filter'][$_POST['index']]['zone'] = $_POST['zone'];
                                $_SESSION[$appname][$path]['filter'][$_POST['index']]['product'] = $_POST['product'];
                                $_SESSION[$appname][$path]['filter'][$_POST['index']]['client'] = $_POST['client'];
                            }
                        }
                        if ($_POST['action']=="CLEAR") {
                            if (isset($_POST['referral_date_ini'])) {
                                unset($_SESSION[$appname][$path]['filter']['referral_date_ini']);
                                unset($_SESSION[$appname][$path]['filter']['referral_date_end']);
                            }
                            else {
                                unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['zone']);
                                unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['product']);
                                unset($_SESSION[$appname][$path]['filter'][$_POST['index']]['client']);
                            }
                        }
                    }
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'sort':
                    $_SESSION[$appname][$path]['filter'][$paths[4]]['order_by'] = $paths[2];
                    $_SESSION[$appname][$path]['filter'][$paths[4]]['order_asc'] = ($paths[3]=='ASC' ? 'DESC' : 'ASC');
                    //DispatchViews::open_container($title);
                    //DispatchViews::pre(print_r($paths, true));
                    //DispatchViews::close_container();
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'delete':
                    DispatchModel::mark_unavailable($paths[2], $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'restore':
                    DispatchModel::mark_available($paths[2], $paths[3]);
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'add':
                    DispatchModel::add_ready_items(
                        $_POST['product_id'],
                        $_POST['referral_id'],
                        $_POST['insert_date'],
                        $_POST['ready']
                    );
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'load':
                    DispatchModel::load_ready_items(
                        $_POST['product_id'],
                        $_POST['referral_id'],
                        $_POST['insert_date']
                    );
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'unload':
                    DispatchModel::undo_ready_items(
                        $_POST['product_id'],
                        $_POST['referral_id'],
                        $_POST['insert_date']
                    );
                    echo "<script>window.location.href = '$path';</script>";
                break;

                case 'screens':
                    if ($_SESSION[$appname][$path]['filter']['screens']<4) {
                        $_SESSION[$appname][$path]['filter']['screens'] = $_SESSION[$appname][$path]['filter']['screens']*2;
                    }
                    else {
                        $_SESSION[$appname][$path]['filter']['screens'] = 1;
                    }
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

            $filter['referral_date_ini'] = isset($session[$path]['filter']['referral_date_ini']) ? $session[$path]['filter']['referral_date_ini'] : date('Y-m-d');
            $filter['referral_date_end'] = isset($session[$path]['filter']['referral_date_end']) ? $session[$path]['filter']['referral_date_end'] : date('Y-m-d');
            $sections = ProductsModel::get_sections($filter);
            $_SESSION[$appname][$path]['filter']['screens'] = isset($session[$path]['filter']['screens']) ? $session[$path]['filter']['screens'] : 2;

            $subsections = array();
            if ($sections!=null) {
                $subsections = array_chunk($sections, ceil(count($sections)/$_SESSION[$appname][$path]['filter']['screens']), true);
            }

            $dispatch_resumes = array();
            for($i=0; $i<count($subsections); $i++) {
                $filter['zone'] = isset($session[$path]['filter'][$i]['zone']) ? $session[$path]['filter'][$i]['zone'] : '';
                $filter['product'] = isset($session[$path]['filter'][$i]['product']) ? $session[$path]['filter'][$i]['product'] : '';
                $filter['client'] = isset($session[$path]['filter'][$i]['client']) ? $session[$path]['filter'][$i]['client'] : '';
                $filter['sections'] = isset($session[$path]['filter'][$i]['sections']) ? $session[$path]['filter'][$i]['sections'] : $subsections[$i];
                $filter['checkall'] = isset($session[$path]['filter'][$i]['checkall']) ? $session[$path]['filter'][$i]['checkall'] : false;
                $filter['order_by'] = isset($session[$path]['filter'][$i]['order_by']) ? $session[$path]['filter'][$i]['order_by'] : "section";
                $filter['order_asc'] = isset($session[$path]['filter'][$i]['order_asc']) ? $session[$path]['filter'][$i]['order_asc'] : "ASC";
                $_SESSION[$appname][$path]['filter'][$i]['sections'] = $filter['sections'];
                $dispatch_resumes[] = array(
                    'filter' => $filter,
                    'data' => DispatchModel::get_dispatch_resume($filter)
                );
            }

            DispatchViews::open_container($title);
            DispatchViews::form_actions($path, $actions);
            DispatchViews::form_filter($path, $filter);
            DispatchViews::list_dispatch_resume($path, $dispatch_resumes, $sections, $actions);
            //DispatchViews::form_pagination($path);
            DispatchViews::close_container();
        }

        return DispatchViews::output(true);
    }
}
?>