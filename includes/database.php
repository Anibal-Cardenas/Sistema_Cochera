<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'parking_system';
    private $username = 'root';
    private $password = '';
    private $conn;
    private static $instance = null;

    private function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8";
        try {
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            // Forzar zona horaria de la sesión MySQL a Perú (UTC-05:00)
            $this->conn->exec("SET time_zone = '-05:00'");
        } catch (PDOException $exception) {
            die("Connection error: " . $exception->getMessage());
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function query($sql, $params = []) {
        if (!empty($params)) {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } else {
            $stmt = $this->conn->query($sql);
            return $stmt->fetchAll();
        }
    }

    public function execute($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }

    public function getConnection() {
        return $this->conn;
    }
}