SELECT 
    m1.mcnempresa as empresa, 
    m1.mcntipodoc as tipodoc,
    m1.mcnnumedoc as numedoc,
    m1.mcnfecha as fecha,
    docvincula as nit,
    vinnombre as nombre_cliente,
    m1.mcnbodega as bod_e,
    m2.mcnbodega AS bod_s,
    m1.mcnproduct as codigo,
    vencedula as cedula_vendedor,
    vennombre as nombre_vendedor,
    proubicaci as seccion,
    pronombre as nombre,
    sum(m1.mcncanti_o) AS remisionado,
    sum(m1.mcnpreciox) AS facturado,
    sum(m1.mcnparci_o) as valor_total
FROM manager_ROSAL.mngmcn m1
LEFT JOIN manager_ROSAL.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(m1.mcnempresa,m1.mcnclase,m1.mcnvinkey,m1.mcntipodoc,m1.mcnnumedoc) 
LEFT JOIN manager_ROSAL.producto ON procodigo = m1.mcnproduct 
LEFT JOIN manager_ROSAL.vendedor ON vencodigo = docvende 
LEFT JOIN manager_ROSAL.sucursal ON succodigo = docsucurs 
LEFT JOIN manager_ROSAL.vinculado ON docvincula = vincedula 
LEFT JOIN manager_ROSAL.mngmcn AS m2 ON	m2.mcnempresa=m1.mcnempresa and 
					m2.mcnclase=m1.mcnclase and 
					m2.mcnvinkey=m1.mcnvinkey and 
					m2.mcntipodoc=m1.mcntipodoc and 
					m2.mcnnumedoc=m1.mcnnumedoc and 
					m2.mcnreg=m1.mcnreg-1
WHERE 
    m1.mcnfecha >='20230508' AND 
    m1.mcnclase = 'RM00' AND 
    m1.mcnINDINV = 'E' AND
    m1.mcncantid <> 0 AND 
    m1.mcntipodoc='RMV1' OR m1.mcntipodoc='RMV2' OR m1.mcntipodoc='RPT1' OR m1.mcntipodoc='RV01' OR m1.mcntipodoc='RV02' OR m1.mcntipodoc='RV03'
group by 1,2,3,4,5,6,7,8,9,10,11,12,13
ORDER BY 1,2,3,4,5
LIMIT 100;