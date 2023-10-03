<?php

class Controller {
  public function _construct() {
  }

  public function start($home, $module, $paths, $appname) {

    include_once("./Views/ClientsRequests.php");
    include_once("./Models/Products.php");
    include_once("./Models/ClientsRequests.php");

    $path = $module['path'];
    $group = $module['group'];
    $title = $module['name'];
    $actions = $module['actions'];
    $pages = $module['pages'];

    if(isset($paths[2])) {

      $filter['user_role'] = $_SESSION[$appname]['profile']['role'];
      $filter['user_id'] = $_SESSION[$appname]['profile']['id'];
      $session = (isset($_SESSION[$appname][$path]) ? $_SESSION[$appname][$path] : null);
      $filter['control_status'] = (isset($session['filter']['control_status']) && is_numeric($session['filter']['control_status']) ? $session['filter']['control_status'] : 3);

      if ($paths[2]!='filter' && $paths[2]!='page' && !in_array($_SESSION[$appname]['profile']['role'], $actions[$paths[2]]['action_access_to'])) {
        echo "<script>window.history.go(-1);</script>";
      }

      switch($paths[2]) {
        case 'add':

          if (isset($_POST['product_id']) && !isset($_POST['action'])) {

            $_SESSION[$appname][$path]['request']['resume']['end_date'] = $_POST['end_date']; 
            $_SESSION[$appname][$path]['request']['resume']['name'] = $_POST['name'];
            $_SESSION[$appname][$path]['request']['resume']['phone'] = $_POST['phone'];
            $_SESSION[$appname][$path]['request']['resume']['observations'] = $_POST['observations'];

            if ($_POST['product_id']!='') {
              $_SESSION[$appname][$path]['request']['items'][trim($_POST['product_id'])] = "'".trim($_POST['product_id'])."'";
            }
          }

          if(isset($_POST['action'])) {

            if($_POST['action'] == 'CREATE'){
              if (isset($_SESSION[$appname][$path]['request']['items']) && count($_SESSION[$appname][$path]['request']['items'])>0 && !empty($_POST['name']) && !empty($_POST['phone'])) {

                  $status = ClientsRequestsModel::add_client_request(
                    $_SESSION[$appname]['profile']['id'],
                    $_POST['name'],
                    $_POST['phone'],
                    $_POST['observations'],
                    $_POST['end_date'],
                    $_SESSION[$appname][$path]['request']['items'],
                  );

                  if ($status) {
                    unset($_SESSION[$appname][$path]['request']['resume']);
                    unset($_SESSION[$appname][$path]['request']['items']);
                    echo "<script>window.location.href = '$path';</script>";
                }
            }
          }

            if($_POST['action'] == 'CLEAR') {
              unset($_SESSION[$appname][$path]['request']);
            }

          }

          if (isset($_POST['delete'])) {
            unset($_SESSION[$appname][$path]['request']['items'][$_POST['delete']]);
          }

          $filter['id'] = (isset($_SESSION[$appname][$path]['request']['items']) ? $_SESSION[$appname][$path]['request']['items'] : ["''"]);
          $filter['id'] = (count($filter['id'])>0 ? $filter['id'] : ["''"]);
          $filter['order'] = "products.product_description";

          $products = ProductsModel::get_pg_products();
          $items = ProductsModel::get_products($filter);
          $resume = (isset($_SESSION[$appname][$path]['request']['resume'])) ? $_SESSION[$appname][$path]['request']['resume']: null;

          ClientsRequestsViews::open_container($home, $path, $group, $title);
          ClientsRequestsViews::form_add_request($path, $products, $items, $resume);
          ClientsRequestsViews::close_container();

        break;
      }
    } else {
      if (!in_array($_SESSION[$appname]['profile']['role'], $module['visible_to'])) {
        echo "<script>window.history.go(-1);</script>";
      }
      $clients_requests = ClientsRequestsModel::get_clients_requests();
      #ClientsRequestsViews::pre($clients_requests);
      ClientsRequestsViews::open_container($home, $path, $group, $title);
      ClientsRequestsViews::list_requests($path, $clients_requests);
      ClientsRequestsViews::close_container();
      ClientsRequestsViews::form_actions($path, $actions);

    }

    return ClientsRequestsViews::output(true);
  }
}
