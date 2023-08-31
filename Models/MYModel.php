<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class MYModel {

    public static function get_tasks() {

        return DB::select(
            "
            SELECT
            task_id,
            day,
            user_data.name,
            jobs.job_description,
            tasks.plant_id,
            plant.product_description AS plant_name,
            tasks.plant_from_id,
            plant_from.product_description AS plant_from,
            seccion,
            seccion_origen,
            lote,
            mesa,
            cantidad_unidades,
            cantidad_usada,
            precio_unidad,
            observations,
            calification
        FROM tasks
        LEFT JOIN user_data ON user_data.user_data_id=tasks.worker_id
        LEFT JOIN jobs ON jobs.job_id=tasks.job_id
        LEFT JOIN products AS plant ON plant.product_id=tasks.plant_id
        LEFT JOIN products AS plant_from ON plant_from.product_id=tasks.plant_from_id
        WHERE day >= '2023-06-27' 
        AND tasks.status <> 6

            "
        );
    }

    public static function get_workers() {

        return DB::select(
            "
                SELECT
                    user_data.user_data_id,
                    user_data.user_data_id AS worker_id,
                    user_data.document_type, user_data.document_number, user_data.name, user_data.photo,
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
                WHERE 1 AND user_data.status IN (2,3) AND user_data.is_employee=1
                GROUP BY user_data.user_data_id
                ORDER BY user_data.name
            "
        );
    }
}
?>
