<?php
require_once __DIR__ . '/../config/database.php';

class Asignatura {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    public function listar(?string $q = null): array {
        $q = trim((string)$q);
        $sql = "SELECT
                    a.id_asignatura,
                    a.nombre_materia,
                    COUNT(c.id_calif) AS calificaciones
                FROM dbo.Asignatura a
                LEFT JOIN dbo.Calificacion c ON c.id_asignatura = a.id_asignatura
                WHERE 1=1";
        $params = [];

        if ($q !== '') {
            $sql .= " AND (a.nombre_materia LIKE ?)";
            $params[] = "%{$q}%";
        }

        $sql .= " GROUP BY a.id_asignatura, a.nombre_materia
                  ORDER BY a.id_asignatura DESC";

        $st = $this->conn->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $st = $this->conn->prepare("SELECT * FROM dbo.Asignatura WHERE id_asignatura = ?");
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(string $nombre): int {
        // Normaliza entrada
        $nombre = trim($nombre);
        if ($nombre === '') {
            throw new InvalidArgumentException('NOMBRE_VACIO');
        }
    
        $sqlDup = "
            SELECT 1
            FROM dbo.Asignatura
            WHERE LTRIM(RTRIM(nombre_materia)) COLLATE Latin1_General_CI_AI
                  = LTRIM(RTRIM(?)) COLLATE Latin1_General_CI_AI
        ";
        $st = $this->conn->prepare($sqlDup);
        $st->execute([$nombre]);
        if ($st->fetchColumn()) {
            throw new RuntimeException('DUPLICADO');
        }
    
        // Inserta
        $st = $this->conn->prepare("INSERT INTO dbo.Asignatura (nombre_materia) VALUES (?)");
        $st->execute([$nombre]);
    
        // Devuelve el ID
        $id = (int)$this->conn->query("SELECT CAST(SCOPE_IDENTITY() AS INT)")->fetchColumn();
        return $id;
    }
    
    public function eliminar(int $id): void {
        $this->conn->beginTransaction();
        try {
            $sql1 = "DELETE ec
                     FROM dbo.Estudiante_Calif ec
                     INNER JOIN dbo.Calificacion c ON c.id_calif = ec.id_calif
                     WHERE c.id_asignatura = ?";
            $st1 = $this->conn->prepare($sql1);
            $st1->execute([$id]);

            $st2 = $this->conn->prepare("DELETE FROM dbo.Calificacion WHERE id_asignatura = ?");
            $st2->execute([$id]);

            $st3 = $this->conn->prepare("DELETE FROM dbo.Asignatura WHERE id_asignatura = ?");
            $st3->execute([$id]);

            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function existsByName(string $nombre, ?int $excludeId = null): bool {
        $sql = "SELECT 1
                  FROM dbo.Asignatura
                 WHERE LTRIM(RTRIM(nombre_materia)) COLLATE Latin1_General_CI_AI =
                       LTRIM(RTRIM(?)) COLLATE Latin1_General_CI_AI";
        $params = [$nombre];
        if ($excludeId) {
            $sql .= " AND id_asignatura <> ?";
            $params[] = $excludeId;
        }
        $st = $this->conn->prepare($sql);
        $st->execute($params);
        return (bool)$st->fetchColumn();
    }

    public function actualizar(int $id, string $nombre): void {
        $nombre = trim($nombre);
        if ($id <= 0 || $nombre === '') {
            throw new InvalidArgumentException('DATOS_INVALIDOS');
        }

        // Evitar duplicados
        if ($this->existsByName($nombre, $id)) {
            throw new RuntimeException('DUPLICADO');
        }

        $st = $this->conn->prepare(
            "UPDATE dbo.Asignatura
                SET nombre_materia = :nombre
              WHERE id_asignatura = :id"
        );
        $st->execute([
            ':nombre' => mb_substr($nombre, 0, 100),
            ':id'     => $id,
        ]);
    }
}
