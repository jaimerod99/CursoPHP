<?php
require_once __DIR__ . '/config.php';

class Conexion {
    private ?PDO $pdo = null;

    public function conectar(): PDO {
        if ($this->pdo) return $this->pdo;
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $this->pdo;
    }

    public function desconectar(): void {
        $this->pdo = null;
    }
}
