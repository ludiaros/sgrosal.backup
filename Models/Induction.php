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
                SELECT surveys_parts.survey_part_id, surveys_parts.survey_type_id, surveys_parts.text, surveys_parts.type, surveys_parts.options, surveys_parts.placeholder, surveys_parts.order_by
                FROM surveys_parts
                WHERE surveys_parts.survey_type_id = $survey_type_id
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
                    '". htmlentities($answers['other_alterations'])." ',
                    '". htmlentities(trim($answers['opinion'])) ." ',
                    '". htmlentities($answers['informed_consent']) ." '
                )
            "
        );

        if ($status) {
            self::edit_survey_answer_state($survey_id, $answers['survey_date']);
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
            self::edit_survey_answer_state($survey_id, $answers['survey_date']);
        }
    }

    public static function answer_survey_4($survey_id, $answers) {
        $status = DB::insert(
            "
                INSERT INTO survey_4(
                    survey_id,
                    email,
                    full_name,
                    document_number,
                    job_position,
                    area,
                    answer_1,
                    answer_2,
                    answer_3,
                    answer_4,
                    answer_5,
                    answer_6,
                    answer_7,
                    answer_8,
                    answer_9,
                    answer_10,
                    answer_11,
                    answer_12,
                    answer_13,
                    answer_14,
                    answer_15,
                    answer_16,
                    answer_17,
                    answer_18,
                    answer_19,
                    answer_20,
                    answer_21,
                    answer_22,
                    answer_23,
                    answer_24,
                    answers_25
                )
                VALUES (
                    $survey_id,
                    '". htmlentities(trim($answers['email'])) ." ',
                    '". htmlentities(trim($answers['full_name'])) ." ',
                    '". htmlentities(trim($answers['document_number'])) ." ',
                    '". htmlentities($answers['job_position']) ." ',
                    '". htmlentities($answers['area']) ." ',
                    '". htmlentities($answers['answer_1']) ." ',
                    '". htmlentities($answers['answer_2']) ." ',
                    '". htmlentities($answers['answer_3']) ." ',
                    '". htmlentities($answers['answer_4']) ." ',
                    '". htmlentities($answers['answer_5']) ." ',
                    '". htmlentities($answers['answer_6']) ." ',
                    '". htmlentities($answers['answer_7']) ." ',
                    '". htmlentities($answers['answer_8']) ." ',
                    '". htmlentities($answers['answer_9']) ." ',
                    '". htmlentities($answers['answer_10']) ." ',
                    '". htmlentities($answers['answer_11']) ." ',
                    '". htmlentities($answers['answer_12']) ." ',
                    '". htmlentities($answers['answer_13']) ." ',
                    '". htmlentities($answers['answer_14']) ." ',
                    '". htmlentities($answers['answer_15']) ." ',
                    '". htmlentities($answers['answer_16']) ." ',
                    '". htmlentities($answers['answer_17']) ." ',
                    '". htmlentities($answers['answer_18']) ." ',
                    '". htmlentities($answers['answer_19']) ." ',
                    '". htmlentities($answers['answer_20']) ." ',
                    '". htmlentities($answers['answer_21']) ." ',
                    '". htmlentities($answers['answer_22']) ." ',
                    '". htmlentities($answers['answer_23']) ." ',
                    '". htmlentities($answers['answer_24']) ." ',
                    '". implode(";", $answers['answers_25']) ." '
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

    public static function get_survey_1($survey_id) {
        return DB::select(
            "
                SELECT
                    full_name, born_date, document_number, blood_type, job_position, area, age,
                    civil_status, sex, total_dependants, schooling_lvl, housing_tenure, socioeconomic_lvl, disability_people, housemates, free_time, sml_average, seniority_in_company, seniority,
                    ethnicity, labor_link, health_activities, disease_diagnosis, alcohol_consumption,
                    sports_practice, smoking_habit, headache, neck_back_pain, muscle_pain, movement_difficulty, frequent_cough,
                    breathing_difficulty, gastritis_ulcer, other_digestive_issues, sleep_issues, concentration_difficulty,
                    bad_temper, nervousness, mental_fatigue, palpitations, chest_pain, visual_alterations,
                    visual_fatigue, ear_noises, hearing_difficulty, constant_fatigue, skin_alterations, other_alterations, opinion, informed_consent, surveys.date_survey

                FROM survey_1
                LEFT JOIN surveys ON surveys.survey_id = survey_1.survey_id
                WHERE survey_1.survey_id = $survey_id
            "
        );
    }

    public static function get_survey_2($survey_id) {
        return DB::select(
            "
                SELECT 
                    full_name, document_number, age, job_position, area, portions_of_fruit,
                    portions_of_salad, whole_food, regular_meal_schedule, daily_water, bowel_movement,
                    regular_sleep, days_off, moderate_approach, sport_practice, deep_breath, red_meat,
                    daily_desserts, processed_foods, overweight,
                    irregular_meals, stay_up_late, extra_hours, smoke_cigarettes, liquor_frequency, coffe_frequency, frustation_prone, surveys.date_survey
                FROM survey_2
                LEFT JOIN surveys ON surveys.survey_id = survey_2.survey_id
                WHERE survey_2.survey_id = $survey_id
            "
        );
    }

    public static function get_survey_3($survey_id) {
        return DB::select(
            "
                SELECT
                    full_name, document_number, received_induction, job_position, topics, signature, surveys.date_survey
                FROM survey_3
                LEFT JOIN surveys ON surveys.survey_id = survey_3.survey_id
                WHERE survey_3.survey_id = $survey_id
            "
        );
    }

    public static function get_survey_4($survey_id) {
        return DB::select(
            "
                SELECT
                    email, full_name, document_number, job_position, area, answer_1, answer_2, answer_3, answer_4, answer_5, answer_6,
                    answer_7, answer_8, answer_9, answer_10, answer_11, answer_12, answer_13, answer_14, answer_15, answer_16, answer_17, answer_18, answer_19, answer_20, answer_21, answer_22, answer_23, answer_24, answers_25, surveys.date_survey
                FROM survey_4
                LEFT JOIN surveys ON surveys.survey_id = survey_4.survey_id
                WHERE survey_4.survey_id = $survey_id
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

    public static function get_survey_type($survey_type_id) {
        return DB::select(
            "
                SELECT
                surveys_type.survey_type_id, surveys_type.survey_name, surveys_type.description
                FROM surveys_type
                WHERE surveys_type.survey_type_id = $survey_type_id
            "
        );
    }

    public static function get_job_positions() {

        $positions = ["ASISTENTE ADMINISTRATIVA", "AUXILIAR DE NOMINA Y TALENTO HUMANO", "AUXILIAR DE CAJA AUXILIAR", "AUXILIAR DE CARTERA", "AUXILIAR DE SST", "AUXILIAR DE REDES", "AUXILIAR DE SISTEMAS", "CONTADORA", "AUXILIAR ADMINISTRATIVO", "AUXILIAR TESORERIA", "GERENTE", "AUXILIAR DE PROTOCOLO", "LLENADOR Y TRASPLANTADOR", "SEMBRADORA", "APRENDIZ SENA", "JEFE DE DESPACHO", "AUXILIAR DE DESPACHO", "ASESOR COMERCIAL EXTERNO", "ASESOR COMERCIAL INTERNO", "CAJERA", "AUXILIAR VENTA POR REDES", "INGENIERO AGRONOMO", "TRACTORISTA", "AUXILIAR DE SECCIÓN", "MANTENIMIENTO DE CAMPO", "REGADOR", "ABONADOR", "SOLDADOR", "AUXILIAR DE PRODUCCIÓN", "COORDINADOR DE PROTOCOLO Y MERCADEO", "PRESTACIÓN DE SERVICIOS", "CONTRATISTA", "CONDUCTOR", "JEFE DE PERSONAL", "SUPERVISOR PUNTO DE VENTA", "AUXILIAR DE LABORATORIO", "PRACTICANTE UNIVERSITARIO", "OFICIO VARIOS"];

        return $positions;
    }


    public static function get_areas() {
        $areas = ["ADMINISTRATIVA", "COMERCIAL", "PRODUCCIÓN"];

        return $areas;
    }

    public static function get_options_survey_1() {

        $options = array(
            "blood_type" => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
            "age" => ["18 - 27 años", "28 - 37 años", "38 - 47 años", "48 años o más"],
            "civil_status" => ["Soltero (a)", "Casado (a)", "Separado (a) /Divorciado", "Viudo (a)", "Unión libre"],
            "sex" => ['Hombre', 'Mujer'],
            "total_dependants" => ['Ninguna', "1 - 3 personas", "4 - 6 personas", "Más de 6 personas"],
            "schooling_lvl" => ['Primaria', 'Secundaria', "Técnico / Tecnólogo", 'Universitario', 'Postgrado', 'Ninguna'],
            "housing_tenure" => ['Propia', 'Arrendada', 'Familiar', "Compartida con otra(s) familia(s)"],
            "socioeconomic_lvl" => ['1-2', '3-4', '5-6'],
            "housemates" => ["Entre 1 a 3", "Entre 4 a 6", "7 o más"],
            "free_time" => ["Otro trabajo", "Labores domésticas", "Recreación y deporte", 'Estudio', 'Otro'],
            "sml_average" => ["Mínimo Legal (S.M.L.)", "Entre 1 a 3 S.M.L.", "Entre 4 a 6 S.M.L.", "Más de 7 S.M.L."],
            "seniority" => ["Menos de 1 año", "De 1 a 5 años", "De 5 a 10 años", "De 10 a 15 años", "Más de 15 años"],
            "ethnicity" => ['Blanca', "Afro descendiente", 'Mestiza', 'Oriental', 'Indígena'],
            "labor_link" => ['Directo', "Al destajo", "Aprendices / Practicantes / Pasantes", 'Contratista', "Prestación de servicios", 'Temporal'],
            "health_activities" => ['Vacunación', "Salud Oral", "Exámenes de laboratorio y otros", "Exámenes médicos anuales", 'Ninguna'],
            "yes_no" => ['Si', 'No'],
        );

        return $options;
    }

    public static function get_options_survey_2() {

        $options = array(
            "yes_no" => ['Si', 'No']
        );

        return $options;
    }

    public static function get_options_survey_3() {
        $options = array(
            "received_induction" => ["INDUCCIÓN DE SEGURIDAD Y SALUD EN EL TRABAJO", "REINDUCCIÓN DE SEGURIDAD Y SALUD EN EL TRABAJO"],
            "topics" => ["GENERALIDADES DEL SG-SST", "POLITICA DE SST, PREVENCIÓN ACOSO LABORAL Y DE PREVENCIÓN CONSUMO SUSTANCIAS PSICOACTIVAS, ALCOHOL Y TABACO", "OBJETIVOS Y METAS SGSST", "MARCO LEGAL EN SST", "COMITE PARITARIO DE SEGURIDAD Y SALUD EN EL TRABAJO", "COMITÉ DE CONVIVENCIA LABORAL (COCOLA)", "SGSS (EPS, AFP Y ARL)- CAJA DE COMPENSACIÓN FAMILIAR", "QUÉ ES ATEL Y CUÁL ES EL PROCEDIMIENTO EN CASO DE ATEL", "REPORTE DE INCIDENTES DE TRABAJO, ACTOS INSEGUROS, CONDICIONES PELIGROSAS Y CONDICIONES DE SALUD", "INVESTIGACIÓN DE INCIDENTES Y ACCIDENTES DE TRABAJO", "MATRIZ DE IDENTIFICACIÓN DE PELIGROS, EVALUACIÓN, VALORACIÓN Y CONTROL DE RIESGOS", "PELIGROS Y RIESGOS A LOS QUE ESTOY EXPUESTO (A) Y METODOS DE CONTROL: IDENTIFICACIÓN, EFECTOS Y CONTROL DE PELIGROS Y RIESGOS PROPIOS DEL CARGO Y/O TRABAJO", "ELEMENTOS DE PROTECCIÓN PERSONAL (IMPORTANCIA DE USO, MANTENIMIENTO Y ENTREGA)", "PLAN DE EMERGENCIA (PROCEDIMIENTOS, ZONAS DE REFUGIO, RUTAS DE EVACUACIÓN , EQUIPO DE EMERGENCIA, BRIGADA DE EMERGENCIA, SIMULACROS)", "MANEJO DE RESIDUOS", "INSPECCIÓN DE SST", "PROGRAMA DE ESTILOS DE VDA Y ENTORNOS SALUDABLES", "NORMAS, INSTRUCTIVOS Y PROCEDIMIENTOS DE SEGURIDAD", "PLAN ANUAL DE CAPACITACIÓN Y PLAN DE TRABAJO ANUAL DEL SG-SST", "PROTOCOLO GENERAL DE BIOSEGURIDAD PARA MITIGAR, CONTROLAR Y REALIZAR EL ADECUADO MANEJO DE LA PANDEMIA DEL CORONAVIRUS COVID-19", "OTRO"]
        );

        return $options;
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