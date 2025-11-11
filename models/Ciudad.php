<?php
require_once __DIR__ . '/../config/database.php';

class Ciudad {
  private PDO $db;
  public function __construct(){ $this->db = (new Database())->getConnection(); }

  /** id_ciudad => nombre para un estado */
  public function byEstado(int $id_estado): array {
    $st = $this->db->prepare("SELECT id_ciudad, nombre FROM dbo.Ciudad WHERE id_estado = ? ORDER BY nombre");
    $st->execute([$id_estado]);
    return $st->fetchAll(PDO::FETCH_KEY_PAIR);
  }
}
