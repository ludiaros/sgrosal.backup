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
                    '". htmlentities(trim($answers['document_number'])) ." ',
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
                    '". $answers['disease_diagnosis'] ." ',
                    '". $answers['alcohol_consumption'] ." ',
                    '". $answers['sports_practice'] ." ',
                    '". $answers['smoking_habit'] ." ',
                    '". $answers['headache'] ." ',
                    '". $answers['neck_back_pain'] ." ',
                    '". $answers['muscle_pain'] ." ',
                    '". $answers['movement_difficulty'] ." ',
                    '". $answers['frequent_cough'] ." ',
                    '". $answers['breathing_difficulty'] ." ',
                    '". $answers['gastritis_ulcer'] ." ',
                    '". $answers['other_digestive_issues'] ." ',
                    '". $answers['sleep_issues'] ." ',
                    '". $answers['concentration_difficulty'] ." ',
                    '". $answers['bad_temper'] ." ',
                    '". $answers['nervousness'] ." ',
                    '". $answers['mental_fatigue'] ." ',
                    '". $answers['palpitations'] ." ',
                    '". $answers['chest_pain'] ." ',
                    '". $answers['visual_alterations'] ." ',
                    '". $answers['visual_fatigue'] ." ',
                    '". $answers['ear_noises'] ." ',
                    '". $answers['hearing_difficulty'] ." ',
                    '". $answers['constant_fatigue'] ." ',
                    '". $answers['skin_alterations'] ." ',
                    '". $answers['other_alterations'] ." ',
                    '". htmlentities(trim($answers['opinion'])) ." ',
                    '". $answers['informed_consent'] ." '
                )
            "
        );

        if ($status) {
            self::edit_survey_answer_state($survey_id);
        }
    }

    public static function answer_survey_2($survey_id, $answers) {
        $status = DB::insert(
            "
                INSERT INTO survey_2(
                    survey_id,
                    full_name,
                    document_number,
                    age,
                    job_position,
                    area,
                    portions_of_fruit,
                    portions_of_salad,
                    whole_food,
                    regular_meal_schedule,
                    daily_water,
                    bowel_movement,
                    regular_sleep,
                    days_off,
                    moderate_approach,
                    sport_practice,
                    deep_breath,
                    red_meat,
                    daily_desserts,
                    processed_foods,
                    overweight,
                    irregular_meals,
                    stay_up_late,
                    extra_hours,
                    smoke_cigarettes,
                    liquor_frequency,
                    coffe_frequency,
                    frustation_prone
                )
                VALUES(
                    $survey_id,
                    '". htmlentities(trim($answers['full_name'])) ." ',
                    '". htmlentities(trim($answers['document_number'])) ." ',
                    '". htmlentities(trim($answers['age'])) ." ',
                    '". htmlentities($answers['job_position']) ." ',
                    '". htmlentities($answers['area']) ." ',
                    '". $answers['portions_of_fruit'] ." ',
                    '". $answers['portions_of_salad'] ." ',
                    '". $answers['whole_food'] ." ',
                    '". $answers['regular_meal_schedule'] ." ',
                    '". $answers['daily_water'] ." ',
                    '". $answers['bowel_movement'] ." ',
                    '". $answers['regular_sleep'] ." ',
                    '". $answers['days_off'] ." ',
                    '". $answers['moderate_approach'] ." ',
                    '". $answers['sport_practice'] ." ',
                    '". $answers['deep_breath'] ." ',
                    '". $answers['red_meat'] ." ',
                    '". $answers['daily_desserts'] ." ',
                    '". $answers['processed_foods'] ." ',
                    '". $answers['overweight'] ." ',
                    '". $answers['irregular_meals'] ." ',
                    '". $answers['stay_up_late'] ." ',
                    '". $answers['extra_hours'] ." ',
                    '". $answers['smoke_cigarettes'] ." ',
                    '". $answers['liquor_frequency'] ." ',
                    '". $answers['coffe_frequency'] ." ',
                    '". $answers['frustation_prone'] ." '  
                )
            "
        );

        if ($status) {
            self::edit_survey_answer_state($survey_id);
        }
    }

    public static function answer_survey_3($survey_id, $answers) {
        $status = DB::insert(
            "
                INSERT INTO survey_3(
                    survey_id,
                    full_name,
                    document_number,
                    received_induction,
                    job_position,
                    topics,
                    signature
                )
                VALUES(
                    $survey_id,
                    '". htmlentities(trim($answers['full_name'])) ." ',
                    '". htmlentities(trim($answers['document_number'])) ." ',
                    '". htmlentities($answers['received_induction']) ." ',
                    '". htmlentities(trim($answers['job_position'])) ." ',
                    '". implode(";", $answers['topics']) ." ',
                    '". htmlentities(trim($answers['signature'])) ." '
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
                SET status = 243, date_survey = NOW()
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