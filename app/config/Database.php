<?php

class Database {

    private string $host;
    private string $db_name;
    private string $username;
    private string $password;
    private string $charset;
    private ?PDO $conn = null;

    public function __construct() {
        $this->host     = Config::$DB_HOST;
        $this->db_name  = Config::$DB_NAME;
        $this->username = Config::$DB_USER;
        $this->password = Config::$DB_PASS;
        $this->charset  = Config::$DB_CHARSET;
    }

    /**
     * Mengembalikan koneksi PDO
     * Digunakan oleh semua Model (Data Tier)
     */
    public function getConnection(): PDO {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);

        } catch (PDOException $e) {
            // Error handling rapi & aman
            die("Database connection failed: " . $e->getMessage());
        }

        return $this->conn;
    }
}
