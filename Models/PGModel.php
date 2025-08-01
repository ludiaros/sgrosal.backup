<?php
require_once(file_exists("Config/PG.php") ? "Config/PG.php" : "../Config/PG.php");

class PGModel {

    public static function get_sistema_compras_Rosal() {

        return PG::query(
            
"
SELECT TRIM(pbdbodega) as pbdbodega, 
       TRIM(procodigo) as procodigo, 
       pronombre, 
       linnombre, 
       to_char(mcnfecha, 'MM/YYYY') AS fecha, 
       pbdexiste::INTEGER AS saldo,
       (CASE 
       WHEN mcnindinv= 'E' then 0
       ELSE
       (mcncanti_o)::INTEGER END) AS cant
FROM manager_rosal.producto
LEFT JOIN manager_rosal.probodega AS saldo 
       ON saldo.pbdproduct = procodigo 
       AND saldo.pbdbodega IN ('RO01')
LEFT JOIN manager_rosal.mngmcn 
       ON mcnproduct = procodigo 
       AND mcnfecha >= CURRENT_DATE - INTERVAL '6 months'
LEFT JOIN manager_rosal.linea on lincodigo = prolinea
       WHERE prolinea NOT IN ('36', '20', '16', '.')
       
GROUP BY 1, 2, 3, 4, 5,6,7

union 

SELECT TRIM(pbdbodega) as pbdbodega, 
       TRIM(procodigo) as procodigo, 
       pronombre, 
       linnombre, 
       
       to_char(mcnfecha, 'MM/YYYY') AS fecha, 
       pbdexiste::INTEGER AS saldo,
       (CASE 
       WHEN mcnindinv= 'E' then 0
       ELSE
       (mcncanti_o)::INTEGER END) AS cant
FROM manager_sanjoaquin.producto
LEFT JOIN manager_sanjoaquin.mngmcn 
       ON mcnproduct = procodigo 
       AND mcnfecha >= CURRENT_DATE - INTERVAL '6 months'
LEFT JOIN manager_sanjoaquin.probodega AS saldo 
       ON saldo.pbdproduct = procodigo 
       AND saldo.pbdbodega IN ('SJ01', 'SJ03')
LEFT JOIN manager_sanjoaquin.linea on lincodigo = prolinea
WHERE prolinea NOT IN ('36', '20', '16', '.')
GROUP BY 1, 2, 3, 4, 5,6,7

union

SELECT TRIM(pbdbodega) as pbdbodega, 
       TRIM(procodigo) as procodigo, 
       pronombre, 
       linnombre, 
       
       to_char(mcnfecha, 'MM/YYYY') AS fecha, 
       pbdexiste::INTEGER AS saldo,
       (CASE 
       WHEN mcnindinv= 'E' then 0
       ELSE
       (mcncanti_o)::INTEGER END) AS cant
FROM mng_agricola.producto
LEFT JOIN mng_agricola.mngmcn 
       ON mcnproduct = procodigo 
       AND mcnfecha >= CURRENT_DATE - INTERVAL '6 months'
LEFT JOIN mng_agricola.probodega AS saldo 
       ON saldo.pbdproduct = procodigo 
       AND saldo.pbdbodega IN ('VB05')
LEFT JOIN mng_agricola.linea on lincodigo = prolinea
WHERE prolinea NOT IN ('36', '20', '16', '.')
GROUP BY 1, 2, 3, 4, 5,6,7

ORDER BY procodigo"
            
        );
    }
    public static function get_Consultas($arg) {

        return PG::query(
            "

SELECT  pbdbodega, TRIM (procodigo) as procodigo, pronombre, TRIM(prolinea) as prolinea, proiva
FROM mng_jazmin_1.producto
LEFT JOIN mng_jazmin_1.probodega AS saldo ON saldo.pbdproduct=procodigo AND saldo.pbdbodega IN ('JA03')
WHERE  procodigo NOT IN('97910', '33240', '71340', '12519')

            "
             ,
            'JAZMIN'
        );
    }

    public static function get_sistema_compras_JA() {

        return PG::query(
            
            "
SELECT TRIM(pbdbodega) as pbdbodega, 
       TRIM(procodigo) as procodigo, 
       pronombre, 
       linnombre, 
       
       to_char(mcnfecha, 'MM/YYYY') AS fecha, 
       pbdexiste::INTEGER AS saldo,
       (CASE 
       WHEN mcnindinv= 'E' then 0
       ELSE
       (mcncanti_o)::INTEGER END) AS cant
FROM mng_jazmin_1.producto
LEFT JOIN mng_jazmin_1.mngmcn 
       ON mcnproduct = procodigo 
       AND mcnfecha >= CURRENT_DATE - INTERVAL '6 months'
LEFT JOIN mng_jazmin_1.probodega AS saldo 
       ON saldo.pbdproduct = procodigo 
       AND saldo.pbdbodega IN ('JA03')
LEFT JOIN mng_jazmin_1.linea on lincodigo = prolinea
WHERE prolinea NOT IN ('36', '20', '16', '.')
GROUP BY 1, 2, 3, 4, 5,6,7

ORDER BY procodigo
                "
            ,
            'JAZMIN'
        );
    }

    public static function get_dotacion_jazmin() {

        return PG::query(
            
                "
                SELECT
            vinnombre as nombre,
            to_char(docfecha, 'MM/YYYY')as mes,
            mcnnewuser,
            docempresa AS VIVERO,
            SUM (mcnparci_o) AS VALOR, SUM(mcncantid)AS CANT
              FROM mng_jazmin_1.mngmcn
              LEFT JOIN mng_jazmin_1.vinculado ON vinculado.vincedula=mngmcn.mcnvincula
              LEFT JOIN mng_jazmin_1.producto ON producto.procodigo=mngmcn.mcnproduct
            LEFT JOIN mng_jazmin_1.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
            LEFT JOIN mng_jazmin_1.mngcco    on docccosto = ccocodigo
              WHERE mcnfecha >= '2024-01-01'
            /*AND mcnbodega='RO010'*/
            AND mcnvalcred >0
            AND mcnnewuser='KSANCHEZ'
            GROUP BY 1,2,3,4
                "
                ,

            'JAZMIN'

        );
    }
    public static function get_ventas_agrupadas($arg) {

        return PG::query(
            "
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes, 
            to_char(docfecha, 'MM/YYYY') AS MES,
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
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31'
                    AND frpcodigo NOT IN ('02')
                    AND docestado='c'
                    AND mcnvincula NOT IN ('900367275','901352762')
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES,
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
                    SUM(mngmcn.mcnvalcred) AS VALOR
            
            FROM  manager_ROSAL.mngmcn 
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31' 
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND frpcodigo NOT IN ('02')
                    AND mcnvincula NOT IN ('900367275','901352762')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES,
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
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31'
                    AND frpcodigo NOT IN ('02')
                    AND docestado='c'
                    
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
    
            UNION 
    
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES,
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
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31' 
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND frpcodigo NOT IN ('02')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES,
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
                    WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31'
                    AND docestado='c'
                    AND ccocodigo NOT IN ('AR')
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
                    EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                    to_char(docfecha, 'MM/YYYY') AS MES,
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
            WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31'
                    AND ccocodigo NOT IN ('AR')
                    AND frpcodigo NOT IN ('02')
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
            UNION

            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES,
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
                WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31' 
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                SELECT 
                EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                to_char(docfecha, 'MM/YYYY') AS MES,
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
                WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31'
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                SELECT 
                EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                to_char(docfecha, 'MM/YYYY') AS MES,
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
                WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31'
                    AND (mcncuenta ='136530' or mcncuenta = '429553')
            
            UNION

                    SELECT 
                        EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                        to_char(docfecha, 'MM/YYYY') AS MES,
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
                    WHERE MCNFECHA BETWEEN '2021-01-01' AND '2023-12-31'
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
            to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            WHEN mcncuenta = '53053502' THEN 'OBSEQUIOS'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
                    (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencodigo in ('58', '017','021') THEN 'REDES'
                    WHEN vencodigo in ('55', '014', '021') THEN 'REDES ROSAL'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'ROSAL' END) as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    WHEN mcncuenta = '53053502' THEN (mcnvaldebi + mcnvalcred)
                    ELSE mcnparci_o
                  END) as VALOR
            FROM manager_ROSAL.mngmcn
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.vendedor  on docvende  = vencodigo 
                    LEFT JOIN manager_ROSAL.mngcco    on docccosto = ccocodigo
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    WHERE MCNFECHA >='2024-01-01'
                    AND frpcodigo NOT IN ('02')
                    /*AND docestado='c'*/
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
            EXTRACT(YEAR FROM mcnfecha) as fecha, EXTRACT(MONTH FROM mcnfecha) AS num_mes,
            to_char(mcnfecha, 'MM/YYYY') AS MES, to_char((mcnfecha + interval '1 month'), 'MM/YYYY') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            cobcodigo,cobcedula as CEDULA, cobnombre as VENDEDOR,
                    (CASE
                    WHEN cobcedula ='6446481' THEN 'ZONA SUR'
                    WHEN cobcedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN cobcedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN cobcodigo in ('58', '017','021') THEN 'REDES'
                    WHEN cobcodigo in ('55', '014', '021') THEN 'REDES ROSAL'
                    WHEN cobcedula ='11007178493' THEN 'REDES'
                    WHEN cobcedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'ROSAL' END) as VIVERO, doctipo||to_char(mcnfecha, 'month') as TIPO,
                    SUM(mngmcn.mcnvalcred) AS VALOR
            
            FROM  manager_ROSAL.mngmcn 
                    LEFT JOIN manager_ROSAL.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_ROSAL.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_ROSAL.vendedor  on docvende  = vencodigo 
                    LEFT JOIN manager_ROSAL.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_ROSAL.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA >='2024-01-01' 
                     AND MCNCUENTA='13050501'
                    AND mcnvincula NOT IN ('900367275','901352762')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
                  
                    

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            WHEN mcncuenta = '53053502' THEN 'OBSEQUIOS'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    WHEN mcncuenta = '53053502' THEN (mcnvaldebi + mcnvalcred)
                    ELSE mcnparci_o
                  END) as VALOR
            FROM manager_sanjoaquin.mngmcn
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.vendedor  on docvende  = vencodigo 
                    LEFT JOIN manager_sanjoaquin.mngcco    on docccosto = ccocodigo
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
            WHERE MCNFECHA >='2024-01-01'
                    AND frpcodigo NOT IN ('02')
                    /*AND docestado='c'*/
                    
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
    
            UNION 
    
            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,cobcedula as CEDULA, cobnombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            
            SUM(mngmcn.mcnvalcred) AS VALOR
    
            FROM  manager_sanjoaquin.mngmcn 
                    LEFT JOIN manager_sanjoaquin.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN manager_sanjoaquin.formapago on docforpago = frpcodigo
                    LEFT JOIN manager_sanjoaquin.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN manager_sanjoaquin.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN manager_sanjoaquin.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA >='2024-01-01' 
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND frpcodigo NOT IN ('02')
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
                    group by 1,2,3,4,5,6,7,8,9,10,11,12

            UNION
            SELECT
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            WHEN mcncuenta = '53053502' THEN 'OBSEQUIOS'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
            
            sum(CASE
                    WHEN SUBSTRING(doctipo FROM 1 FOR 2) = 'DV' THEN mcnparci_o * -1
                    WHEN mcncuenta = '53053502' THEN (mcnvaldebi + mcnvalcred)
                    ELSE mcnparci_o
                  END) as VALOR
            FROM mng_agricola.mngmcn
                    LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                    LEFT JOIN mng_agricola.vendedor  on docvende  = vencodigo 
                    LEFT JOIN mng_agricola.mngcco    on docccosto = ccocodigo
                    LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    WHERE MCNFECHA >='2024-01-01'
                    /*AND docestado='c'*/
                    AND ccocodigo NOT IN ('AR')
                    AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
                    AND mcnproduct<>'.' and mcncuenta between '14' and '1499999'
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12
            
            UNION 
            
            SELECT 
                    EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                    to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
                    docvende as cod_ven,
                    frpcodigo as codfp,
                    CASE 
                    WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
                    ELSE 'VENTAS' END as FORMA_PAGO, 
                    vencodigo, cobcedula as CEDULA, cobnombre as VENDEDOR,
                    cconombre as VIVERO,doctipo||to_char(docfecha, 'month') as TIPO,
                    
                    SUM(mngmcn.mcnvalcred) AS VALOR
            
            FROM  mng_agricola.mngmcn 
                    LEFT JOIN mng_agricola.VINCULADO ON MCNVINCULA = vinculado.VINCEDULA
                    LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
                    LEFT JOIN mng_agricola.formapago on docforpago = frpcodigo
                    LEFT JOIN mng_agricola.VENDEDOR 	ON docvende = VENCODIGO
                    LEFT JOIN mng_agricola.mngtdc on (docclase,doctipo)=(tdcclase,tdctipo)
                    LEFT JOIN mng_agricola.COBRADOR 	ON MCNCOBRA = COBRADOR.COBCODIGO
                    LEFT JOIN mng_agricola.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
            WHERE MCNFECHA >='2024-01-01'
                    AND ccocodigo NOT IN ('AR')
                    AND frpcodigo NOT IN ('02')
                    AND MCNCUENTA 	BETWEEN '13050501' AND '13050501'
                    AND MNGMCN.MCNCLASE IN ('0000','FV00')
                    GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12

            UNION

            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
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
                WHERE MCNFECHA >=	'2024-01-01' 
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                SELECT 
                EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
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
                WHERE MCNFECHA >=	'2024-01-01'
                    AND (mcncuenta ='136530' or mcncuenta = '429553')

                UNION

                
                    SELECT 
                        EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
                        to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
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
                    WHERE MCNFECHA >='2024-01-01'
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
            producto.prolinea,         
            producto.proubicaci as seccion,  producto.produra as dias,
            producto.procorto||' '||talla.tllnombre as planta, 
            probodega.pbdstokmax,
            SUM(probodega.pbdrsvdo_s) as meta,
            SUM(probodega.pbdrsvdo_e) as nueva_meta
            FROM manager_rosal.producto 
            LEFT JOIN manager_rosal.talla ON producto.protalla = talla.tllcodigo
            LEFT JOIN manager_rosal.parametro AS ord ON ord.parcodigo=producto.procateg2
            LEFT JOIN manager_rosal.parametro AS div_uni ON div_uni.parcodigo=producto.procateg3
            LEFT JOIN manager_rosal.probodega ON producto.procodigo=probodega.pbdproduct
            WHERE  procateg3!=''
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15


            "
        );
    }
    public static function get_dotacion($arg) {

        return PG::query(
            "
            SELECT
            vinnombre as nombre,
            to_char(docfecha, 'MM/YYYY')as mes,
            mcnnewuser,
            CASE
            WHEN docempresa = '101' THEN 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.'
           

                  END AS VIVERO,
            SUM(mcnparci_o)AS VALOR, SUM(mcncantid)AS CANT
              FROM manager_rosal.mngmcn
              LEFT JOIN manager_rosal.vinculado ON vinculado.vincedula=mngmcn.mcnvincula
              LEFT JOIN manager_rosal.producto ON producto.procodigo=mngmcn.mcnproduct
            LEFT JOIN manager_ROSAL.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
            LEFT JOIN manager_ROSAL.mngcco    on docccosto = ccocodigo
              WHERE mcnfecha >= '2024-01-01'
            AND mcnbodega='RO010'
            AND mcnvalcred >0
            AND mcnnewuser='KSANCHEZ'
            GROUP BY 1,2,3,4

            union

            SELECT
            vinnombre as nombre,
            to_char(docfecha, 'MM/YYYY') as mes,
            mcnnewuser,
            CASE
            WHEN docempresa = '103' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
           
            ELSE docempresa

                  END AS VIVERO,
            SUM(mcnparci_o)AS VALOR, SUM(mcncantid)AS CANT
            FROM manager_sanjoaquin.mngmcn
            LEFT JOIN manager_sanjoaquin.vinculado ON vincedula=mcnvincula
            LEFT JOIN manager_sanjoaquin.producto ON producto.procodigo=mngmcn.mcnproduct
            LEFT JOIN manager_sanjoaquin.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
            LEFT JOIN manager_sanjoaquin.mngcco    on docccosto = ccocodigo
            WHERE mcnfecha >= '2023-01-01'
            AND mcnbodega='SJ010'
            AND mcnvalcred >0
            AND mcnnewuser='KSANCHEZ'
            GROUP BY 1,2,3,4

            union

            SELECT
            vinnombre as nombre,
            to_char(docfecha, 'MM/YYYY')as Mes,
            mcnnewuser,
            CASE
            WHEN docempresa = '102' THEN  'VIVERO BIOFERTIL PEREIRA'
            ELSE docempresa

                  END AS VIVERO,
            SUM(mcnparci_o)AS VALOR, SUM(mcncantid)AS CANT
            FROM mng_agricola.mngmcn
            LEFT JOIN mng_agricola.vinculado ON vincedula=mcnvincula
            LEFT JOIN mng_agricola.producto ON producto.procodigo=mngmcn.mcnproduct
            LEFT JOIN mng_agricola.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
            LEFT JOIN mng_agricola.mngcco    on docccosto = ccocodigo
            WHERE mcnfecha >= '2023-01-01'
            AND mcnbodega='VB10'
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
	TRIM(mcnproduct) as cod,
	TRIM(proubicaci) as seccion,
	producto.procorto||' '||talla.tllnombre as planta,
	TRIM(pronombre) as producto,
	EXTRACT(MONTH FROM mcnfecha) as num_mes,
	to_char(mcnfecha, 'MM/YYYY') AS mcnfecha,
   
	CASE
		
        WHEN vencedula ='31531562' THEN 'BOSQUE TROPICAL'
        WHEN vencedula ='1130585370' THEN 'SAN JOAQUIN'
        WHEN docvincula ='901352762' THEN 'AGRICOLA'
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
	mcnfecha >= '2023-06-01'  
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
	to_char(mcnfecha, 'MM/YYYY') AS mcnfecha,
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
	mcnfecha >= '2023-06-01'  
    AND prolinea IN ('20','40','26','33')
GROUP BY 1,2,3,4,5,6
ORDER BY 1,2,3,4
            "
            ,
        'SISANT'
        );
    }

    public static function get_pedidos_automaticos($arg) {

        return PG::query(
            "
              
            SELECT
	TRIM(mcnproduct) as cod,
	TRIM(proubicaci) as seccion,
	producto.procorto||' '||talla.tllnombre as planta,
	TRIM(pronombre) as producto,
	EXTRACT(MONTH FROM mcnfecha) as num_mes,
	to_char(mcnfecha, 'MM/YYYY') AS mcnfecha,
	sum(mcncanti_o) AS remisionado,
	sum(mcnparci_o) AS facturado
FROM manager_rosal.mngmcn
LEFT JOIN manager_rosal.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
LEFT JOIN manager_rosal.producto ON procodigo=mcnproduct
LEFT JOIN manager_rosal.talla ON protalla=tllcodigo
WHERE 
	mcncantid <> 0 AND 
	mcnclase = 'RM00' AND 
	mcnINDINV = 'E' /*AND 
	mcnfecha >= '2024-01-01' */
    AND prolinea IN ('20','40','26','33')
GROUP BY 1,2,3,4,5,6
ORDER BY 1,2,3,4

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
            AND prolinea IN ('20','40','26','36')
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
            EXTRACT(YEAR FROM mcnfecha) as fecha, EXTRACT(MONTH FROM mcnfecha) AS num_mes,
            to_char(mcnfecha, 'MM/YYYY') AS MES,to_char((mcnfecha + interval '1 month'), 'MM/YYYY') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN docclase IN ('DV00','DV01') THEN 'DEVOLUCION'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            'VIVERO EL JAZMIN 106' as VIVERO,doctipo||to_char(mcnfecha, 'month') as TIPO,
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
            /*AND docestado='c'*/
            /*AND frpnombre NOT IN ('2 CREDITO CLIENTES')*/
            AND (docclase LIKE 'FV%' or  docclase LIKE 'DV%' or docclase='0000')
            and mcncuenta LIKE '14%'
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12

        UNION

            SELECT 
            EXTRACT(YEAR FROM docfecha) as fecha, EXTRACT(MONTH FROM docfecha) AS num_mes,
            to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
            docvende as cod_ven,
            frpcodigo as codfp,
            CASE 
            WHEN mcncuenta = '136530' THEN 'FALTANTES'
            WHEN mcncuenta = '429553' THEN 'SOBRANTES'
            ELSE 'VENTAS' END as FORMA_PAGO, 
            vencodigo,vencedula as CEDULA,vennombre as VENDEDOR,
            'VIVERO EL JAZMIN 106' AS VIVERO,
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
            to_char(docfecha, 'MM/YYYY') AS MES, to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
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
        SELECT  to_char((nmvfecha + interval '1 month'), 'MM/YYYY') as mes, TRIM(nmvvincula) as nmvvincula,  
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
        AND nmvclasenm IN ('NM01', 'LV01')
        AND nmvconcept NOT IN ('400','401','402','403', '010','000','200','201','202','204','205','206', '207', '211', '213', 
        '214', '292', '293', '294', '420', '467', '471', '474', '601', '602', '888', '900', '901')
       GROUP BY 1,2,3,4,5,6,7,8,9,10
       
     

            UNION

            SELECT  to_char((nmvfecha + interval '1 month'), 'MM/YYYY') as mes, TRIM(nmvvincula) as nmvvincula,  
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
        AND nmvclasenm IN ('NM03', 'LV03')
        AND nmvconcept NOT IN ('400','401','402','403', '010','000','200','201','202','204','205','206', '207', '211', '213', 
        '214', '292', '293', '294', '420', '467', '471', '474', '601', '602', '888', '900', '901')
       GROUP BY 1,2,3,4,5,6,7,8,9,10


            UNION

            SELECT  to_char((nmvfecha + interval '1 month'), 'MM/YYYY') as mes, TRIM(nmvvincula) as nmvvincula,  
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
        AND nmvclasenm IN ('NM02', 'LV02')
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
            SELECT  to_char((nmvfecha + interval '1 month'), 'MM/YYYY') as mes, TRIM(nmvvincula) as nmvvincula,  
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
       AND nmvclasenm IN ('NM06', 'LV06')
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
        select to_char(docfecha, 'MM/YYYY') as fecha, EXTRACT(YEAR FROM docfecha) as año,
            to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p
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
        AND prolinea IN('27','29','12','16','36','23')
        AND mcnvincula NOT IN ('900367275', '901352762')
and mcnproduct <>'.' and mcncuenta between '14' and '1499999' and (mcnclase between 'FV' AND 'FVZZ' OR mcnclase BETWEEN 'DV' AND 'DVZZ')
GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14


union

select to_char(docfecha, 'MM/YYYY') as fecha, EXTRACT(YEAR FROM docfecha) as año,
to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p,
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
AND prolinea IN('27','29','12','16', '23','36')
and mcnproduct <>'.' and mcncuenta between '14' and '1499999' and (mcnclase between 'FV' AND 'FVZZ' OR mcnclase BETWEEN 'DV' AND 'DVZZ')
GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14


union

select to_char(docfecha, 'MM/YYYY') as fecha, EXTRACT(YEAR FROM docfecha) as año,
 to_char((docfecha + interval '1 month'), 'MM/YYYY') as mes_p
,EXTRACT(MONTH FROM docfecha) AS num_mes
,prolinea as cod_linea,linnombre as linea
,mcnbodega as cod_bodega, bodnombre as bodega
,pbdexiste as saldo,frpnombre as FORMA_PAGO
,mcnvende as cod_vende,vencedula as cedula_vende,vennombre as vendedor
,mngcco.cconombre as vivero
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
AND prolinea IN('27','29','12','16', '23','36')
and mcnproduct <>'.' and mcncuenta between '14' and '1499999' and (mcnclase between 'FV' AND 'FVZZ' OR mcnclase BETWEEN 'DV' AND 'DVZZ')
GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14

ORDER BY 1,2,3,4,5,6

            " 
            
              );
        
    }

          
    public static function get_ventas_lineaSA($arg) {

        return PG::query(
            
            "        
select 
to_char(docfecha, 'MM/YYYY') as fecha, EXTRACT(YEAR FROM docfecha) as año,
 to_char((docfecha + interval '1 month'), 'MM/YYYY
 ') as mes_p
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
from mng_jazmin_1.mngmcn
left join mng_jazmin_1.mngdoc on (docempresa,docclase,docvinkey,doctipo,docnumero)=(mcnempresa,mcnclase,mcnvinkey,mcntipodoc,mcnnumedoc)
left join mng_jazmin_1.producto on procodigo = mcnproduct
left join mng_jazmin_1.vendedor on mcnvende = vencodigo
left join mng_jazmin_1.bodega on bodcodigo = mcnbodega
left join mng_jazmin_1.linea on lincodigo = prolinea
left join mng_jazmin_1.formapago on docforpago = frpcodigo
left join mng_jazmin_1.probodega on (pbdempresa,pbdproduct,pbdcuenta,pbdbodega,pbdunidad)=(mcnempresa,mcnproduct,mcncuenta,mcnbodega,mcnunidad)
LEFT JOIN mng_jazmin_1.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO
where mcnfecha >= '2021-01-01'
AND prolinea IN('27','29','12','16', '23','36')
and mcnproduct <>'.' and mcncuenta between '14' and '1499999' and (mcnclase between 'FV' AND 'FVZZ' OR mcnclase BETWEEN 'DV' AND 'DVZZ')
GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14

ORDER BY 1,2,3,4,5,6

            "
            , 'JAZMIN'
            
      
        );
        
    }

    public static function get_stocks_products($arg) {

        return PG::multi_query(
            [
                "
                SELECT 
                TRIM(pbdproduct) as procodigo, TRIM(pronombre) as pronombre, 
                prorefe, TRIM(prolinea) as prolinea, linnombre, pbdexiste,
                pbdstokmax, 
                CASE
                WHEN prolinea IN ('25','15','17') THEN 2
                WHEN prolinea IN ('22', '11') THEN 3
                ELSE 1 END as meses, 
                CASE
                WHEN pbdbodega='RO01' THEN 'ARTESANIAS Y VIVERO EL ROSAL S.A.S.'
                END as vivero, 
                TRIM (pbdbodega) as pbdbodega, pbdunidad, pbdactivo
           FROM manager_rosal.probodega
           LEFT JOIN manager_rosal.producto ON procodigo = pbdproduct
           LEFT JOIN manager_rosal.linea ON lincodigo = prolinea
           WHERE pbdbodega= 'RO01'
           AND pbdempresa = '101'
           AND prolinea NOT IN ('16', '20', '27', '29', '33','22')

           UNION

           SELECT 
                TRIM(pbdproduct) as procodigo, TRIM(pronombre) as pronombre, 
                prorefe, TRIM(prolinea) as prolinea, linnombre, pbdexiste,
                pbdstokmax, 
                CASE
                WHEN prolinea IN ('25','15','17') THEN 2
                WHEN prolinea IN ('22', '11') THEN 3
                ELSE 1 END as meses,
                CASE
                WHEN pbdbodega='SJ01' THEN 'ARTESANIAS Y VIVERO SAN JOAQUIN'
                WHEN pbdbodega='SJ03' THEN 'ART. Y VIVERO BOSQUE TROPICAL'
                END as vivero,
                TRIM (pbdbodega) as pbdbodega, pbdunidad, pbdactivo
           FROM manager_sanjoaquin.probodega
           LEFT JOIN manager_sanjoaquin.producto ON procodigo = pbdproduct
           LEFT JOIN manager_sanjoaquin.linea ON lincodigo = prolinea
           WHERE pbdbodega IN ('SJ03', 'SJ01')
           AND pbdempresa = '103' 
           AND prolinea NOT IN ('16', '20', '27', '29', '33')

           UNION

           SELECT 
                TRIM(pbdproduct) as procodigo, TRIM(pronombre) as pronombre, 
                prorefe, TRIM(prolinea) as prolinea, linnombre, pbdexiste,
                pbdstokmax, 
                CASE
                WHEN prolinea IN ('25','15','17') THEN 2
                WHEN prolinea IN ('22', '11') THEN 3
                ELSE 1 END as meses,
                CASE
                WHEN pbdbodega='VB05' THEN 'VIVERO BIOFERTIL PEREIRA'
                END as vivero,
                TRIM (pbdbodega) as pbdbodega, pbdunidad, pbdactivo
           FROM mng_agricola.probodega
           LEFT JOIN mng_agricola.producto ON procodigo = pbdproduct
           LEFT JOIN mng_agricola.linea ON lincodigo = prolinea
           WHERE pbdbodega IN ('VB05')
           AND pbdempresa = '102' 
           AND prolinea NOT IN ('16', '20', '27', '29', '33')

           ORDER BY procodigo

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
            WHERE producto.prolinea IN ('09','02','05','90','91','92','93','94','95','96','29','27', '11', '03')
            AND procateg3!=''
            GROUP BY 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17


            "
        );
    }

    public static function get_facturas_bigfertil($arg) {

        return PG::query(
            "
            SELECT
            to_char(docfecha, 'MM/YYYY') AS mes, EXTRACT(YEAR FROM docfecha) AS año,
            vencedula, vennombre, EXTRACT(MONTH FROM docfecha) AS num_mes,
            (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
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
        GROUP BY mes, vencedula, vennombre, vivero, num_mes, año

        union

        SELECT
            to_char(docfecha, 'MM/YYYY') AS mes, EXTRACT(YEAR FROM docfecha) AS año,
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
        GROUP BY mes, vencedula, vennombre, vivero, num_mes, año

        union
        SELECT
            to_char(docfecha, 'MM/YYYY') AS mes, EXTRACT(YEAR FROM docfecha) AS año,
            vencedula, vennombre, EXTRACT(MONTH FROM docfecha) AS num_mes,
            (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'VIVERO BIOFERTIL PEREIRA' END) as VIVERO,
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
        GROUP BY mes, vencedula, vennombre, vivero, num_mes, año
        
            "
        );
    }

    public static function get_facturas_bigfertil_Jazmin($arg) {

        return PG::query(
            "
            SELECT
            to_char(docfecha, 'MM/YYYY') AS mes, EXTRACT(YEAR FROM docfecha) AS año,
            vencedula, vennombre, EXTRACT(MONTH FROM docfecha) AS num_mes,
            (CASE
                    WHEN vencedula ='6446481' THEN 'ZONA SUR'
                    WHEN vencedula ='1116724190' THEN 'ZONA NORTE'
                    WHEN vencedula ='1112298568' THEN 'ZONA CENTRO'
                    WHEN vencedula ='1112101151' THEN 'REDES'
                    WHEN vencedula ='1007178493' THEN 'REDES'
                    WHEN vencedula ='1116273798' or doctipo IN ('FER3', 'FVAC', 'DVPE') THEN 'PECES'
                    ELSE 'VIVERO EL JAZMIN 106' END) as VIVERO,
            COUNT(DISTINCT docnumero) AS total_facturas,
            COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS total_facturas_con_producto,
            CAST(COUNT(DISTINCT CASE WHEN prolinea = '12' THEN docnumero END) AS DECIMAL) / COUNT(DISTINCT docnumero) as promedio
        FROM mng_jazmin_1.mngmcn
        LEFT JOIN mng_jazmin_1.mngdoc ON (docempresa, docclase, docvinkey, doctipo, docnumero) = (mcnempresa, mcnclase, mcnvinkey, mcntipodoc, mcnnumedoc)
        LEFT JOIN mng_jazmin_1.producto ON procodigo = mcnproduct
        LEFT JOIN mng_jazmin_1.linea ON lincodigo = prolinea
        LEFT JOIN mng_jazmin_1.vendedor ON mcnvende = vencodigo
        WHERE docfecha >= '2023-01-01'
        AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
        AND mcnproduct<>'.' AND mcncuenta between '14' and '1499999'
        GROUP BY mes, vencedula, vennombre, vivero, num_mes, año
        
            "
            ,'JAZMIN'
        );
    }
    public static function get_hora_ventas($arg) {

        return PG::query(
            "
            SELECT
            
            docfecha,
            EXTRACT(dow FROM docfecha) as FECHA_DOC
            ,docnewfec AS hora
            ,docccosto as CLASE
            ,doctipo || docnumero as TIPO
            from manager_rosal.mngdoc
            /*LEFT JOIN manager_rosal.mngdoc on (MCNEMPRESA,MCNCLASE,MCNNUMEDOC)=(DOCEMPRESA,DOCCLASE,DOCNUMERO)*/
            where docfecha >= '2025-01-01'            
            AND docclase LIKE'FV%' 
            /*AND mcncuenta LIKE '14%'*/
            AND docempresa='101'
            AND docvende NOT IN ('04','34','60','05','40','56', '55', '58', '83', '.')
            
            /*GROUP BY 1,2,3,4,5*/

        /*UNION 
        SELECT
            
            docfecha,
            EXTRACT(dow FROM docfecha) as FECHA_DOC
            ,docnewfec AS hora
            ,mcnccosto as CLASE
            ,mcntipodoc as TIPO
            ,mcnnumedoc as NUMERO
            ,sum(mcnparci_o) as TOTAL
            from manager_sanjoaquin.mngmcn
            LEFT JOIN manager_sanjoaquin.mngdoc on (MCNEMPRESA,MCNCLASE,MCNNUMEDOC)=(DOCEMPRESA,DOCCLASE,DOCNUMERO)
            where DOCFECHA >= '2025-01-01'
            AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
            AND mcnproduct<>'.' AND mcncuenta between '14' and '1499999'
            AND MCNEMPRESA='103'
            
            
            GROUP BY 1,2,3,4,5,6

            UNION 
        SELECT
            
            docfecha,
            EXTRACT(dow FROM docfecha) as FECHA_DOC
            ,docnewfec AS hora
            ,mcnccosto as CLASE
            ,mcntipodoc as TIPO
            ,mcnnumedoc as NUMERO
            ,sum(mcnparci_o) as TOTAL
            from mng_agricola.mngmcn
            LEFT JOIN mng_agricola.mngdoc on (MCNEMPRESA,MCNCLASE,MCNNUMEDOC)=(DOCEMPRESA,DOCCLASE,DOCNUMERO)
            where DOCFECHA >= '2025-01-01'
            AND (docclase between 'FV' AND 'FVZZ' or  docclase between 'DV' AND 'DVZZ')
            AND mcnproduct<>'.' AND mcncuenta between '14' and '1499999'
            AND MCNEMPRESA='102'
            
            
            GROUP BY 1,2,3,4,5,6*/
           

        ORDER BY 1,4,5
        
            "
        );
    }

    
    public static function get_proveedores_precios($arg) {

        return PG::query(
            "
            SELECT
    mcnfecha, 
    TRIM(mcnproduct) as procodigo, 
    TRIM(pronombre) as pronombre, TRIM(prolinea) as prolinea, linnombre,
    TRIM(mcnbodega) as pbdbodega,
    mcnparci_o::INTEGER, 
    mcncanti_o::INTEGER,
    mcnvincula, 
    vinnombre
FROM (
    SELECT
        m.mcnfecha, 
        m.mcnproduct,
        p.pronombre, p.prolinea,
        l.linnombre, m.mcnbodega,
        m.mcnparci_o::INTEGER, 
        m.mcncanti_o::INTEGER,
        m.mcnvincula, 
        v.vinnombre,
        ROW_NUMBER() OVER (PARTITION BY m.mcnproduct ORDER BY m.mcnfecha DESC) as rn
    FROM manager_rosal.mngmcn m
    LEFT JOIN manager_rosal.vinculado v ON m.mcnvincula = v.vincedula
    LEFT JOIN manager_rosal.producto p ON p.procodigo = m.mcnproduct
    LEFT JOIN manager_rosal.linea l ON l.lincodigo = p.prolinea
    WHERE
        (m.mcncuenta BETWEEN '14' AND '14999999') AND
        (m.mcnclase BETWEEN 'EN' AND 'ENZZ') AND
        (m.mcncanti_o::INTEGER IS NOT NULL) AND m.mcncanti_o::INTEGER <> 0 AND
        (m.mcnparci_o::INTEGER / m.mcncanti_o::INTEGER) > 0 AND
        m.mcnindinv = 'E'
) AS subquery
WHERE subquery.rn = 1

union

SELECT
    mcnfecha, 
    TRIM(mcnproduct) as procodigo, 
    TRIM(pronombre) as pronombre, TRIM(prolinea) as prolinea, linnombre,
    TRIM(mcnbodega) as pbdbodega,
    mcnparci_o::INTEGER, 
    mcncanti_o::INTEGER,
    mcnvincula, 
    vinnombre
FROM (
    SELECT
        m.mcnfecha, 
        m.mcnproduct,
        p.pronombre, p.prolinea,
        l.linnombre, m.mcnbodega,
        m.mcnparci_o::INTEGER, 
        m.mcncanti_o::INTEGER,
        m.mcnvincula, 
        v.vinnombre,
        ROW_NUMBER() OVER (PARTITION BY m.mcnproduct ORDER BY m.mcnfecha DESC) as rn
    FROM manager_sanjoaquin.mngmcn m
    LEFT JOIN manager_sanjoaquin.vinculado v ON m.mcnvincula = v.vincedula
    LEFT JOIN manager_sanjoaquin.producto p ON p.procodigo = m.mcnproduct
    LEFT JOIN manager_sanjoaquin.linea l ON l.lincodigo = p.prolinea
    WHERE
        (m.mcncuenta BETWEEN '14' AND '14999999') AND
        (m.mcnclase BETWEEN 'EN' AND 'ENZZ') AND
        (m.mcncanti_o::INTEGER IS NOT NULL) AND m.mcncanti_o::INTEGER <> 0 AND
        (m.mcnparci_o::INTEGER / m.mcncanti_o::INTEGER) > 0 AND
        m.mcnindinv = 'E'
) AS subquery
WHERE subquery.rn = 1

union 

SELECT
    mcnfecha, 
    TRIM(mcnproduct) as procodigo, 
    TRIM(pronombre) as pronombre, TRIM(prolinea) as prolinea, linnombre,
    TRIM(mcnbodega) as pbdbodega,
    mcnparci_o::INTEGER, 
    mcncanti_o::INTEGER,
    mcnvincula, 
    vinnombre
FROM (
    SELECT
        m.mcnfecha, 
        m.mcnproduct,
        p.pronombre, p.prolinea,
        l.linnombre, m.mcnbodega,
        m.mcnparci_o::INTEGER, 
        m.mcncanti_o::INTEGER,
        m.mcnvincula, 
        v.vinnombre,
        ROW_NUMBER() OVER (PARTITION BY m.mcnproduct ORDER BY m.mcnfecha DESC) as rn
    FROM mng_agricola.mngmcn m
    LEFT JOIN mng_agricola.vinculado v ON m.mcnvincula = v.vincedula
    LEFT JOIN mng_agricola.producto p ON p.procodigo = m.mcnproduct
    LEFT JOIN mng_agricola.linea l ON l.lincodigo = p.prolinea
    WHERE
        (m.mcncuenta BETWEEN '14' AND '14999999') AND
        (m.mcnclase BETWEEN 'EN' AND 'ENZZ') AND
        (m.mcncanti_o::INTEGER IS NOT NULL) AND m.mcncanti_o::INTEGER <> 0 AND
        (m.mcnparci_o::INTEGER / m.mcncanti_o::INTEGER) > 0 AND
        m.mcnindinv = 'E'
) AS subquery
WHERE subquery.rn = 1

	    

            "
        );
    }

    public static function get_Metas_Ventas($arg) {

        return PG::query(
            "
            SELECT TRIM(pbdproduct) as cod,  
            TRIM(pronombre) as producto,
            CASE
               WHEN mcnvende = '05' and pbdbodega='BQ99' THEN 'BOSQUE'
               WHEN mcnvende = '56' and pbdbodega='SJ99' THEN 'SAN JOAQUIN'
               WHEN mcnvende = '40' and pbdbodega='AR99' THEN 'AGRICOLA'
               WHEN mcnvende = '60' and pbdbodega='ZS99' THEN 'SUR'
               WHEN mcnvende = '34' and pbdbodega='ZC99' THEN 'CENTRO'
               WHEN mcnvende = '04' and pbdbodega='ZN99' THEN 'NORTE'
               WHEN mcntipodoc = 'RPT1' and pbdbodega='RO99' THEN 'ROSAL'
               WHEN pbdbodega='JZ99' THEN 'JAZMIN'
               /*ELSE  'SA'*/
               END as Vivero,
            pbdstokmin, pbdstokmax, pbdrsvdo_e as meta_nueva, 
                  pbdrsvdo_s as meta_ant, 
               to_char(mcnfecha, 'MM/YYYY') AS mcnfecha,
               
               SUM(CASE
               WHEN mcnvende = '05' and pbdbodega='BQ99' and mcnclase = 'RM00' THEN (mcncanti_o) 
               WHEN mcnvende = '56' and pbdbodega='SJ99' and mcnclase = 'RM00' THEN (mcncanti_o) 
               WHEN mcnvende = '40' and pbdbodega='AR99' and mcnclase = 'RM00' THEN (mcncanti_o) 
               WHEN mcnvende = '60' and pbdbodega='ZS99' and mcnclase = 'RM00' THEN (mcncanti_o) 
               WHEN mcnvende = '34' and pbdbodega='ZC99' and mcnclase = 'RM00' THEN (mcncanti_o) 
               WHEN mcnvende = '04' and pbdbodega='ZN99' and mcnclase = 'RM00' THEN (mcncanti_o) 
               WHEN mcntipodoc = 'RPT1' and pbdbodega='RO99' and mcnclase = 'RM00' THEN (mcncanti_o)
               /*ELSE 
            (CASE 
                WHEN mcnclase='RM00' THEN mcncanti_o
                ELSE 0
            END)*/
                   
                END) as remisionado
               
             FROM manager_rosal.mngmcn
             LEFT JOIN manager_rosal.probodega ON pbdproduct=mcnproduct
             LEFT JOIN manager_rosal.producto ON procodigo=pbdproduct
             
            WHERE pbdbodega IN ('ZN99', 'ZS99', 'ZC99', 'BQ99', 'SJ99', 'JZ99', 'RO99', 'AR99'/*, 'RO04'*/)
            AND  prolinea IN ('20', '40', '33', '26')
            AND mcnfecha >= '2024-10-01'
           
            AND mcnclase='RM00'
             AND mcnindinv = 'S'
             AND mcncuenta between '14050201' and '146599'
           
             GROUP BY 1,2,3,4,5,6,7,8
             
             "
            );
    }
    public static function get_Metas_Jazmin($arg) {

        return PG::query(
            "
            SELECT TRIM(procodigo) as cod,  
            TRIM(pronombre) as producto,
            CASE
            WHEN mcntipodoc = 'RV03' THEN 'SUR'
            WHEN mcntipodoc = 'RV02'  THEN 'CENTRO'
            WHEN mcntipodoc = 'RV01'  THEN 'NORTE'
            WHEN mcntipodoc='RMVJ' THEN 'JAZMIN'
               END as Vivero,
            mcndcto3 as meta_nueva, 
            mcndcto4 as meta_ant, 
               to_char(mcnfecha, 'MM/YYYY') AS mcnfecha,
               
               SUM (mcncanti_o) as remisionado
               
             FROM mng_jazmin_1.mngmcn
             
             LEFT JOIN mng_jazmin_1.producto ON procodigo=mcnproduct
             
             WHERE mcnbodega='RO03'
             AND prolinea IN ('20', '40', '33', '26')
             AND mcnfecha >= '2024-10-01'
             AND mcncantid <> 0 
               AND  mcnINDINV = 'E'
           
             GROUP BY 1,2,3,4,5,6
             
            " ,
        'SISANT'

            );
    }
    public static function get_Cartera($arg) {

        return PG::query(
            "
            SELECT mcntipodoc,mcnnumedoc,mcnfecha,mcnclacru1,mcntipcru1,mcnnumcru1,mcncuocru1,mcncuenta,mcnvincula,VINNOMBRE,mcnsucvin, 
mcnfecini,mcnvaldebi,mcnvalcred, mcnsaldodb,mcnsaldocr,mcnindinv,mcnvende,VINPLAZOPR,mcnplazo,CTANOMBRE,VGRNOMBRE,vennombre,mcnempresa,ccocodigo,cconombre


FROM MANAGER_ROSAL.MNGMCN 
LEFT JOIN MANAGER_ROSAL.VINCULADO ON VINCEDULA=MCNVINCULA
LEFT JOIN MANAGER_ROSAL.MNGCTA ON CTACODIGO=MCNCUENTA
LEFT JOIN MANAGER_ROSAL.VINGRUPO ON VGRCODIGO=VINGRUPO
LEFT JOIN MANAGER_ROSAL.VENDEDOR ON VENCODIGO=MCNVENDE
LEFT JOIN manager_ROSAL.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO

WHERE (MNGMCN.mcnfecha Between '2015-01-01' And '2025-12-31')
AND (MCNSALDODB-MCNSALDOCR<>'0') 
and MCNCUENTA='13050501' 
and MCNEMPRESA='101'

union

SELECT mcntipodoc,mcnnumedoc,mcnfecha,mcnclacru1,mcntipcru1,mcnnumcru1,mcncuocru1,mcncuenta,mcnvincula,VINNOMBRE,mcnsucvin, 
mcnfecini,mcnvaldebi,mcnvalcred, mcnsaldodb,mcnsaldocr,mcnindinv,mcnvende,VINPLAZOPR,mcnplazo,CTANOMBRE,VGRNOMBRE,vennombre,mcnempresa,ccocodigo,cconombre


FROM manager_sanjoaquin.mngmcn 
LEFT JOIN manager_sanjoaquin.VINCULADO ON VINCEDULA=MCNVINCULA
LEFT JOIN manager_sanjoaquin.MNGCTA ON CTACODIGO=MCNCUENTA
LEFT JOIN manager_sanjoaquin.VINGRUPO ON VGRCODIGO=VINGRUPO
LEFT JOIN manager_sanjoaquin.VENDEDOR ON VENCODIGO=MCNVENDE
LEFT JOIN manager_sanjoaquin.MNGCCO 	ON MCNCCOSTO = MNGCCO.CCOCODIGO

WHERE (MNGMCN.mcnfecha Between '2015-01-01' And '2025-12-31')
AND (MCNSALDODB-MCNSALDOCR<>'0') 
and MCNCUENTA='13050501' 
and MCNEMPRESA='103'
             
            " 

            );
    }

    public static function get_bodegas_Metas($arg) {

        return PG::query(
            "
            SELECT 
TRIM (probodega.pbdproduct) as cod, 
producto.pronombre as producto, 
CASE
WHEN pbdbodega='BQ99' THEN 'BOSQUE TROPICAL'
WHEN pbdbodega='SJ99' THEN 'SAN JOAQUIN'
WHEN pbdbodega='AR99' THEN 'AGRICOLA'
WHEN pbdbodega='ZS99' THEN 'SUR'
WHEN pbdbodega='ZC99' THEN 'CENTRO'
WHEN pbdbodega='ZN99' THEN 'NORTE'
WHEN pbdbodega='RO99' THEN 'ROSAL'
WHEN pbdbodega= 'JZ99' THEN 'JAZMIN'
WHEN pbdbodega= 'RO03' THEN 'TOTAL'
END as vivero,
probodega.pbdexiste as remisionado,  
probodega.pbdstokmax,
 probodega.pbdrsvdo_e as meta_nueva, 
probodega.pbdrsvdo_s as meta_ant
FROM manager_rosal.probodega
LEFT JOIN manager_rosal.producto ON producto.procodigo= probodega.pbdproduct
WHERE probodega.pbdbodega IN ('RO99', 'BQ99', 'SJ99', 'AR99', 'JZ99', 'ZN99', 'ZS99', 'ZC99', 'RO03')
AND prolinea IN ('20', '40', '26', '33')
             
            " 

            );
    }


    public static function get_Lista_Precios($arg) {

        return PG::query(
            "
            SELECT 
            TRIM(cvpproduct) as codigo, pronombre, procorto, pronota, produra, cvpcatalog, cvpvalor
            FROM manager_rosal.catvtapro
            LEFT JOIN manager_rosal.producto ON procodigo=cvpproduct
            LEFT JOIN manager_rosal.cataventa ON catcodigo=cvpcatalog
            WHERE prolinea= '16'
            ORDER BY cvpproduct
             
            " 

            );
    }
    public static function get_Utilidad($arg) {

        return PG::query(
            "
            SELECT 
            TRIM(cvpproduct) as codigo, pronombre, procorto, pronota, produra, cvpcatalog, cvpvalor
            FROM manager_rosal.catvtapro
            LEFT JOIN manager_rosal.producto ON procodigo=cvpproduct
            LEFT JOIN manager_rosal.cataventa ON catcodigo=cvpcatalog
            WHERE prolinea= '16'
            ORDER BY cvpproduct
             
            " 

            );
    }
    public static function get_ventasxlineaxproductoSA($arg) {

        return PG::query(
            "
            SELECT mcnempresa, mcnproduct, mcnfecha, mcnvende, pronombre, mcnpreciob,  mcncanti_o, prolinea, mcnvincula,  (mcnpreciob* mcncanti_o) as total
FROM mng_jazmin_1.mngmcn
LEFT JOIN mng_jazmin_1.producto ON mcnproduct= procodigo
WHERE prolinea IN ('36', '23', '03', '37')
AND mcnvincula Not In ('901352762')
AND mcncuenta LIKE'14%'
AND mcnfecha >='2024-03-01'
AND (mcnclase LIKE 'FV%' OR mcnclase LIKE 'DV%' OR mcntipodoc = 'AJR2')
AND mcnINDINV = 'S'

ORDER BY mcnfecha
             
            " 
            , 'JAZMIN'

            );
    }


}
?>

