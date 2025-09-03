<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

enum ProductMovementType: int {
    case INCOME = 1;
    case TRANSFER = 2;
    case OUTCOME = 3;
}

class LaboratoryModel {

    public static function add_product_section(
        int     $created_by,
        string  $source,
        string  $product_id,
        string  $section,
        float   $quantity,
        ?string $details
    ) {

        $product = DB::select(
            "
                SELECT product_id, section
                FROM product_sections
                WHERE product_id='$product_id' AND section='$section'
            "
        );

        $uuid = uniqid('RO');

        if ($product!=null && count($product)>0) {
            DB::update(
                "
                    UPDATE product_sections
                    SET quantity=quantity+($quantity), updated_by=$created_by, update_date=NOW()
                    WHERE product_id='$product_id' AND section='$section'
                "
            );

            if ($source=='ADD') {
                self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::INCOME->value,
                    date('Y-m-d'),
                    null,
                    $product_id,
                    $section,
                    $quantity,
                    0,
                    $details
                );
            }
        }
        else {
            DB::insert(
                "
                    INSERT INTO product_sections(
                        product_id,
                        section,
                        quantity,
                        details,
                        created_by,
                        creation_date,
                        status
                    )
                    VALUES (
                        '$product_id',
                        '".strtoupper($section)."',
                        $quantity,
                        '".htmlentities($details)."',
                        $created_by,
                        NOW(),
                        2
                    )
                "
            );

            if ($source=='ADD') {
                self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::INCOME->value,
                    date('Y-m-d'),
                    null,
                    $product_id,
                    $section,
                    $quantity,
                    0,
                    $details
                );
            }
        }
    }

    public static function add_product_transfer(
        int     $created_by,
        int     $movement_type,
        string  $movement_date,
        int     $worker_id,
        ?string $product_from_id,
        ?string $section_from,
        ?string $outcome,
        ?string $product_to_id,
        ?string $section_to,
        ?string  $income,
        string  $details=null
    ) {

        $uuid = uniqid('RO');
        $income = eval("return $income;");
        $outcome = eval("return $outcome;");

        switch ($movement_type) {
            case ProductMovementType::INCOME->value:
                $result = self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::INCOME->value,
                    $movement_date,
                    $worker_id,
                    $product_to_id,
                    strtoupper($section_to),
                    $income,
                    0,
                    $details
                );

                if ($result===true) {
                    self::add_product_section(
                        $created_by,
                        'TRANSFER',
                        $product_to_id,
                        strtoupper($section_to),
                        $income,
                        $details
                    );
                }
                break;

            case ProductMovementType::TRANSFER->value:
                $result = self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::INCOME->value,
                    $movement_date,
                    $worker_id,
                    $product_to_id,
                    strtoupper($section_to),
                    $income,
                    0,
                    $details
                );
                if ($result===true) {
                    self::add_product_section(
                        $created_by,
                        'TRANSFER',
                        $product_to_id,
                        strtoupper($section_to),
                        $income,
                        $details
                    );
                }

                $result = self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::OUTCOME->value,
                    $movement_date,
                    $worker_id,
                    $product_from_id,
                    strtoupper($section_from),
                    0,
                    $outcome,
                    $details
                );
                if ($result===true) {
                    self::add_product_section(
                        $created_by,
                        'TRANSFER',
                        $product_from_id,
                        strtoupper($section_from),
                        -$outcome,
                        $details
                    );
                }
                break;

            case ProductMovementType::OUTCOME->value:
                $result = self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::OUTCOME->value,
                    $movement_date,
                    $worker_id,
                    $product_from_id,
                    strtoupper($section_from),
                    0,
                    $outcome,
                    $details
                );
                if ($result===true) {
                    self::add_product_section(
                        $created_by,
                        'TRANSFER',
                        $product_from_id,
                        strtoupper($section_from),
                        -$outcome,
                        $details
                    );
                }
                break;
        }
    }

    private static function add_product_movement(
        int         $created_by,
        string      $uuid,
        int         $movement_type,
        string      $movement_date,
        ?int        $worker_id,
        string      $product_id,
        string      $section,
        float       $income,
        float       $outcome,
        string      $details
    ) {

        return DB::insert(
            "
                INSERT INTO product_movements (
                    uuid,
                    movement_type,
                    movement_date,
                    worker_id,
                    product_id,
                    section,
                    income,
                    outcome,
                    details,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$uuid',
                    $movement_type,
                    '$movement_date',
                    ".($worker_id===null ? 'NULL' : $worker_id).",
                    '$product_id',
                    '".strtoupper($section)."',
                    $income,
                    $outcome,
                    '".htmlentities($details)."',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );
    }

    public static function add_laboratory_task(
        int     $created_by,
        string  $task_date,
        int     $worker_id,
        string  $product_id,
        float   $quantity_from,
        ?float  $quantity_mt,
        ?float  $quantity_rz,
        ?string $details
    ) {

        $uuid = uniqid('RO');

        $result = DB::insert(
            "
                INSERT INTO laboratory_tasks (
                    task_date,
                    worker_id,
                    product_id,
                    quantity_from,
                    quantity_mt,
                    quantity_rz,
                    details,
                    created_by,
                    creation_date,
                    status
                )
                VALUES (
                    '$task_date',
                    $worker_id,
                    '$product_id',
                    $quantity_from,
                    ".($quantity_mt===null ? 'NULL' : $quantity_mt).",
                    ".($quantity_rz===null ? 'NULL' : $quantity_rz).",
                    '".htmlentities($details)."',
                    $created_by,
                    NOW(),
                    2
                )
            "
        );

        if ($result===true) {
            //SALIDA DEL MATERIAL ORIGINAL
            $result = self::add_product_movement(
                $created_by,
                $uuid,
                ProductMovementType::OUTCOME->value,
                $task_date,
                $worker_id,
                $product_id,
                'MT',
                0,
                $quantity_from,
                $details
            );
            if ($result===true) {
                self::add_product_section(
                    $created_by,
                    'TRANSFER',
                    $product_id,
                    'MT',
                    -$quantity_from,
                    $details
                );
            }

            //INGRESO DEL MATERIAL RESTANTE EN MULTIPLICACION
            if ($quantity_mt && $quantity_mt>0) {
                $result = self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::INCOME->value,
                    $task_date,
                    $worker_id,
                    $product_id,
                    'MT',
                    $quantity_mt,
                    0,
                    $details
                );
                if ($result===true) {
                    self::add_product_section(
                        $created_by,
                        'TRANSFER',
                        $product_id,
                        'MT',
                        $quantity_mt,
                        $details
                    );
                }
            }

            //INGRESO DEL MATERIAL PARA ENRAIZAMIENTO
            if ($quantity_rz && $quantity_rz>0) {
                $result = self::add_product_movement(
                    $created_by,
                    $uuid,
                    ProductMovementType::INCOME->value,
                    $task_date,
                    $worker_id,
                    $product_id,
                    'RZ',
                    $quantity_rz,
                    0,
                    $details
                );
                if ($result===true) {
                    self::add_product_section(
                        $created_by,
                        'TRANSFER',
                        $product_id,
                        'RZ',
                        $quantity_rz,
                        $details
                    );
                }
            }
        }
    }

    public static function edit_product_section($updated_by, $product_id, $section, $old_quantity, $quantity, $details) {

        $result = DB::update(
            "
                UPDATE product_sections
                SET
                    quantity=$quantity,
                    details='".htmlentities($details)."',
                    updated_by=$updated_by,
                    update_date=NOW()
                WHERE product_id='$product_id' AND section='$section'
            "
        );

        $quantity = $quantity - $old_quantity;

        if ($result===true && $quantity!=0) {
            return self::add_product_movement(
                $updated_by,
                uniqid('RO'),
                ($quantity>0 ? ProductMovementType::INCOME->value : ProductMovementType::OUTCOME->value),
                date('Y-m-d'),
                null,
                $product_id,
                strtoupper($section),
                $quantity>0 ? abs($quantity) : 0,
                $quantity>0 ? 0 : abs($quantity),
                $details
            );
        }
    }

    public static function enable_product($product_id, $section) {

        DB::update(
            "
                UPDATE product_sections
                SET status=2
                WHERE product_id='$product_id' AND section='$section'
            "
        );
    }

    public static function disable_product($product_id, $section) {
        DB::update(
            "
                UPDATE product_sections
                SET status=3
                WHERE product_id='$product_id' AND section='$section'
            "
        );
    }

    public static function delete_product_movement($role, $updated_by, $movement_id) {

        DB::transaction();
        $movement = DB::select(
            "
                SELECT product_id, section, NOW(), movement_type, income, outcome, (outcome-income) AS balance, creation_date
                FROM product_movements
                WHERE movement_id=$movement_id
            "
        );

        if (!in_array($role, ['devel', 'SP01'])) {
            if (strtotime($movement[0]['NOW()'])-strtotime($movement[0]['creation_date'])>300) {
                return false;
            }
        }

        $result = DB::update(
            "
                UPDATE product_movements
                SET updated_by=$updated_by, update_date=NOW(), status=1
                WHERE movement_id=$movement_id
            "
        );

        if ($result===true) {
            self::add_product_section(
                $updated_by,
                'TRANSFER',
                $movement[0]['product_id'],
                $movement[0]['section'],
                $movement[0]['balance'],
                null
            );
        }
        DB::commit();
    }

    public static function get_movement_types() {

        return [
            ['id'=>1, 'title'=>'Ingreso', 'default'=>true],
            ['id'=>2, 'title'=>'Traslado', 'default'=>false],
            ['id'=>3, 'title'=>'Salida', 'default'=>false],
        ];
    }

    public static function get_laboratory_tasks($filter=null) {

        $where = "laboratory_tasks.status=2";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "";
                    break;

                default:
                    $where .= "";
                    break;
            }

            if (isset($filter['task_date_ini']) && $filter['task_date_ini']!='') {
                $where .= " AND laboratory_tasks.task_date>='".$filter['task_date_ini']."'";
            }
            if (isset($filter['task_date_end']) && $filter['task_date_end']!='') {
                $where .= " AND laboratory_tasks.task_date<='".$filter['task_date_end']."'";
            }
            if (isset($filter['task_employee']) && $filter['task_employee']!='') {
                $where .= " AND UPPER(user_data.name) LIKE '%".strtoupper($filter['task_employee'])."%'";
            }
            if (isset($filter['task_product']) && $filter['task_product']!='') {
                $where .= " AND UPPER(products.product_description) LIKE '%".strtoupper($filter['task_product'])."%'";
            }
        }

        return DB::select(
            "
                SELECT
                    laboratory_tasks.task_id, laboratory_tasks.task_date,
                    user_data.name,
                    products.product_id, products.product_description, products.shortname, products.packing,
                    laboratory_tasks.quantity_from, laboratory_tasks.quantity_mt, laboratory_tasks.quantity_rz,
                    laboratory_tasks.details,
                    created.username AS created_by, laboratory_tasks.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM laboratory_tasks
                LEFT JOIN user_data ON user_data.user_data_id=laboratory_tasks.worker_id
                LEFT JOIN products ON products.product_id=laboratory_tasks.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=laboratory_tasks.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=laboratory_tasks.status
                WHERE $where
            "
        );
    }

    public static function get_product_movements($filter=null) {

        $where = "product_movements.status IN (2,3)";
        $order = (isset($filter['order']) ? $filter['order'] : "product_movements.creation_date DESC");

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'devel':
                    $where .= "";
                    break;

                default:
                    $where .= "";
                    break;
            }

            if (isset($filter['movement_type']) && $filter['movement_type']!='') {
                $where .= " AND product_movements.movement_type=".$filter['movement_type'];
            }
            if (isset($filter['movement_date_ini']) && $filter['movement_date_ini']!='') {
                $where .= " AND product_movements.movement_date>='".$filter['movement_date_ini']."'";
            }
            if (isset($filter['movement_date_end']) && $filter['movement_date_end']!='') {
                $where .= " AND product_movements.movement_date<='".$filter['movement_date_end']."'";
            }
            if (isset($filter['movement_product']) && $filter['movement_product']!='') {
                $where .= " AND (
                        products.product_id LIKE '%".$filter['movement_product']."%'
                        OR UPPER(products.product_description) LIKE '%".strtoupper($filter['movement_product'])."%'
                    )
                ";
            }
            if (isset($filter['movement_section']) && $filter['movement_section']!='') {
                $where .= " AND UPPER(product_movements.section) LIKE '%".strtoupper($filter['movement_section'])."%'";
            }
        }

        return DB::select(
            "
                SELECT
                    product_movements.movement_id, product_movements.movement_type, product_movements.movement_date,
                    products.product_id, products.product_description, products.shortname, products.packing,
                    product_movements.section, product_movements.income, product_movements.outcome, product_movements.details,
                    created.username AS created_by, product_movements.creation_date,
                    updated.username AS updated_by, product_movements.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM product_movements
                LEFT JOIN products ON products.product_id=product_movements.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=product_movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=product_movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=product_movements.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_movements($filter=null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order']) ? $filter['order'] : "product_movements.update_date DESC, product_movements.creation_date DESC, product_sections.update_date DESC, product_sections.creation_date DESC");

        return DB::select(
            "
                SELECT
                    product_movements.movement_id, product_movements.movement_type, product_movements.movement_date,
                    CASE
                        WHEN product_movements.movement_type=1 THEN 'Ingreso'
                        WHEN product_movements.movement_type=2 THEN 'Traslado'
                        WHEN product_movements.movement_type=3 THEN 'Salida'
                        ELSE ''
                    END AS type_description,
                    products.product_id, products.product_description, products.shortname, products.packing,
                    product_movements.section, product_movements.income, product_movements.outcome, product_movements.details,
                    created.username AS created_by, product_movements.creation_date,
                    updated.username AS updated_by, product_movements.update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM product_movements
                LEFT JOIN products ON products.product_id=product_movements.product_id
                LEFT JOIN product_sections ON
                    product_sections.product_id=product_movements.product_id AND
                    product_sections.section=product_movements.section
                LEFT JOIN user_accounts AS created ON created.user_id=product_movements.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=product_movements.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=product_movements.status
                WHERE $where
                ORDER BY $order
            "
        );
    }

    public static function get_product($product_id, $section) {

        $where = "product_sections.product_id='$product_id' AND product_sections.section='$section'";

        return DB::select(
            "
                SELECT
                    product_sections.section, product_sections.quantity, product_sections.details,
                    products.product_id, products.product_description, products.shortname, products.packing
                FROM product_sections
                LEFT JOIN products ON products.product_id=product_sections.product_id
                WHERE $where
            "
        );
    }

    public static function get_products($filter=null) {

        $where = self::get_filter_query($filter);
        $order = (isset($filter['order']) ? $filter['order'] : "product_movements.update_date DESC, product_movements.creation_date DESC, product_sections.update_date DESC, product_sections.creation_date DESC");
        $showall = (isset($filter['showall']) && $filter['showall']==true ? "HAVING COUNT(product_movements.movement_id)<=0" : "HAVING COUNT(product_movements.movement_id)>0");

        return DB::select(
            "
                SELECT
                    product_sections.section,
                    (
                        SELECT pm.details
                        FROM product_movements pm
                        WHERE pm.product_id=product_sections.product_id AND pm.section=product_sections.section
                        ORDER BY pm.movement_date DESC, pm.movement_id DESC
                        LIMIT 1
                    ) AS details,
                    product_sections.quantity,
                    SUM(product_movements.income) AS income,
                    SUM(product_movements.outcome) AS outcome,
                    SUM(product_movements.income-product_movements.outcome) AS quantity,
                    products.product_id, products.product_description, products.shortname, products.packing,
                    created.username AS created_by, product_sections.creation_date,
                    IFNULL(updated.username, created.username) AS updated_by,
                    IFNULL(product_sections.update_date, product_sections.creation_date) AS update_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM product_sections
                LEFT JOIN product_movements ON
                    product_movements.product_id=product_sections.product_id AND
                    product_movements.section=product_sections.section AND
                    product_movements.status IN (2,3)
                LEFT JOIN products ON products.product_id=product_sections.product_id
                LEFT JOIN user_accounts AS created ON created.user_id=product_sections.created_by
                LEFT JOIN user_accounts AS updated ON updated.user_id=product_sections.updated_by
                LEFT JOIN status_descriptions ON status_descriptions.status=product_sections.status
                WHERE $where
                GROUP BY product_sections.product_id, product_sections.section
                $showall
                ORDER BY $order
            "
        );
    }

    public static function get_section_total($filter): int {

        $where = self::get_filter_query($filter);
        $showall = (isset($filter['showall']) && $filter['showall']==true ? "HAVING COUNT(product_movements.movement_id)<=0" : "HAVING COUNT(product_movements.movement_id)>0");

        $result = DB::select(
            "
                SELECT
                    SUM(product_movements.income-product_movements.outcome) AS total
                FROM product_movements
                LEFT JOIN product_sections ON
                    product_sections.product_id=product_movements.product_id AND
                    product_sections.section=product_movements.section
                LEFT JOIN products ON products.product_id=product_sections.product_id
                WHERE $where
                $showall
            "
        );

        return $result[0]['total'] ?? 0;
    }

    public static function get_movement_total($filter): array {

        $where = self::get_filter_query($filter);

        $result = DB::select(
            "
                SELECT
                    SUM(product_movements.income) AS income, SUM(product_movements.outcome) AS outcome
                FROM product_movements
                LEFT JOIN product_sections ON
                    product_sections.product_id=product_movements.product_id AND
                    product_sections.section=product_movements.section
                LEFT JOIN products ON products.product_id=product_sections.product_id
                WHERE $where
            "
        );

        return $result[0] ?? ['income' => 0, 'outcome' => 0];
    }

    public static function get_filter_query($filter) {

        $where = "1";

        if ($filter!=null) {
            switch ($filter['user_role']) {
                /*case 'product':
                    $where .= "
                        AND product_accounts.product_data_id=".$filter['product_id']."
                    ";
                break;*/
            }

            if (isset($filter['date_ini']) && $filter['date_ini']!='') {
                $where .= " AND product_movements.movement_date>='".$filter['date_ini']."'";
            }

            if (isset($filter['date_end']) && $filter['date_end']!='') {
                $where .= " AND product_movements.movement_date<='".$filter['date_end']."'";
            }

            if (isset($filter['keyword']) && $filter['keyword'] != '') {
                $where .= "
                    AND (
                        products.product_id LIKE '%".strtoupper($filter['keyword'])."%'
                        OR
                        LOWER(products.product_description) LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }

            if (isset($filter['section_product']) && $filter['section_product'] != '') {
                $where .= "
                    AND (
                        products.product_id LIKE '%".strtoupper($filter['section_product'])."%'
                        OR
                        UPPER(products.product_description) LIKE '%".strtoupper($filter['section_product'])."%'
                    )
                ";
            }

            if (isset($filter['section']) && is_string($filter['section']) && $filter['section']!='') {
                $where .= " AND UPPER(product_movements.section)='".strtoupper($filter['section'])."'";
            }

            if (isset($filter['section_section']) && is_string($filter['section_section']) && $filter['section_section']!='') {
                $where .= " AND UPPER(product_movements.section)='".strtoupper($filter['section_section'])."'";
            }

            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND product_movements.status IN (".implode(',', $filter['status']).")";
            }
        }

        return $where;
    }

    public static function get_status($filter=null) {

        $where = self::get_filter_query($filter);

        return DB::select(
            "
                SELECT
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title,
                    COUNT(DISTINCT(products.product_id)) AS quantity
                FROM product_sections
                LEFT JOIN products ON products.product_id=product_sections.product_id
                LEFT JOIN status_descriptions ON status_descriptions.status=product_sections.status
                WHERE $where
                GROUP BY products.status
            "
        );
    }

    public static function get_default_filter($path, $filter, $session) {

        $filter['showall']  = isset($session[$path]['filter']['showall'])   ? $session[$path]['filter']['showall']  : false;
        $filter['date_ini'] = isset($session[$path]['filter']['date_ini'])  ? $session[$path]['filter']['date_ini'] : '';
        $filter['date_end'] = isset($session[$path]['filter']['date_end'])  ? $session[$path]['filter']['date_end'] : '';
        $filter['keyword']  = isset($session[$path]['filter']['keyword'])   ? $session[$path]['filter']['keyword']  : '';
        $filter['section']  = isset($session[$path]['filter']['section'])   ? $session[$path]['filter']['section']  : '';
        $filter['status']   = isset($session[$path]['filter']['status'])    ? $session[$path]['filter']['status']   : [2, 3];

        $filter['view'] = isset($session[$path]['filter']['view']) ? $session[$path]['filter']['view'] : 'products';

        return $filter;
    }
}
?>