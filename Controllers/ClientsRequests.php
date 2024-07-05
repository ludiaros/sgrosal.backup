<?php

class Controller {
    public function _construct() {
    }

    public function start($home, $module, $paths, $appname) {

        include_once("./Views/ClientsRequests.php");
        include_once("./Models/Products.php");
        include_once("./Models/ClientsRequests.php");
        include_once("./Models/Utilities.php");

        $path = $module['path'];
        $group = $module['group'];
        $title = $module['name'];
        $actions = $module['actions'];
        $pages = $module['pages'];


        ClientsRequestsViews::alerts($_SESSION[$appname][$path]['alerts']??[]);
        unset($_SESSION[$appname][$path]['alerts']);

        if (isset($paths[2])) {

            if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            switch($paths[2]) {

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
                    if (isset($_POST['delete'])) {
                        unset($_SESSION[$appname][$path]['request']['items'][$_POST['delete']]);
                    }

                    if(isset($_POST['action'])) {
                        if($_POST['action'] == 'CREATE'){
                            if (isset($_SESSION[$appname][$path]['request']['items']) && count($_SESSION[$appname][$path]['request']['items'])>0 && !empty($_POST['name']) && !empty($_POST['phone'])) {
                                $status = ClientsRequestsModel::add_client_request(
                                    $_SESSION[$appname]['profile']['id'],
                                    $_POST['name'],
                                    $_POST['phone'],
                                    $_POST['end_date'],
                                    $_SESSION[$appname][$path]['request']['items'],
                                );
                                if ($status) {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"success",
                                        "title"=>"Guardado",
                                        "message"=>"Guardado correctamente. "
                                    ];
                                    unset($_SESSION[$appname][$path]['request']['resume']);
                                    unset($_SESSION[$appname][$path]['request']['items']);
                                    echo "<script>window.location.href = '$path';</script>";
                                } else {
                                    $_SESSION[$appname][$path]['alerts'][] = [
                                        "type"=>"danger",
                                        "title"=>"Error en guardar",
                                        "message"=>"No se pudo guardar la solicitud."
                                    ];
                                }
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"warning",
                                    "title"=>"Error en agregar",
                                    "message"=>"Intente nuevamente. Escriba el nombre, el teléfono y agregue al menos un producto. "
                                ];
                                echo "<script>window.location.href = '$path/add';</script>";
                            }
                        }

                        if($_POST['action'] == 'CLEAR') {
                            unset($_SESSION[$appname][$path]['request']);
                        }

                        if($_POST['action'] == 'ADD') {

                            $_SESSION[$appname][$path]['request']['resume']['end_date'] = $_POST['end_date'];
                            $_SESSION[$appname][$path]['request']['resume']['name'] = $_POST['name'];
                            $_SESSION[$appname][$path]['request']['resume']['phone'] = $_POST['phone'];

                            if (isset($_POST['product_id']) && $_POST['product_id'] != '') {
                                $_SESSION[$appname][$path]['request']['items'][$_POST['product_id']]['product_id'] = $_POST['product_id'];
                                $_SESSION[$appname][$path]['request']['items'][$_POST['product_id']]['quantity'] = $_POST['quantity'];
                                $_SESSION[$appname][$path]['request']['items'][$_POST['product_id']]['details'] = $_POST['details'];
                            } else {
                                $_SESSION[$appname][$path]['alerts'][] = [
                                    "type"=>"warning",
                                    "title"=>"Error en agregar",
                                    "message"=>"Agregue los datos para el producto. "
                                ];
                            }
                            echo "<script>window.location.href = '$path/add';</script>";
                        }
                    }
                    else {

                        $products = ProductsModel::get_products(null, $mode='FIRSTCOLUMNASKEY');
                        $items = (isset($_SESSION[$appname][$path]['request']['items']) ? $_SESSION[$appname][$path]['request']['items']: []);
                        $resume = (isset($_SESSION[$appname][$path]['request']['resume']) ? $_SESSION[$appname][$path]['request']['resume']: null);

                        ClientsRequestsViews::open_container($home, $path, $group, $title);
                        ClientsRequestsViews::form_add_request($path, $products, $items, $resume);
                        ClientsRequestsViews::close_container();
                    }
                    break;

                case 'edit':
                    if(isset($_POST['action'])) {
                        $status = ClientsRequestsModel::edit_client_request(
                            $paths[3],
                            $paths[4],
                            $_POST['name'],
                            $_POST['phone'],
                            $_POST['quantity'],
                            $_POST['details'],
                            $_POST['end_date']
                        );
                        if ($status) {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"success",
                                "title"=>"Editado.",
                                "message"=>"Editado correctamente. "
                            ];
                        }
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $request = ClientsRequestsModel::get_client_request($paths[3], $paths[4])[0];

                        ClientsRequestsViews::open_container($home, $path, $group, $title);
                        ClientsRequestsViews::form_edit_request($path, $request);
                        ClientsRequestsViews::close_container();
                    }
                    break;

                case 'complete':
                    if(isset($_POST['action'])) {
                        $status = ClientsRequestsModel::complete_request($paths[3], $paths[4], $_POST['details']);
                        if ($status) {
                            $_SESSION[$appname][$path]['alerts'][] = [
                                "type"=>"success",
                                "title"=>"Completado",
                                "message"=>"Solicitud completada. "
                            ];
                        }
                        echo "<script>window.location.href = '$path';</script>";
                    }
                    else {
                        $request = ClientsRequestsModel::get_client_request($paths[3], $paths[4])[0];

                        ClientsRequestsViews::open_container($home, $path, $group, $title);
                        ClientsRequestsViews::form_complete_request($path, $request);
                        ClientsRequestsViews::close_container();
                    }
                    break;

                case 'delete':
                    $status = ClientsRequestsModel::delete_request($paths[3], $paths[4]);
                    if ($status) {
                        $_SESSION[$appname][$path]['alerts'][] = [
                            "type"=>"success",
                            "title"=>"Eliminado",
                            "message"=>"Solicitud eliminada. "
                        ];
                    }
                    echo "<script>window.location.href = '$path';</script>";
                    break;

                default:
                    echo "<script>window.location.href = '$path';</script>";
                    break;
            }
        }
        else {

            if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
                echo "<script>window.history.go(-1);</script>";
            }

            $session = $_SESSION[$appname];

            $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
            $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';
            $filter['product']  = isset($session[$path]['filter']['product'])   ? $session[$path]['filter']['product']  : '';
            $filter['client']   = isset($session[$path]['filter']['client'])    ? $session[$path]['filter']['client']   : '';
            $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [200, 201];

            $filter['status_options'] = Utilities::get_status_descriptions('clientrequests');

            $clients_requests = ClientsRequestsModel::get_client_requests($filter);

            $page = isset($session[$path]['page']) ? $session[$path]['page']: 1;
            $paginator = Utilities::get_pagination($page, $pages, $clients_requests);
            $clients_requests = $paginator['slice'];

            ClientsRequestsViews::open_container($home, $path, $group, $title);
            ClientsRequestsViews::form_actions($path, $actions);
            ClientsRequestsViews::form_filter($path, $filter);
            ClientsRequestsViews::list_requests($path, $clients_requests, $actions);
            ClientsRequestsViews::form_pagination($path, $paginator);
            ClientsRequestsViews::close_container();
        }

        return ClientsRequestsViews::output(true);
    }
}