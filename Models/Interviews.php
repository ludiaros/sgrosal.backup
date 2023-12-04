<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class InterviewsModel {

    public static function make_interview($interview_answers) {
        $status = DB::insert(
            "
                INSERT INTO interview_questions (
                    name,
                    age,
                    city,
                    housemates,
                    marital_status,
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
                    accdients,
                    surgeries,
                    has_hernia,
                    liquor_and_drug_preferences,
                    knowledge_of_nursery,
                    employment_reason,
                    hobbies,
                    job_concerns,
                    hiring_reason,
                    field_labor	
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
                    '". $interview_answers['is_tolerant'] ."',
                    '". $interview_answers['is_bad_tempered'] ."',
                    '". htmlentities(trim($interview_answers['work_experience']))."',
                    '". htmlentities(trim($interview_answers['unemploymentCauses']))."'
                )
            "
        );
    }
}

?>