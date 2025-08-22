<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Laboratory.php");
        include_once("./Models/Products.php");
        include_once("./Models/Workers.php");
        include_once("./Views/Laboratory.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        if (isset($paths[2])) {

            if (!in_array($paths[2], ['filter', 'page']) && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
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
                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if ($_POST['product_id']!=null) {
                                LaboratoryModel::add_product_section(
                                    $_SESSION[$appname]['profile']['id'],
                                    'ADD',
                                    $_POST['product_id'],
                                    $_POST['section'],
                                    $_POST['quantity'],
                                    $_POST['details']
                                );
                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['filter']['section_product'] = $_POST['section_product'];
                            $_SESSION[$appname][$path]['filter']['section_section'] = $_POST['section_section'];
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                        if ($_POST['action']=='CLEAR') {
                            unset($_SESSION[$appname][$path]['filter']['section_product']);
                            unset($_SESSION[$appname][$path]['filter']['section_section']);
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    }
                    else {
                        $filter = $_SESSION[$appname][$path]['filter'] ?? [];

                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $filter['status'] = [3];
                        $filter['order'] = 'products.shortname';
                        $products = ProductsModel::get_products($filter);

                        $filter['status'] = [1,2];
                        $filter['order'] = 'product_sections.update_date DESC';
                        $sections = LaboratoryModel::get_products($filter);

                        LaboratoryViews::open_container($home, $path, $group, $title);
                        LaboratoryViews::form_add_product($path, $filter, $products, $sections);
                        LaboratoryViews::close_container();
                    }
                    break;

                case 'transfer':
                    $filter = $_SESSION[$appname][$path]['filter'] ?? [];

                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if (isset($paths[3])) {
                        if ($paths[3]=='delete') {
                            LaboratoryModel::delete_product_movement(
                                $_SESSION[$appname]['profile']['role'],
                                $_SESSION[$appname]['profile']['id'],
                                $paths[4]
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                        else {
                            $filter['movement_date_ini'] = $filter['date_ini'] ?? '';
                            $filter['movement_date_end'] = $filter['date_end'] ?? '';
                            $filter['movement_product'] = $paths[3];
                            $filter['movement_section'] = $paths[4] ?? '';
                        }
                    }

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if ($_POST['product_from_id']!=null || $_POST['product_to_id']!=null) {
                                LaboratoryModel::add_product_transfer(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['movement_type'],
                                    $_POST['movement_date'],
                                    $_POST['worker_id'],
                                    $_POST['product_from_id'],
                                    $_POST['section_from'] ,
                                    $_POST['outcome'] ,
                                    $_POST['product_to_id'],
                                    $_POST['section_to'] ,
                                    $_POST['income'] ,
                                    $_POST['details']
                                );
                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['filter']['movement_type'] = $_POST['movement_type'];
                            $_SESSION[$appname][$path]['filter']['movement_date_ini'] = $_POST['movement_date_ini'];
                            $_SESSION[$appname][$path]['filter']['movement_date_end'] = $_POST['movement_date_end'];
                            $_SESSION[$appname][$path]['filter']['movement_product'] = $_POST['movement_product'];
                            $_SESSION[$appname][$path]['filter']['movement_section'] = $_POST['movement_section'];
                            echo "<script>window.location.href = '$path/transfer';</script>";
                        }
                        if ($_POST['action']=='CLEAR') {
                            unset($_SESSION[$appname][$path]['filter']['movement_type']);
                            unset($_SESSION[$appname][$path]['filter']['movement_date_ini']);
                            unset($_SESSION[$appname][$path]['filter']['movement_date_end']);
                            unset($_SESSION[$appname][$path]['filter']['movement_product']);
                            unset($_SESSION[$appname][$path]['filter']['movement_section']);
                            echo "<script>window.location.href = '$path/transfer';</script>";
                        }
                    }
                    else {
                        $filter['status'] = [2];
                        $filter['department'] = [21];
                        $workers = WorkersModel::get_workers($filter);

                        $filter['status'] = [2,3];
                        $products = ProductsModel::get_products($filter);

                        $filter['status'] = [1,2];
                        $filter['order'] = 'product_movements.creation_date DESC';
                        $types = LaboratoryModel::get_movement_types();
                        $movements = LaboratoryModel::get_product_movements($filter);

                        LaboratoryViews::open_container($home, $path, $group, $title);
                        LaboratoryViews::form_transfer_product($path, $filter, $workers, $products, $types, $movements);
                        LaboratoryViews::close_container();
                    }
                    break;

                case 'tasks':
                    $filter = $_SESSION[$appname][$path]['filter'] ?? [];

                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if (isset($_POST['action'])) {
                        if ($_POST['action']=='ADD') {
                            if ($_POST['worker_id']!=null && $_POST['product_id']!=null && $_POST['quantity_from']>0) {
                                LaboratoryModel::add_laboratory_task(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['task_date'],
                                    $_POST['worker_id'],
                                    $_POST['product_id'],
                                    $_POST['quantity_from'],
                                    $_POST['quantity_mt']!='' ? $_POST['quantity_mt'] : null,
                                    $_POST['quantity_rz']!='' ? $_POST['quantity_rz'] : null,
                                    $_POST['details']
                                );
                                echo "<script>window.history.go(-1);</script>";
                            }
                            else {
                                //ERROR MESSAGE
                                echo "<script>window.history.go(-1);</script>";
                            }
                        }
                        if ($_POST['action']=='SEARCH') {
                            $_SESSION[$appname][$path]['filter']['task_date_ini'] = $_POST['task_date_ini'];
                            $_SESSION[$appname][$path]['filter']['task_date_end'] = $_POST['task_date_end'];
                            $_SESSION[$appname][$path]['filter']['task_employee'] = $_POST['task_employee'];
                            $_SESSION[$appname][$path]['filter']['task_product'] = $_POST['task_product'];
                            echo "<script>window.location.href = '$path/tasks';</script>";
                        }
                        if ($_POST['action']=='CLEAR') {
                            unset($_SESSION[$appname][$path]['filter']['task_date_ini']);
                            unset($_SESSION[$appname][$path]['filter']['task_date_end']);
                            unset($_SESSION[$appname][$path]['filter']['task_employee']);
                            unset($_SESSION[$appname][$path]['filter']['task_product']);
                            echo "<script>window.location.href = '$path/tasks';</script>";
                        }
                    }
                    else {
                        $filter['status'] = [2];
                        $filter['department'] = [21];
                        $workers = WorkersModel::get_workers($filter);

                        $filter['status'] = [3];
                        $products = ProductsModel::get_products($filter);

                        $filter['status'] = [1,2];
                        $filter['order'] = 'laboratory_tasks.creation_date DESC';
                        $tasks = LaboratoryModel::get_laboratory_tasks($filter);

                        LaboratoryViews::open_container($home, $path, $group, $title);
                        LaboratoryViews::form_add_task($path, $filter, $workers, $products, $tasks);
                        LaboratoryViews::close_container();
                    }
                    break;

                case 'edit':
                    $filter = $_SESSION[$appname][$path]['filter'] ?? [];

                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                    if (isset($_POST['action'])) {
                        if ($_POST['product_id']!=null) {
                            LaboratoryModel::edit_product_section(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['product_id'],
                                $_POST['section'],
                                $_POST['old_quantity'],
                                $_POST['quantity'],
                                $_POST['details']
                            );
                            echo "<script>window.history.go(-1);</script>";
                        }
                        else {
                            //ERROR MESSAGE
                            echo "<script>window.history.go(-1);</script>";
                        }
                    }
                    else {
                        $product = LaboratoryModel::get_product($paths[3], $paths[4]);

                        $filter['status'] = [1,2];
                        $sections = LaboratoryModel::get_products($filter);

                        LaboratoryViews::open_container($home, $path, $group, $title);
                        LaboratoryViews::form_edit_product($path, $product[0], $sections);
                        LaboratoryViews::close_container();
                    }
                    break;

                case 'enable':
                    LaboratoryModel::enable_product($paths[3], $paths[4]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'disable':
                    LaboratoryModel::disable_product($paths[3], $paths[4]);
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'xls':
                    $session = $_SESSION[$appname];
                    $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
                    $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

                    $filter = LaboratoryModel::get_default_filter($path, $filter, $session);

                    if ($filter['view']=='products') {
                        $_SESSION['export']['data'] = LaboratoryModel::get_products($filter);
                        $_SESSION['export']['filename'] = "INVENTARIO_LAB";
                        $_SESSION['export']['settings']['columns'] = [
                            ['id'=>'A', 'title'=>'CÓDIGO', 'field'=>'product_id'],
                            ['id'=>'B', 'title'=>'DESCRIPCIÓN', 'field'=>'shortname'],
                            ['id'=>'C', 'title'=>'EMPAQUE', 'field'=>'packing'],
                            ['id'=>'D', 'title'=>'SECCIÓN', 'field'=>'section'],
                            ['id'=>'E', 'title'=>'ACTUALIZÓ', 'field'=>'updated_by'],
                            ['id'=>'F', 'title'=>'ULTIMA ACTUALIZACIÓN', 'field'=>'update_date'],
                            ['id'=>'G', 'title'=>'ULTIMA OBSERVACIÓN', 'field'=>'details'],
                            ['id'=>'H', 'title'=>'ENTRADAS', 'field'=>'income'],
                            ['id'=>'I', 'title'=>'SALIDAS', 'field'=>'outcome'],
                            ['id'=>'J', 'title'=>'TOTAL', 'field'=>'quantity'],
                        ];
                        $_SESSION['export']['settings']['title'] = "A1:J1";
                        $_SESSION['export']['settings']['number'] = "H:J";

                        $_SESSION['export']['settings']['totals'] = [
                            'title'=>'G%1%',
                            'columns'=>[
                                'H'=>'=SUM(H2:H%1%)',
                                'I'=>'=SUM(I2:I%1%)',
                                'J'=>'=SUM(J2:J%1%)'
                            ]
                        ];
                    }
                    else {
                        $_SESSION['export']['data'] = LaboratoryModel::get_movements($filter);
                        $_SESSION['export']['filename'] = "MOVIMIENTOS_LAB";
                        $_SESSION['export']['settings']['columns'] = [
                            ['id'=>'A', 'title'=>'ID', 'field'=>'movement_id'],
                            ['id'=>'B', 'title'=>'FECHA', 'field'=>'movement_date'],
                            ['id'=>'C', 'title'=>'TIPO', 'field'=>'type_description'],
                            ['id'=>'D', 'title'=>'CÓDIGO', 'field'=>'product_id'],
                            ['id'=>'E', 'title'=>'DESCRIPCIÓN', 'field'=>'shortname'],
                            ['id'=>'F', 'title'=>'EMPAQUE', 'field'=>'packing'],
                            ['id'=>'G', 'title'=>'SECCIÓN', 'field'=>'section'],
                            ['id'=>'H', 'title'=>'DETALLES', 'field'=>'details'],
                            ['id'=>'I', 'title'=>'REPORTÓ', 'field'=>'created_by'],
                            ['id'=>'J', 'title'=>'ENTRADAS', 'field'=>'income'],
                            ['id'=>'K', 'title'=>'SALIDAS', 'field'=>'outcome']
                        ];
                        $_SESSION['export']['settings']['title'] = "A1:K1";
                        $_SESSION['export']['settings']['number'] = "J:K";

                        $_SESSION['export']['settings']['totals'] = [
                            'title'=>'I%1%',
                            'columns'=>[
                                'J'=>'=SUM(J2:J%1%)',
                                'K'=>'=SUM(K2:K%1%)'
                            ]
                        ];
                    }
                    header("Location: ../../export/index.php?type=export");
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
            $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
            $filter['user_role'] = $_SESSION[$appname]['profile']['role'];

            $filter = LaboratoryModel::get_default_filter($path, $filter, $session);

            $filter['status_options'] = Utilities::get_status_descriptions('all');

            $products = LaboratoryModel::get_products($filter);
            $movements = LaboratoryModel::get_movements($filter);
            $section_total = LaboratoryModel::get_section_total($filter);
            $movement_total = LaboratoryModel::get_movement_total($filter);

            LaboratoryViews::open_container($home, $path, $group, $title);
            LaboratoryViews::form_actions($path, $actions);
            LaboratoryViews::form_filter($path, $filter);
            if ($filter['view']=='products'){
                $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
                $paginator = Utilities::get_pagination($page, $pages, $products);
                $products = $paginator['slice'];
                LaboratoryViews::list_products($path, $filter['user_role'], $products, $section_total, $actions);
            }
            else {
                $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
                $paginator = Utilities::get_pagination($page, $pages, $movements);
                $movements = $paginator['slice'];
                LaboratoryViews::list_movements($path, $movements, $movement_total);
            }
            LaboratoryViews::form_pagination($path, $paginator);
            LaboratoryViews::close_container();
        }

        return LaboratoryViews::output(true);
    }
}
?>