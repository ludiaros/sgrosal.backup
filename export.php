<?php
$user = "root";
$pass = "";
$host = "localhost";
$name = "sgrosal";

if (!isset($_POST['tables'])) {

    $mysqli = new mysqli($host, $user, $pass, $name);
    $mysqli->select_db($name);
    $mysqli->query("SET NAMES 'utf8'");

    $queryTables = $mysqli->query('SHOW TABLES');

    echo "<a href='?checked'>Check all</a>  ";
    echo "<a href='?uncheck'>Uncheck all</a>  ";
    echo "<br/>";
    echo "<form method='POST' action='export.php'>";
    while($row = $queryTables->fetch_row()) {
        echo "
            <input
                type='checkbox'
                name='tables[]'
                value='".$row[0]."'
                ".(isset($_GET['checked']) ? 'checked' : '')."
            />
            ".$row[0]."
            <br/>
        ";
    }
    echo "<input type='submit' />";
    echo "</form>";
}
else {

    $content = "";

    $mysqli = new mysqli($host, $user, $pass, $name);
    $mysqli->select_db($name);
    $mysqli->query("SET NAMES 'utf8'");

    $queryTables = $mysqli->query('SHOW TABLES');

    while($row = $queryTables->fetch_row()) {
        $target_tables[] = $row[0];
    }

    if(count($_POST['tables']) !== count($target_tables)) {
        $target_tables = array_intersect( $target_tables, $_POST['tables']);
    }

    foreach($target_tables as $table) {

        $data = $mysqli->query('SELECT * FROM '.$table);
        $fields_amount = $data->field_count;
        $rows_num = $mysqli->affected_rows;

        $struct = $mysqli->query('SHOW CREATE TABLE '.$table);
        $TableMLine = $struct->fetch_row();
        $content = (!isset($content) ? '' : $content)."\nDROP TABLE IF EXISTS $table;\n".$TableMLine[1].";\n";

        for ($i=0, $st_counter=0; $i<$fields_amount; $i++, $st_counter=0) {
            while ($row = $data->fetch_row()) {
                if ($st_counter%100==0 || $st_counter==0) {
                        $content .= "\nINSERT INTO ".$table." VALUES";
                }
                $content .= "\n(";
                for($j=0; $j<$fields_amount; $j++) {
                    $row[$j] = str_replace("\n","\\n", addslashes($row[$j]));
                    if (isset($row[$j])) {
                        $content .= '"'.$row[$j].'"' ;
                    }
                    else {
                        $content .= '""';
                    }
                    if ($j<($fields_amount-1)) {
                            $content.= ',';
                    }
                }
                $content .=")";
                //every after 100 command cycle [or at last line] ....p.s. but should be inserted 1 cycle eariler
                if ((($st_counter+1)%100==0 && $st_counter!=0) || $st_counter+1==$rows_num) {
                    $content .= ";";
                }
                else {
                    $content .= ",";
                }
                $st_counter=$st_counter+1;
            }
        }
        $content .="\n";
    }
    header('Content-Type: application/octet-stream');
    header("Content-Transfer-Encoding: Binary");
    header("Content-disposition: attachment; filename=\"".$name.".sql"."\"");
    echo $content;
    exit;
}
?>