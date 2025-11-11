<?php
require_once __DIR__ . '/../config/database.php';

class Estado {
  private PDO $db;
  public function __construct(){ $this->db = (new Database())->getConnection(); }

  public function all(): array {
    $sql = "SELECT id_estado, nombre FROM dbo.Estado ORDER BY nombre";
    return $this->db->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
  }
}
