<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class Utilities {

    public static function save_photo($file) {

        if ($file['error'] == 4) {
            //return "Debe incluir una foto";
        }
        else {
            $target_project = "";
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

    public static function save_file($file) {

        if ($file['error'] == 4) {
            //return "Debe incluir un archivo";
        }
        else {
            $target_project = "";
            $target_file = "files/".rand(1000, 9999).basename($file['name']);
            //$file_type = strtolower(pathinfo($target_project.$target_file, PATHINFO_EXTENSION));

            if (move_uploaded_file($file['tmp_name'], $target_project.$target_file)) {
                return $target_file;
            }
            else {
                return "Ha ocurrido un error, intente nuevamente";
            }
        }
    }

    public static function get_pagination($page, $pages, $array) {

        if ($array!=null) {
            $page = ($page>ceil(count($array)/$pages) ? 1 : $page);
            $slice = array_chunk($array, $pages)[$page-1];
            $start = (($page-1)*$pages)+1;

            return array(
                'results' => count($array),
                'pages' => ceil(count($array)/$pages),
                'page' => $page,
                'from' => $start,
                'to' => $start+count($slice)-1,
                'slice' => $slice
            );
        }
        else {
            return array(
                'results' => 0,
                'pages' => 1,
                'page' => 1,
                'from' => 0,
                'to' => 0,
                'slice' => null
            );
        }
    }

    public static function get_status_descriptions($module) {

        return DB::select(
            "
                SELECT status, description, icon
                FROM status_descriptions
                WHERE module LIKE '%$module%'
            "
        );
    }

    public static function get_deparments_positions() {
        return DB::select(
            "
                SELECT position_id, position_name
                FROM department_positions
                WHERE status = 2
            "
        );
    }

    public static function base64_to_file($old_src, $new_src, $path) {

        $data = explode(',', $old_src);

        if (isset($data[1])) {

            file_put_contents("$path/$new_src", base64_decode($data[1]));

            return $new_src;
        }

        return null;
    }

    public static function get_date_format($date) {
        $months_meses = array(
            'January' => 'enero',
            'February' => 'febrero',
            'March' => 'marzo',
            'April' => 'abril',
            'May' => 'mayo',
            'June' => 'junio',
            'July' => 'julio',
            'August' => 'agosto',
            'September' => 'septiembre',
            'October' => 'octubre',
            'November' => 'noviembre',
            'December' => 'diciembre'
        );

        $year = date('Y', strtotime($date));
        $month = $months_meses[date('F', strtotime($date))];
        $day = date('d', strtotime($date));

        return array(
            "year" => $year, 
            "month" => $month,
            "day" => $day
        );
    }
}
?>
