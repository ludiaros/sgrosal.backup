<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class PosinterviewModel {

    public static function start_induction($job_applicant_id) {
        $surveys_type = self::get_surveys_type();
        foreach ($surveys_type as $survey_type) {

            DB::insert(
                "
                    INSERT INTO surveys (
                        survey_type_id,
                        job_applicant_id
                    )
                    VALUES (
                        '". $survey_type['survey_type_id'] ." ',
                        $job_applicant_id
                    )
                "
            );
        }
    }

    public static function get_surveys($job_applicant_id) {
        return DB::select(
            "
                SELECT 
                    surveys.survey_id, surveys.survey_type_id,
                    surveys_type.survey_name,
                    surveys.job_applicant_id, surveys.is_survey_answered, surveys.date_survey
                FROM surveys
                LEFT JOIN surveys_type ON surveys_type.survey_type_id = surveys.survey_type_id
                WHERE surveys.job_applicant_id = $job_applicant_id
            "
        );
    }

    public static function get_surveys_type () {
        return DB::select(
            "
                SELECT
                    survey_type_id,
                    survey_name
                FROM surveys_type
            "
        );
    }

    public static function get_survey_type($survey_id) {
        return DB::select(
            "
                SELECT
                    survey_type_id
                FROM surveys
                WHERE survey_id = $survey_id
            "
        );
    }

    public static function get_job_positions() {

        $positions = ["ASISTENTE ADMINISTRATIVA", "AUXILIAR DE NOMINA Y TALENTO HUMANO", "AUXILIAR DE CAJA AUXILIAR", "AUXILIAR DE CARTERA", "AUXILIAR DE SST", "AUXILIAR DE REDES", "AUXILIAR DE SISTEMAS", "CONTADORA", "AUXILIAR ADMINISTRATIVO", "AUXILIAR TESORERIA", "GERENTE", "AUXILIAR DE PROTOCOLO", "LLENADOR Y TRASPLANTADOR", "SEMBRADORA", "APRENDIZ SENA", "JEFE DE DESPACHO", "AUXILIAR DE DESPACHO", "ASESOR COMERCIAL EXTERNO", "ASESOR COMERCIAL INTERNO", "CAJERA", "AUXILIAR VENTA POR REDES", "INGENIERO AGRONOMO", "TRACTORISTA", "AUXILIAR DE SECCIÓN", "MANTENIMIENTO DE CAMPO", "REGADOR", "ABONADOR", "SOLDADOR", "AUXILIAR DE PRODUCCIÓN", "COORDINADOR DE PROTOCOLO Y MERCADEO", "PRESTACIÓN DE SERVICIOS", "CONTRATISTA", "CONDUCTOR", "JEFE DE PERSONAL", "SUPERVISOR PUNTO DE VENTA", "AUXILIAR DE LABORATORIO", "PRACTICANTE UNIVERSITARIO", "OFICIO VARIOS"];

        return $positions;
    }
}
?>