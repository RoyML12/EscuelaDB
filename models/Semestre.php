<?php
require_once __DIR__ . '/../config/database.php';

class Semestre {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    /** Catálogo (id => nombre) para selects */
    public function opciones(): array {
        $sql = "SELECT id_semestre, semestre FROM dbo.Semestre ORDER BY id_semestre";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** Listado + conteos de uso (grupos / calificaciones) */
    public function listar(?string $q = null): array {
        $q = trim((string)$q);

        $sql = "SELECT
                    s.id_semestre,
                    s.semestre,
                    COUNT(DISTINCT g.id_grupo)     AS grupos,
                    COUNT(DISTINCT c.id_calif)     AS calificaciones
                FROM dbo.Semestre s
                LEFT JOIN dbo.Grupo g       ON g.id_semestre = s.id_semestre
                LEFT JOIN dbo.Calificacion c ON c.id_semestre = s.id_semestre
                WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND (s.semestre LIKE ?)";
            $params[] = "%{$q}%";
        }

        $sql .= " GROUP BY s.id_semestre, s.semestre
                  ORDER BY s.id_semestre ASC";

        $st = $this->conn->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $st = $this->conn->prepare("SELECT * FROM dbo.Semestre WHERE id_semestre = ?");
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(string $nombre): int {
        $nombre = trim($nombre);
        if ($nombre === '') throw new InvalidArgumentException('NOMBRE_VACIO');

        $dup = $this->conn->prepare("
            SELECT 1
            FROM dbo.Semestre
            WHERE LTRIM(RTRIM(semestre)) COLLATE Latin1_General_CI_AI =
                  LTRIM(RTRIM(?))       COLLATE Latin1_General_CI_AI
        ");
        $dup->execute([$nombre]);
        if ($dup->fetchColumn()) throw new RuntimeException('DUPLICADO');

        $st = $this->conn->prepare("INSERT INTO dbo.Semestre (semestre) VALUES (?)");
        $st->execute([$nombre]);
        return (int)$this->conn->query("SELECT CAST(SCOPE_IDENTITY() AS INT)")->fetchColumn();
    }

    public function actualizar(int $id, string $nombre): void {
        $nombre = trim($nombre);
        if ($id <= 0 || $nombre === '') throw new InvalidArgumentException('DATOS_INVALIDOS');

        $dup = $this->conn->prepare("
            SELECT 1
            FROM dbo.Semestre
            WHERE LTRIM(RTRIM(semestre)) COLLATE Latin1_General_CI_AI =
                  LTRIM(RTRIM(?))       COLLATE Latin1_General_CI_AI
              AND id_semestre <> ?
        ");
        $dup->execute([$nombre, $id]);
        if ($dup->fetchColumn()) throw new RuntimeException('DUPLICADO');

        $st = $this->conn->prepare("UPDATE dbo.Semestre SET semestre = ? WHERE id_semestre = ?");
        $st->execute([$nombre, $id]);
    }

    public function eliminar(int $id): void {
        // ¿Está referenciado?
        $st = $this->conn->prepare("
            SELECT
              (SELECT COUNT(*) FROM dbo.Grupo       WHERE id_semestre = ?) +
              (SELECT COUNT(*) FROM dbo.Calificacion WHERE id_semestre = ?)
        ");
        $st->execute([$id, $id]);
        if ((int)$st->fetchColumn() > 0) {
            throw new RuntimeException('EN_USO');
        }

        $del = $this->conn->prepare("DELETE FROM dbo.Semestre WHERE id_semestre = ?");
        $del->execute([$id]);
    }
}
