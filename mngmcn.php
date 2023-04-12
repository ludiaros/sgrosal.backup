<?php
include_once("Config/DB.php");

$conn = pg_connect("host=192.168.2.185 dbname=postgres user=mng_dataview password=vistasrosal*") or die('Could not connect: ' . pg_last_error());

$query = "
<<<<<<< Updated upstream
=======
SELECT vincedula, vinactivo FROM manager_rosal.vinculado WHERE vinactivo=0
";

/*$query = "
>>>>>>> Stashed changes
SELECT
    mngmcn.mcncuenta,
    mngmcn.mcnfecha,
    mngmcn.mcntipodoc,
    mngmcn.mcnnumedoc,
    mngdoc.docvincula,
    vinculado.vinnombre,
    mngmcn.mcnvaldebi,
    mngmcn.mcnvalcred,
    mngdoc.docdetalle
FROM
    mng_jazmin_1.mngmcn
LEFT JOIN mng_jazmin_1.mngdoc ON mcnvinkey=docvinkey AND mcntipodoc=doctipo AND mcnnumedoc=docnumero
LEFT JOIN mng_jazmin_1.vinculado ON mngdoc.docvincula=vinculado.vincedula
WHERE mngmcn.mcncuenta IN ('11050522') AND mngmcn.mcntipodoc IN ('CEN.', 'NCN.', 'RCN.', 'NCR.')
ORDER BY mcnfecha ASC
<<<<<<< Updated upstream
LIMIT 100 OFFSET 10
";
=======
LIMIT 1000 OFFSET 19000
";*/
>>>>>>> Stashed changes

$inserts = array();

$result = pg_query($conn, $query) or die('Query failed: ' . pg_last_error());

while ($row = pg_fetch_array($result, null, PGSQL_ASSOC)) {
    $movement_date = $row['mcnfecha'];
    $account_id = trim($row['mcncuenta']);
    $reference_type = $row['mcntipodoc'];
    $reference_id = trim($row['mcnnumedoc']);
    $document_number = trim($row['docvincula']);
    $type_id = 0;
    $category_id = 0;
    $details = $row['docdetalle'];
    $cashbox_id = 1;
    $income = $row['mcnvaldebi'];
    $outcome = $row['mcnvalcred'];

    $inserts[] = "
        (
            '$movement_date',
            $account_id,
            '$reference_type',
            $reference_id,
            $type_id,
            $category_id,
            '".htmlentities($details)."',
            0,
            '$document_number',
            $cashbox_id,
            $income,
            $outcome,
            1,
            NOW(),
            121
        )
    ";
}
/*DB::set_debug(true);
DB::insert(
    "
<<<<<<< Updated upstream
        INSERT INTO movements (
=======
        INSERT IGNORE INTO movements (
>>>>>>> Stashed changes
            movement_date,
            account_id,
            reference_type,
            reference_id,
            type_id,
            category_id,
            details,
            requested_by,
            document_number,
            cashbox_id,
            income,
            outcome,
            created_by,
            creation_date,
            status
        )
        VALUES ".implode(', ', $inserts)."
    "
);*/

/*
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
*/
// Free resultset
pg_free_result($result);

// Closing connection
pg_close($conn);
?>
