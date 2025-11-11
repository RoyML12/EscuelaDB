<?php
require_once __DIR__ . '/../config/database.php';

class Calificacion {
    private PDO $conn;
    public function __construct() { $this->conn = (new Database())->getConnection(); }

    public function opcionesEstudiantes(): array {
        $sql = "SELECT id_alumno, nombre_completo FROM dbo.Estudiante ORDER BY nombre_completo";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    public function opcionesAsignaturas(): array {
        $sql = "SELECT id_asignatura, nombre_materia FROM dbo.Asignatura ORDER BY nombre_materia";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    public function opcionesSemestres(): array {
        $sql = "SELECT id_semestre, semestre FROM dbo.Semestre ORDER BY id_semestre";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function listar(?int $idAlumno=null, ?int $idAsignatura=null, ?int $idSemestre=null, ?string $q=null): array {
        $q = trim((string)$q);
        $sql = "SELECT
                    c.id_calif,
                    c.calif,
                    a.id_asignatura, a.nombre_materia,
                    s.id_semestre,  s.semestre,
                    e.id_alumno,    e.nombre_completo
                FROM dbo.Calificacion c
                INNER JOIN dbo.Asignatura a ON a.id_asignatura = c.id_asignatura
                INNER JOIN dbo.Semestre   s ON s.id_semestre   = c.id_semestre
                INNER JOIN dbo.Estudiante_Calif ec ON ec.id_calif = c.id_calif
                INNER JOIN dbo.Estudiante e ON e.id_alumno = ec.id_alumno
                WHERE 1=1";
        $params = [];
        if ($idAlumno)     { $sql .= " AND e.id_alumno = ?";     $params[] = $idAlumno; }
        if ($idAsignatura) { $sql .= " AND a.id_asignatura = ?"; $params[] = $idAsignatura; }
        if ($idSemestre)   { $sql .= " AND s.id_semestre = ?";   $params[] = $idSemestre; }
        if ($q !== '') {
            $sql .= " AND (e.nombre_completo LIKE ? OR a.nombre_materia LIKE ?)";
            $params[] = "%{$q}%"; $params[] = "%{$q}%";
        }
        $sql .= " ORDER BY c.id_calif DESC";
        $st = $this->conn->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function consultarPorAlumnoSP(int $idAlumno): array {
        $st = $this->conn->prepare("EXEC dbo.sp_ConsultarCalificaciones @Id_alumno = ?");
        $st->execute([$idAlumno]);
        return $st->fetchAll(PDO::FETCH_ASSOC); 
    }
    public function promedioAlumnoSP(int $idAlumno): ?float {
        $st = $this->conn->prepare("EXEC dbo.sp_PromedioEstudiante @Id_alumno = ?");
        $st->execute([$idAlumno]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return (float)$row['Promedio_General'];
    }

    public function crearConSP(int $idAsignatura, int $idSemestre, float $calif, int $idAlumno): int {
        $st = $this->conn->prepare(
            "EXEC dbo.sp_InsertarCalificacion
               @Id_asignatura = ?,
               @Id_semestre   = ?,
               @Calif         = ?,
               @Id_alumno     = ?"
        );
        $st->execute([$idAsignatura, $idSemestre, $calif, $idAlumno]);

        $id = (int)$this->conn->query("SELECT CAST(SCOPE_IDENTITY() AS INT)")->fetchColumn();
        return $id;
    }

    public function find(int $idCalif): ?array {
        $sql = "SELECT TOP 1
                    c.id_calif, c.calif,
                    a.id_asignatura, a.nombre_materia,
                    s.id_semestre,  s.semestre,
                    e.id_alumno,    e.nombre_completo
                FROM dbo.Calificacion c
                INNER JOIN dbo.Asignatura a ON a.id_asignatura = c.id_asignatura
                INNER JOIN dbo.Semestre   s ON s.id_semestre   = c.id_semestre
                INNER JOIN dbo.Estudiante_Calif ec ON ec.id_calif = c.id_calif
                INNER JOIN dbo.Estudiante e ON e.id_alumno = ec.id_alumno
                WHERE c.id_calif = ?";
        $st = $this->conn->prepare($sql);
        $st->execute([$idCalif]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function actualizar(int $idCalif, int $idAsignatura, int $idSemestre, float $calif, int $idAlumno): void {
        $this->conn->beginTransaction();
        try {
            $this->conn->prepare("UPDATE dbo.Calificacion SET id_asignatura=?, id_semestre=?, calif=? WHERE id_calif=?")
                       ->execute([$idAsignatura, $idSemestre, $calif, $idCalif]);

            // Reasignar alumno por si cambió
            $this->conn->prepare("UPDATE dbo.Estudiante_Calif SET id_alumno=? WHERE id_calif=?")
                       ->execute([$idAlumno, $idCalif]);

            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function eliminar(int $idCalif): void {
        $this->conn->beginTransaction();
        try {
            $this->conn->prepare("DELETE FROM dbo.Estudiante_Calif WHERE id_calif=?")->execute([$idCalif]);
            $this->conn->prepare("DELETE FROM dbo.Calificacion WHERE id_calif=?")->execute([$idCalif]);
            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
}
