<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class InterviewsModel {

    public static function make_interview($interview_answers, $labor_experiences, $job_applicant_id) {

        $status = DB::insert(
            "
            INSERT INTO interviews (
                job_applicant_id,
                interview_date,
                is_attendance
            )
            VALUES (
                $job_applicant_id,
                '". $interview_answers['interview_date'] ."',
                1
            )
            "
        );
        if ($status) {
            $request = DB::select("SELECT MAX(interview_id) as interview_id from interviews");
            self::edit_status(232, $job_applicant_id);
            self::edit_is_interviewed($job_applicant_id);
            $status = self::save_interview_questions($request[0]['interview_id'], $interview_answers, $labor_experiences);
        }

        return $status;
    }

    public static function save_interview_questions($interview_id, $interview_answers, $labor_experiences) {

        $status = DB::insert(
            "
                INSERT INTO interview_questions (
                    interview_id,
                    name,
                    age,
                    city,
                    housemates,
                    marital_status,
                    children,
                    age_children,
                    qualities,
                    flaws,
                    is_bad_tempered,
                    is_tolerant,
                    field_labor,
                    vacant_responsabilities,
                    familiars_in_nursery, 
                    disponibility_for_other_positions,
                    has_disease,
                    diseases,
                    is_allergic_to,
                    allergic_to,
                    has_accidents,
                    accidents,
                    has_surgeries,
                    surgeries,
                    has_hernia,
                    hernias,
                    has_ld_preferences,
                    liquor_and_drug_preferences,
                    knowledge_of_nursery,
                    employment_reason,
                    hobbies,
                    job_concerns,
                    hiring_reason,
                    current_studying,
                    biochemical_manipulation,
                    weekend_disponibility,
                    truck_unloading,
                    extra_hours_disponibility,
                    travel_disponibility
                )
                VALUES (
                    $interview_id,
                    '". htmlentities(trim($interview_answers['name']))."',
                    '". htmlentities(trim($interview_answers['age']))."',
                    '". htmlentities(trim($interview_answers['city']))."',
                    '". htmlentities(trim($interview_answers['housemates']))."',
                    '". htmlentities($interview_answers['marital_status']) ."',
                    '". htmlentities(trim($interview_answers['children']))."',
                    '". htmlentities(trim($interview_answers['age_children']))."',
                    '". htmlentities(trim($interview_answers['qualities']))."',
                    '". htmlentities(trim($interview_answers['flaws']))."',
                    '". (isset($interview_answers['is_bad_tempered']) ? $interview_answers['is_bad_tempered'] : "0" )."',
                    '". (isset($interview_answers['is_tolerant']) ?  $interview_answers['is_tolerant'] : "0" )."',
                    '". htmlentities(trim($interview_answers['field_labor']))."',
                    '". htmlentities(trim($interview_answers['vacant_responsabilities']))."',
                    '". htmlentities(trim($interview_answers['familiars_in_nursery']))."',
                    '". $interview_answers['disponibility_for_other_positions'] ."',
                    '". $interview_answers['has_disease'] ."',
                    '". htmlentities(trim($interview_answers['diseases']))."',
                    '". $interview_answers['is_allergic_to'] ."',
                    '". htmlentities(trim($interview_answers['allergic_to']))."',
                    '". $interview_answers['has_accidents'] ."',
                    '". htmlentities(trim($interview_answers['accidents']))."',
                    '". $interview_answers['has_surgeries'] ."',
                    '". htmlentities(trim($interview_answers['surgeries']))."',
                    '". $interview_answers['has_hernia'] ."',
                    '". htmlentities(trim($interview_answers['hernias']))."',
                    '". $interview_answers['has_ld_preferences'] ."',
                    '". htmlentities(trim($interview_answers['liquor_and_drug_preferences']))."',
                    '". htmlentities(trim($interview_answers['knowledge_of_nursery']))."',
                    '". htmlentities(trim($interview_answers['employment_reason']))."',
                    '". htmlentities(trim($interview_answers['hobbies']))."',
                    '". htmlentities(trim($interview_answers['job_concerns']))."',
                    '". htmlentities(trim($interview_answers['hiring_reason']))."',
                    '". (isset($interview_answers['current_studying']) ?  $interview_answers['current_studying'] : "0" )."',
                    '". (isset($interview_answers['biochemical_manipulation']) ?  $interview_answers['biochemical_manipulation'] : "0" )."',
                    '". (isset($interview_answers['weekend_disponibility']) ?  $interview_answers['weekend_disponibility'] : "0" )."',
                    '". (isset($interview_answers['truck_unloading']) ?  $interview_answers['truck_unloading'] : "0" )."',
                    '". (isset($interview_answers['extra_hours_disponibility']) ?  $interview_answers['extra_hours_disponibility'] : "0" )."',
                    '". (isset($interview_answers['travel_disponibility']) ?  $interview_answers['travel_disponibility'] : "0" )."',
                )
            "
        );
        $request = DB::select("SELECT MAX(interview_question_id) as interview_question_id from interview_questions");
        $status = self::save_interview_labor_experiences($request[0]['interview_question_id'], $labor_experiences);
        return $status;
    }

    public static function save_interview_labor_experiences($interview_question_id, $labor_experiences) {
        $status = true;
        foreach($labor_experiences as $labor_experience) {
            $status &= DB::insert(
                "
                    INSERT INTO interview_labor_experience (
                        interview_question_id,
                        company,
                        position,
                        duration,
                        unemployment_causes,
                        work_duties
                    )
                    VALUES (
                        $interview_question_id,
                        '". htmlentities(trim($labor_experience['company']))."',
                        '". htmlentities(trim($labor_experience['position']))."',
                        '". htmlentities(trim($labor_experience['duration']))."',
                        '". htmlentities(trim($labor_experience['unemployment_causes']))."',
                        '". htmlentities(trim($labor_experience['work_duties']))."'
                    )
                "
            );
        }

        return $status;
    }

    public static function get_interview($job_applicant_id) {
        return DB::select(
            "
                SELECT 
                    interview_questions.name, interview_questions.age,
                    interview_questions.city,
                    interview_questions.housemates,
                    interview_questions.marital_status,
                    interview_questions.children, interview_questions.age_children,
                    interview_questions.vacant_responsabilities,
                    interview_questions.qualities,
                    interview_questions.flaws,
                    interview_questions.is_bad_tempered,
                    interview_questions.is_tolerant,
                    interview_questions.familiars_in_nursery,
                    interview_questions.disponibility_for_other_positions,
                    interview_questions.has_disease, interview_questions.diseases, 
                    interview_questions.is_allergic_to, interview_questions.allergic_to,
                    interview_questions.has_accidents, interview_questions.accidents,
                    interview_questions.has_surgeries, interview_questions.surgeries,
                    interview_questions.has_hernia, interview_questions.hernias,
                    interview_questions.has_ld_preferences, interview_questions.liquor_and_drug_preferences, 
                    interview_questions.knowledge_of_nursery, interview_questions.employment_reason,
                    interview_questions.hobbies, interview_questions.job_concerns,interview_questions.hiring_reason,
                    interview_questions.field_labor,
                    interview_questions.current_studying, interview_questions.biochemical_manipulation, interview_questions.weekend_disponibility, interview_questions.truck_unloading, interview_questions.extra_hours_disponibility, interview_questions.travel_disponibility,
                    GROUP_CONCAT(
                        CONCAT(
                            interview_labor_experience.company, '|',
                            interview_labor_experience.position, '|',
                            interview_labor_experience.duration, '|',
                            interview_labor_experience.unemployment_causes, '|',
                            interview_labor_experience.work_duties
                        )
                        SEPARATOR '!'
                    ) As labor_experiences
                
                FROM interview_questions
                LEFT JOIN interviews ON interviews.interview_id = interview_questions.interview_id
                LEFT JOIN interview_labor_experience ON interview_labor_experience.interview_question_id = interview_questions.interview_question_id
                WHERE interviews.job_applicant_id = $job_applicant_id
            "
        );
    }

    public static function accept_candidate($job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET 
                    
            "
        );
    }

    public static function edit_status($new_status, $job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET
                    status = $new_status
                WHERE job_applicant_id = $job_applicant_id
            "
        );
    }

    public static function edit_is_interviewed($job_applicant_id) {
        DB::update(
            "
                UPDATE job_applicants
                SET
                    is_interviewed = 1
                WHERE job_applicant_id  = $job_applicant_id
            "
        );
    }

}
?>