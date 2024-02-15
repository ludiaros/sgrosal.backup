<?php
error_reporting(-1);

class Controller {

    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Models/Utilities.php");
        include_once("./Models/Workers.php");
        include_once("./Models/Products.php");
        include_once("./Models/PotRequests.php");
        include_once("./Views/PotRequests.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];

        PotRequestsViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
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
                
                case 'page':
                    $_SESSION[$appname][$path]['page'] = $paths[3];
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                case 'add':
                    if(isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['pot_requests']['items'][$_POST['delete']]);
                    }

                    if (isset($_POST['action'])) {

                        if ($_POST['action'] == 'CREATE') {
                            $items = isset($_SESSION[$appname][$path]['pot_requests']['items']) ? $_SESSION[$appname][$path]['pot_requests']['items'] : null;

                            foreach($items as $item) {
                                $status = PotRequestsModel::add_pot_request(
                                    $_SESSION[$appname]['profile']['id'],
                                    $item['product_id'],
                                    $item['zone_id'],
                                    $item['observations'],
                                    $item['quantity']
                                );
                                if ($status) {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Guardado",
                                        "message"=>"Guardado correctamente"
                                    ];
                                }
                                else {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"danger",
                                        "title"=>"Error al guardar",
                                        "message"=>"Verifica los datos e intenta nuevamente"
                                    ];
                                }
                            }
                            unset($_SESSION[$appname][$path]['pot_requests']['items']);
                            echo "<script>window.location.href = '$path';</script>";
                        }

                        if ($_POST['action'] == 'ADD') {

                            if (isset($_POST['product_id']) && $_POST['product_id'] != '') {
                                $_SESSION[$appname][$path]['pot_requests']['items'][$_POST['product_id']] = $_POST;
                            }
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    } 
                    else {
                        $session = $_SESSION[$appname];
                        $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
                        $filter['user_id'] = $_SESSION[$appname]['profile']['id'];

                        $zones = PotRequestsModel::get_zones($filter);
                        $filter['zones'] = array_flip($zones);

                        $filter['section'] = array("'CEM'");

                        $products = ProductsModel::get_products($filter);
                        
                        $items = isset($session[$path]['pot_requests']['items']) ? $session[$path]['pot_requests']['items'] : null;

                        PotRequestsViews::open_container($home, $path, $group, $title);
                        PotRequestsViews::form_add_request($path,$products, $zones, $items);
                        PotRequestsViews::close_container();
                    }
                    break;

                case 'edit':
                    if (isset($_POST['action'])) {

                        if ($_POST['quantity']>0) {
                            $status = PotRequestsModel::update_pot_request(
                                $_SESSION[$appname]['profile']['id'],
                                $_POST['product_id'],
                                $_POST['zone_id'],
                                $_POST['observations'],
                                $_POST['quantity']
                            );
                            if ($status) {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"success",
                                    "title"=>"Guardado",
                                    "message"=>"Guardado correctamente"
                                ];
                            }
                            else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"danger",
                                    "title"=>"Error al guardar",
                                    "message"=>"Verifica los datos e intenta nuevamente"
                                ];
                            }
                            echo "<script>window.location.href = '$path';</script>";
                        } else {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"danger",
                                "title"=>"Error",
                                "message"=>"Error al actualizar. Agrega una cantidad superior a 1."
                            ];
                        }
                        echo "<script>window.history.go(-1);</script>";
                    } 
                    else {
                        $request = PotRequestsModel::get_pot_request(array($paths[3], $paths[4]));

                        PotRequestsViews::open_container($home, $path, $group, $title);
                        PotRequestsViews::form_edit_request($path, $request[0]);
                        PotRequestsViews::close_container();
                    }
                    break;
                
                case 'view':
                    $requests = PotRequestsModel::get_requests_by_id($paths[3], $paths[4]);

                    PotRequestsViews::open_container($home, $path, $group, $title);
                    PotRequestsViews::form_view_requests($path, $requests);
                    PotRequestsViews::close_container();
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

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini']) ? $session[$path]['filter']['date_ini'] : date('Y-m-d', strtotime("-1 months"));
            $filter['date_end'] = isset($session[$path]['filter']['date_end']) ? $session[$path]['filter']['date_end'] : date('Y-m-d');
            $filter['keyword'] = isset($session[$path]['filter']['keyword']) ? $session[$path]['filter']['keyword'] : '';
            $filter['status'] = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [100, 101, 102];
            
            $filter['status_options'] = array_slice(Utilities::get_status_descriptions('requests'), 0, 3);

            $requests = PotRequestsModel::get_requests($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $requests);
            $paged_requests = $paginator['slice'];

            PotRequestsViews::open_container($home, $path, $group, $title);
            PotRequestsViews::form_actions($path, $actions);
            PotRequestsViews::form_filter($path, $filter);
            PotRequestsViews::list_requests($path, $paged_requests, $actions);
            PotRequestsViews::form_pagination($path, $paginator);
            PotRequestsViews::close_container();
        }

        return PotRequestsViews::output(true);
    }
}
?>