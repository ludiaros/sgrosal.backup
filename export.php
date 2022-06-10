<?php
require_once(file_exists("Config/DB.php") ? "Config/DB.php" : "../Config/DB.php");

/*$tables = DB::select('SHOW TABLES', 'ONLYCOLUMN');

if (!isset($_POST['tables'])) {

    $tables = DB::execute_sql('SHOW TABLES');

    echo "<a href='?checked'>Check all</a>  ";
    echo "<a href='?uncheck'>Uncheck all</a>  ";
    echo "<br/>";
    echo "<form method='POST' action='export.php'>";
    foreach ($tables as $table) {
        echo "
            <input
                type='checkbox'
                name='tables[]'
                value='".$table."'
                ".(isset($_GET['checked']) ? 'checked' : '')."
            />
            ".$table."
            <br/>
        ";
    }
    echo "<input type='submit' />";
    echo "</form>";
}*/
//else {

    $content = "";

    $target_tables = DB::select('SHOW TABLES', 'ONLYCOLUMN');
$target_tables=array_chunk($target_tables, 5)[0];
    /*if(count($_POST['tables']) !== count($target_tables)) {
        $target_tables = array_intersect( $target_tables, $_POST['tables']);
    }*/

    foreach($target_tables as $table) {

        $data = DB::select('SELECT * FROM '.$table);
        $fields = count($data[0]);
        $rows = count($data);

        $structure = DB::select('SHOW CREATE TABLE '.$table, 'KEYVALUE');

        $content .= "\nDROP TABLE IF EXISTS $table;\n";
        $content .= $structure[$table].";\n";

        if ($data!=null) {
            foreach ($data as $row) {
                $keys = array_flip($row);
                $query = "INSERT INTO $table (".implode(', ', $keys).") VALUES ('".implode("', '", $row)."');\n";
                $query = str_replace("''", "NULL", $query);
                $query = str_replace("'0000-00-00'", "NULL", $query);
                $query = str_replace("'0000-00-00 00:00:00'", "NULL", $query);
                $content .= $query;
            }
            echo "<pre>$content</pre>";
        }
        /*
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
        $content .="\n";*/
    }
    /*header('Content-Type: application/octet-stream');
    header("Content-Transfer-Encoding: Binary");
    header("Content-disposition: attachment; filename=\"".$name.".sql"."\"");
    echo $content;
    exit;*/
//}
?>