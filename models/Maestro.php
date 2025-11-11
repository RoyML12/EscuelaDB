<?php
require_once __DIR__ . '/../config/database.php';

class Maestro {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    public function listar($idGrupo = null, $q = null): array {
        $idGrupo = (isset($idGrupo) && $idGrupo !== '' && is_numeric($idGrupo)) ? (int)$idGrupo : null;
        $q = trim((string)$q);
    
        $sql = "SELECT
                    m.id_maestro,
                    m.nombre       AS Nombre,
                    m.telefono     AS Telefono,
                    m.correo       AS Correo,
                    m.curp         AS Curp,
                    m.especialidad AS Especialidad,
                    ISNULL(m.direccion, d.calle)             AS Direccion,
                    m.id_estado,
                    m.id_ciudad,
                    ISNULL(es_m.nombre, es_d.nombre)         AS estado_nombre,
                    ISNULL(c_m.nombre,  c_d.nombre)          AS ciudad_nombre,
                    STRING_AGG(CONVERT(varchar(100), g.NOMBRE), ', ')
                        WITHIN GROUP (ORDER BY g.NOMBRE)     AS Grupos
                FROM dbo.Maestro m
                LEFT JOIN dbo.Estado es_m ON es_m.id_estado = m.id_estado
                LEFT JOIN dbo.Ciudad c_m  ON c_m.id_ciudad  = m.id_ciudad
    
                LEFT JOIN dbo.Grupo_Maestro gm ON gm.id_maestro = m.id_maestro
                LEFT JOIN dbo.Grupo g         ON g.id_grupo     = gm.id_grupo
    
                -- vínculo a una dirección (si existía en tu modelo anterior)
                LEFT JOIN dbo.Direccion_Maestro dm ON dm.id_maestro   = m.id_maestro
                LEFT JOIN dbo.Direccion d          ON d.id_direccion  = dm.id_direccion
                LEFT JOIN dbo.Estado  es_d         ON es_d.id_estado  = d.id_estado
                LEFT JOIN dbo.Ciudad  c_d          ON c_d.id_ciudad   = d.id_ciudad
                WHERE 1=1";
        $params = [];
    
        if (!is_null($idGrupo)) {
            $sql .= " AND gm.id_grupo = ?";
            $params[] = $idGrupo;
        }
    
        if ($q !== '') {
            $sql .= " AND (
                        m.nombre       LIKE ?
                     OR m.curp         LIKE ?
                     OR m.correo       LIKE ?
                     OR m.telefono     LIKE ?
                     OR ISNULL(m.direccion, d.calle) LIKE ?
                     OR m.especialidad LIKE ?
                     OR ISNULL(es_m.nombre, es_d.nombre) LIKE ?
                     OR ISNULL(c_m.nombre,  c_d.nombre)  LIKE ?
                    )";
            $like = "%{$q}%";
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
    
        $sql .= " GROUP BY m.id_maestro, m.nombre, m.telefono, m.correo, m.curp, m.especialidad,
                           m.direccion, m.id_estado, m.id_ciudad,
                           es_m.nombre, c_m.nombre, es_d.nombre, c_d.nombre, d.calle
                  ORDER BY m.id_maestro DESC";
    
        $st = $this->conn->prepare($sql);
        $st->execute($params);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
    

    public function crear(array $data): int {
        $st = $this->conn->prepare("
            EXEC dbo.sp_InsertarMaestro
                 @Nombre   = :nombre,
                 @Telefono = :tel,
                 @Correo   = :correo,
                 @Curp     = :curp
        ");
        $st->execute([
            ':nombre' => $data['nombre'],
            ':tel'    => $data['telefono'],
            ':correo' => $data['correo'],
            ':curp'   => $data['curp'],
        ]);

        $row = $this->conn->query("SELECT MAX(id_maestro) AS id FROM dbo.Maestro")->fetch(PDO::FETCH_ASSOC);
        $id = (int)($row['id'] ?? 0);

        if ($id > 0) {
            $up = $this->conn->prepare("
                UPDATE dbo.Maestro
                   SET especialidad = :esp,
                       direccion    = :dir,
                       id_estado    = :estado,
                       id_ciudad    = :ciudad
                 WHERE id_maestro  = :id
            ");
            $up->execute([
                ':esp'    => $data['especialidad'] ?? null,
                ':dir'    => $data['direccion'] ?? null,
                ':estado' => $data['id_estado'] ?: null,
                ':ciudad' => $data['id_ciudad'] ?: null,
                ':id'     => $id,
            ]);
        }
        return $id;
    }

    public function actualizar(int $id, array $data): void {
        $sql = "UPDATE dbo.Maestro
                   SET nombre       = :nombre,
                       telefono     = :tel,
                       correo       = :correo,
                       curp         = :curp,
                       especialidad = :esp,
                       direccion    = :dir,
                       id_estado    = :estado,
                       id_ciudad    = :ciudad
                 WHERE id_maestro  = :id";
        $st = $this->conn->prepare($sql);
        $st->execute([
            ':nombre' => $data['nombre'],
            ':tel'    => $data['telefono'],
            ':correo' => $data['correo'],
            ':curp'   => $data['curp'],
            ':esp'    => $data['especialidad'] ?? null,
            ':dir'    => $data['direccion'] ?? null,
            ':estado' => $data['id_estado'] ?: null,
            ':ciudad' => $data['id_ciudad'] ?: null,
            ':id'     => $id,
        ]);
    }

    public function eliminar(int $id): void {
        $this->conn->beginTransaction();
        try {
            $st = $this->conn->prepare("DELETE FROM dbo.Grupo_Maestro WHERE id_maestro = :id");
            $st->execute([':id'=>$id]);
            $st = $this->conn->prepare("DELETE FROM dbo.Maestro WHERE id_maestro = :id");
            $st->execute([':id'=>$id]);
            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    public function find(int $id): ?array {
        $st = $this->conn->prepare("SELECT * FROM dbo.Maestro WHERE id_maestro = :id");
        $st->execute([':id'=>$id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function asignarAGrupo(int $idMaestro, int $idGrupo): void {
        $sql = "INSERT INTO dbo.Grupo_Maestro (id_grupo, id_maestro)
                SELECT ?, ?
                WHERE NOT EXISTS (
                    SELECT 1 FROM dbo.Grupo_Maestro WHERE id_grupo = ? AND id_maestro = ?
                )";
        $st = $this->conn->prepare($sql);
        $st->execute([$idGrupo, $idMaestro, $idGrupo, $idMaestro]);
    }

    public function gruposAsignados(int $idMaestro): array {
        $sql = "SELECT g.id_grupo, g.NOMBRE
                FROM dbo.Grupo_Maestro gm
                INNER JOIN dbo.Grupo g ON g.id_grupo = gm.id_grupo
                WHERE gm.id_maestro = ?
                ORDER BY g.NOMBRE";
        $st = $this->conn->prepare($sql);
        $st->execute([$idMaestro]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function desasignarDeGrupo(int $idMaestro, int $idGrupo): void {
        $st = $this->conn->prepare("DELETE FROM dbo.Grupo_Maestro WHERE id_maestro = :m AND id_grupo = :g");
        $st->execute([':m'=>$idMaestro, ':g'=>$idGrupo]);
    }
}
