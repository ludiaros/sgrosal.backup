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
    private static $transaction = false;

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

    public static function open() {
        self::$connection = new mysqli(self::$host, self::$user, self::$pass, self::$db);
        self::$connection->set_charset("utf8");
    }
    public static function transaction() {

        self::$transaction = true;

        self::open();
        self::$connection->begin_transaction();
    }

    public static function commit() {

        self::$transaction = false;

        self::$connection->commit();
        self::$connection->close();
    }

    public static function rollback() {

        if (self::$transaction) {
            self::$transaction = false;
            self::$connection->rollback();
        }

        if (isset(self::$connection->server_info)) {
            self::$connection->close();
        }
    }

    public static function execute_sql($command) {

        self::$command = $command;

        if (strpos(strtoupper($command), "DROP")!==false) {
            return false;
        }

        try {
            if (strpos(strtoupper($command), "SELECT ")===0 || strpos(strtoupper($command), "DESCRIBE ")===0 || strpos(strtoupper($command), "SHOW ")===0) {
                return self::select($command);
            }
            else {
                self::open();

                self::set_debug(true);

                if (self::$connection->connect_error) {
                    die("Connection failed: " . self::$connection->connect_error);
                }

                self::$result = self::$connection->multi_query($command);

                if (self::$result===false) {
                    self::$result = self::$connection->error;
                }

                if (!self::$transaction) {
                    self::$connection->close();
                }

                if (self::$debug==true) {
                    //
                    file_put_contents(self::$log_file, "RESULT *****************************************************\n", FILE_APPEND | LOCK_EX);
                    file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
                    file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
                    file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
                }

                self::set_debug(false);

                return self::$result;
            }
        }
        catch (Exception $e) {
            self::rollback();

            file_put_contents(self::$log_file, "ERROR ******************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r($e->getMessage(), true)."\n", FILE_APPEND | LOCK_EX);

            return $e->getMessage();
        }
    }

    public static function select($sql, $mode=null) {

        self::$result = null;
        self::$command = $sql;

        try {
            self::open();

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

                if (!self::$transaction) {
                    self::$connection->close();
                }
            }

            if (self::$debug==true) {
                //
                file_put_contents(self::$log_file, "RESULT *****************************************************\n", FILE_APPEND | LOCK_EX);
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
        catch (Exception $e) {
            self::rollback();

            file_put_contents(self::$log_file, "ERROR ******************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r($e->getMessage(), true)."\n", FILE_APPEND | LOCK_EX);

            return null;
        }
    }

    public static function insert($command, $multi=false) {

        self::$command = $command;

        try {
            self::open();

            if (self::$connection->connect_error) {
                die("Connection failed: " . self::$connection->connect_error);
            }

            if (strpos(strtoupper($command), ";")!==false) {
                self::$result = self::$connection->multi_query($command);
            }
            else {
                self::$result = self::$connection->query($command);
            }

            if (self::$result===false) {
                self::$result = self::$connection->error;
            }

            if (!self::$transaction) {
                self::$connection->close();
            }

            if (self::$debug==true) {
                //
                file_put_contents(self::$log_file, "RESULT *****************************************************\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
            }

            return self::$result;
        }
        catch (Exception $e) {
            self::rollback();

            file_put_contents(self::$log_file, "ERROR ******************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r($e->getMessage(), true)."\n", FILE_APPEND | LOCK_EX);

            return false;
        }
    }

    public static function update($command, $multi=false) {

        self::$command = $command;

        try {
            self::open();

            if (self::$connection->connect_error) {
                die("Connection failed: " . self::$connection->connect_error);
            }

            if (strpos(strtoupper($command), ";")!==false) {
                self::$result = self::$connection->multi_query($command);
            }
            else {
                self::$result = self::$connection->query($command);
            }

            if (self::$result===false) {
                self::$result = self::$connection->error;
            }

            if (!self::$transaction) {
                self::$connection->close();
            }

            if (self::$debug==true) {
                //
                file_put_contents(self::$log_file, "RESULT *****************************************************\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
            }

            return self::$result;
        }
        catch (Exception $e) {
            self::rollback();

            file_put_contents(self::$log_file, "ERROR ******************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r($e->getMessage(), true)."\n", FILE_APPEND | LOCK_EX);

            return false;
        }
    }

    public static function delete($command) {

        self::$command = $command;

        try {
            self::open();

            if (self::$connection->connect_error) {
                die("Connection failed: " . self::$connection->connect_error);
            }

            self::$result = self::$connection->query($command);

            if (!self::$transaction) {
                self::$connection->close();
            }

            if (self::$debug==true) {

                file_put_contents(self::$log_file, "RESULT *****************************************************\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
            }

            return self::$result;
        }
        catch (Exception $e) {
            self::rollback();

            file_put_contents(self::$log_file, "ERROR ******************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$command."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r($e->getMessage(), true)."\n", FILE_APPEND | LOCK_EX);

            return false;
        }
    }
}
?>
