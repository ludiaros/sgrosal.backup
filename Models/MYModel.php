<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class MYModel {

    public static function get_tasks() {
        return DB::select(
            "
                SELECT
                    tasks.task_id,
                    tasks.day,
                    user_data.name,
                    jobs.job_description,
                    tasks.plant_id,
                    plant.product_description AS plant_name,
                    tasks.plant_from_id,
                    plant_from.product_description AS plant_from,
                    tasks.seccion,
                    tasks.seccion_origen,
                    tasks.lote,
                    tasks.mesa,
                    tasks.cantidad_unidades,
                    tasks.cantidad_usada,
                    tasks.precio_unidad,
                    tasks.observations,
                    tasks.calification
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

    public static function get_goals_products() {
        return DB::select(
            "
                SELECT
                    sales_goals_products.sales_goals_id,
                    sales_goals_products.product_id,
                    sales_goals_products.min_stock,
                    sales_goals_products.max_stock,
                    sales_goals_products.goal,
                    sales_goals.salesman_id,
                    sales_goals.warehouse_id
                FROM sales_goals_products
                LEFT JOIN sales_goals ON sales_goals.sales_goals_id=sales_goals_products.sales_goals_id
            "
        );
    }

    public static function get_tareas() {
        return DB::select(
            "
                SELECT
                    assigned_tasks.task_id, assigned_tasks.meeting_id,
                    assigned_tasks.start_date, assigned_tasks.estimated_time, assigned_tasks.units,
                    assigned_tasks.task_description, assigned_tasks.observations,
                    assigned_tasks.score, assigned_tasks.priority,
                    task_types.type_id, task_types.type_description,
                    user_data.user_data_id, user_data.document_type, user_data.document_number, user_data.name,
                    departments.department_id, departments.department_name,
                    user_accounts.username AS created_by, assigned_tasks.creation_date,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM
                    assigned_tasks
                LEFT JOIN task_types ON task_types.type_id=assigned_tasks.type_id
                LEFT JOIN user_data ON user_data.user_data_id=assigned_tasks.assigned_to
                LEFT JOIN departments ON departments.department_id=assigned_tasks.department_id
                LEFT JOIN user_accounts ON user_accounts.user_id=assigned_tasks.created_by
                LEFT JOIN status_descriptions ON status_descriptions.status=assigned_tasks.status
            "
        );
    }

    public static function get_payrolls($year="", $month="") {

        include_once("Payroll.php");

        $where = 1;

        if ($year!="") {
            $where .= " AND YEAR(date_end)=$year";
        }

        if ($month!="") {
            $where .= " AND MONTH(date_end)=$month";
        }
        $payrolls = DB::select(
            "
                SELECT payroll_id
                FROM payroll
                WHERE $where
            "
        );
        $payroll_ids = array_column($payrolls??[], 'payroll_id');
        $order="payroll_resume.payroll_id DESC, user_data.name";

        return PayrollModel::get_payroll_resume($payroll_ids, $order);
    }
}
?>
