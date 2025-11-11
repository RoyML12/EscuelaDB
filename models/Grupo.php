<?php
require_once __DIR__ . '/../config/database.php';

class Grupo {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    public function opciones(): array {
        $sql = "SELECT id_grupo, NOMBRE FROM dbo.Grupo ORDER BY NOMBRE";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function opcionesSemestres(): array {
        $sql = "SELECT id_semestre, semestre FROM dbo.Semestre ORDER BY id_semestre";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function listar($idSemestre = null, $q = null): array {
        $idSemestre = (isset($idSemestre) && $idSemestre !== '' && is_numeric($idSemestre)) ? (int)$idSemestre : null;
        $q = trim((string)$q);

        $sql = "SELECT
                    g.id_grupo,
                    g.NOMBRE,
                    g.id_semestre,
                    s.semestre AS semestre_nombre,
                    -- Conteos útiles
                    COUNT(DISTINCT e.id_alumno)  AS alumnos,
                    COUNT(DISTINCT gm.id_maestro) AS maestros
                FROM dbo.Grupo g
                LEFT JOIN dbo.Semestre s      ON s.id_semestre = g.id_semestre
                LEFT JOIN dbo.Estudiante e    ON e.id_grupo = g.id_grupo
                LEFT JOIN dbo.Grupo_Maestro gm ON gm.id_grupo = g.id_grupo
                WHERE 1=1";

        $params = [];

        if (!is_null($idSemestre)) {
            $sql .= " AND g.id_semestre = ?";
            $params[] = $idSemestre;
        }
        if ($q !== '') {
            $sql .= " AND (g.NOMBRE LIKE ?)";
            $params[] = "%{$q}%";
        }

        $sql .= " GROUP BY g.id_grupo, g.NOMBRE, g.id_semestre, s.semestre
                  ORDER BY g.id_grupo DESC";

        $st = $this->conn->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $st = $this->conn->prepare(
            "SELECT g.*, s.semestre AS semestre_nombre
             FROM dbo.Grupo g
             LEFT JOIN dbo.Semestre s ON s.id_semestre = g.id_semestre
             WHERE g.id_grupo = ?"
        );
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(string $nombre, int $idSemestre): int {
        $nombre = trim($nombre);
        if ($nombre === '' || $idSemestre <= 0) {
            throw new InvalidArgumentException('DATOS_INVALIDOS');
        }

        $dup = $this->conn->prepare(
            "SELECT 1
               FROM dbo.Grupo g
              WHERE LTRIM(RTRIM(g.NOMBRE)) COLLATE Latin1_General_CI_AI =
                    LTRIM(RTRIM(?))         COLLATE Latin1_General_CI_AI
                AND g.id_semestre = ?"
        );
        $dup->execute([$nombre, $idSemestre]);
        if ($dup->fetchColumn()) throw new RuntimeException('DUPLICADO');

        $st = $this->conn->prepare("INSERT INTO dbo.Grupo (NOMBRE, id_semestre) VALUES (?, ?)");
        $st->execute([$nombre, $idSemestre]);

        return (int)$this->conn->query("SELECT CAST(SCOPE_IDENTITY() AS INT)")->fetchColumn();
    }

    public function actualizar(int $id, string $nombre, int $idSemestre): void {
        $nombre = trim($nombre);
        if ($id <= 0 || $nombre === '' || $idSemestre <= 0) {
            throw new InvalidArgumentException('DATOS_INVALIDOS');
        }

        $dup = $this->conn->prepare(
            "SELECT 1
               FROM dbo.Grupo g
              WHERE LTRIM(RTRIM(g.NOMBRE)) COLLATE Latin1_General_CI_AI =
                    LTRIM(RTRIM(?))         COLLATE Latin1_General_CI_AI
                AND g.id_semestre = ?
                AND g.id_grupo <> ?"
        );
        $dup->execute([$nombre, $idSemestre, $id]);
        if ($dup->fetchColumn()) throw new RuntimeException('DUPLICADO');

        $st = $this->conn->prepare("UPDATE dbo.Grupo SET NOMBRE = ?, id_semestre = ? WHERE id_grupo = ?");
        $st->execute([$nombre, $idSemestre, $id]);
    }

    public function eliminar(int $id): void {
        $this->conn->beginTransaction();
        try {
            $this->conn->prepare("UPDATE dbo.Estudiante SET id_grupo = NULL WHERE id_grupo = ?")->execute([$id]);
            $this->conn->prepare("DELETE FROM dbo.Grupo_Maestro WHERE id_grupo = ?")->execute([$id]);
            $this->conn->prepare("DELETE FROM dbo.Grupo WHERE id_grupo = ?")->execute([$id]);
            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
}
