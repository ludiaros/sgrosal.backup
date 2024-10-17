<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

class DashboardModel {

    public static function set_route_order($client_id, $zone_id, $subzone, $route_order) {
        DB::update(
            "
                UPDATE clients
                SET subzone='$subzone', route_order='$route_order'
                WHERE client_id=$client_id AND zone_id=$zone_id
            "
        );
    }

    public static function get_client($id) {

        return DB::select(
            "
                SELECT
                    clients.clients_id,
                    clients.document_type, clients.document_number, clients.name, clients.photo,
                    clients.phones, clients.email,
                    client_accounts.client_id, client_accounts.clientname,
                    roles.role_description, roles.role_icon
                FROM clients
                LEFT JOIN client_accounts ON client_accounts.clients_id=clients.clients_id
                LEFT JOIN roles ON roles.role_id=client_accounts.role_id
                WHERE clients.clients_id=$id
            "
        );
    }

    public static function pg_client_debt() {

        $clients = [];

        $schemas = [
            ['server'=>'ROSAL', 'schema'=>'manager_rosal', 'ccosto'=>'RO'],
            ['server'=>'ROSAL', 'schema'=>'mng_agricola', 'ccosto'=>'AG'],
            ['server'=>'SJYBT', 'schema'=>'manager_sanjoaquin', 'ccosto'=>'SJ'],
            ['server'=>'JAZMIN', 'schema'=>'mng_jazmin_1', 'ccosto'=>'JZ'],
            ['server'=>'SISANT', 'schema'=>'mng_jazmin_1', 'ccosto'=>'SA']
        ];

        foreach ($schemas as $s) {

            $server = $s['server'];
            $schema = $s['schema'];
            $ccosto = $s['ccosto'];

            $debts = PG::query(
                "
                    SELECT
                        TRIM(vincedula) AS vincedula, vinnombre,
                        SUM(mcnvaldebi) AS debi, SUM(mcnvalcred) AS cred,
                        SUM(mcnvaldebi)-SUM(mcnvalcred) AS balance
                    FROM $schema.mngmcn
                    LEFT JOIN $schema.vinculado ON vincedula=mcnvincula
                    WHERE mcncuenta='13050501'
                    GROUP BY 1,2
                    HAVING SUM(mcnvaldebi)-SUM(mcnvalcred)>0
                    ORDER BY vinnombre
                ",
                $server
            );

            foreach ($debts as $debt) {
                $clients[$debt['vincedula']]['cedula'] = $debt['vincedula'];
                $clients[$debt['vincedula']]['nombre'] = $debt['vinnombre'];
                $clients[$debt['vincedula']]['debts'][$ccosto]['debi'] = $debt['debi'];
                $clients[$debt['vincedula']]['debts'][$ccosto]['cred'] = $debt['cred'];
                $clients[$debt['vincedula']]['debts'][$ccosto]['balance'] = $debt['balance'];
            }
        }

        return $clients;
    }

    public static function get_zones() {

        return DB::select(
            "
                SELECT zones.zone_id, zones.zone_name
                FROM zones
            "
        );
    }

    public static function get_clients($filter=null, $where="1", $order_by='zones.zone_name ASC, clients.route_order*1 ASC') {

        if ($filter!=null) {
            switch ($filter['user_role']) {
                case 'VD01':
                    $where .= "
                        AND zones.salesman=".$filter['user_id']."
                    ";
                break;
            }

            if (isset($filter['keyword']) && $filter['keyword']!=='') {
                $where .= "
                    AND (
                        LOWER(clients.client_name) LIKE '%".strtolower($filter['keyword'])."%'
                        OR
                        clients.client_id LIKE '%".strtolower($filter['keyword'])."%'
                    )
                ";
            }
            if (isset($filter['zone']) && $filter['zone']!=='') {
                $where .= "
                    AND (
                        LOWER(zones.zone_name) LIKE '%".strtolower($filter['zone'])."%'
                        OR
                        zones.zone_id='".$filter['zone']."'
                    )
                ";
            }
            if (isset($filter['status']) && $filter['status']!=null) {
                $where .= " AND clients.status IN (".implode(',', $filter['status']).")";
            }
            if (isset($filter['referral_date']) && $filter['referral_date']!=null) {
                $where .= "
                    AND clients.client_id IN (
                        SELECT DISTINCT(referrals.client_id)
                        FROM referrals
                        WHERE referral_date='".$filter['referral_date']."'
                    )
                ";
            }
        }

        return DB::select(
            "
                SELECT
                    clients.client_id,
                    IFNULL(user_data.name, clients.client_name) AS client_name,
                    user_data.address, user_data.phone,
                    zones.zone_id, zones.zone_name,
                    clients.subzone, clients.route_order,
                    status_descriptions.status, status_descriptions.icon, status_descriptions.class, status_descriptions.title
                FROM clients
                LEFT JOIN zones ON zones.zone_id=clients.zone_id
                LEFT JOIN user_data ON user_data.document_number=clients.client_id
                LEFT JOIN status_descriptions ON clients.status=status_descriptions.status
                WHERE $where
                ORDER BY $order_by
            "
        );
    }
}
?>
