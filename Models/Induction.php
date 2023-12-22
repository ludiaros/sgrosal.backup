<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class InductionModel {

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
                    surveys.job_applicant_id, surveys.date_survey,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title 
                FROM surveys
                LEFT JOIN surveys_type ON surveys_type.survey_type_id = surveys.survey_type_id
                LEFT JOIN status_descriptions ON status_descriptions.status = surveys.status
                WHERE surveys.job_applicant_id = $job_applicant_id
            "
        );
    }

    public static function answer_survey_1($survey_id, $answers) {

        $status = DB::insert(
            "
                INSERT INTO survey_1(
                    survey_id,
                    full_name,
                    born_date,
                    document_number,
                    blood_type,
                    job_position,
                    area,
                    age,
                    civil_status,
                    sex,
                    total_dependants,
                    schooling_lvl,
                    housing_tenure,
                    socioeconomic_lvl,
                    disability_people,
                    housemates,
                    free_time,
                    sml_average,
                    seniority_in_company,
                    seniority,
                    ethnicity,
                    labor_link,
                    health_activities,
                    disease_diagnosis,
                    alcohol_consumption,
                    sports_practice,
                    smoking_habit,
                    headache,
                    neck_back_pain,
                    muscle_pain,
                    movement_difficulty,
                    frequent_cough,
                    breathing_difficulty,
                    gastritis_ulcer,
                    other_digestive_issues,
                    sleep_issues,
                    concentration_difficulty,
                    bad_temper,
                    nervousness,
                    mental_fatigue,
                    palpitations,
                    chest_pain,
                    visual_alterations,
                    visual_fatigue,
                    ear_noises,
                    hearing_difficulty,
                    constant_fatigue,
                    skin_alterations,
                    other_alterations,
                    opinion,
                    informed_consent
                )
                VALUES(
                    $survey_id,
                    '". htmlentities(trim($answers['full_name'])) ." ',
                    '". $answers['born_date'] ." ',
                    '". htmlentities($answers['document_number']) ." ',
                    '". htmlentities($answers['blood_type']) ." ',
                    '". htmlentities($answers['job_position']) ." ',
                    '". htmlentities($answers['area']) ." ',
                    '". htmlentities($answers['age'])  ." ',
                    '". htmlentities($answers['civil_status']) ." ',
                    '". htmlentities($answers['sex']) ." ',
                    '". htmlentities($answers['total_dependants']) ." ',
                    '". htmlentities($answers['schooling_lvl']) ." ',
                    '". htmlentities($answers['housing_tenure']) ." ',
                    '". htmlentities($answers['socioeconomic_lvl']) ." ',
                    '". htmlentities($answers['disability_people']) ." ',
                    '". htmlentities($answers['housemates']) ." ',
                    '". htmlentities($answers['free_time']) ." ',
                    '". htmlentities($answers['sml_average']) ." ',
                    '". htmlentities($answers['seniority_in_company']) ." ',
                    '". htmlentities($answers['seniority']) ." ',
                    '". htmlentities($answers['ethnicity']) ." ',
                    '". htmlentities($answers['labor_link']) ." ',
                    '". implode(";", $answers['health_activities']) ." ',
                    '". htmlentities($answers['disease_diagnosis']) ." ',
                    '". htmlentities($answers['alcohol_consumption']) ." ',
                    '". htmlentities($answers['sports_practice']) ." ',
                    '". htmlentities($answers['smoking_habit']) ." ',
                    '". htmlentities($answers['headache']) ." ',
                    '". htmlentities($answers['neck_back_pain']) ." ',
                    '". htmlentities($answers['muscle_pain']) ." ',
                    '". htmlentities($answers['movement_difficulty']) ." ',
                    '". htmlentities($answers['frequent_cough']) ." ',
                    '". htmlentities($answers['breathing_difficulty']) ." ',
                    '". htmlentities($answers['gastritis_ulcer']) ." ',
                    '". htmlentities($answers['other_digestive_issues']) ." ',
                    '". htmlentities($answers['sleep_issues']) ." ',
                    '". htmlentities($answers['concentration_difficulty']) ." ',
                    '". htmlentities($answers['bad_temper']) ." ',
                    '". htmlentities($answers['nervousness']) ." ',
                    '". htmlentities($answers['mental_fatigue']) ." ',
                    '". htmlentities($answers['palpitations']) ." ',
                    '". htmlentities($answers['chest_pain']) ." ',
                    '". htmlentities($answers['visual_alterations']) ." ',
                    '". htmlentities($answers['visual_fatigue']) ." ',
                    '". htmlentities($answers['ear_noises']) ." ',
                    '". htmlentities($answers['hearing_difficulty']) ." ',
                    '". htmlentities($answers['constant_fatigue']) ." ',
                    '". htmlentities($answers['skin_alterations']) ." ',
                    '". htmlentities($answers['other_alterations']) ." ',
                    '". htmlentities($answers['opinion']) ." ',
                    '". htmlentities($answers['informed_consent']) ." '
                )
            "
        );

        if ($status) {
            self::edit_survey_answer_state($survey_id);
        }
    }

    public static function edit_survey_answer_state($survey_id) {
        $status = DB::update(
            "
                UPDATE surveys
                SET is_survey_answered = 1, date_survey = NOW()
                WHERE survey_id = $survey_id
            "
        );
        return $status;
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