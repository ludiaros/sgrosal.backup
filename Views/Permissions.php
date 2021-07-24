<?php
error_reporting(-1);

class PermissionsViews {

    private $html;

    public function __construct() {

        $this->html = "";
    }
    public function clear() {

        $this->html = "";
    }

    public function add($html) {
        $this->html .= $this->html;
    }

    public function output($return=false) {

        if ($return) {
            return $this->html;
        }
        else {
            echo $this->html;
        }
    }

    public function open_container($title) {
        $this->html .= "
            <h1 class='title'>$title</h1>
        ";
    }

    public function close_container() {
        $this->html .= "
        ";
    }

    public function form_filter($path, $filter) {
        $this->html .= "
                <div class='right-aligned'>
                    <form class='form-filter' method='POST' action='$path/filter'>
                        <input type='text' size='25' name='keyword' placeholder='Descripción...' value='".$filter['keyword']."' />

                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action clear'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public function form_actions($path, $actions) {
        $this->html .= "
                <div class='left-aligned'>
        ";
        foreach ($actions as $action) {
            if ($action['type']=='global') {
                $this->html .= "
                    <a href='".eval($action['action_path'])."' title='".$action['action_title']."'>
                        <i class='fas ".$action['action_icon']." ".$action['action_class']."'></i>
                    </a>
                ";
            }
        }
        $this->html .= "
                </div>
        ";
    }

    public function list_modules($path, $roles, $modules, $actions) {
        $this->html .= "
                <div id='card-list'>
                    <table class='data' id='modules'>
                        <thead>
                            <tr>
                                <th rowspan='2' style='vertical-align:middle;'>Módulo</th>
                                <th colspan='".count($roles)."'>Roles</th>
                            </tr>
                            <tr>
                ";
                foreach ($roles as $role) {
                    $this->html .= "
                                <th><span style='writing-mode:vertical-lr; transform:rotate(225deg); font-size:8pt;'>".$role['role_description']."</span></th>
                    ";
                }
                $this->html .= "
                            <tr>
                        </thead>

                        <tbody>
        ";
        if ($modules!=null && count($modules)>0) {
            foreach ($modules as $module) {
                $this->html .= "
                            <tr class='module'>
                                <td class='module_name'><i class='fas ".$module['icon']."'></i> ".$module['name']."</td>
                ";
                foreach ($roles as $role) {
                    if (in_array($role['role_name'], $module['access_to'])) {
                        $this->html .= "
                                <td><a href='#'> <i class='fas fa-ban action small disable'></i></a></td>
                        ";
                    }
                    else {
                        $this->html .= "
                                <td><a href='#'> <i class='fas fa-check action small enable'></i></a></td>
                        ";
                    }
                }
                $this->html .= "
                            </tr>
                ";
                foreach ($module['actions'] as $module_action) {
                    $this->html .= "
                            <tr class='module_action'>
                                <td class='module_action_name'><i class='fas ".$module_action['action_icon']."'></i> ".$module_action['action_title']."</td>
                    ";
                    foreach ($roles as $role) {
                        if (in_array($role['role_name'], $module_action['action_access_to'])) {
                            $this->html .= "
                                <td><a href='#'> <i class='fas fa-ban action small disable'></i></a></td>
                            ";
                        }
                        else {
                            $this->html .= "
                                <td><a href='#'> <i class='fas fa-check action small enable'></i></a></td>
                            ";
                        }
                    }
                    $this->html .= "
                            </tr>
                    ";
                }
            }
        }
        $this->html .= "
                        </tbody>
                    </table>
                </div>
        ";
    }
}
?>
