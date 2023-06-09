<?php

class PostgresException extends Exception {
    function __construct($msg) { parent::__construct($msg); }
}

class DependencyException extends PostgresException {
    function __construct() { parent::__construct("deadlock"); }
}

class PG {

    private static $host = "192.168.2.180";
    private static $user = "mng_dataview";
    private static $pass = "vistasrosal*";
    private static $db = "postgres";
    private static $debug = false;
    private static $log_file = __DIR__."/pg.log";

    private static $connection = null;
    private static $command = null;
    private static $result = null;

    public static function set_debug($debug) {

        self::$debug = $debug;
    }

    private static function connect() {

        self::$connection = @pg_connect("host=".self::$host." dbname=".self::$db." user=".self::$user." password=".self::$pass);

        if (self::$connection === FALSE) {
            throw(new PostgresException("Connection failed: ".pg_last_error()));
        }
    }

    public static function query($sql) {

        self::$command = $sql;

        if (!isset(self::$connection)) {
            self::connect();
        }

        $return = @pg_query(self::$connection, $sql);

        if ($return === FALSE) {
            $error = pg_last_error(self::$connection);
            if (stripos($error, "deadlock detected") !== false) throw(new DependencyException());

            throw(new PostgresException($error.": ".$sql));
        }

        $result = [];
        while ( ($row = pg_fetch_assoc($return)) !== FALSE) {
            $result[] = $row;
        }

        if (self::$debug==true) {

            file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return $result;
    }

    public static function multi_query($queries) {
        
        self::$command = $queries;

        if (!isset(self::$connection)) {
            self::connect();
        }

        $results = [];

        foreach ($queries as $query) {

            $return = @pg_query(self::$connection, $query);

            if ($return === FALSE) {
                $error = pg_last_error(self::$connection);
                if (stripos($error, "deadlock detected") !== false) throw(new DependencyException());

                throw(new PostgresException($error.": ".$query));
            }

            $result = [];
            while ( ($row = pg_fetch_assoc($return)) !== FALSE) {
                $result[] = $row;
            }

            if (self::$debug==true) {

                file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, " Query: ".print_r($queries, true)."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
            }

            $results[] = $result;
        }

        return $results;
    }
}
?>
