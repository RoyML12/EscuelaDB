<?php
require_once __DIR__ . '/../config/database.php';

class Estudiante {
    private PDO $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function listar(?int $grupo = null, ?string $q = null): array {
        $sql = "SELECT
                    e.id_alumno,
                    e.nombre_completo,
                    e.genero,
                    e.curp,
                    e.fecha_nac,
                    e.telefono,
                    e.id_grupo,
                    e.direccion,
                    g.NOMBRE AS grupo_nombre,

                    esE.nombre AS estado_nombre_est,
                    cE.nombre  AS ciudad_nombre_est,

                    d.id_direccion AS id_direccion,
                    esD.nombre AS estado_nombre_dir,
                    cD.nombre  AS ciudad_nombre_dir

                FROM dbo.Estudiante e
                LEFT JOIN dbo.Grupo g             ON g.id_grupo     = e.id_grupo

                LEFT JOIN dbo.Estado  esE         ON esE.id_estado  = e.id_estado
                LEFT JOIN dbo.Ciudad  cE          ON cE.id_ciudad   = e.id_ciudad

                LEFT JOIN dbo.Direccion_Alumno da ON da.id_alumno   = e.id_alumno
                LEFT JOIN dbo.Direccion d         ON d.id_direccion = da.id_direccion
                LEFT JOIN dbo.Estado  esD         ON esD.id_estado  = d.id_estado
                LEFT JOIN dbo.Ciudad  cD          ON cD.id_ciudad   = d.id_ciudad

                WHERE 1=1";
        $params = [];

        if (!empty($grupo)) {
            $sql .= " AND e.id_grupo = ?";
            $params[] = $grupo;
        }

        $q = trim((string)$q);
        if ($q !== '') {
            $sql .= " AND (
                        e.nombre_completo LIKE ?
                        OR e.curp        LIKE ?
                        OR e.telefono    LIKE ?
                        OR e.direccion   LIKE ?
                        OR esE.nombre    LIKE ?
                        OR cE.nombre     LIKE ?
                        OR esD.nombre    LIKE ?
                        OR cD.nombre     LIKE ?
                      )";
            $like = "%{$q}%";
            $params[] = $like; // nombre
            $params[] = $like; // curp
            $params[] = $like; // telefono
            $params[] = $like; // direccion
            $params[] = $like; // estado (Estudiante)
            $params[] = $like; // ciudad (Estudiante)
            $params[] = $like; // estado (Direccion)
            $params[] = $like; // ciudad (Direccion)
        }

        $sql .= " ORDER BY e.id_alumno ASC";

        $st = $this->conn->prepare($sql);
        $st->execute($params);
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $r['estado_nombre'] = $r['estado_nombre_est'] ?: $r['estado_nombre_dir'] ?: null;
            $r['ciudad_nombre'] = $r['ciudad_nombre_est'] ?: $r['ciudad_nombre_dir'] ?: null;
        }
        unset($r);

        return $rows;
    }

    public function grupos(): array {
        $sql = "SELECT id_grupo, NOMBRE FROM dbo.Grupo ORDER BY NOMBRE";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function find(int $id): ?array {
        $sql = "SELECT e.*, g.NOMBRE AS grupo_nombre
                FROM Estudiante e
                LEFT JOIN Grupo g ON g.id_grupo = e.id_grupo
                WHERE e.id_alumno = ?";
        $st = $this->conn->prepare($sql);
        $st->execute([$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function crear(array $data): int {
        $st = $this->conn->prepare("
            EXEC dbo.sp_InsertarEstudiante
                 @Nombre_completo = :nombre,
                 @Genero          = :genero,
                 @Curp            = :curp,
                 @Fecha_nac       = :fnac,
                 @Telefono        = :tel,
                 @Id_grupo        = :grupo
        ");
        $st->execute([
            ':nombre' => $data['nombre_completo'],
            ':genero' => $data['genero'],
            ':curp'   => $data['curp'],
            ':fnac'   => $data['fecha_nac'],
            ':tel'    => $data['telefono'],
            ':grupo'  => $data['id_grupo'],
        ]);

        $id = (int)($this->conn->query("SELECT MAX(id_alumno) AS id FROM dbo.Estudiante")->fetch()['id'] ?? 0);

        if ($id > 0) {
            $up = $this->conn->prepare("
                UPDATE dbo.Estudiante
                   SET direccion = :dir,
                       id_estado = :estado,
                       id_ciudad = :ciudad
                 WHERE id_alumno = :id
            ");
            $up->execute([
                ':dir'    => $data['direccion'] ?? null,
                ':estado' => $data['id_estado'] ?? null,
                ':ciudad' => $data['id_ciudad'] ?? null,
                ':id'     => $id,
            ]);
        }

        return $id;
    }

    public function actualizar(int $id, array $data): void {
        $sql = "UPDATE dbo.Estudiante
                   SET nombre_completo = :nombre,
                       genero          = :genero,
                       curp            = :curp,
                       fecha_nac       = :fnac,
                       telefono        = :tel,
                       id_grupo        = :grupo,
                       direccion       = :dir,
                       id_estado       = :estado,
                       id_ciudad       = :ciudad
                 WHERE id_alumno = :id";
        $st = $this->conn->prepare($sql);
        $st->execute([
            ':nombre' => $data['nombre_completo'],
            ':genero' => $data['genero'],
            ':curp'   => $data['curp'],
            ':fnac'   => $data['fecha_nac'],
            ':tel'    => $data['telefono'],
            ':grupo'  => $data['id_grupo'],
            ':dir'    => $data['direccion'] ?? null,
            ':estado' => $data['id_estado'] ?? null,
            ':ciudad' => $data['id_ciudad'] ?? null,
            ':id'     => $id,
        ]);
    }

    public function eliminar(int $id): void {
        $st = $this->conn->prepare("EXEC dbo.sp_EliminarEstudiante @Id_alumno = :id");
        $st->bindValue(':id', $id, PDO::PARAM_INT);
        $st->execute();
    }

    public function promedio(int $id): ?array {
        $st = $this->conn->prepare("EXEC dbo.sp_PromedioEstudiante @Id_alumno = :id");
        $st->bindValue(':id', $id, PDO::PARAM_INT);
        $st->execute();
        return $st->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}
