<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class PGModel {

    public static function get_sales_by_month() {

        return PG::multi_query(
            [
                "
                    CREATE EXTENSION IF NOT EXISTS tablefunc
                ",
                "
                    SELECT * FROM crosstab(
                        'SELECT
                            TRIM(procodigo) AS procodigo,
                            TRIM(pronombre) AS pronombre,
                            TRIM(prolinea) AS prolinea,
                            TRIM(mcnbodega) AS mcnbodega,
                            DATE_TRUNC(''month'', mcnfecha) AS mes,
                            SUM(mcncantid)::INTEGER
                        FROM manager_rosal.mngmcn
                        LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
                        WHERE
                        mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                        mcnfecha<=DATE(NOW()) AND
                        mcnproduct <>''.'' AND
                        mcncuenta between ''14'' AND ''1499999'' AND
                        (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ'')
                        GROUP BY procodigo, pronombre, prolinea, mcnbodega, DATE_TRUNC(''month'', mcnfecha)
                        ORDER BY pronombre',
                        'SELECT DISTINCT(DATE_TRUNC(''month'', mcnfecha)) AS mes
                        FROM manager_rosal.mngmcn
                        LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
                        WHERE
                        mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                        mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                        mcnproduct <>''.'' AND
                        mcncuenta between ''14'' AND ''1499999'' AND
                        (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ'')
                        ORDER BY DATE_TRUNC(''month'', mcnfecha)'
                    ) AS ventas (
                        procodigo VARCHAR(15),
                        pronombre VARCHAR(60),
                        prolinea VARCHAR(12),
                        mcnbodega VARCHAR(12),
                        M1 INTEGER,
                        M2 INTEGER,
                        M3 INTEGER,
                        M4 INTEGER,
                        M5 INTEGER,
                        M6 INTEGER
                    );
                "
            ]
        );
    }

    /*public static function get_personal() {

        return PG::query(
            "
                SELECT nemcedula, afasas
                FROm nmempleado
                WHERE
            "
        );
    }*/
}
?>
