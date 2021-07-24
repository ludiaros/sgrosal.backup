<?php
error_reporting(-1);

if(!@include_once("Config/DBManager.php")) {
    include_once("../Config/DBManager.php");
}

class Utilities {

    public function _construct() {
    }

    function save_photo($file) {

        if ($file['error'] == 4) {
            //return "Debe incluir una foto";
        }
        else {
            $target_project = "/var/www/html/mascotas/";
            $target_file = "uploads/".rand(1000, 9999).basename($file['name']);
            $file_type = strtolower(pathinfo($target_project.$target_file, PATHINFO_EXTENSION));

            /*
            $check = getimagesize($file['tmp_name']);

            if($check === false) {
                return "El archivo no es una imagen válida";
            }

            if (file_exists($target_project.$target_file)) {
                return "Sorry, file already exists.";
            }

            if ($file['size'] > 500000) {
                return "Sorry, your file is too large.";
            }

            if($file_type != "jpg" && $file_type != "png" && $file_type != "jpeg" && $file_type != "gif" ) {
                echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
                $uploadOk = 0;
            }
            */

            if (move_uploaded_file($file['tmp_name'], $target_project.$target_file)) {
                return $target_file;
            }
            else {
                return "Ha ocurrido un error, intente nuevamente";
            }
        }
    }

    public static function get_status_descriptions($module) {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT status, description, icon
                FROM status_descriptions
                WHERE module LIKE '%$module%' OR module='all'
            "
        );

        return $data;
    }

    function get_territories() {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT
                    ciudad.city_id, ciudad.city_name, ciudad.state,
                    pais.country_id, pais.country_name
                FROM ciudad
                INNER JOIN pais ON pais.country_id=ciudad.country_id
                WHERE pais.status=1
            "
        );

        return $data;
    }

    function get_countries() {

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT country_id, country_name
                FROM pais
                WHERE status=1
            "
        );

        return $data;
    }

    function get_states($country_id) {

        $where = "status=1";

        if ($country_id!=null) {
            $where = " AND country_id='$country_id'";
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT DISTINCT(state) AS state_name
                FROM ciudad
                WHERE $where
                ORDER BY state_name
            "
        );

        return $data;
    }

    function get_cities($country_id) {

        if ($country_id!=null) {
            $where = "country_id='$country_id'";
        }

        $db = new DBManager();

        $data = $db->select(
            "
                SELECT city_id, city_name, state
                FROM ciudad
                WHERE  status=1 AND $where
            "
        );

        return $data;
    }
}
?>
