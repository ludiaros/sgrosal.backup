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

    public static function confirm_induction($job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET is_inducted = 1
                WHERE job_applicant_id = $job_applicant_id
            "
        );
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

    public static function get_survey_parts($survey_type_id) {
         return DB::select(
            "
                SELECT surveys_parts.survey_part_id, surveys_parts.text, surveys_parts.type, surveys_parts.options, 
                surveys_parts.placeholder, surveys_parts.order_by
                FROM surveys_parts
                WHERE surveys_parts.survey_type_id = $survey_type_id
            "
         );
    }

    public static function save_survey_parts($survey_name,$description, $parts) {
        $status = DB::insert(
            "   
                INSERT INTO surveys_type (
                    survey_name,
                    description
                )
                VALUES (
                    '". htmlentities(trim($survey_name)) ." ',
                    '". htmlentities(trim($description)) ." '
                )
            "
        );
        if ($status == true) {
            $request=DB::select("SELECT MAX(survey_type_id) as survey_type_id from surveys_type");
            $inserts=[];

            foreach($parts as $part) {
                $inserts[] = "
                    (
                        ".$request[0]['survey_type_id'].",
                        '". htmlentities(trim($part['text'])) ." ',
                        '". htmlentities($part['type']) ." ',
                        '". (!empty($part['options']) ? implode("|", array_column($part['options'], 'text')) : "NULL") ." ',
                        '". ($part['placeholder'] != "" ? htmlentities(trim($part['placeholder'])) : "NULL") ." ',
                        '". $part['part_id'] ."'
                    )
                ";
            }

            if(count($inserts) > 0) {
                $status = DB::insert(
                    "
                        INSERT INTO surveys_parts(
                            survey_type_id,
                            text,
                            type,
                            options,
                            placeholder,
                            order_by
                        )
                        VALUES ".implode(',', $inserts)."
                    "
                );
            }
        }

        return $status;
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
                    '". htmlentities($answers['portions_of_fruit']) ." ',
                    '". htmlentities($answers['portions_of_salad']) ." ',
                    '". htmlentities($answers['whole_food']) ." ',
                    '". htmlentities($answers['regular_meal_schedule']) ." ',
                    '". htmlentities($answers['daily_water']) ." ',
                    '". htmlentities($answers['bowel_movement']) ." ',
                    '". htmlentities($answers['regular_sleep']) ." ',
                    '". htmlentities($answers['days_off']) ." ',
                    '". htmlentities($answers['moderate_approach']) ." ',
                    '". htmlentities($answers['sport_practice']) ." ',
                    '". htmlentities($answers['deep_breath']) ." ',
                    '". htmlentities($answers['red_meat']) ." ',
                    '". htmlentities($answers['daily_desserts']) ." ',
                    '". htmlentities($answers['processed_foods']) ." ',
                    '". htmlentities($answers['overweight']) ." ',
                    '". htmlentities($answers['irregular_meals']) ." ',
                    '". htmlentities($answers['stay_up_late']) ." ',
                    '". htmlentities($answers['extra_hours']) ." ',
                    '". htmlentities($answers['smoke_cigarettes']) ." ',
                    '". htmlentities($answers['liquor_frequency']) ." ',
                    '". htmlentities($answers['coffe_frequency']) ." ',
                    '". htmlentities($answers['frustation_prone']) ." '  
                )
            "
        );

        if ($status) {
            self::edit_survey_answer_state($survey_id, $answers['survey_date']);
        }
    }

    public static function edit_survey_answer_state($survey_id, $date) {
        $status = DB::update(
            "
                UPDATE surveys
                SET status = 243, date_survey = '$date'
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
                surveys_type.survey_type_id, surveys_type.survey_name, surveys_type.description
                FROM surveys_type
                LEFT JOIN surveys ON surveys.survey_type_id = surveys_type.survey_type_id
                WHERE surveys.survey_id = $survey_id
            "
        );
    }

    public static function get_options_survey_4() {
        $options = array(
            "true_false" => ["Verdadero", "Falso"],
            "question_18" => ["Una semana", "15 días", "inmediatamente"],
            "question_21" => ["Informar al compañero", "Continuar laborando normalmente", "Notificar de inmediato el evento a su jefe y al área de seguridad y salud en el trabajo, quienes lo instruirán del paso a seguir.", "Dirigirse a la clínica a recibir atención médica."],
            "question_22" => ["Enfermedad Laboral", "Accidente de Tránsito", "Accidente de Trabajo", "Todas las anteriores"],
            "question_23" => ["Controlar la situación con los recursos humanos y materiales existentes mientras llega ayuda externa", "Colaborar con la Cruz Roja, el Cuerpo de Bomberos, pero no la Defensa Civil", "Salir corriendo del área de peligro y avisar a los bomberos", "Ninguna de las anteriores"],
            "question_24" => ["Innecesario", "Obligatorio", "Voluntario"],
            "question_25" => ["Físico – Ruido", "Químico – Material particulado", "Biomecánico – Manipulación manual de cargas, posturas bípedas/sedentes", "Fenómenos Naturales – Sismo, terremoto", "Condiciones de Seguridad – Locativo – Superficies de trabajo (resbalones, tropezones, caídas al mismo nivel)", "Biológico – Animales vivos o muertos", "Condiciones de Seguridad – Mecánico – Herramientas y equipos (cortes, pinchazos, heridas)", "Condiciones de Seguridad – Accidentes de Tránsito", "Condiciones de Seguridad – Trabajo en Alturas"]
        );
        return $options;
    }

    public static function get_type_generator() {
        $types = ['Select', "Radio button", "Checkbox", "Input text", "Input date", "Input number", "Textarea", "Encabezado", "Párrafo"];

        return $types;
    }
    
}

?>