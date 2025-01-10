<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class WorkersModel {

    public static function sync_pg_notes($created_by, $worker) {

        $notes = PG::query(
            "
                SELECT vntcedula, vttcodigo, vttnombre, vntfecha, vntnota, vntmoduser, vntmodfec
                FROM manager_rosal.vincnota
                LEFT JOIN manager_rosal.vincnotatp ON vttcodigo=vnttipo
                WHERE vntcedula='".$worker['document_number']."'
                ORDER BY vntfecha DESC
            "
        );

        $inserts = [];
        foreach ($notes as $note) {
            $inserts[] = "
                (".$worker['user_data_id'].", '".$note['vntfecha']."', '".$note['vttcodigo']."', '".$note['vntnota']."', $created_by, NOW(), 2)
            ";
        }
        if (count($inserts)>0) {
            DB::insert(
                "
                    INSERT IGNORE INTO worker_observations (worker_id, observation_date, observation_type, observation, created_by, creation_date, status)
                    VALUES ".implode(',', $inserts)."
                "
            );
        }
    }

    public static function sync_pg_workers() {

        $workers = PG::query(
            "
                SELECT
                    vinmodfec,
                    (
                        CASE
                            WHEN vintipoced='C' THEN 'C.C.'
                            WHEN vintipoced='N' THEN 'NIT.'
                            ELSE vintipoced
                        END
                    ) AS document_type,
                    TRIM(vincedula) AS document_number,
                    TRIM(vinnombre) AS name,
                    vintelefon AS phone,
                    vindirecci AS address,
                    vinciudad AS city,
                    vinemail AS email,
                    vincliente AS is_client, vinprovee AS is_provider, vinemplea AS is_employee,
                    vinfechain AS hiring_date,
                    vinfnacio as birth_date
                FROM manager_rosal.vinculado
                WHERE vinactivo=1 AND vinemplea>0 AND vincedula IN (SELECT nemcedula FROM manager_rosal.nmempleado)
                ORDER BY vinmodfec DESC
            "
        );

        return $workers;
    }

    public static function upload_workers($user_id, $workers) {

        $new_workers = array();
        $upd_workers = array();

        foreach ($workers as $worker) {

            $worker = json_decode($worker, true);

            $new_workers[$worker['document_number']] = "
                (
                    'C.C.',
                    '".trim($worker['document_number'])."',
                    '".htmlentities(trim($worker['name']))."',
                    '',
                    '',
                    '',
                    '".htmlentities(trim($worker['address']))."',
                    '".$worker['phone']."',
                    '".$worker['email']."',
                    '".$worker['hiring_date']."',
                    '".$worker['birth_date']."',
                    '".$worker['is_client']."',
                    '".$worker['is_provider']."',
                    '".$worker['is_employee']."',
                    $user_id,
                    NOW(),
                    2
                )
            ";

            $upd_workers[$worker['document_number']] = "
                UPDATE IGNORE
                    user_data
                SET
                    name='".htmlentities(trim($worker['name']))."',
                    names='',
                    surnames='',
                    address='".htmlentities(trim($worker['address']))."',
                    phone='".$worker['phone']."',
                    email='".$worker['email']."',
                    hiring_date='".$worker['hiring_date']."',
                    birth_date='".$worker['birth_date']."',
                    is_client='".$worker['is_client']."',
                    is_provider='".$worker['is_provider']."',
                    is_employee=".($worker['is_employee']>0 ? 1 : 0)."
                WHERE
                    document_number='".trim($worker['document_number'])."'
            ";
        }

        DB::insert(
            "
                INSERT IGNORE INTO user_data (document_type, document_number, name, names, surnames, photo, address, phone, email, hiring_date, birth_date, is_client, is_provider, is_employee, created_by, creation_date, status)
                VALUES ".implode(', ', $new_workers)."
            "
        );
        DB::update(
            "
                ".implode(';', $upd_workers)."
            ",
            $multi=true
        );
    }

    public static function add_worker($created_by, $document_type, $document_number, $names, $surnames, $address, $city, $phone, $email, $driver_license, $marital_status, $photo) {

        DB::insert(
            "
                INSERT INTO user_data (
                    document_type,
                    document_number,
                    name,
                    names,
                    surnames,
                    photo,
                    address,
                    city,
                    phone,
                    email,
                    driver_license,
                    marital_status,
                    created_by,
                    creation_date,
                    status)
                VALUES (
                    '$document_type',
                    '$document_number',
                    '".htmlentities(trim($surnames))." ".htmlentities(trim($names))."',
                    '".htmlentities(trim($names))."',
                    '".htmlentities(trim($surnames))."',
                    '$photo',
                    '".htmlentities($address)."',
                    '".htmlentities($city)."',
                    '$phone',
                    '$email',
                    '$driver_license',
                    '$marital_status',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function add_study($worker_id, $obtained_title, $institution_name, $city, $graduation_year) {

        DB::insert(
            "
                INSERT INTO worker_studies (
                    worker_id,
                    obtained_title,
                    institution_name,
                    city,
                    graduation_year
                )
                VALUES (
                    $worker_id,
                    '".htmlentities($obtained_title)."',
                    '".htmlentities($institution_name)."',
                    '$city',
                    $graduation_year
                )
            "
        );
    }

    public static function add_experience($worker_id, $company_name, $position_name, $city, $work_description, $start_date, $end_date, $time_desc) {

        DB::insert(
            "
                INSERT INTO worker_experience(
                    worker_id,
                    company_name,
                    position_name,
                    city,
                    work_description,
                    start_date,
                    end_date,
                    time_desc,
                    status
                )
                VALUES (
                    $worker_id,
                    '".htmlentities($company_name)."',
                    '".htmlentities($position_name)."',
                    '".htmlentities($city)."',
                    '".htmlentities($work_description)."',
                    ".($start_date!='' ? "'$start_date'" : "NULL").",
                    ".($end_date!='' ? "'$end_date'" : "NULL").",
                    '".htmlentities(trim($time_desc))."',
                    2
                )
            "
        );
    }

    public static function add_reference($worker_id, $reference_type, $reference_name, $reference_occupation, $reference_address, $reference_phone) {

        DB::insert(
            "
                INSERT INTO worker_references (
                    worker_id,
                    reference_type,
                    reference_name,
                    reference_occupation,
                    reference_address,
                    reference_phone
                )
                VALUES (
                    $worker_id,
                    '$reference_type',
                    '".htmlentities($reference_name)."',
                    '".htmlentities($reference_occupation)."',
                    '".htmlentities($reference_address)."',
                    '$reference_phone'
                )
            "
        );
    }

    public static function add_relative($worker_id, $rel_document, $rel_name, $rel_type, $rel_occupation, $birthdate) {

        DB::insert(
            "
                INSERT INTO worker_relatives (worker_id, rel_document, rel_name, rel_type, rel_occupation, birthdate)
                VALUES ($worker_id, '$rel_document', '".htmlentities($rel_name)."', '$rel_type', '".htmlentities($rel_occupation)."', '$birthdate')
            "
        );
    }

    public static function add_vacation($worker_id, $date_ini, $period, $days, $status) {

        DB::insert(
            "
                INSERT INTO vacations (worker_id, date_ini, period, days, status)
                VALUES ($worker_id, '$date_ini', '$period', $days, $status)
            "
        );
    }

    public static function add_contract($created_by, $document_number, $department_id, $position_name, $wage, $start_date, $end_date, $contract_type_id, $eps, $afp, $ccf, $arp, $risk_level) {

        DB::insert(
            "
                INSERT INTO contracts (
                    document_number,
                    department_id,
                    position_name,
                    wage,
                    start_date,
                    end_date,
                    contract_type_id,
                    eps,
                    afp,
                    ccf,
                    arp,
                    risk_level,
                    company_id,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$document_number',
                    $department_id,
                    '".htmlentities($position_name)."',
                    ".($wage!='' ? $wage : '1160000').",
                    '$start_date',
                    ".($end_date!='' ? "'$end_date'" : 'NULL').",
                    $contract_type_id,
                    '$eps',
                    '$afp',
                    '$ccf',
                    '$arp',
                    '$risk_level',
                    101,
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function add_affiliated_relative($worker_id, $document_number, $name, $genre, $relationship, $birthday) {

        DB::insert(
            "
                INSERT INTO worker_affiliated_relatives (
                    worker_id,
                    document_number,
                    name,
                    genre,
                    relationship,
                    birthday,
                    status
                )
                VALUES (
                    $worker_id,
                    '$document_number',
                    '".htmlentities($name)."',
                    '$genre',
                    '$relationship',
                    '$birthday',
                    2
                )
            "
        );
    }

    public static function edit_worker($user_data_id, $document_type, $document_number, $name, $address, $city, $phones, $email, $driver_license, $marital_status, $profile, $photo) {

        DB::update(
            "
                UPDATE user_data
                SET
                    document_type='$document_type',
                    document_number='$document_number',
                    name='".htmlentities($name)."',
                    ".($photo!='' ? "photo='$photo'," : "")."
                    profile='".htmlentities(trim($profile))."',
                    address='$address',
                    city='$city',
                    phone='$phones',
                    email='$email',
                    driver_license='$driver_license',
                    marital_status='$marital_status'
                WHERE user_data_id=$user_data_id;
            "
        );
    }

    public static function edit_contract($contract_id, $start_date, $end_date, $department_id, $position_name, $contract_type, $wage, $eps, $afp, $ccf, $arp, $risk_level) {

        DB::insert(
            "
                UPDATE
                    contracts
                SET
                    position_name='$position_name',
                    department_id=$department_id,
                    contract_type_id=$contract_type,
                    eps='$eps',
                    afp='$afp',
                    ccf='$ccf',
                    arp='$arp',
                    risk_level='$risk_level',
                    start_date='$start_date',
                    end_date=".($end_date!='' ? "'$end_date'" : "NULL").",
                    wage=$wage
                WHERE contract_id=$contract_id
            "
        );
    }

    public static function edit_worker_profile($pro_id, $position, $supervisor, $objectives, $functions, $formation, $experience, $competences) {

        DB::update(
            "
                UPDATE worker_profiles
                SET
                    position='$position',
                    supervisor='$supervisor',
                    objectives='$objectives',
                    functions='$functions',
                    formation='$formation',
                    experience='$experience',
                    competences='$competences'
                WHERE pro_id=$pro_id
            "
        );
    }

    public static function enable_worker($worker_id) {

        DB::update(
            "
                UPDATE user_data
                SET status=2
                WHERE user_data_id=$worker_id;
            "
        );
    }

    public static function disable_worker($worker_id) {

        DB::update(
            "
                UPDATE user_data
                SET status=1
                WHERE user_data_id=$worker_id
            "
        );
    }

    public static function get_contract_types() {

        return DB::select(
            "
                SELECT type_id, contract_type
                FROM contract_types
                WHERE status=2
            "
        );
    }

    public static function pg_get_vacation_periods($document_number) {

        return PG::query(
            "
                SELECT
                    nvrfecini, nvrfecfin,
                    nvrdias, nvrdiasdsf, nvrdiassus, nvrdiasadl, nvrdiasdnr, nvrdiassln
                FROM manager_rosal.nmvcres
                WHERE nvrvincula='$document_number'
                ORDER BY nvrfecini
            "
        );
    }

    public static function pg_get_vacation_liquidations($document_number) {

        return PG::query(
            "
                SELECT
                    nvdtipo, nvdnumero::INTEGER,
                    nvdfecha, nvdfecsal, nvdfecent,
                    nvddiastmp, nvddiasdnr, nvddiascal, nvddiasadl, nvddiassus,
                    nvdvacaval, nvdtotal
                FROM manager_rosal.nmvcdoc
                WHERE nvdvincula='$document_number'
                ORDER BY nvdfecha
            "
        );
    }

    public static function pg_get_payroll($document_number) {

        return PG::query(
            "
                SELECT
                    tdcnombre, nnmnombre,
                    npgtipo, npgnumero::INTEGER,
                    nnmfecpago, nnmfecini, nnmfecfin,
                    npgvalor
                FROM manager_rosal.nmnomipago
                LEFT JOIN manager_rosal.nmnomina ON (nnmtipo,nnmnumero)=(npgtipo,npgnumero)
                LEFT JOIN manager_rosal.mngtdc ON tdctipo=npgtipo AND tdcclase='0000'
                WHERE npgvincula='$document_number'
                ORDER BY nnmfecpago DESC
            "
        );
    }

    public static function delete_study($study_id) {

        DB::delete(
            "
                DELETE FROM worker_studies
                WHERE study_id=$study_id
            "
        );
    }

    public static function delete_experience($experience_id) {

        DB::delete(
            "
                DELETE FROM worker_experience
                WHERE experience_id=$experience_id
            "
        );
    }

    public static function delete_reference($reference_id) {

        DB::delete(
            "
                DELETE FROM worker_references
                WHERE reference_id=$reference_id
            "
        );
    }

    public static function delete_relative($rel_id) {

        DB::delete(
            "
                DELETE FROM worker_relatives
                WHERE rel_id=$rel_id
            "
        );
    }

    public static function delete_affiliated_relative($rel_id) {

        DB::update(
            "
                UPDATE worker_affiliated_relatives
                SET status=1
                WHERE rel_id=$rel_id
            "
        );
    }

    public static function get_contract($contract_id) {

        return DB::select(
            "
                SELECT
                    contracts.contract_id,
                    user_data.user_data_id AS worker_id, user_data.document_type, contracts.document_number, user_data.name,
                    contracts.eps, contracts.afp, contracts.ccf, contracts.arp, contracts.risk_level,
                    contracts.start_date, contracts.end_date,
                    contracts.position_name, contracts.wage,
                    departments.department_id, departments.department_name,
                    contracts.contract_type_id, contract_types.type_id, contract_types.contract_type
                FROM contracts
                LEFT JOIN user_data ON user_data.document_number=contracts.document_number
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN contract_types ON contract_types.type_id=contracts.contract_type_id
                WHERE contracts.contract_id=$contract_id
            "
        );
    }

    public static function get_contracts($filter) {

        $where = "contracts.status=2";
        $order = "contracts.status DESC, contracts.end_date DESC, user_data.name ASC";

        if ($filter!=null) {
            /*switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                        AND user_data.user_data_id=".$filter['user_id']."
                    ";
                break;
            }
            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                        OR
                        document_number LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND user_data.status IN (".implode(',', $filter['status']).")";
            }
            if (isset($filter['workers']) && $filter['workers']!==null) {
                $where .= " AND user_data.user_data_id IN (".implode(',', $filter['workers']).")";
            }
            if (isset($filter['department']) && $filter['department']!==null) {
                $where .= " AND (departments.department_id IS NULL OR departments.department_id IN (".implode(',', $filter['department'])."))";
            }
            if (isset($filter['position']) && $filter['position']!==null) {
                $where .= " AND contracts.position_id IN (".implode(',', $filter['position']).")";
            }*/
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND contracts.document_number='".$filter['worker_id']."'";
            }
        }

        return DB::select(
            "
                SELECT
                    contracts.contract_id,
                    user_data.user_data_id AS worker_id, user_data.document_type, user_data.document_number, user_data.name,
                    contracts.eps, contracts.afp, contracts.ccf, contracts.arp, contracts.risk_level,
                    contracts.start_date, contracts.end_date,
                    contracts.position_name, contracts.wage,
                    departments.department_name,
                    contract_types.type_id, contract_types.contract_type
                FROM
                    contracts
                LEFT JOIN user_data ON user_data.document_number=contracts.document_number
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN contract_types ON contract_types.type_id=contracts.contract_type_id
                WHERE $where
                ORDER By $order
            "
        );
    }

    public static function add_observation($created_by, $worker_id, $observation) {

        DB::insert(
            "
                INSERT INTO worker_observations (worker_id, observation, created_by, creation_date, status)
                VALUES ($worker_id, '".htmlentities($observation)."', $created_by, NOW(), 2)
            "
        );
    }

    public static function get_observations($filter) {

        $where = "1";
        $order = "worker_observations.creation_date DESC";

        if ($filter!=null) {
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND worker_observations.worker_id=".$filter['worker_id']."";
            }
        }
        return DB::select(
            "
                SELECT
                    worker_observations.observation_id,
                    worker_observations.observation_date, worker_observations.observation_type, worker_observations.observation,
                    user_accounts.username, worker_observations.creation_date
                FROM
                    worker_observations
                LEFT JOIN user_accounts ON user_accounts.user_id=worker_observations.created_by
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_worker_studies($filter) {

        $where = "1";
        $order = "worker_studies.graduation_year DESC";

        if ($filter!=null) {
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND worker_studies.worker_id=".$filter['worker_id']."";
            }
        }
        return DB::select(
            "
                SELECT study_id, obtained_title, institution_name, city, graduation_year
                FROM worker_studies
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_worker_experience($filter) {

        $where = "1";
        $order = "worker_experience.start_date DESC";

        if ($filter!=null) {
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND worker_experience.worker_id=".$filter['worker_id']."";
            }
        }
        return DB::select(
            "
                SELECT experience_id, worker_id, company_name, position_name, city, work_description, start_date, end_date, time_desc
                FROM worker_experience
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_worker_references($filter) {

        $where = "1";
        $order = "worker_references.reference_name DESC";

        if ($filter!=null) {
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND worker_references.worker_id=".$filter['worker_id']."";
            }
        }

        return DB::select(
            "
                SELECT reference_id, worker_id, reference_type, reference_name, reference_occupation, reference_address, reference_phone
                FROM worker_references
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_worker_relatives($filter) {

        $where = "1";
        $order = "worker_relatives.rel_name DESC";

        if ($filter!=null) {
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND worker_relatives.worker_id=".$filter['worker_id']."";
            }
        }

        return DB::select(
            "
                SELECT rel_id, worker_id, rel_type, rel_document, rel_name, rel_occupation, birthdate
                FROM worker_relatives
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_affiliated_relatives($filter) {

        $where = "1";
        $order = "worker_affiliated_relatives.name ASC";

        if ($filter!=null) {
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND worker_affiliated_relatives.status != 1 AND worker_affiliated_relatives.worker_id=".$filter['worker_id']."";
            }
        }

        return DB::select(
            "
                SELECT
                    worker_affiliated_relatives.rel_id, worker_affiliated_relatives.worker_id,worker_affiliated_relatives.document_number,
                    worker_affiliated_relatives.name, worker_affiliated_relatives.genre, worker_affiliated_relatives.relationship,
                    worker_affiliated_relatives.birthday, user_data.user_data_id
                FROM worker_affiliated_relatives
                LEFT JOIN user_data ON user_data.user_data_id=worker_affiliated_relatives.worker_id
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_worker_profile($filter) {

        $where = "1";

        if ($filter!=null) {
            if (isset($filter['worker_id']) && $filter['worker_id']!=='') {
                $where .= " AND worker_profiles.status != 1 AND worker_profiles.worker_id=".$filter['worker_id']."";
            }
        }

        return DB::select(
            "
                SELECT
                    worker_profiles.pro_id, worker_profiles.worker_id, worker_profiles.position, worker_profiles.supervisor, worker_profiles.objectives,
                    worker_profiles.functions, worker_profiles.formation, worker_profiles.experience, worker_profiles.competences, worker_profiles.status,
                    user_data.user_data_id
                FROM worker_profiles
                LEFT JOIN user_data ON user_data.user_data_id=worker_profiles.worker_id
                WHERE $where
            "
        );
    }

    public static function get_department($department_id) {

        return DB::select(
            "
                SELECT departments.department_id, departments.department_code, departments.department_name
                FROM departments
                WHERE department_id=$department_id
                ORDER BY departments.department_name
            "
        );
    }

    public static function get_departments($filter=null) {

        $where = "status=2";

        if ($filter!=null) {

            if (isset($filter['has_storage']) && $filter['has_storage']!==null) {
                $where .= " AND departments.has_storage=".$filter['has_storage']."";
            }

            if (isset($filter['exclude']) && count($filter['exclude'])>0) {
                $where .= " AND departments.department_id NOT IN (".implode(', ', $filter['exclude']).")";
            }
        }

        return DB::select(
            "
                SELECT departments.department_id, departments.department_code, departments.department_name
                FROM departments
                WHERE $where
                ORDER BY departments.department_name
            "
        );
    }

    public static function get_worker_by_document($document_number) {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name
                FROM user_data
                WHERE user_data.document_number='$document_number'
            "
        );
    }

    public static function get_worker($worker_id) {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo, user_data.birth_date,
                    user_data.profile,
                    user_data.address, user_data.city, user_data.phone as phones, user_data.email, user_data.driver_license, user_data.marital_status,
                    departments.department_name, contracts.position_name,
                    contract_types.type_id, contract_types.contract_type,
                    contracts.eps, contracts.afp, contracts.ccf, contracts.arp, contracts.risk_level, contracts.start_date
                FROM user_data
                LEFT JOIN contracts ON contracts.document_number=user_data.document_number
                LEFT JOIN contract_types ON contract_types.type_id=contracts.contract_type_id
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                WHERE user_data.user_data_id=$worker_id
            "
        );
    }

    public static function get_workers($filter=null, $mode=null) {

        $where = self::get_filter_query($filter);
        $order = "user_data.name";

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo, user_data.birth_date,
                    user_data.address, user_data.city, user_data.phone as phones, user_data.email, user_data.driver_license,
                    departments.department_name, contracts.position_name,
                    contract_types.type_id, contract_types.contract_type,
                    contracts.eps, contracts.afp, contracts.ccf, contracts.arp, contracts.risk_level,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM user_data
                LEFT JOIN contracts ON contracts.document_number=user_data.document_number
                LEFT JOIN contract_types ON contract_types.type_id=contracts.contract_type_id
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                LEFT JOIN status_descriptions ON user_data.status=status_descriptions.status
                WHERE $where
                GROUP BY user_data.user_data_id
                ORDER BY $order
            ",
            $mode
        );
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {

            switch ($filter['user_role']) {
                case 'user':
                    $where .= "
                        AND user_data.user_data_id=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        LOWER(user_data.name) LIKE '%".strtolower(htmlentities($filter['keyword']))."%'
                        OR
                        user_data.document_number LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['document']) && $filter['document']!=='') {
                $where .= " AND user_data.document_number='".$filter['document']."'";
            }
            if (isset($filter['documents']) && $filter['documents']!==null) {
                $where .= " AND user_data.document_number IN ('".implode("','", $filter['documents'])."')";
            }

            if (isset($filter['workers']) && $filter['workers']!==null) {
                $where .= " AND user_data.user_data_id IN (".implode(',', $filter['workers']).")";
            }

            if (isset($filter['department']) && $filter['department']!==null) {
                $where .= " AND (departments.department_id IS NULL OR departments.department_id IN (".implode(',', $filter['department'])."))";
            }

            if (isset($filter['position']) && $filter['position']!==null) {
                $where .= " AND contracts.position_name IN ('".implode("', '", $filter['position'])."')";
            }

            if (isset($filter['with_account']) && $filter['with_account']!==null) {
                $where .= " AND user_accounts.username IS NOT NULL";
            }

            if (isset($filter['exemployee']) && $filter['exemployee']!==null) {
                $where .= " AND (user_data.exemployee=1 OR user_data.is_employee=1)";
            }

            if (isset($filter['employee']) && $filter['employee']!==null) {
                $where .= " AND user_data.is_employee=TRUE";
            }

            if (isset($filter['client']) && $filter['client']!==null) {
                $where .= " AND user_data.is_client=1";
            }

            if (isset($filter['provider']) && $filter['provider']!==null) {
                $where .= " AND user_data.is_provider=1";
            }

            if (isset($filter['fund']) && $filter['fund']!==null) {
                $where .= " AND user_data.fund=1";
            }

            if (isset($filter['status']) && $filter['status']!==null) {
                $where .= " AND user_data.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class,
                    COUNT(DISTINCT(user_data.user_data_id)) AS quantity
                FROM user_data
                LEFT JOIN contracts ON contracts.document_number=user_data.document_number
                LEFT JOIN contract_types ON contract_types.type_id=contracts.contract_type_id
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN user_accounts ON user_accounts.user_data_id=user_data.user_data_id
                LEFT JOIN status_descriptions ON user_data.status=status_descriptions.status
                WHERE $where
                GROUP BY user_data.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['keyword']      = isset($session[$path]['filter']['keyword'])       ? $session[$path]['filter']['keyword']      : '';
        $filter['department']   = isset($session[$path]['filter']['department'])    ? $session[$path]['filter']['department']   : null;
        $filter['employee']     = isset($session[$path]['filter']['employee'])      ? $session[$path]['filter']['employee']     : true;
        $filter['status']       = isset($session[$path]['filter']['status'])        ? $session[$path]['filter']['status']       : [2, 3];

        return $filter;
    }
}
?>