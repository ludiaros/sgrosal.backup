<?php
$conn1 = pg_connect("host=192.168.2.180 dbname=postgres user=mng_dataview password=vistasrosal*") or die('Could not connect: ' . pg_last_error());
//$conn1 = pg_connect("host=192.168.2.185 dbname=postgres user=mng_dataview password=vistasrosal*") or die('Could not connect: ' . pg_last_error());

//Inventario de productos
<<<<<<< Updated upstream
$query = "
=======
/*$query = "
>>>>>>> Stashed changes
SELECT
    mng_agricola.producto.procodigo,
    mng_agricola.producto.pronombre,
    mng_agricola.probodega.pbdexiste,
    mng_agricola.empresa.empcodigo,
    mng_agricola.empresa.empnombre,
    mng_agricola.bodega.bodcodigo,
    mng_agricola.bodega.bodnombre
FROM mng_agricola.producto
LEFT JOIN mng_agricola.probodega ON mng_agricola.probodega.pbdproduct=mng_agricola.producto.procodigo
LEFT JOIN mng_agricola.empresa ON mng_agricola.empresa.empcodigo=mng_agricola.probodega.pbdempresa
LEFT JOIN mng_agricola.bodega ON mng_agricola.bodega.bodcodigo=mng_agricola.probodega.pbdbodega
WHERE mng_agricola.probodega.pbdexiste>0 AND bodcodigo IN ('VB05')
<<<<<<< Updated upstream
";
=======
";*/
>>>>>>> Stashed changes
/*$query = "
SELECT
    manager_rosal.producto.procodigo,
    manager_rosal.producto.pronombre,
    manager_rosal.probodega.pbdexiste,
    manager_rosal.empresa.empcodigo,
    manager_rosal.empresa.empnombre,
    manager_rosal.bodega.bodcodigo,
    manager_rosal.bodega.bodnombre
FROM manager_rosal.producto
LEFT JOIN manager_rosal.probodega ON manager_rosal.probodega.pbdproduct=manager_rosal.producto.procodigo
LEFT JOIN manager_rosal.empresa ON manager_rosal.empresa.empcodigo=manager_rosal.probodega.pbdempresa
LEFT JOIN manager_rosal.bodega ON manager_rosal.bodega.bodcodigo=manager_rosal.probodega.pbdbodega
WHERE manager_rosal.probodega.pbdexiste>0 AND bodcodigo IN ('RO01', 'RO05', 'FER6')
UNION
SELECT
    mng_agricola.producto.procodigo,
    mng_agricola.producto.pronombre,
    mng_agricola.probodega.pbdexiste,
    mng_agricola.empresa.empcodigo,
    mng_agricola.empresa.empnombre,
    mng_agricola.bodega.bodcodigo,
    mng_agricola.bodega.bodnombre
FROM mng_agricola.producto
LEFT JOIN mng_agricola.probodega ON mng_agricola.probodega.pbdproduct=mng_agricola.producto.procodigo
LEFT JOIN mng_agricola.empresa ON mng_agricola.empresa.empcodigo=mng_agricola.probodega.pbdempresa
LEFT JOIN mng_agricola.bodega ON mng_agricola.bodega.bodcodigo=mng_agricola.probodega.pbdbodega
WHERE mng_agricola.probodega.pbdexiste>0 AND bodcodigo IN ('VB05')
UNION
SELECT
    manager_sanjoaquin.producto.procodigo,
    manager_sanjoaquin.producto.pronombre,
    manager_sanjoaquin.probodega.pbdexiste,
    manager_sanjoaquin.empresa.empcodigo,
    manager_sanjoaquin.empresa.empnombre,
    manager_sanjoaquin.bodega.bodcodigo,
    manager_sanjoaquin.bodega.bodnombre
FROM manager_sanjoaquin.producto
LEFT JOIN manager_sanjoaquin.probodega ON manager_sanjoaquin.probodega.pbdproduct=manager_sanjoaquin.producto.procodigo
LEFT JOIN manager_sanjoaquin.empresa ON manager_sanjoaquin.empresa.empcodigo=manager_sanjoaquin.probodega.pbdempresa
LEFT JOIN manager_sanjoaquin.bodega ON manager_sanjoaquin.bodega.bodcodigo=manager_sanjoaquin.probodega.pbdbodega
WHERE manager_sanjoaquin.probodega.pbdexiste>0 AND bodcodigo IN ('SJ01', 'SJ03')
";*/
<<<<<<< Updated upstream
=======

//Consulta de remisiones
/*$query = "
SELECT
    m1.mcnempresa as empresa,
    m1.mcntipodoc as tipodoc,
    m1.mcnnumedoc as numero,
    m1.mcnfecha as fecha,
    docvincula as nit,
    vinnombre as nombre_cliente,
    mcnproduct as codigo,
    pronombre as nombre,
    m1.mcncanti_o AS remisionado,
    mcnpreciox AS facturado,
    m1.mcncanti_o-mcnpreciox as pendiente,
    mcnparci_o as valor_total,
    docvende as cod_vende,
    vencedula,
    vennombre as nombre_vendedor,
    docsucurs as cod_sucursal,
    sucnombre as nombre_sucursal,
    mcnnewfec as fecha_reg,
    proubicaci as seccion,
    cast(substr(mcndetalle,1,250) as char(250)) as detalle
FROM
    manager_ROSAL.mngmcn m1
LEFT JOIN manager_ROSAL.mngdoc ON (docempresa,docclase,docvinkey,doctipo,docnumero)=(m1.mcnempresa,m1.mcnclase,m1.mcnvinkey,m1.mcntipodoc,m1.mcnnumedoc)
LEFT JOIN manager_ROSAL.producto ON procodigo = m1.mcnproduct left join manager_ROSAL.vendedor on vencodigo = docvende left join manager_ROSAL.sucursal on succodigo = docsucurs
LEFT JOIN manager_ROSAL.vinculado ON docvincula = vincedula
WHERE docvende='.' AND m1.mcnclase='RM00' AND m1.mcnINDINV='E' AND m1.mcncantid<>0 AND m1.mcnfecha BETWEEN '20220101' AND '20230201'
";*/
$query = "
SELECT string_agg(vincedula, ', ') FROM manager_rosal.vinculado WHERE vinactivo=0
";
>>>>>>> Stashed changes
//Lista de tablas
/*$query = "
SELECT *
FROM pg_catalog.pg_tables
WHERE schemaname != 'pg_catalog' AND schemaname != 'information_schema';
";*/
<<<<<<< Updated upstream
$result = pg_query($conn1, $query) or die('Query failed: ' . pg_last_error());
=======
/*$result = pg_query($conn1, $query) or die('Query failed: ' . pg_last_error());
>>>>>>> Stashed changes

// Printing results in HTML
echo "<table>";
echo "<thead>";
$fields = pg_num_fields($result);
echo "<td></td>";
for ($i=0; $i<$fields; $i++) {
    echo "<td>".pg_field_name($result, $i)."</td>";
}
echo "</thead>";
echo "<tbody>";
$i=0;
while ($line = pg_fetch_array($result, null, PGSQL_ASSOC)) {
    $i++;
    echo "<tr>";
    echo "<td>$i</td>";
    foreach ($line as $col_value) {
        echo "<td>$col_value</td>";
    }
    echo "</tr>";
}
echo "<tbody>";
echo "</table>";

// Free resultset
pg_free_result($result);

// Closing connection
<<<<<<< Updated upstream
pg_close($conn1);
=======
pg_close($conn1);*/
>>>>>>> Stashed changes
?>
