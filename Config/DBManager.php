<?php
class DBManager {

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "rosal_sg";
    private $debug = false;
    private $log_file = __DIR__."/db.log";

    private $connection = null;
    private $command = null;

    public function last_query() {

        return $this->command;
    }

    public function select($sql, $mode=0) {
//echo "<pre>$sql</pre>";
        $result = null;
        $this->command = $sql;
        $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->db);
        $this->connection->set_charset("utf8");

        if ($this->connection->connect_error) {

            $result = $this->connection->connect_error;
        }
        else {

            $r = $this->connection->query($sql);

            if ($this->connection->error==false) {

                if ($r->num_rows > 0) {
                    if ($mode==0) {
                        $result = array();

                        while($row = $r->fetch_assoc()) {
                            $result[] = $row;
                        }
                    }
                    else {
                        $result = array();

                        while($row = $r->fetch_row()) {
                            $result[$row[0]] = $row[1];
                        }
                    }
                }
            }
            else {

                $result = $this->connection->error;
            }

            $this->connection->close();
        }

        if ($this->debug==true) {
            ////echo "<pre>$sql</pre>";
            file_put_contents($this->log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "Result: ".print_r($result, true)."\n", FILE_APPEND | LOCK_EX);
        }
        if (is_array($result)) {
            return $result;
        }
        else {
            return null;
        }
    }

    public function insert($sql) {
//echo "<pre>$sql</pre>";
        $this->command = $sql;
        $connection = new mysqli($this->host, $this->user, $this->pass, $this->db);

        if ($connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }

        $status = $connection->query($sql);

        $connection->close();

        if ($this->debug==true) {
            ////echo "<pre>$sql</pre>";
            file_put_contents($this->log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "Result: ".print_r($status, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return $status;
    }

    public function update($sql) {
//echo "<pre>$sql</pre>";
        $this->command = $sql;
        $connection = new mysqli($this->host, $this->user, $this->pass, $this->db);

        if ($connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }

        $status = $connection->query($sql);

        $connection->close();

        if ($this->debug==true) {
            ////echo "<pre>$sql</pre>";
            file_put_contents($this->log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "Result: ".print_r($status, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return $status;
    }

    public function delete($sql) {
//echo "<pre>$sql</pre>";
        $this->command = $sql;
        $connection = new mysqli($this->host, $this->user, $this->pass, $this->db);

        if ($connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }

        $status = $connection->query($sql);

        $connection->close();

        if ($this->debug==true) {
            ////echo "<pre>$sql</pre>";
            file_put_contents($this->log_file, "************************************************************\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "  Date: ".date('Y-m-d H:i:s')."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, " Query: ".$sql."\n", FILE_APPEND | LOCK_EX);
            file_put_contents($this->log_file, "Result: ".print_r($status, true)."\n", FILE_APPEND | LOCK_EX);
        }

        return $status;
    }
}
?>
