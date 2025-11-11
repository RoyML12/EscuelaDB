<?php
require_once __DIR__ . '/../config/database.php';

class Dashboard {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    public function getCounts(): array {
        $sql = "
        SELECT
          (SELECT COUNT(*) FROM dbo.Estudiante)  AS total_estudiantes,
          (SELECT COUNT(*) FROM dbo.Maestro)     AS total_maestros,
          (SELECT COUNT(*) FROM dbo.Grupo)       AS total_grupos,
          (SELECT COUNT(*) FROM dbo.Asignatura)  AS total_asignaturas,
          (SELECT COUNT(*) FROM dbo.Calificacion) AS total_calificaciones
        ";
        return $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function ultimosEstudiantes(int $limite = 8): array {
        $limite = max(1, min(50, (int)$limite));
        $sql = "
            SELECT TOP {$limite}
                e.id_alumno, e.nombre_completo,
                ISNULL(g.NOMBRE,'—') AS grupo
            FROM dbo.Estudiante e
            LEFT JOIN dbo.Grupo g ON g.id_grupo = e.id_grupo
            ORDER BY e.id_alumno DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ultimasCalificaciones(int $limite = 8): array {
        $limite = max(1, min(50, (int)$limite));
        $sql = "
            SELECT TOP {$limite}
                e.nombre_completo AS alumno,
                a.nombre_materia  AS materia,
                s.semestre        AS semestre,
                c.calif           AS calificacion
            FROM dbo.Estudiante_Calif ec
            INNER JOIN dbo.Calificacion c ON c.id_calif = ec.id_calif
            INNER JOIN dbo.Estudiante e   ON e.id_alumno = ec.id_alumno
            INNER JOIN dbo.Asignatura a   ON a.id_asignatura = c.id_asignatura
            INNER JOIN dbo.Semestre s     ON s.id_semestre = c.id_semestre
            ORDER BY c.id_calif DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function topPromedios(int $limite = 5): array {
        $limite = max(1, min(20, (int)$limite));
        $sql = "
            SELECT TOP {$limite}
                e.id_alumno,
                e.nombre_completo,
                CAST(AVG(c.calif) AS DECIMAL(5,2)) AS promedio
            FROM dbo.Estudiante e
            INNER JOIN dbo.Estudiante_Calif ec ON e.id_alumno = ec.id_alumno
            INNER JOIN dbo.Calificacion c      ON c.id_calif = ec.id_calif
            GROUP BY e.id_alumno, e.nombre_completo
            ORDER BY promedio DESC, e.nombre_completo ASC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function auditoriaReciente(int $limite = 8): array {
        $limite = max(1, min(50, (int)$limite));
        $sql = "
            SELECT TOP {$limite}
                id_autoria, tabla, Operacion, Fecha, usuario,
                LEFT(COALESCE(Descripcion,''), 120) AS descripcion
            FROM dbo.auditoria
            ORDER BY id_autoria DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function erroresRecientes(int $limite = 8): array {
        $limite = max(1, min(50, (int)$limite));
        $sql = "
            SELECT TOP {$limite}
                id_error, fecha, Procedimiento,
                LEFT(COALESCE(mensaje,''), 160) AS mensaje
            FROM dbo.LogERRORES
            ORDER BY id_error DESC";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
