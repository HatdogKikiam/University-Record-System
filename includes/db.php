<?php
require_once __DIR__ . '/config.php';

class Database {
    private $pdo;
    
    public function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
    
    public function getAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }
    
    public function getOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch() ?: false;
    }
    
    public function exec($sql, $params = []) {
        return $this->query($sql, $params)->rowCount();
    }
}

$db = new Database();
?>

