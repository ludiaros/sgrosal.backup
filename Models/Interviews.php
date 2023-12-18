<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class InterviewsModel {

    public static function make_interview($interview_answers, $job_applicant_id) {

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
            $status = self::save_interview_questions($request[0]['interview_id'], $interview_answers);
        }

        return $status;
    }

    public static function save_interview_questions($interview_id, $interview_answers) {

        $status = DB::insert(
            "
                INSERT INTO interview_questions (
                    name,
                    age,
                    city,
                    housemates,
                    marital_status,
                    children,
                    age_children,
                    vacant_responsabilities,
                    qualities,
                    flaws,
                    is_bad_tempered,
                    is_tolerant,
                    work_experience,
                    unemployment_causes,
                    familiars_in_nursery, 
                    disponibility_for_other_positions,
                    diseases,
                    is_allergic_to,
                    accidents,
                    surgeries,
                    has_hernia,
                    liquor_and_drug_preferences,
                    knowledge_of_nursery,
                    employment_reason,
                    hobbies,
                    job_concerns,
                    hiring_reason,
                    field_labor,
                    interview_id	
                )
                VALUES (
                    '". htmlentities(trim($interview_answers['name']))."',
                    '". htmlentities(trim($interview_answers['age']))."',
                    '". htmlentities(trim($interview_answers['city']))."',
                    '". htmlentities(trim($interview_answers['housemates']))."',
                    '". $interview_answers['maritalStatus'] ."',
                    '". htmlentities(trim($interview_answers['children']))."',
                    '". htmlentities(trim($interview_answers['ageChildren']))."',
                    '". htmlentities(trim($interview_answers['vacantResponsabilities']))."',
                    '". htmlentities(trim($interview_answers['qualities']))."',
                    '". htmlentities(trim($interview_answers['flaws']))."',
                    '". (isset($interview_answers['is_bad_tempered']) ? $interview_answers['is_bad_tempered'] : "0" )."',
                    '". (isset($interview_answers['is_tolerant']) ?  $interview_answers['is_tolerant'] : "0" )."',
                    '". htmlentities(trim($interview_answers['work_experience']))."',
                    '". htmlentities(trim($interview_answers['unemploymentCauses']))."',
                    '". htmlentities(trim($interview_answers['familiarsInNursery']))."',
                    '". htmlentities(trim($interview_answers['disponibilityForOtherPositions']))."',
                    '". htmlentities(trim($interview_answers['diseases']))."',
                    '". htmlentities(trim($interview_answers['isAllergicTo']))."',
                    '". htmlentities(trim($interview_answers['accidents']))."',
                    '". htmlentities(trim($interview_answers['surgeries']))."',
                    '". $interview_answers['hasHernia'] ."',
                    '". htmlentities(trim($interview_answers['liquorAndDrugPreferences']))."',
                    '". htmlentities(trim($interview_answers['knowledgeOfNursery']))."',
                    '". htmlentities(trim($interview_answers['employmentReason']))."',
                    '". htmlentities(trim($interview_answers['hobbies']))."',
                    '". htmlentities(trim($interview_answers['jobConcerns']))."',
                    '". htmlentities(trim($interview_answers['hiringReason']))."',
                    '". htmlentities(trim($interview_answers['fieldLabor']))."',
                    $interview_id
                )
            "
        );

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
                    interview_questions.work_experience,
                    interview_questions.unemployment_causes,interview_questions.familiars_in_nursery,
                    interview_questions.disponibility_for_other_positions, interview_questions.diseases, interview_questions.is_allergic_to,
                    interview_questions.accidents,
                    interview_questions.surgeries,
                    interview_questions.has_hernia,
                    interview_questions.liquor_and_drug_preferences, interview_questions.knowledge_of_nursery, interview_questions.employment_reason,
                    interview_questions.hobbies, interview_questions.job_concerns,interview_questions.hiring_reason,
                    interview_questions.field_labor
                
                FROM interview_questions
                LEFT JOIN interviews ON interviews.interview_id = interview_questions.interview_id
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