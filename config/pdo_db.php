<?php
/*
 * PDO DATABASE CLASS (Improved)
 * - Secure PDO connection
 * - Clear error handling with debug mode
 * - Automatic reconnection if connection drops
 * - Prepared statements with binding support
 */

defined("DS") ? null : define("DS", DIRECTORY_SEPARATOR); 



defined("TEMPLATE_FRONT") ? null : define("TEMPLATE_FRONT", __DIR__ . DS . "templates/front"); 

defined("TEMPLATE_BACK") ? null : define("TEMPLATE_BACK", __DIR__ . DS . "templates/back");

defined("UPLOAD_DIRECTORY") ? null : define("UPLOAD_DIRECTORY", __DIR__ . DS . "upload");


// foreach($db as $key => $value){
    
//     define(strtoupper($key),$value);
// }

class Database {
    private $host   = "localhost";
    private $user   = "root";
    private $pass   = "";
    private $dbname = "attendan_office_attendance";

//    attendan_TrackHR
//    C1GDoD4oi(%q
//    127.0.0.1
    
    private $dbh;   // PDO connection handle
    private $stmt;  // PDO statement handle
    private $error; // Last error message

    private $debug = true;    // Set false in production
    private $maxReconnects = 2;  // Limit to prevent infinite loops

    public function __construct() {
        $this->connect();
    }

    // ⬇ Establish PDO connection
    private function connect() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

        $options = [
            PDO::ATTR_PERSISTENT         => true,
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            if ($this->debug) {
                die("❌ Database connection failed:<br><b>{$this->error}</b>");
            } else {
                error_log("PDO Connection Error: " . $this->error);
                die("Database connection error. Please try again later.");
            }
        }
    }

    // 🧰 Helper: Reconnect if needed
    private function ensureConnection() {
        if ($this->dbh === null) {
            $this->connect();
        } else {
            try {
                $this->dbh->query('SELECT 1'); // ping MySQL
            } catch (PDOException $e) {
                if (stripos($e->getMessage(), 'server has gone away') !== false ||
                    stripos($e->getMessage(), 'lost connection') !== false) {
                    $this->reconnect();
                } else {
                    throw $e;
                }
            }
        }
    }

    // ♻️ Reconnect logic
    private function reconnect() {
        static $attempts = 0;
        if ($attempts >= $this->maxReconnects) {
            die("❌ Database reconnect failed after {$this->maxReconnects} attempts.");
        }
        $attempts++;
        if ($this->debug) {
            error_log("🔄 Attempting PDO reconnect (#$attempts)...");
        }
        $this->dbh = null;
        $this->connect();
    }

    // 📌 Prepare statement with query
    public function query($query) {
        $this->ensureConnection();
        $this->stmt = $this->dbh->prepare($query);
    }

    // 📝 Bind values safely
    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):  $type = PDO::PARAM_INT; break;
                case is_bool($value): $type = PDO::PARAM_BOOL; break;
                case is_null($value): $type = PDO::PARAM_NULL; break;
                default:              $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    // ▶ Execute statement
    public function execute() {
        $this->ensureConnection();
        return $this->stmt->execute();
    }

    // 📊 Fetch all results
    public function resultset() {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    // 📌 Fetch single result
    public function single() {
        $this->execute();
        return $this->stmt->fetch();
    }

    // 🔢 Row count after execute
    public function rowCount() {
        return $this->stmt->rowCount();
    }

    // 🆔 Last inserted ID
    public function lastInsertId() {
        return $this->dbh->lastInsertId();
    }
}
