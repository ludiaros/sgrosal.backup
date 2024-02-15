<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Cashbox.php");
        include_once("./Models/Obligations.php");
        include_once("./Models/Referrals.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Obligations.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        ObligationsViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset($_SESSION[$appname][$path]['alerts']);

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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

                case 'add':
                    if (isset($_POST['action'])) {
                        if ($_POST['obligation_description']!='') {
                            $status = ObligationsModel::add_obligation(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['obligation_description'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['quantity'],
                                $_POST['period'],
                                $_POST['alert_time'],
                                $_POST['department_id'],
                                $_POST['observations']
                            );

                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Agregado",
                                    "message"=>"Agregado correctamente."
                                ];
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Verifique los datos e intente nuevamente."
                                ];
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"warning",
                                "title"=>"Error",
                                "message"=>"La descripción es un campo obligatorio."
                            ];
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['module'] = 'obligations';

                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers();
                        $types = CashboxModel::get_movement_types();
                        $categories = CashboxModel::get_movement_categories($filter);
                        $periods = ObligationsModel::get_periods();

                        ObligationsViews::open_container($home, $path, $group, $title);
                        ObligationsViews::form_add_obligation($path, $departments, $workers, $types, $categories, $periods);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'edit':
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_name'] = $_SESSION[$appname]['profile']['user'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if (isset($_POST['action'])) {
                        if ($_POST['obligation_description']!='') {
                            $status = ObligationsModel::update_obligation(
                                $_POST['obligation_id'],
                                $_POST['obligation_description'],
                                $_POST['type_id'],
                                $_POST['category_id'],
                                $_POST['quantity'],
                                $_POST['period'],
                                $_POST['alert_time'],
                                $_POST['department_id'],
                                $_POST['observations']
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Actualizado",
                                    "message"=>"Actualizado correctamente."
                                ];
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Error al actualizar."
                                ];
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        else {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"warning",
                                "title"=>"Error",
                                "message"=>"La descripción es un campo obligatorio."
                            ];
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $filter['module'] = 'obligations';

                        $obligation = ObligationsModel::get_obligation($paths[3]);
                        $departments = WorkersModel::get_departments();
                        $workers = WorkersModel::get_workers();
                        $types = CashboxModel::get_movement_types();
                        $categories = CashboxModel::get_movement_categories($filter);
                        $periods = ObligationsModel::get_periods();

                        ObligationsViews::open_container($home, $path, $group, $title);
                        ObligationsViews::form_edit_obligation($path, $obligation[0], $departments, $workers, $types, $categories, $periods);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'observation':
                    if ($_POST['observations']!="") {
                        ObligationsModel::add_observation($_POST['obligation_id'], $_POST['observations']);
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'reference':
                    if ($_POST['reference']!="") {
                        ObligationsModel::add_reference(
                            $_SESSION[$appname]['profile']['id'],
                            $_POST['obligation_id'],
                            $_POST['server'],
                            $_POST['date_ini'],
                            $_POST['date_end'],
                            $_POST['reference']
                        );
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'report':
                    if (isset($_POST['action'])) {
                        if ($_POST['date_ini']!='') {
                            $status = ObligationsModel::add_payment(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['obligation_id'],
                                $_POST['date_ini'],
                                $_POST['date_end'],
                                (isset($_POST['paid']) ? $_POST['paid'] : 0),
                                (isset($_POST['provider']) ? $_POST['provider'] : null),
                                (isset($_POST['contact_name']) ? $_POST['contact_name'] : null),
                                (isset($_POST['contact_phone']) ? $_POST['contact_phone'] : null),
                                $_POST['observations'],
                                $_POST['internal_reference']
                            );

                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Agregado",
                                    "message"=>"Reporte agregado correctamente."
                                ];
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error",
                                    "message"=>"Error al agregar reporte."
                                ];
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        }
                        echo "<script>window.history.go(-1);</script>";
                    }
                    else {
                        $obligation = ObligationsModel::get_obligation($paths[3]);
                        $payments = ObligationsModel::get_obligation_payments($paths[3]);

                        ObligationsViews::open_container($home, $path, $group, $title);
                        ObligationsViews::form_obligation_payments($path, $obligation[0], $payments);
                        ObligationsViews::close_container();
                    }
                    break;

                case 'approve':
                    $status = ObligationsModel::approve_obligation($paths[3], $_SESSION[$appname]['profile']['id']);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Aprobado",
                            "message"=>"Obligación aprobada."
                        ];
                    } else {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"danger",
                            "title"=>"Error",
                            "message"=>"Error al aprobar obligación."
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'delete':
                    $status = ObligationsModel::delete_obligation($paths[3], $_SESSION[$appname]['profile']['id']);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Eliminado.",
                            "message"=>"Eliminado correctamente."
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'view':
                    $obligation = ObligationsModel::get_obligation($paths[3]);
                    $payments = ObligationsModel::get_obligation_payments($paths[3]);
                    $periods = ObligationsModel::get_periods();

                    ObligationsViews::open_container($home, $path, $group, $title);
                    ObligationsViews::form_view_obligation($path, $obligation[0], $periods, $payments);
                    ObligationsViews::close_container();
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

            $filter['type']         = isset($session[$path]['filter']['type'])          ? $session[$path]['filter']['type']         : array(1,2,3);
            $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : array();
            $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
            $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : array(33,34,35,36);

            $filter['status_options'] = Utilities::get_status_descriptions('obligations');
            $filter['departments'] = WorkersModel::get_departments();
            $filter['types'] = ObligationsModel::get_movement_types();

            $obligations = ObligationsModel::get_obligations($filter);
            $periods = ObligationsModel::get_periods();

            ObligationsViews::open_container($home, $path, $group, $title);
            ObligationsViews::form_actions($path, $actions);
            ObligationsViews::form_filter($path, $filter);
            ObligationsViews::list_obligations($path, $obligations, $periods, $actions);
            //ObligationsViews::form_pagination($path);
            ObligationsViews::close_container();
        }

        return ObligationsViews::output(true);
    }
}
?>