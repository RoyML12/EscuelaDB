<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private PDO $conn;
    private string $table = 'Usuario';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function findByUsername(string $username): ?array {
        $sql = "SELECT TOP 1 id, nombre, usuario, password, correo, rol
                FROM {$this->table}
                WHERE usuario = :usuario";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':usuario', $username, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }
}
