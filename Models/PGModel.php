<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class PGModel {

    public static function get_sistema_compras_Rosal() {

        return PG::multi_query(
            [
                "
                    CREATE EXTENSION IF NOT EXISTS tablefunc
                ",
                "
                    SELECT * FROM crosstab(
                        'SELECT
                            CONCAT(
                                TRIM(procodigo), ''|'',
                                TRIM(pronombre), ''|'',
                                TRIM(prolinea), ''|'',
                                TRIM(linnombre), ''|'',
                                TRIM(mcnbodega)
                            ) AS prod,
                            (CASE
                            WHEN mcnbodega= ''RO04'' THEN 0
                            WHEN mcnbodega= ''RO03'' THEN 0
                            ELSE pbdexiste END)::INTEGER as pbdexiste,
                            DATE_TRUNC(''month'', mcnfecha) AS mes,
                            SUM(mcncantid)::INTEGER
                        FROM manager_rosal.mngmcn
                        LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
                        LEFT JOIN manager_rosal.linea on lincodigo = prolinea
                        LEFT JOIN manager_rosal.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ'' OR mcntipodoc = ''AJRO'')

                        GROUP BY procodigo, pronombre, prolinea, linnombre, mcnbodega, pbdexiste, DATE_TRUNC(''month'', mcnfecha)
                        ORDER BY procodigo||pronombre||prolinea||linnombre||mcnbodega',
                        'SELECT DISTINCT(DATE_TRUNC(''month'', mcnfecha)) AS mes
                        FROM manager_rosal.mngmcn
                        LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ''OR mcntipodoc = ''AJRO'')
                        ORDER BY DATE_TRUNC(''month'', mcnfecha)'
                    ) AS ventas (
                        prod TEXT,
                        pbdexiste INTEGER,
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
    public static function get_sistema_compras_SJ() {

        return PG::multi_query(
            [
                "
                    CREATE EXTENSION IF NOT EXISTS tablefunc
                ",
                "
                    SELECT * FROM crosstab(
                        'SELECT
                            CONCAT(
                                TRIM(procodigo), ''|'',
                                TRIM(pronombre), ''|'',
                                TRIM(prolinea), ''|'',
                                TRIM(linnombre), ''|'',
                                TRIM(mcnbodega)
                            ) AS prod,
                            (CASE
                            WHEN mcnbodega= ''RO04'' THEN 0
                            WHEN mcnbodega= ''RO03'' THEN 0
                            ELSE pbdexiste END)::INTEGER as pbdexiste,
                            DATE_TRUNC(''month'', mcnfecha) AS mes,
                            SUM(mcncantid)::INTEGER
                        FROM manager_sanjoaquin.mngmcn
                        LEFT JOIN manager_sanjoaquin.producto ON producto.procodigo=mngmcn.mcnproduct
                        LEFT JOIN manager_sanjoaquin.linea on lincodigo = prolinea
                        LEFT JOIN manager_sanjoaquin.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ'' OR mcntipodoc = ''AJRO'')

                        GROUP BY procodigo, pronombre, prolinea, linnombre, mcnbodega, pbdexiste, DATE_TRUNC(''month'', mcnfecha)
                        ORDER BY procodigo||pronombre||prolinea||linnombre||mcnbodega',
                        'SELECT DISTINCT(DATE_TRUNC(''month'', mcnfecha)) AS mes
                        FROM manager_sanjoaquin.mngmcn
                        LEFT JOIN manager_sanjoaquin.producto ON producto.procodigo=mngmcn.mcnproduct
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ''OR mcntipodoc = ''AJRO'')
                        ORDER BY DATE_TRUNC(''month'', mcnfecha)'
                    ) AS ventas (
                        prod TEXT,
                        pbdexiste INTEGER,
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

    public static function get_sistema_compras_JA() {

        return PG::multi_query(
            [
                "
                    CREATE EXTENSION IF NOT EXISTS tablefunc
                ",
                "
                    SELECT * FROM crosstab(
                        'SELECT
                            CONCAT(
                                TRIM(procodigo), ''|'',
                                TRIM(pronombre), ''|'',
                                TRIM(prolinea), ''|'',
                                TRIM(linnombre), ''|'',
                                TRIM(mcnbodega)
                            ) AS prod,
                            (CASE
                            WHEN mcnbodega= ''RO04'' THEN 0
                            WHEN mcnbodega= ''RO03'' THEN 0
                            ELSE pbdexiste END)::INTEGER as pbdexiste,
                            DATE_TRUNC(''month'', mcnfecha) AS mes,
                            SUM(mcncantid)::INTEGER
                        FROM mng_jazmin_1.mngmcn
                        LEFT JOIN mng_jazmin_1.producto ON producto.procodigo=mngmcn.mcnproduct
                        LEFT JOIN mng_jazmin_1.linea on lincodigo = prolinea
                        LEFT JOIN mng_jazmin_1.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ'' OR mcntipodoc = ''AJRO'')

                        GROUP BY procodigo, pronombre, prolinea, linnombre, mcnbodega, pbdexiste, DATE_TRUNC(''month'', mcnfecha)
                        ORDER BY procodigo||pronombre||prolinea||linnombre||mcnbodega',
                        'SELECT DISTINCT(DATE_TRUNC(''month'', mcnfecha)) AS mes
                        FROM mng_jazmin_1.mngmcn
                        LEFT JOIN mng_jazmin_1.producto ON producto.procodigo=mngmcn.mcnproduct
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ''OR mcntipodoc = ''AJRO'')
                        ORDER BY DATE_TRUNC(''month'', mcnfecha)'
                    ) AS ventas (
                        prod TEXT,
                        pbdexiste INTEGER,
                        M1 INTEGER,
                        M2 INTEGER,
                        M3 INTEGER,
                        M4 INTEGER,
                        M5 INTEGER,
                        M6 INTEGER
                    );
                "
            ],
            'JAZMIN'
        );
    }

    public static function get_sistema_compras_AR() {

        return PG::multi_query(
            [
                "
                    CREATE EXTENSION IF NOT EXISTS tablefunc
                ",
                "
                    SELECT * FROM crosstab(
                        'SELECT
                            CONCAT(
                                TRIM(procodigo), ''|'',
                                TRIM(pronombre), ''|'',
                                TRIM(prolinea), ''|'',
                                TRIM(linnombre), ''|'',
                                TRIM(mcnbodega)
                            ) AS prod,
                            (CASE
                            WHEN mcnbodega= ''RO04'' THEN 0
                            WHEN mcnbodega= ''RO03'' THEN 0
                            ELSE pbdexiste END)::INTEGER as pbdexiste,
                            DATE_TRUNC(''month'', mcnfecha) AS mes,
                            SUM(mcncantid)::INTEGER
                        FROM mng_agricola.mngmcn
                        LEFT JOIN mng_agricola.producto ON producto.procodigo=mngmcn.mcnproduct
                        LEFT JOIN mng_agricola.linea on lincodigo = prolinea
                        LEFT JOIN mng_agricola.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ'' OR mcntipodoc = ''AJRO'')

                        GROUP BY procodigo, pronombre, prolinea, linnombre, mcnbodega, pbdexiste, DATE_TRUNC(''month'', mcnfecha)
                        ORDER BY procodigo||pronombre||prolinea||linnombre||mcnbodega',
                        'SELECT DISTINCT(DATE_TRUNC(''month'', mcnfecha)) AS mes
                        FROM mng_agricola.mngmcn
                        LEFT JOIN mng_agricola.producto ON producto.procodigo=mngmcn.mcnproduct
                        WHERE
                            mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                            mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                            mcnproduct <>''.'' AND
                            mcncuenta between ''14'' AND ''1499999'' AND
                            (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ''OR mcntipodoc = ''AJRO'')
                        ORDER BY DATE_TRUNC(''month'', mcnfecha)'
                    ) AS ventas (
                        prod TEXT,
                        pbdexiste INTEGER,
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
    public static function get_ventas_agrupadas($arg) {

        return PG::query(
            "
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes, 
            to_char(docfecha, 'month') AS MES,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'ROSAL' END) as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    to_char(docfecha,'month')||cconombre as ADP_COOR,
                    sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    ELSE mcnparci_o
                  END) as VALOR
            FROM manager_ROSAL.mngmcn
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.vendedor  on docvende  = vencodigo 
                    LEFT JOIN manager_ROSAL.mngcco    on docccosto = ccocodigo
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31'
                    AND frpcodigo NOT IN ('02')
                    AND docestado='c'
                    AND mcnvincula NOT IN ('900367275','901352762')
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES,
            mcncobra as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    (CASE
                    WHEN cobcedula ='6446481' THEN 'ZONA SUR'
                    WHEN cobcedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN cobcedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN cobcedula ='1112101151' THEN 'REDES'
                    WHEN cobcedula ='11007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'ROSAL' END) as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    to_char(docfecha,'month')||cconombre as ADP_COOR,
                    mngmcn.mcnvalcred AS VALOR
            
            FROM  manager_ROSAL.mngmcn 
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31' 
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND frpcodigo NOT IN ('02')
                    AND mcnvincula NOT IN ('900367275','901352762')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            to_char(docfecha,'month')||cconombre as ADP_COOR,
            sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    ELSE mcnparci_o
                  END) as VALOR
            FROM manager_sanjoaquin.mngmcn
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.vendedor  on docvende  = vencodigo 
                    LEFT JOIN manager_sanjoaquin.mngcco    on docccosto = ccocodigo
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31'
                    AND frpcodigo NOT IN ('02')
                    AND docestado='c'
                    
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
    
            UNION 
    
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            to_char(docfecha,'month')||cconombre as ADP_COOR,
            mngmcn.mcnvalcred AS VALOR
    
            FROM  manager_sanjoaquin.mngmcn 
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31' 
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND frpcodigo NOT IN ('02')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            to_char(docfecha,'month')||cconombre as ADP_COOR,
            sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    ELSE mcnparci_o
                  END) as VALOR
            FROM mng_agricola.mngmcn
                    LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                    LEFT JOIN mng_agricola.vendedor  on docvende  = vencodigo 
                    LEFT JOIN mng_agricola.mngcco    on docccosto = ccocodigo
                    LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31'
                    AND docestado='c'
                    AND ccocodigo NOT IN ('AR')
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
                    EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                    to_char(docfecha, 'month') AS MES,
                    docvende as cod_ven,
                    frpcodigo as codfp,
                    CASE 
                    WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
                    ELSE 'VENTAS' END as FORMA_PAGO, 
                    vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    to_char(docfecha,'month')||cconombre as ADP_COOR,
                    mngmcn.mcnvalcred AS VALOR
            
            FROM  mng_agricola.mngmcn 
                    LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                    LEFT JOIN mng_agricola.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN mng_agricola.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN mng_agricola.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31'
                    AND ccocodigo NOT IN ('AR')
                    AND frpcodigo NOT IN ('02')
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
            UNION

            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN mcncuenta = '136530' THEN 'FALTANTES'
            WHEN mcncuenta = '429553' THEN 'SOBRANTES'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    CASE
                    WHEN docempresa = '101' THEN 'ROSAL'
                    WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                    WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                    WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
                    END AS VIVERO,
                    doctipo||to_char(docfecha, 'month') as TIPO,
                    to_char(docfecha,'month')||cconombre as ADP_COOR,
                    CASE 
                    WHEN mcnvaldebi <> 0 THEN mcnvaldebi 
                    ELSE mcnvalcred *-1
                    END AS VALOR
                    FROM  manager_ROSAL.mngmcn 
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
                WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31' 
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                SELECT 
                EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                to_char(docfecha, 'month') AS MES,
                docvende as cod_ven,
                frpcodigo as codfp,
                CASE 
                WHEN mcncuenta = '136530' THEN 'FALTANTES'
                WHEN mcncuenta = '429553' THEN 'SOBRANTES'
                ELSE 'VENTAS' END as FORMA_PAGO, 
                vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    CASE
                    WHEN docempresa = '101' THEN 'ROSAL'
                    WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                    WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                    WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
                    END AS VIVERO,
                    doctipo||to_char(docfecha, 'month') as TIPO,
                    to_char(docfecha,'month')||cconombre as ADP_COOR,
                    CASE 
                    WHEN mcnvaldebi <> 0 THEN mcnvaldebi *-1
                    ELSE mcnvalcred 
                    END AS VALOR
                    FROM  manager_sanjoaquin.mngmcn 
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
                WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31'
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                SELECT 
                EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                to_char(docfecha, 'month') AS MES,
                docvende as cod_ven,
                frpcodigo as codfp,
                CASE 
                WHEN mcncuenta = '136530' THEN 'FALTANTES'
                WHEN mcncuenta = '429553' THEN 'SOBRANTES'
                ELSE 'VENTAS' END as FORMA_PAGO, 
                vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    CASE
                    WHEN docempresa = '101' THEN 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.'
                    WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                    WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                    WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
                    END AS VIVERO,
                    doctipo||to_char(docfecha, 'month') as TIPO,
                    to_char(docfecha,'month')||cconombre as ADP_COOR,
                    CASE 
                    WHEN mcnvaldebi <> 0 THEN mcnvaldebi *-1
                    ELSE mcnvalcred 
                    END AS VALOR
                    FROM  manager_sanjoaquin.mngmcn 
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
                WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31'
                    AND (mcncuenta ='136530' or mcncuenta = '429553')
            
            UNION

                    SELECT 
                        EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                        to_char(docfecha, 'month') AS MES,
                        docvende as cod_ven,
                        frpcodigo as codfp,
                        CASE 
                        WHEN mcncuenta = '136530' THEN 'FALTANTES'
                        WHEN mcncuenta = '429553' THEN 'SOBRANTES'
                        ELSE 'VENTAS' END as FORMA_PAGO, 
                        vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                        
                        CASE
                        WHEN docempresa = '101' THEN 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.'
                        WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                        WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                        WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
                        END AS VIVERO,
                        doctipo||to_char(docfecha, 'month') as TIPO,
                        to_char(docfecha,'month')||cconombre as ADP_COOR,
                        CASE 
                        WHEN mcnvaldebi <> 0 THEN mcnvaldebi *-1
                        ELSE mcnvalcred 
                        END AS VALOR
                        FROM  mng_agricola.mngmcn 
                        LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                        LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                        LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                        LEFT JOIN mng_agricola.VENDEDOR 	ON docvende = VENCODIGO
                        LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                        LEFT JOIN mng_agricola.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                        LEFT JOIN mng_agricola.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
                    WHERE MCNFECHA BETWEEN '2021-01-01' AND '2022-12-31'
                        AND (mcncuenta ='136530' or mcncuenta = '429553')

                        ORDER BY fecha, num_mes


            "
        );
    }
    public static function get_ventas_agrupadas_2023($arg) {

        return PG::query(
            "
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes, 
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'ROSAL' END) as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    ELSE mcnparci_o
                  END) as VALOR
            FROM manager_ROSAL.mngmcn
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.vendedor  on docvende  = vencodigo 
                    LEFT JOIN manager_ROSAL.mngcco    on docccosto = ccocodigo
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
            WHERE MCNFECHA >='2023-01-01'
                    AND frpcodigo NOT IN ('02')
                    AND docestado='c'
                    AND mcnvincula NOT IN ('900367275','901352762')
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,cobcedula as CEDULA, cobnombre as VENDEDOR,
                    (CASE
                    WHEN cobcedula ='6446481' THEN 'ZONA SUR'
                    WHEN cobcedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN cobcedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN cobcedula ='1112101151' THEN 'REDES'
                    WHEN cobcedula ='11007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'ROSAL' END) as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    
                    mngmcn.mcnvalcred AS VALOR
            
            FROM  manager_ROSAL.mngmcn 
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA >='2023-01-01' 
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND frpcodigo NOT IN ('02')
                    AND mcnvincula NOT IN ('900367275','901352762')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            
            sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    ELSE mcnparci_o
                  END) as VALOR
            FROM manager_sanjoaquin.mngmcn
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.vendedor  on docvende  = vencodigo 
                    LEFT JOIN manager_sanjoaquin.mngcco    on docccosto = ccocodigo
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
            WHERE MCNFECHA >='2023-01-01'
                    AND frpcodigo NOT IN ('02')
                    AND docestado='c'
                    
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
    
            UNION 
    
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,cobcedula as CEDULA, cobnombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            
            mngmcn.mcnvalcred AS VALOR
    
            FROM  manager_sanjoaquin.mngmcn 
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA >='2023-01-01' 
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND frpcodigo NOT IN ('02')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            
            sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    ELSE mcnparci_o
                  END) as VALOR
            FROM mng_agricola.mngmcn
                    LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                    LEFT JOIN mng_agricola.vendedor  on docvende  = vencodigo 
                    LEFT JOIN mng_agricola.mngcco    on docccosto = ccocodigo
                    LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    WHERE MCNFECHA >='2023-01-01'
                    AND docestado='c'
                    AND ccocodigo NOT IN ('AR')
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
                    EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                    to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
                    docvende as cod_ven,
                    frpcodigo as codfp,
                    CASE 
                    WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
                    ELSE 'VENTAS' END as FORMA_PAGO, 
                    vencodigo, cobcedula as CEDULA, cobnombre as VENDEDOR,
                    cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    
                    mngmcn.mcnvalcred AS VALOR
            
            FROM  mng_agricola.mngmcn 
                    LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                    LEFT JOIN mng_agricola.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN mng_agricola.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN mng_agricola.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA >='2023-01-01'
                    AND ccocodigo NOT IN ('AR')
                    AND frpcodigo NOT IN ('02')
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
            UNION

            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN mcncuenta = '136530' THEN 'FALTANTES'
            WHEN mcncuenta = '429553' THEN 'SOBRANTES'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    CASE
                    WHEN docempresa = '101' THEN 'ROSAL'
                    WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                    WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                    WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
                    END AS VIVERO,
                    doctipo||to_char(docfecha, 'month') as TIPO,
                    
                    CASE 
                    WHEN mcnvaldebi <> 0 THEN mcnvaldebi *-1
                    ELSE mcnvalcred 
                    END AS VALOR
                    FROM  manager_ROSAL.mngmcn 
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
                WHERE MCNFECHA >=	'2023-01-01' 
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                SELECT 
                EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
                docvende as cod_ven,
                frpcodigo as codfp,
                CASE 
                WHEN mcncuenta = '136530' THEN 'FALTANTES'
                WHEN mcncuenta = '429553' THEN 'SOBRANTES'
                ELSE 'VENTAS' END as FORMA_PAGO, 
                vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    CASE
                    WHEN docempresa = '101' THEN 'ROSAL'
                    WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                    WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                    WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
                    END AS VIVERO,
                    doctipo||to_char(docfecha, 'month') as TIPO,
                    
                    CASE 
                    WHEN mcnvaldebi <> 0 THEN mcnvaldebi *-1
                    ELSE mcnvalcred 
                    END AS VALOR
                    FROM  manager_sanjoaquin.mngmcn 
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
                WHERE MCNFECHA >=	'2023-01-01'
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                
                    SELECT 
                        EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                        to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
                        docvende as cod_ven,
                        frpcodigo as codfp,
                        CASE 
                        WHEN mcncuenta = '136530' THEN 'FALTANTES'
                        WHEN mcncuenta = '429553' THEN 'SOBRANTES'
                        ELSE 'VENTAS' END as FORMA_PAGO, 
                        vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                        
                        CASE
                        WHEN docempresa = '101' THEN 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.'
                        WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                        WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                        WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
                        END AS VIVERO,
                        doctipo||to_char(docfecha, 'month') as TIPO,
                        
                        CASE 
                        WHEN mcnvaldebi <> 0 THEN mcnvaldebi *-1
                        ELSE mcnvalcred 
                        END AS VALOR
                        FROM  mng_agricola.mngmcn 
                        LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                        LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                        LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                        LEFT JOIN mng_agricola.VENDEDOR 	ON docvende = VENCODIGO
                        LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                        LEFT JOIN mng_agricola.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                        LEFT JOIN mng_agricola.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
                    WHERE MCNFECHA >='2023-01-01'
                        AND (mcncuenta ='136530' or mcncuenta = '429553')

                        ORDER BY fecha, num_mes


            "
        );
    }
    public static function get_products($arg) {

        return PG::query(
            "
            SELECT 
            TRIM(producto.procodigo) as procodigo, producto.pronombre as producto, 
            TRIM(talla.tllnombre) as tllnombre, 
            TRIM(ord.parnombre) as ciclo, 
            CASE 
              WHEN div_uni.parnombre='GENERAL' THEN 0
              ELSE cast(div_uni.parnombre as decimal) END as division,
            CASE 
            WHEN talla.tllcodigo IN ('13','09','31','16', '17', '32', '14') THEN '25'
            WHEN talla.tllcodigo IN ('10','11','12','33', '22') THEN '50'
            WHEN talla.tllcodigo IN ('07','08','23','24', '25', '06', '40') THEN '100'
            WHEN talla.tllcodigo IN ('20','29','19','20', '21', '28', '39', '30') THEN '20'
            ELSE 10 END as paquete,
            producto.procosto,  
            producto.proactivo, 
            producto.pronota, producto.procorto, 
            producto.prolinea,  producto.prolote, 
            producto.pronewfec, producto.promodfec, 
            producto.proubicaci as seccion,  producto.produra as dias,
            producto.procorto||' '||talla.tllnombre as planta, 
            SUM(probodega.pbdrsvdo_s) as meta
            FROM manager_rosal.producto 
            LEFT JOIN manager_rosal.talla ON producto.protalla = talla.tllcodigo
            LEFT JOIN manager_rosal.parametro AS ord ON ord.parcodigo=producto.procateg2
            LEFT JOIN manager_rosal.parametro AS div_uni ON div_uni.parcodigo=producto.procateg3
            LEFT JOIN manager_rosal.probodega ON producto.procodigo=probodega.pbdproduct
            WHERE producto.prolinea IN ('20','26','33','40','16')
            AND procateg3!=''
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17


            "
        );
    }
    public static function get_dotacion($arg) {

        return PG::query(
            "
            SELECT
            vinnombre as nombre,
            to_char(mcnfecha, 'month')as Mes,
            mcnnewuser,
            CASE
            WHEN docempresa = '101' THEN 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.'
            WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
            WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
            WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
            WHEN docccosto = 'AR' THEN 'VIVERO BIOFERTIL PEREIRA'

                  END AS VIVERO,
            SUM(mcnparci_o)AS VALOR, SUM(mcncantid)AS CANT
              FROM manager_rosal.mngmcn
              LEFT JOIN manager_rosal.vinculado ON vinculado.vincedula=mngmcn.mcnvincula
              LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
            LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
            LEFT JOIN manager_ROSAL.mngcco    on docccosto = ccocodigo
              WHERE mcnfecha >= '2023-01-01'
            AND mcnbodega='RO010'
            AND mcnvalcred >0
            AND mcnnewuser='KSANCHEZ'
            GROUP BY 1,2,3,4

            union

            SELECT
            vinnombre as nombre,

            to_char(mcnfecha, 'month')as Mes,
            mcnnewuser,
            CASE
            WHEN docempresa = '101' THEN 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.'
            WHEN docccosto = 'BTQ' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
            WHEN docccosto = 'SJ1' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
            WHEN docccosto = 'VBP' THEN 'VIVERO BIOFERTIL PEREIRA'
            WHEN docccosto = 'AR' THEN 'VIVERO BIOFERTIL PEREIRA'

                  END AS VIVERO,
            SUM(mcnparci_o)AS VALOR, SUM(mcncantid)AS CANT
            FROM manager_sanjoaquin.mngmcn
            LEFT JOIN manager_sanjoaquin.vinculado ON vincedula=mcnvincula
            LEFT JOIN manager_sanjoaquin.producto ON producto.procodigo=mngmcn.mcnproduct
            LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
            LEFT JOIN manager_sanjoaquin.mngcco    on docccosto = ccocodigo
            WHERE mcnfecha >= '2023-01-01'
            AND mcnbodega='RO010'
            AND mcnvalcred >0
            AND mcnnewuser='KSANCHEZ'
            GROUP BY 1,2,3,4



            "
        );
    }
    public static function get_Remisiones_Rosal($arg) {

        return PG::query(
            "
            SELECT
	TRIM(mcnproduct) as codigo,
	TRIM(proubicaci) as seccion,
	producto.procorto||' '||talla.tllnombre as planta,
	TRIM(pronombre) as nombre,
	EXTRACT(MONTH FROM mcnfecha) as num_mes,
	to_char(mcnfecha, 'month') AS mes,
	CASE
		
        WHEN vencedula ='31531562' THEN 'BOSQUE TROPICAL'
        WHEN vencedula ='1130585370' THEN 'SAN JOAQUIN'
        WHEN docvincula ='901352762' THEN 'BIOFERTIL'
		WHEN vencedula ='6446481' THEN 'SUR'
		WHEN vencedula ='1116724190' THEN 'NORTE'
		WHEN vencedula ='1112298568' THEN 'CENTRO'
		WHEN mngcco.cconombre ='ARTESANIAS Y VIVERO EL ROSAL S.A.S.' THEN 'ROSAL'
		ELSE mngcco.cconombre 
	END AS VIVERO,
	sum(mcncanti_o) AS remisionado,
	sum(mcnpreciox) AS facturado
FROM manager_rosal.mngmcn
LEFT JOIN manager_rosal.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
LEFT JOIN manager_rosal.vendedor ON vencodigo=docvende 
LEFT JOIN manager_rosal.vinculado ON docvincula=vincedula
LEFT JOIN manager_rosal.producto ON procodigo=mcnproduct
LEFT JOIN manager_rosal.talla ON protalla=tllcodigo
LEFT JOIN manager_rosal.mngcco ON ccocodigo=docccosto
WHERE 
	mcncantid <> 0 AND 
	mcnclase = 'RM00' AND 
	mcnINDINV = 'E' AND 
	mcnfecha >= '2023-01-01'  
    AND prolinea IN ('20','40','26','33')
GROUP BY 1,2,3,4,5,6,7
ORDER BY 1,2,3,4

            "
        );
    }

    public static function get_Remisiones_SA($arg) {

        return PG::query(
            "
            
            SELECT
	TRIM(mcnproduct) as codigo,
	TRIM(proubicaci) as seccion,
	producto.procorto||' '||talla.tllnombre as planta,
	TRIM(pronombre) as nombre,
	EXTRACT(MONTH FROM mcnfecha) as num_mes,
	to_char(mcnfecha, 'month') AS mes,
	CASE
		WHEN mcntipodoc='RMVJ' THEN 'JAZMIN'
		WHEN vencedula ='6446481' THEN 'SUR'
		WHEN vencedula ='1116724190' THEN 'NORTE'
		WHEN vencedula ='1112298568' THEN 'CENTRO'
		WHEN mngcco.cconombre ='ARTESANIAS Y VIVERO EL ROSAL S.A.S.' THEN 'ROSAL'
		ELSE mngcco.cconombre 
	END AS VIVERO,
	sum(mcncanti_o) AS remisionado,
	sum(mcnpreciox) AS facturado
FROM mng_jazmin_1.mngmcn
LEFT JOIN mng_jazmin_1.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
LEFT JOIN mng_jazmin_1.vendedor ON vencodigo=docvende 
LEFT JOIN mng_jazmin_1.vinculado ON docvincula=vincedula
LEFT JOIN mng_jazmin_1.producto ON procodigo=mcnproduct
LEFT JOIN mng_jazmin_1.talla ON protalla=tllcodigo
LEFT JOIN mng_jazmin_1.mngcco ON ccocodigo=docccosto
WHERE 
	mcncantid <> 0 AND 
	mcnclase = 'RM00' AND 
	mcnINDINV = 'E' AND 
	mcnfecha >= '2023-01-01'  
    AND prolinea IN ('20','40','26','33')
GROUP BY 1,2,3,4,5,6,7
ORDER BY 1,2,3,4
            "
            ,
        'SISANT'
        );
    }

    public static function get_pedidos_automaticos($arg) {

        return PG::query(
            "
            select TRIM(procodigo) as procodigo,pronombre as nombre
            ,prolinea as cod_linea,linnombre as linea
            ,CASE 
            WHEN probodega.PBDBODEGA ='RO01' THEN 'P_VENTA'
            ELSE probodega.PBDBODEGA END  as vivero
            ,saldo.pbdexiste as saldo
            ,stock.pbdstokmax as max
            ,CASE 
            WHEN (stock.pbdstokmax-saldo.pbdexiste) <= 0  THEN 0
            ELSE (stock.pbdstokmax-saldo.pbdexiste) END as pedido
            
            FROM manager_rosal.producto
            
            left join manager_ROSAL.linea on lincodigo = prolinea
            LEFT JOIN manager_rosal.probodega ON producto.procodigo=probodega.pbdproduct
            LEFT JOIN manager_rosal.probodega AS saldo ON saldo.pbdproduct=procodigo AND saldo.pbdbodega IN ('RO01')
            LEFT JOIN manager_rosal.probodega AS stock ON stock.pbdproduct=procodigo AND stock.pbdbodega IN ('RO99')
            WHERE saldo.pbdempresa='101'
            AND prolinea IN ('20','40','26','07','02','13')
            AND probodega.PBDBODEGA='RO01'
            GROUP BY 1,2,3,4,5,6,7
            
            union
            
            select TRIM(procodigo) as procodigo,pronombre as nombre
            ,prolinea as cod_linea,linnombre as linea
            ,CASE 
            WHEN probodega.PBDBODEGA ='SJ01' THEN 'SAN JOAQUIN'
            ELSE probodega.PBDBODEGA END  as vivero
            ,saldo.pbdexiste as saldo
            ,stock.pbdstokmax as max
            ,CASE 
            WHEN (stock.pbdstokmax-saldo.pbdexiste) <= 0  THEN 0
            ELSE (stock.pbdstokmax-saldo.pbdexiste) END as pedido
            
            FROM manager_sanjoaquin.producto
            left join manager_sanjoaquin.linea on lincodigo = prolinea
            LEFT JOIN manager_sanjoaquin.probodega ON producto.procodigo=probodega.pbdproduct
            LEFT JOIN manager_sanjoaquin.probodega AS saldo ON saldo.pbdproduct=procodigo AND saldo.pbdbodega IN ('SJ01')
            LEFT JOIN manager_rosal.probodega AS stock ON stock.pbdproduct=procodigo AND stock.pbdbodega IN ('SJ99')
            WHERE  saldo.pbdempresa='103'
            AND prolinea IN ('20','40','26')
            AND probodega.PBDBODEGA IN ('SJ01')
            GROUP BY 1,2,3,4,5,6,7
            
            union
            
            select TRIM(procodigo) as procodigo,pronombre as nombre
            ,prolinea as cod_linea,linnombre as linea
            ,CASE 
            WHEN probodega.PBDBODEGA ='SJ03' THEN 'BOSQUE'
            ELSE probodega.PBDBODEGA END  as vivero
            ,saldo.pbdexiste as saldo
            ,stock.pbdstokmax as max
            ,CASE 
            WHEN (stock.pbdstokmax-saldo.pbdexiste) <= 0  THEN 0
            ELSE (stock.pbdstokmax-saldo.pbdexiste) END as pedido
            
            FROM manager_sanjoaquin.producto
            left join manager_sanjoaquin.linea on lincodigo = prolinea
            LEFT JOIN manager_sanjoaquin.probodega ON producto.procodigo=probodega.pbdproduct
            LEFT JOIN manager_sanjoaquin.probodega AS saldo ON saldo.pbdproduct=procodigo AND saldo.pbdbodega IN ('SJ03')
            LEFT JOIN manager_rosal.probodega AS stock ON stock.pbdproduct=procodigo AND stock.pbdbodega IN ('BQ99')
            WHERE  saldo.pbdempresa='103'
            AND prolinea IN ('20','40','26')
            AND probodega.PBDBODEGA IN ('SJ03')
            GROUP BY 1,2,3,4,5,6,7
            
            union
            
            select TRIM(procodigo) as procodigo,pronombre as nombre
            ,prolinea as cod_linea,linnombre as linea
            ,CASE 
            WHEN probodega.PBDBODEGA ='VB05' THEN 'AGRICOLA'
            ELSE probodega.PBDBODEGA END  as vivero
            ,saldo.pbdexiste as saldo
            ,stock.pbdstokmax as max
            ,CASE 
            WHEN (stock.pbdstokmax-saldo.pbdexiste) <= 0  THEN 0
            ELSE (stock.pbdstokmax-saldo.pbdexiste) END as pedido
            
            FROM mng_agricola.producto
            left join mng_agricola.linea on lincodigo = prolinea
            LEFT JOIN mng_agricola.probodega ON producto.procodigo=probodega.pbdproduct
            LEFT JOIN mng_agricola.probodega AS saldo ON saldo.pbdproduct=procodigo AND saldo.pbdbodega IN ('VB05')
            LEFT JOIN manager_rosal.probodega AS stock ON stock.pbdproduct=procodigo AND stock.pbdbodega IN ('AR99')
            WHERE  saldo.pbdempresa='102'
            AND prolinea IN ('20','40','26')
            AND probodega.PBDBODEGA IN ('VB05')
            GROUP BY 1,2,3,4,5,6,7
            
            ORDER BY 1,2,3,4,5,6;

            "
        );
    }
    public static function get_pedidos_JAZMIN($arg) {

        return PG::query(
            
            "
            select procodigo,pronombre as nombre
            ,prolinea as cod_linea,linnombre as linea
            ,CASE 
            WHEN probodega.PBDBODEGA ='JA03' THEN 'JAZMIN'
            ELSE probodega.PBDBODEGA END  as vivero
            ,saldo.pbdexiste as saldo
            ,stock.pbdstokmax as max
            ,CASE 
            WHEN (stock.pbdstokmax-saldo.pbdexiste) <= 0  THEN 0
            ELSE (stock.pbdstokmax-saldo.pbdexiste) END as pedido
            
            FROM mng_jazmin_1.producto
            left join mng_jazmin_1.linea on lincodigo = prolinea
            LEFT JOIN mng_jazmin_1.probodega ON producto.procodigo=probodega.pbdproduct
            LEFT JOIN mng_jazmin_1.probodega AS saldo ON saldo.pbdproduct=procodigo AND saldo.pbdbodega IN ('JA03')
            LEFT JOIN mng_jazmin_1.probodega AS stock ON stock.pbdproduct=procodigo AND stock.pbdbodega IN ('JZ99')
            WHERE  saldo.pbdempresa='888'
            AND prolinea IN ('20','40','26')
            AND probodega.PBDBODEGA IN ('JA03')
            GROUP BY 1,2,3,4,5,6,7
            
            ORDER BY 1,2,3,4,5,6;
            
            "
        ,
        'JAZMIN'
        );
    }

    
          
    public static function get_Informe_Ventas_JA($arg) {

        return PG::query(
            
            "
            select  
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES,to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    ELSE mcnparci_o
                  END) as VALOR
            FROM mng_jazmin_1.mngmcn
            LEFT JOIN mng_jazmin_1.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
            LEFT JOIN mng_jazmin_1.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
            LEFT JOIN mng_jazmin_1.formapago on docforpago = frpcodigo
            LEFT JOIN mng_jazmin_1.vendedor  on docvende  = vencodigo 
            LEFT JOIN mng_jazmin_1.mngcco    on docccosto = ccocodigo
            LEFT JOIN mng_jazmin_1.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
            WHERE MCNFECHA >='2021-01-01'
            AND docestado='c'
            AND frpnombre NOT IN ('2 CREDITO CLIENTES')
            AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
            AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12

        UNION

            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN mcncuenta = '136530' THEN 'FALTANTES'
            WHEN mcncuenta = '429553' THEN 'SOBRANTES'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                CASE
                WHEN docempresa = '101' THEN 'ROSAL'
                WHEN docccosto = 'BTQ' THEN 'BOSQUE TROPICAL'
                WHEN docccosto = 'SJ1' THEN 'SAN JOAQUIN'
                WHEN docccosto = 'VBP' THEN 'BIOFERTIL'
                END AS VIVERO,
                doctipo||to_char(docfecha, 'month') as TIPO,
                
                CASE 
                WHEN mcnvaldebi <> 0 THEN mcnvaldebi 
                ELSE mcnvalcred 
                END AS VALOR
                FROM  mng_jazmin_1.mngmcn 
                LEFT JOIN mng_jazmin_1.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                LEFT JOIN mng_jazmin_1.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                LEFT JOIN mng_jazmin_1.formapago on docforpago = frpcodigo
                LEFT JOIN mng_jazmin_1.VENDEDOR 	ON docvende = VENCODIGO
                LEFT JOIN mng_jazmin_1.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                LEFT JOIN mng_jazmin_1.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                LEFT JOIN mng_jazmin_1.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE mcncuenta ='136530' or mcncuenta = '429553'
                AND MCNFECHA >='2021-01-01'
            ORDER BY fecha, num_mes
            "
        ,
        'JAZMIN'
      
        );
    }

            
          
    public static function get_Informe_Ventas_SA($arg) {

        return PG::query(
            
            "
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'month') AS MES, to_char((docfecha + interval '1 month'), 'month') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            (CASE
            WHEN cobcedula ='6446481' THEN 'ZONA SUR'
            WHEN cobcedula ='1116724190' THEN 'ZONA NORTE'
            WHEN cobcedula ='1112298568' THEN 'ZONA CENTRO'
            WHEN cobcedula ='1112101151' THEN 'REDES'
            WHEN cobcedula ='1007178493' THEN 'REDES'
            ELSE 'ROSAL' END)as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            
            mngmcn.mcnvalcred AS VALOR
    
            FROM  mng_jazmin_1.mngmcn 
                    LEFT JOIN mng_jazmin_1.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN mng_jazmin_1.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN mng_jazmin_1.formapago on docforpago = frpcodigo
                    LEFT JOIN mng_jazmin_1.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN mng_jazmin_1.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN mng_jazmin_1.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN mng_jazmin_1.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE   docfecha >='2021-01-01'
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
                    AND frpcodigo NOT IN ('02')
            ORDER BY fecha, num_mes
            "
        ,
        'SISANT'
      
        );
    }

            
          
    public static function get_personal_nomina($arg) {

        return PG::query(
            
            "
        SELECT  to_char((nmvfecha + interval '1 month'), 'month') as mes, TRIM(nmvvincula) as nmvvincula,  
            (CASE 
            WHEN nmvccosto= 'RO' THEN 'ROSAL' 
            ELSE nmvccosto END) as vivero, vinnombre,nemcargo,ncrnombre,
            nmvconcept, nmvvalor,
            nmvsalemp, (nmvfecha + interval '1 month') as fecha, 
            MAX(nmvdiaslab) as dias
       FROM manager_rosal.nmnomimov
       LEFT JOIN manager_rosal.vinculado ON nmvvincula=vincedula
       LEFT JOIN manager_rosal.nmempleado ON nmvvincula=nemcedula
       LEFT JOIN manager_rosal.nmcargo ON nemcargo=ncrcodigo
       WHERE nmvfecha>= '2023-01-01'
        AND nmvclasenm ='NM01'
        AND nmvconcept NOT IN ('400','401','402','403', '010','000','200','201','202','204','205','206', '207', '211', '213', 
        '214', '292', '293', '294', '420', '467', '471', '474', '601', '602', '888', '900', '901')
       GROUP BY 1,2,3,4,5,6,7,8,9,10
       
     

            UNION

            SELECT  to_char((nmvfecha + interval '1 month'), 'month') as mes, TRIM(nmvvincula) as nmvvincula,  
            (CASE 
            WHEN nmvccosto= 'BTQ' THEN 'BOSQUE TROPICAL' 
            WHEN nmvccosto= 'SJ01' THEN 'SAN JOAQUIN'
            ELSE nmvccosto END) as vivero, vinnombre,nemcargo,ncrnombre,
            nmvconcept, nmvvalor,
            nmvsalemp, (nmvfecha + interval '1 month') as fecha, 
            MAX(nmvdiaslab) as dias
       FROM manager_sanjoaquin.nmnomimov
       LEFT JOIN manager_sanjoaquin.vinculado ON nmvvincula=vincedula
       LEFT JOIN manager_sanjoaquin.nmempleado ON nmvvincula=nemcedula
       LEFT JOIN manager_sanjoaquin.nmcargo ON nemcargo=ncrcodigo
       WHERE nmvfecha>= '2023-01-01'
        AND nmvclasenm ='NM03'
        AND nmvconcept NOT IN ('400','401','402','403', '010','000','200','201','202','204','205','206', '207', '211', '213', 
        '214', '292', '293', '294', '420', '467', '471', '474', '601', '602', '888', '900', '901')
       GROUP BY 1,2,3,4,5,6,7,8,9,10


            UNION

            SELECT  to_char((nmvfecha + interval '1 month'), 'month') as mes, TRIM(nmvvincula) as nmvvincula,  
            (CASE 
            WHEN nmvccosto= 'AR' THEN 'AGRICOLA' 
            WHEN nmvccosto= 'VBP' THEN 'AGRICOLA'
            ELSE nmvccosto END) as vivero, vinnombre,nemcargo,ncrnombre,
            nmvconcept, nmvvalor,
            nmvsalemp, (nmvfecha + interval '1 month') as fecha, 
            MAX(nmvdiaslab) as dias
       FROM mng_agricola.nmnomimov
       LEFT JOIN mng_agricola.vinculado ON nmvvincula=vincedula
       LEFT JOIN mng_agricola.nmempleado ON nmvvincula=nemcedula
       LEFT JOIN mng_agricola.nmcargo ON nemcargo=ncrcodigo
       WHERE nmvfecha>= '2023-01-01'
        AND nmvclasenm ='NM02'
        AND nmvconcept NOT IN ('400','401','402','403', '010','000','200','201','202','204','205','206', '207', '211', '213', 
        '214', '292', '293', '294', '420', '467', '471', '474', '601', '602', '888', '900', '901')
       GROUP BY 1,2,3,4,5,6,7,8,9,10
       ORDER BY fecha DESC
            "
      
        );
    }

           
          
    public static function get_personal_nominaJA($arg) {

        return PG::query(
            
            "
            SELECT  to_char((nmvfecha + interval '1 month'), 'month') as mes, TRIM(nmvvincula) as nmvvincula,  
            (CASE 
            WHEN nmvccosto= 'JAZ' THEN 'JAZMIN' 
            ELSE nmvccosto END)  as vivero, vinnombre,nemcargo,ncrnombre,
            nmvconcept, nmvvalor,
            nmvsalemp, (nmvfecha + interval '1 month') as fecha, 
            MAX(nmvdiaslab) as dias
       FROM mng_jazmin_1.nmnomimov
       LEFT JOIN mng_jazmin_1.vinculado ON nmvvincula=vincedula
       LEFT JOIN mng_jazmin_1.nmempleado ON nmvvincula=nemcedula
       LEFT JOIN mng_jazmin_1.nmcargo ON nemcargo=ncrcodigo
       WHERE nmvfecha>= '2023-01-01'
       AND nmvclasenm ='NM06'
        AND nmvconcept NOT IN ('400','401','402','403', '010','000','200','201','202','204','205','206', '207', '211', '213', 
        '214', '292', '293', '294', '420', '467', '471', '474', '601', '602', '888', '900', '901')
       GROUP BY 1,2,3,4,5,6,7,8,9,10
       ORDER BY fecha DESC

            "
            , 'JAZMIN'
      
        );
    }

          
    public static function get_ventas_linea($arg) {

        return PG::query(
            
            "
            select to_char(docfecha, 'month') as fecha, to_char((docfecha + interval '1 month'), 'month') as mes_p
            ,EXTRACT(MONTH FROM docfecha) AS num_mes
            ,prolinea as cod_linea,linnombre as linea
,mcnbodega as cod_bodega, bodnombre as bodega
,pbdexiste as saldo,frpnombre as forma_pago
,mcnvende as cod_vende,vencedula as cedula_vende,vennombre as vendedor
,CASE
WHEN vencedula ='6446481' THEN 'ZONA SUR'
WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
ELSE mngcco.cconombre END as vivero
,round(sum(case when mcnindinv = 'S' then mcncantid else -mcncantid END),0 ) as cantidad
,round(sum(case when mcnindinv = 'S' then mcnparci_o else -mcnparci_o END),0) as valor_total
from manager_ROSAL.mngmcn
left join manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
left join manager_ROSAL.producto on procodigo = mcnproduct
left join manager_ROSAL.vendedor on mcnvende = vencodigo
left join manager_ROSAL.bodega on bodcodigo = mcnbodega
left join manager_ROSAL.linea on lincodigo = prolinea
left join manager_ROSAL.formapago on docforpago = frpcodigo
left join manager_ROSAL.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
where mcnfecha >= '2023-01-01'
AND prolinea IN('27','29','12','16')

and mcnproduct <>'.' and mcncuenta between '14' and '1499999' and (mcnclase between 'FV' AND 'FVZZ' OR mcnclase BETWEEN 'DV' AND 'DVZZ')
GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13


union

select to_char(docfecha, 'month') as fecha, to_char((docfecha + interval '1 month'), 'month') as mes_p,
EXTRACT(MONTH FROM docfecha) AS num_mes,
prolinea as cod_linea,linnombre as linea
,mcnbodega as cod_bodega, bodnombre as bodega
,pbdexiste as saldo,frpnombre as FORMA_PAGO
,mcnvende as cod_vende,vencedula as cedula_vende,vennombre as vendedor
,CASE
WHEN vencedula ='6446481' THEN 'ZONA SUR'
WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
ELSE mngcco.cconombre END as vivero
,round(sum(case when mcnindinv = 'S' then mcncantid else -mcncantid END),0 ) as cantidad
,round(sum(case when mcnindinv = 'S' then mcnparci_o else -mcnparci_o END),0) as valor_total
from manager_sanjoaquin.mngmcn
left join manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
left join manager_sanjoaquin.producto on procodigo = mcnproduct
left join manager_sanjoaquin.vendedor on mcnvende = vencodigo
left join manager_sanjoaquin.bodega on bodcodigo = mcnbodega
left join manager_sanjoaquin.linea on lincodigo = prolinea
left join manager_sanjoaquin.formapago on docforpago = frpcodigo
left join manager_sanjoaquin.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
where mcnfecha >= '2023-01-01'
AND prolinea IN('27','29','12','16')
and mcnproduct <>'.' and mcncuenta between '14' and '1499999' and (mcnclase between 'FV' AND 'FVZZ' OR mcnclase BETWEEN 'DV' AND 'DVZZ')
GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13


union

select to_char(docfecha, 'month') as fecha, to_char((docfecha + interval '1 month'), 'month') as mes_p
,EXTRACT(MONTH FROM docfecha) AS num_mes
,prolinea as cod_linea,linnombre as linea
,mcnbodega as cod_bodega, bodnombre as bodega
,pbdexiste as saldo,frpnombre as FORMA_PAGO
,mcnvende as cod_vende,vencedula as cedula_vende,vennombre as vendedor
,CASE
WHEN vencedula ='6446481' THEN 'ZONA SUR'
WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
ELSE mngcco.cconombre END as vivero
,round(sum(case when mcnindinv = 'S' then mcncantid else -mcncantid END),0 ) as cantidad
,round(sum(case when mcnindinv = 'S' then mcnparci_o else -mcnparci_o END),0) as valor_total
from mng_agricola.mngmcn
left join mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
left join mng_agricola.producto on procodigo = mcnproduct
left join mng_agricola.vendedor on mcnvende = vencodigo
left join mng_agricola.bodega on bodcodigo = mcnbodega
left join mng_agricola.linea on lincodigo = prolinea
left join mng_agricola.formapago on docforpago = frpcodigo
left join mng_agricola.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
LEFT JOIN mng_agricola.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
where mcnfecha >= '2023-01-01'
AND prolinea IN('27','29','12','16')
and mcnproduct <>'.' and mcncuenta between '14' and '1499999' and (mcnclase between 'FV' AND 'FVZZ' OR mcnclase BETWEEN 'DV' AND 'DVZZ')
GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13

ORDER BY 1,2,3,4,5,6

            "
            
      
        );
        
    }

    public static function get_stocks_bonsais($arg) {

        return PG::multi_query(
            [
                "
                    CREATE EXTENSION IF NOT EXISTS tablefunc
                ",
                "
                SELECT * FROM crosstab(
                    'SELECT
                        CONCAT(
                            TRIM(procodigo), ''|'',
                            TRIM(pronombre), ''|'',
                            TRIM(prolinea), ''|'',
                            TRIM(linnombre), ''|'',
                            TRIM(mcnbodega)
                        ) AS prod,
                        (CASE
                        WHEN mcnbodega= ''RO04'' THEN 0
                        WHEN mcnbodega= ''RO03'' THEN 0
                        WHEN mcnbodega= ''RO01'' THEN 0
                        ELSE pbdexiste END)::INTEGER as pbdexiste,
                        DATE_TRUNC(''month'', mcnfecha) AS mes,
                        SUM(mcncantid)::INTEGER
                    FROM manager_rosal.mngmcn
                    LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
                    LEFT JOIN manager_rosal.linea on lincodigo = prolinea
                    LEFT JOIN manager_rosal.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
                    WHERE
                        mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                        mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                        mcnproduct <>''.'' AND
                       
                        mcncuenta between ''14'' AND ''1499999'' AND
                        (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ'' OR mcntipodoc = ''AJRO'')

                    GROUP BY procodigo, pronombre, prolinea, linnombre, mcnbodega, pbdexiste, DATE_TRUNC(''month'', mcnfecha)
                    ORDER BY procodigo||pronombre||prolinea||linnombre||mcnbodega',
                    'SELECT DISTINCT(DATE_TRUNC(''month'', mcnfecha)) AS mes
                    FROM manager_rosal.mngmcn
                    
                    LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
                    WHERE
                        mcnfecha>=DATE(NOW() - INTERVAL ''6 month'') AND
                        mcnfecha<=DATE(NOW() - INTERVAL ''1 month'') AND
                        mcnproduct <>''.'' AND
                        
                        mcncuenta between ''14'' AND ''1499999'' AND
                        (mcnclase between ''FV'' AND ''FVZZ'' OR mcnclase BETWEEN ''DV'' AND ''DVZZ''OR mcntipodoc = ''AJRO'')
                    ORDER BY DATE_TRUNC(''month'', mcnfecha)'
                ) AS ventas (
                    prod TEXT,
                    pbdexiste INTEGER,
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
    public static function get_products_precios($arg) {

        return PG::query(
            "
            SELECT 
            TRIM(producto.procodigo) as procodigo, producto.pronombre as producto, 
            cvpcatalog, cvpvalor, 
            TRIM(talla.tllnombre) as tllnombre, 
            TRIM(ord.parnombre) as ciclo, 
            
            producto.procosto,  
            producto.proactivo, 
            producto.pronota, producto.procorto, 
            producto.prolinea,  producto.prolote, 
            producto.pronewfec, producto.promodfec, 
            producto.proubicaci as seccion,  producto.produra as dias,
            producto.procorto||' '||talla.tllnombre as planta, 
            SUM(probodega.pbdrsvdo_s) as meta
            FROM manager_rosal.producto 
            LEFT JOIN manager_rosal.talla ON producto.protalla = talla.tllcodigo
            LEFT JOIN manager_rosal.catvtapro ON producto.procodigo=catvtapro.cvpproduct
            LEFT JOIN manager_rosal.parametro AS ord ON ord.parcodigo=producto.procateg2
            LEFT JOIN manager_rosal.parametro AS div_uni ON div_uni.parcodigo=producto.procateg3
            LEFT JOIN manager_rosal.probodega ON producto.procodigo=probodega.pbdproduct
            WHERE producto.prolinea IN ('09','02','05','90','91','92','93','94','95','96','29','27')
            AND procateg3!=''
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17


            "
        );
    }

    public static function get_facturas_bigfertil($arg) {

        return PG::query(
            "
            SELECT
            to_char(docfecha, 'month') AS mes,
            vencedula, vennombre, EXTRACT(MONTH FROM docfecha) AS num_mes,
            (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'ROSAL' END) as VIVERO,
            COUNT(DISTINCT docnumero) AS total_facturas,
            COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS total_facturas_con_producto,
            CAST(COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS DECIMAL) / COUNT(DISTINCT docnumero) as promedio
        FROM manager_rosal.mngmcn
        LEFT JOIN manager_ROSAL.mngdoc ON (docempresa, docclase, docvinkey, doctipo, docnumero) = (mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
        LEFT JOIN manager_ROSAL.producto ON procodigo = mcnproduct
        LEFT JOIN manager_ROSAL.linea ON lincodigo = prolinea
        LEFT JOIN manager_ROSAL.vendedor ON mcnvende = vencodigo
        WHERE docfecha >= '2023-01-01'
        AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
        AND mcnproduct<>'.' AND mcncuenta between '14' and '1499999'
        GROUP BY mes, vencedula, vennombre, vivero, num_mes

        union

        SELECT
            to_char(docfecha, 'month') AS mes,
            vencedula, vennombre, EXTRACT(MONTH FROM docfecha) AS num_mes,
            (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE cconombre END) as VIVERO,
            COUNT(DISTINCT docnumero) AS total_facturas,
            COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS total_facturas_con_producto,
            CAST(COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS DECIMAL) / COUNT(DISTINCT docnumero) as promedio
        FROM manager_sanjoaquin.mngmcn
        LEFT JOIN manager_sanjoaquin.mngdoc ON (docempresa, docclase, docvinkey, doctipo, docnumero) = (mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
        LEFT JOIN manager_sanjoaquin.producto ON procodigo = mcnproduct
        LEFT JOIN manager_sanjoaquin.linea ON lincodigo = prolinea
        LEFT JOIN manager_sanjoaquin.vendedor ON mcnvende = vencodigo
        LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
        WHERE docfecha >= '2023-01-01'
        AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
        AND mcnproduct<>'.' AND mcncuenta between '14' and '1499999'
        GROUP BY mes, vencedula, vennombre, vivero, num_mes

        union
        SELECT
            to_char(docfecha, 'month') AS mes,
            vencedula, vennombre, EXTRACT(MONTH FROM docfecha) AS num_mes,
            (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'AGRICOLA' END) as VIVERO,
            COUNT(DISTINCT docnumero) AS total_facturas,
            COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS total_facturas_con_producto,
            CAST(COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS DECIMAL) / COUNT(DISTINCT docnumero) as promedio
        FROM mng_agricola.mngmcn
        LEFT JOIN mng_agricola.mngdoc ON (docempresa, docclase, docvinkey, doctipo, docnumero) = (mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
        LEFT JOIN mng_agricola.producto ON procodigo = mcnproduct
        LEFT JOIN mng_agricola.linea ON lincodigo = prolinea
        LEFT JOIN mng_agricola.vendedor ON mcnvende = vencodigo
        WHERE docfecha >= '2023-01-01'
        AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
        AND mcnproduct<>'.' AND mcncuenta between '14' and '1499999'
        GROUP BY mes, vencedula, vennombre, vivero, num_mes
        


            "
        );
    }

    
    public static function get_hora_ventas($arg) {

        return PG::query(
            "
                SELECT
            
            DOCFECHA as FECHA_DOC
            ,docnewfec AS hora
            ,mcnclase as CLASE
            ,mcntipodoc as TIPO
            ,mcnnumedoc as NUMERO
            ,mcnvincula as VINCULADO
            ,vinnombre as NOMBRE
            ,cconombre as vivero
            ,sum(mcnparci_o) as TOTAL
            from manager_sanjoaquin.mngmcn
            left join manager_sanjoaquin.mngdoc on (MCNEMPRESA,MCNCLASE,MCNVINKEY,MCNTIPODOC,MCNNUMEDOC)=(DOCEMPRESA,DOCCLASE,DOCVINKEY,DOCTIPO,DOCNUMERO)
            left join manager_sanjoaquin.vinculado on mcnvincula=vincedula
            LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            where DOCFECHA >= '2023-01-01'
            AND SUBSTR(MCNCLASE,1,2)='FV'
            AND SUBSTR(MCNCUENTA,1,2) = '14'
            AND MCNEMPRESA='103'
            
            
            GROUP BY 1,2,3,4,5,6,7,8
           

        ORDER BY 1,4,5
        


            "
        );
    }

}
?>

