<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class WorkersModel {

    public static function sync_pg_workers() {
        
        require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

        $workers = PG::query(
            "
                SELECT 
                    (
                        CASE 
                            WHEN vintipoced='C' THEN 'C.C.'
                            WHEN vintipoced='N' THEN 'C.C.'
                            ELSE vintipoced
                        END
                    ) AS document_type,
                    vincedula AS document_number, 
                    vinnombre AS name, 
                    vintelefon AS phone,
                    vindirecci AS address,
                    vinciudad AS city,
                    vinemail AS email, 
                    vincliente, vinprovee, vinemplea, 
                    vinactivo AS status, 
                    vinfechain AS hiring_date, 
                    vinfnacio as birth_date
                FROM manager_rosal.vinculado
                WHERE vinactivo=1 AND vinemplea=1 AND vincedula IN (SELECT nemcedula FROM manager_rosal.nmempleado)
            "
        );

        return $workers;
    }

    public static function get_exported_workers($root) {

        require_once(file_exists("vendor/autoload.php") ? "vendor/autoload.php" : "../vendor/autoload.php");
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');

        $workers = array();

        $files = is_dir("$root") ? scandir("$root") : array();

        foreach ($files as $file) {

            if (!is_dir("$root/$file") && pathinfo($file, PATHINFO_EXTENSION)=='xlsx') {

                $spreadsheet = $reader->load("$root/$file");
                $worksheet = $spreadsheet->getActiveSheet();

                $highestRow = $worksheet->getHighestRow();

                for ($row=3; $row<=$highestRow; ++$row) {

                    $worker_id = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $workers[$worker_id]['worker_id'] = $worker_id;

                    $workers[$worker_id]['surnames'] = $worksheet->getCellByColumnAndRow(3, $row)->getFormattedValue();
                    $workers[$worker_id]['names'] = $worksheet->getCellByColumnAndRow(4, $row)->getFormattedValue();
                    $workers[$worker_id]['birthdate'] = $worksheet->getCellByColumnAndRow(5, $row)->getFormattedValue();
                    $workers[$worker_id]['address'] = $worksheet->getCellByColumnAndRow(6, $row)->getFormattedValue();
                    $workers[$worker_id]['phone'] = $worksheet->getCellByColumnAndRow(7, $row)->getFormattedValue();
                    $workers[$worker_id]['email'] = $worksheet->getCellByColumnAndRow(8, $row)->getFormattedValue();

                    $workers[$worker_id]['contract']['cargo'] = $worksheet->getCellByColumnAndRow(9, $row)->getFormattedValue();
                    $workers[$worker_id]['contract']['area'] = $worksheet->getCellByColumnAndRow(10, $row)->getFormattedValue();
                    $workers[$worker_id]['contract']['riesgo'] = $worksheet->getCellByColumnAndRow(11, $row)->getFormattedValue();
                    $workers[$worker_id]['contract']['eps'] = $worksheet->getCellByColumnAndRow(12, $row)->getFormattedValue();
                    $workers[$worker_id]['contract']['afp'] = $worksheet->getCellByColumnAndRow(13, $row)->getFormattedValue();
                    $workers[$worker_id]['contract']['ingreso'] = $worksheet->getCellByColumnAndRow(14, $row)->getFormattedValue();
                    //$workers[$worker_id]['contract']['ingreso'] = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($worksheet->getCellByColumnAndRow(14, $row)->getValue())->format('Y-m-d');
                    $workers[$worker_id]['contract']['sueldo'] = $worksheet->getCellByColumnAndRow(16, $row)->getValue();
                    $workers[$worker_id]['contract']['extras'] = $worksheet->getCellByColumnAndRow(17, $row)->getFormattedValue();
                }
            }
        }

        return $workers;
    }

    public static function upload_workers($user_id, $workers) {

        $new_workers = array();
        $upd_workers = array();
        $new_contracts = array();
        //$upd_contracts = array();

        foreach ($workers as $worker) {

            $worker = json_decode($worker, true);
            $contract = $worker['contract'];

            $new_workers[$worker['worker_id']] = "
                (
                    'C.C.',
                    '".$worker['worker_id']."',
                    '".htmlentities(trim($worker['names'])." ".trim($worker['surnames']))."',
                    '".htmlentities(trim($worker['names']))."',
                    '".htmlentities(trim($worker['surnames']))."',
                    '',
                    '".htmlentities(trim($worker['address']))."',
                    '".$worker['phone']."',
                    '".$worker['email']."',
                    $user_id,
                    NOW(),
                    2
                )
            ";

            $upd_workers[$worker['worker_id']] = "
                UPDATE IGNORE
                    user_data
                SET
                    name='".htmlentities(trim($worker['names'])." ".trim($worker['surnames']))."',
                    names='".htmlentities(trim($worker['names']))."',
                    surnames='".htmlentities(trim($worker['surnames']))."',
                    address='".htmlentities(trim($worker['address']))."',
                    phone='".$worker['phone']."',
                    email='".$worker['email']."'
                WHERE
                    document_number='".$worker['worker_id']."'
            ";

            $new_contracts[$worker['worker_id']] = "
                (
                    (SELECT user_data_id FROM user_data WHERE document_number='".$worker['worker_id']."'),
                    '".strtoupper($contract['cargo'])."',
                    (SELECT department_id FROM departments WHERE UPPER(department_name)='".strtoupper($contract['area'])."'),
                    '".$contract['riesgo']."',
                    '".$contract['eps']."',
                    '".$contract['afp']."',
                    '".$contract['ingreso']."',
                    ".$contract['sueldo'].",
                    (SELECT contract_type_id FROM contract_types WHERE contract_type='".$contract['extras']."'),
                    2
                )
            ";

            $upd_contracts[$worker['worker_id']] = "
                UPDATE IGNORE contracts
                SET
                    position_id=(SELECT position_id FROM department_positions WHERE UPPER(position_name)='".strtoupper($contract['cargo'])."'),
                    department_id=(SELECT department_id FROM departments WHERE UPPER(department_name)='".strtoupper($contract['area'])."'),
                    risk_score='".$contract['riesgo']."',
                    eps='".$contract['eps']."',
                    afp='".$contract['afp']."',
                    start_date='".$contract['ingreso']."',
                    wage=".$contract['sueldo']."
                    overtime_type_id=(SELECT contract_type_id FROM contract_types WHERE contract_type='".$contract['extras']."')
                WHERE worker_id=(SELECT user_data_id FROM user_data WHERE document_number='".$worker['worker_id']."')
            ";
        }

        DB::insert(
            "
                INSERT IGNORE INTO user_data (document_type, document_number, name, names, surnames, photo, address, phone, email, created_by, creation_date, status)
                VALUES ".implode(', ', $new_workers)."
            "
        );
        DB::update(
            "
                ".implode(';', $upd_workers)."
            ",
            $multi=true
        );

        DB::insert(
            "
                INSERT IGNORE INTO contracts (worker_id, position_id, department_id, risk_score, eps, afp, start_date, wage, overtime_type_id, status)
                VALUES ".implode(', ', $new_contracts)."
            "
        );
        DB::update(
            "
                ".implode(';', $upd_contracts)."
            ",
            $multi=true
        );
    }

    public static function add_worker($created_by, $document_type, $document_number, $names, $surnames, $address, $phone, $email, $photo) {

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
                    phone,
                    email,
                    created_by,
                    creation_date,
                    status)
                VALUES (
                    '$document_type',
                    '$document_number',
                    '".htmlentities($names)." ".htmlentities($surnames)."',
                    '".htmlentities($names)."',
                    '".htmlentities($surnames)."',
                    '$photo',
                    '".htmlentities($address)."',
                    '$phone',
                    '$email',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function edit_worker($user_data_id, $names, $surnames, $address, $phone, $email) {

        DB::update(
            "
                UPDATE user_data
                SET names='$names', surnames='$surnames', address='$address', phone='$phone', email='$email'
                WHERE user_data_id=$user_data_id;
            "
        );
    }

    public static function add_contract($worker_id, $start_date, $end_date, $department_id, $position_name, $contract_type, $wage, $overtime_type_id, $extras, $eps, $afp, $arl, $risk_level) {

        /*if ($worker_id==0) {
            $worker = DB::select(
                "

                "
            );

            $worker_id=$worker[0]['worker_id'];*/

        DB::insert(
            "
                INSERT INTO contracts (
                    worker_id,
                    position_name,
                    department_id,
                    contract_type_id,
                    risk_score,
                    eps,
                    afp,
                    arl,
                    start_date,
                    end_date,
                    wage,
                    overtime_type_id,
                    status
                )
                VALUES (
                    $worker_id,
                    '".htmlentities($position_name)."',
                    $department_id,
                    $contract_type,
                    '$risk_level',
                    '$eps',
                    '$afp',
                    '$arl',
                    '$start_date',
                    ".($end_date!='' ? "'$end_date'" : 'NULL').",
                    ".($wage!='' ? $wage : '1160000').",
                    $overtime_type_id, 2
                )
            "
        );
    }

    public static function edit_contract($contract_id, $start_date, $end_date, $department_id, $position_name, $contract_type, $wage, $overtime_type_id, $extras, $eps, $afp, $arl, $risk_level) {

        DB::insert(
            "
                UPDATE
                    contracts
                SET
                    position_name='$position_name',
                    department_id=$department_id,
                    contract_type_id=$contract_type,
                    risk_score='$risk_level',
                    eps='$eps',
                    afp='$afp',
                    arl='$arl',
                    start_date='$start_date',
                    end_date='$end_date',
                    wage=$wage,
                    overtime_type_id=$overtime_type_id
                WHERE contract_id=$contract_id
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
                WHERE user_data_id=$worker_id;
            "
        );
    }

    public static function get_contract_types() {

        return DB::select(
            "
                SELECT contract_type_id, contract_type
                FROM contract_types
                WHERE status=2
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

    public static function get_vacations($worker_id) {

        return DB::select(
            "
                SELECT date_ini, period, days, status
                FROM vacations
                WHERE worker_id=$worker_id
            "
        );
    }

    public static function add_reference($worker_id, $ref_name, $ref_address, $ref_phone, $type, $details) {

        DB::insert(
            "
                INSERT INTO personal_references (worker_id, ref_name, ref_address, ref_phone, type, details)
                VALUES ($worker_id, '$ref_name', '$ref_address', '$ref_phone', '$type', '$details')
            "
        );
    }

    public static function get_references($worker_id) {

        return DB::select(
            "
                SELECT ref_name, ref_address, ref_phone, type, details
                FROM personal_references
                WHERE worker_id=$worker_id
            "
        );
    }

    public static function add_relative($worker_id, $rel_name, $relationship, $birthdate) {

        DB::insert(
            "
                INSERT INTO relatives (worker_id, rel_name, relationship, birthdate)
                VALUES ($worker_id, '$rel_name', '$relationship', '$birthdate')
            "
        );
    }

    public static function get_relatives($worker_id) {

        return DB::select(
            "
                SELECT rel_name, relationship, birthdate
                FROM relatives
                WHERE worker_id=$worker_id
            "
        );
    }

    public static function get_contract($contract_id) {

        return DB::select(
            "
                SELECT
                    contracts.contract_id,
                    user_data.document_type, user_data.document_number, user_data.names, user_data.surnames,
                    contracts.risk_score, contracts.eps, contracts.arl, contracts.afp,
                    contracts.start_date, contracts.end_date,
                    contracts.wage, contracts.overtime_type_id,
                    departments.department_id, departments.department_name, contracts.position_name,
                    contract_types.contract_type_id, contract_types.contract_type
                FROM
                    contracts
                LEFT JOIN user_data ON user_data.user_data_id=contracts.worker_id
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN contract_types ON contract_types.contract_type_id=contracts.contract_type_id
                WHERE contracts.contract_id=$contract_id
            "
        );
    }

    public static function get_contracts($filter=null) {

        $where = "1";
        $order = "user_data.surnames ASC, user_data.names ASC";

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
            if (isset($filter['worker']) && $filter['worker']!=='') {
                $where .= " AND contracts.worker_id=".$filter['worker']."";
            }
        }

        return DB::select(
            "
                SELECT
                    contracts.contract_id,
                    user_data.document_type, user_data.document_number, user_data.names, user_data.surnames,
                    contracts.risk_score, contracts.eps, contracts.arl, contracts.afp,
                    contracts.start_date, contracts.end_date,
                    contracts.wage, contracts.overtime_type_id,
                    departments.department_name, contracts.position_name,
                    contract_types.contract_type_id, contract_types.contract_type
                FROM
                    contracts
                LEFT JOIN user_data ON user_data.user_data_id=contracts.worker_id
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN contract_types ON contract_types.contract_type_id=contracts.contract_type_id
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
        DB::log_query();
    }

    public static function get_observations($filter) {

        $where = "1";
        $order = "worker_observations.creation_date DESC";

        if ($filter!=null) {
            if (isset($filter['worker']) && $filter['worker']!=='') {
                $where .= " AND worker_observations.worker_id=".$filter['worker']."";
            }
        }
        return DB::select(
            "
                SELECT
                    worker_observations.observation, worker_observations.creation_date,
                    user_accounts.username
                FROM
                    worker_observations
                LEFT JOIN user_accounts ON user_accounts.user_id=worker_observations.created_by
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_departments($filter=null) {

        $where = "status=2";

        if ($filter!=null) {

            if (isset($filter['has_storage']) && $filter['has_storage']!==null) {
                $where .= " AND has_storage=".$filter['has_storage']."";
            }
        }

        return DB::select(
            "
                SELECT department_id, department_name
                FROM departments
                WHERE $where
                ORDER BY department_name
            "
        );
    }

    public static function get_overtime_types() {

        return DB::select(
            "
                SELECT overtime_type_id, overtime_type
                FROM overtime_types
                WHERE status=2
            "
        );
    }

    public static function get_worker($worker_id) {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.address, user_data.phone as phones, user_data.email,
                    departments.department_name, contracts.position_name,
                    overtime_types.overtime_type,
                    contract_types.contract_type_id, contract_types.contract_type,
                    contracts.eps, contracts.afp, contracts.risk_score
                FROM user_data
                LEFT JOIN contracts ON contracts.worker_id=user_data.user_data_id
                LEFT JOIN contract_types ON contract_types.contract_type_id=contracts.contract_type_id
                LEFT JOIN departments ON departments.department_id=contracts.department_id
                LEFT JOIN overtime_types ON overtime_types.overtime_type_id=contracts.overtime_type_id
                WHERE user_data.user_data_id=$worker_id
            "
        );
    }

    public static function get_workers($filter=null, $mode=null) {

        $where = "1";
        $order = "user_data.name";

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
                $where .= " AND contracts.position_name IN ('".implode("', '", $filter['position'])."')";
            }

            if (isset($filter['with_account']) && $filter['with_account']!==null) {
                $where .= " AND user_accounts.username IS NOT NULL";
            }

            if (isset($filter['employee']) && $filter['employee']!==null) {
                $where .= " AND user_data.is_employee=1";
            }

            if (isset($filter['client']) && $filter['client']!==null) {
                $where .= " AND user_data.is_client=1";
            }

            if (isset($filter['provider']) && $filter['provider']!==null) {
                $where .= " AND user_data.is_provider=1";
            }
        }

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
                    user_data.address, user_data.phone as phones, user_data.email,
                    departments.department_name, contracts.position_name,
                    contract_types.type_id, contract_types.contract_type,
                    contracts.eps, contracts.afp, contracts.arp, contracts.risk_level,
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
}
?>