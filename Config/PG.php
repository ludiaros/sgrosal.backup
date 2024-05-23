<?php

class PostgresException extends Exception {
    function __construct($msg) { parent::__construct($msg); }
}

class DependencyException extends PostgresException {
    function __construct() { parent::__construct("deadlock"); }
}

class PG {

    private static $settings = [
        'ROSAL' => [
            'host' => "192.168.2.180",
            'user' => "mng_dataview",
            'pass' => "vistasrosal*",
            'db' => "postgres"
        ],
        'SJYBT' => [
            'host' => "192.168.2.180",
            'user' => "mng_dataview",
            'pass' => "vistasrosal*",
            'db' => "postgres"
        ],
        'SISANT' => [
            'host' => "192.168.2.185",
            'user' => "mng_dataview",
            'pass' => "vistasrosal*",
            'db' => "postgres"
        ],
        'JAZMIN' => [
            'host' => "192.168.2.7",
            'user' => "mng_dataview",
            'pass' => "vistasrosal*",
            'db' => "postgres"
        ]
    ];

    private static $debug = false;
    private static $log_file = __DIR__."/pg.log";

    private static $connection = null;
    private static $command = null;
    private static $result = null;

    public static function set_debug($debug) {

        self::$debug = $debug;
    }

    private static function connect($server) {

        self::$connection = @pg_connect(
            "host=".self::$settings[$server]['host']."
            dbname=".self::$settings[$server]['db']."
            user=".self::$settings[$server]['user']."
            password=".self::$settings[$server]['pass']
        );

        if (self::$connection === FALSE) {
            throw(new PostgresException("Connection failed: ".pg_last_error()));
        }
    }

    public static function query($sql, $server='ROSAL', $mode=null) {

        self::$command = $sql;

        if (self::$connection==null) {
            self::connect($server);
        }

        $return = @pg_query(self::$connection, $sql);

        if ($return === FALSE) {
            $error = pg_last_error(self::$connection);
            if (stripos($error, "deadlock detected") !== false) throw(new DependencyException());

            throw(new PostgresException($error.": ".$sql));
        }

        self::$result = [];

        switch ($mode) {
            case 'INDEXED':
                while (($row = pg_fetch_assoc($return)) !== FALSE) {
                    self::$result["'".$row['id']."'"] = $row;
                }
                break;

            case 'DUALINDEXED':
                while (($row = pg_fetch_assoc($return)) !== FALSE) {
                    self::$result["'".$row['id1']."'"]["'".$row['id2']."'"] = $row;
                }
                break;

            default:
                $i=0;
                while (($row = pg_fetch_assoc($return)) !== FALSE) {
                    self::$result[$i] = $row;
                    self::$result[$i]["index"] = $i;
                    $i++;
                }
                break;
        }

        @pg_close(self::$connection);
        self::$connection = null;

        if (self::$debug==true) {

            file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return self::$result;
    }

    public static function multi_query($queries, $server='ROSAL') {

        self::$command = $queries;

        if (self::$connection==null) {
            self::connect($server);
        }

        $results = [];

        foreach ($queries as $query) {

            $return = @pg_query(self::$connection, $query);

            if ($return === false) {
                $error = pg_last_error(self::$connection);
                if (stripos($error, "deadlock detected") !== false) throw(new DependencyException());

                throw(new PostgresException($error.": ".$query));
            }

            $result = [];
            $i=0;
            while ( ($row = pg_fetch_assoc($return)) !== FALSE) {
                $result[$i] = $row;
                $result[$i]["index"] = $i;
                $i++;
            }

            if (self::$debug==true) {

                file_put_contents(self::$log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, " Query: ".print_r($queries, true)."\n", FILE_APPEND | LOCK_EX);
                file_put_contents(self::$log_file, "Result: ".print_r(self::$result, true)."\n", FILE_APPEND | LOCK_EX);
            }

            $results[] = $result;
        }

        @pg_close(self::$connection);
        self::$connection = null;

        return $results;
    }
}
?>
