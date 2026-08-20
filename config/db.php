<?php
/**
 * AURA HEALTHCARE - Database Connection & Configuration Engine
 * PDO Database Driver with Graceful Offline Mode Fallback
 */

class Database {
    private $host = "localhost";
    private $db_name = "hospital_db";
    private $username = "root";
    private $password = "";
    private $conn = null;

    public function getConnection() {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $exception) {
            // Log notice and continue in Demo Data Mode if DB connection fails
            error_log("Database Connection Warning: " . $exception->getMessage());
            $this->conn = null;
        }

        return $this->conn;
    }
}

// Global System Configuration Constants
define('APP_NAME', 'Aura Healthcare Enterprise');
define('APP_VERSION', 'v4.2-FinalYearEdition');
define('CURRENCY', '₹');
