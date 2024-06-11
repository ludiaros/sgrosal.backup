<?php
class DB {

    private static $host = "localhost:3307";
    private static $user = "sgrosal";
    private static $pass = "SGRosal.DB.2021";
    private static $db = "sgrosal";
    private static $debug = false;
    private static $log_file = __DIR__."/db.log";

    private static $connection = null;
    private static $command = null;
    private static $result = null;

    public static function set_debug($debug) {

        self::$debug = $debug;
    }

    public static function last_query() {

        return self::$command;
    }

    public static function log_query() {

        file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
        file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
        file_put_contents(self::$log_file, " Query: ".self::$command."\n", FILE_APPEND | LOCK_EX);
        file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
    }

    public static function fake($sql, $mode=null) {

        self::$command = $sql;

        self::log_query();
    }

    /*public static function upload_file($file) {
        if (file_exists($file)) {
            $sql = file_get_contents($file);
            self::$result = null;
            self::$command = $sql;
            self::$connection = new mysqli(self::$host, self::$user, self::$pass, self::$db);
            self::$connection->set_charset("utf8");
        }
        else {
            return false;
        }
    }*/

    public static function execute_sql($command) {

        if (strpos(strtoupper($command), "DROP")!==false) {
            //return false;
        }

        if (strpos(strtoupper($command), "SELECT ")===0 || strpos(strtoupper($command), "DESCRIBE ")===0 || strpos(strtoupper($command), "SHOW ")===0) {
            return self::select($command);
        }
        else {
            self::$command = $command;
            self::$connection = new mysqli(self::$host, self::$user, self::$pass, self::$db);

            if (self::$connection->connect_error) {
                die("Connection failed: " . self::$connection->connect_error);
            }

            self::$result = self::$connection->multi_query($command);

            if (self::$result===false) {
                self::$result = self::$connection->error;
            }

            self::$connection->close();

            if (self::$debug==true) {
                //
                file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
            }

            return self::$result;
        }
    }

    public static function select($sql, $mode=null) {

        self::$result = null;
        self::$command = $sql;
        self::$connection = new mysqli(self::$host, self::$user, self::$pass, self::$db);
        self::$connection->set_charset("utf8");

        if (self::$connection->connect_error) {

            self::$result = self::$connection->connect_error;
        }
        else {

            $r = self::$connection->query($sql);

            if (self::$connection->error==false) {

                if ($r->num_rows > 0) {
                    switch ($mode) {
                        case 'INDEXED'://INDEXED
                            self::$result = array();
                            $i=0;
                            while($row = $r->fetch_assoc()) {
                                self::$result[$i] = $row;
                                self::$result[$i]["index"] = $i;
                                $i++;
                            }
                        break;

                        case 'KEYVALUE'://KEY=>VALUE
                            self::$result = array();

                            while($row = $r->fetch_row()) {
                                self::$result[$row[0]] = $row[1];
                            }
                        break;

                        case 'ONLYCOLUMN':
                            self::$result = array();

                            while($row = $r->fetch_row()) {
                                self::$result[] = $row[0];
                            }
                        break;

                        case 'COLUMNASKEY'://VALUE=>VALUE
                            self::$result = array();

                            while($row = $r->fetch_row()) {
                                self::$result[$row[0]] = $row[0];
                            }
                        break;

                        case 'FIRSTCOLUMNASKEY'://VALUE=>ROW
                            self::$result = array();

                            while($row = $r->fetch_row()) {
                                self::$result[$row[0]] = $row;
                            }
                        break;

                        case 'MULTIARRAY'://VALUE=>[VALUE=>ROW]
                            self::$result = array();

                            while($row = $r->fetch_row()) {
                                self::$result[$row[0]][$row[1]] = $row;
                            }
                        break;

                        default://STANDARD
                            self::$result = array();

                            while($row = $r->fetch_assoc()) {
                                self::$result[] = $row;
                            }
                        break;
                    }
                }
            }
            else {

                self::$result = self::$connection->error;
            }

            self::$connection->close();
        }
        if (self::$debug==true) {
            //
            file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
        }
        if (is_array(self::$result)) {
            return self::$result;
        }
        else {
            return null;
        }
    }

    public static function insert($sql, $multi=false) {

        self::$command = $sql;
        $connection = new mysqli(self::$host, self::$user, self::$pass, self::$db);

        if ($connection->connect_error) {
            die("Connection failed: " . self::$connection->connect_error);
        }

        if (strpos(strtoupper($sql), ";")!==false) {
            self::$result = $connection->multi_query($sql);
        }
        else {
            self::$result = $connection->query($sql);
        }

        if (self::$result===false) {
            self::$result = $connection->error;
        }

        $connection->close();

        if (self::$debug==true) {
            //
            file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return self::$result;
    }

    public static function update($sql, $multi=false) {

        self::$command = $sql;
        $connection = new mysqli(self::$host, self::$user, self::$pass, self::$db);

        if ($connection->connect_error) {
            die("Connection failed: " . self::$connection->connect_error);
        }

        if (strpos(strtoupper($sql), ";")!==false) {
            self::$result = $connection->multi_query($sql);
        }
        else {
            self::$result = $connection->query($sql);
        }

        if (self::$result===false) {
            self::$result = $connection->error;
        }

        $connection->close();

        if (self::$debug==true) {
            //
            file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return self::$result;
    }

    public static function delete($sql) {

        self::$command = $sql;
        $connection = new mysqli(self::$host, self::$user, self::$pass, self::$db);

        if ($connection->connect_error) {
            die("Connection failed: " . self::$connection->connect_error);
        }

        self::$result = $connection->query($sql);

        $connection->close();

        if (self::$debug==true) {

            file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return self::$result;
    }
}
?>