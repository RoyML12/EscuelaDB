<?php
require_once __DIR__ . '/../config/database.php';

class Direccion {
    private PDO $db;
    public function __construct(){ $this->db = (new Database())->getConnection(); }

    public function crearConSP(string $calle, string $numero, string $cp, string $colonia, int $id_ciudad, int $id_estado): int {
        $st = $this->db->prepare(
            "EXEC dbo.sp_InsertarDireccion
               @Calle = ?,
               @Numero = ?,
               @Codigo_postal = ?,
               @Colonia = ?,
               @Id_ciudad = ?,
               @Id_estado = ?"
        );
        $st->execute([trim($calle), trim($numero), trim($cp), trim($colonia), $id_ciudad, $id_estado]);

        return (int)$this->db->query("SELECT CAST(SCOPE_IDENTITY() AS INT)")->fetchColumn();
    }

    public function actualizar(int $id_direccion, string $calle, string $numero, string $cp, string $colonia, int $id_ciudad, int $id_estado): void {
        $sql = "UPDATE dbo.Direccion
                   SET calle = ?, numero = ?, codigo_postal = ?, colonia = ?, id_ciudad = ?, id_estado = ?
                 WHERE id_direccion = ?";
        $st = $this->db->prepare($sql);
        $st->execute([trim($calle), trim($numero), trim($cp), trim($colonia), $id_ciudad, $id_estado, $id_direccion]);
    }

    public function getByAlumno(int $id_alumno): ?array {
        $sql = "SELECT TOP 1 d.*, c.nombre AS ciudad, e.nombre AS estado
                FROM dbo.Direccion d
                INNER JOIN dbo.Direccion_Alumno da ON da.id_direccion = d.id_direccion
                INNER JOIN dbo.Ciudad c ON c.id_ciudad = d.id_ciudad
                INNER JOIN dbo.Estado e ON e.id_estado = d.id_estado
                WHERE da.id_alumno = ?";
        $st = $this->db->prepare($sql);
        $st->execute([$id_alumno]);
        $r = $st->fetch(PDO::FETCH_ASSOC);
        return $r ?: null;
    }

    public function vincularAlumno(int $id_alumno, int $id_direccion): void {
        $this->db->beginTransaction();
        try {
            $st = $this->db->prepare("SELECT 1 FROM dbo.Direccion_Alumno WHERE id_alumno=?");
            $st->execute([$id_alumno]);
            if ($st->fetchColumn()) {
                $upd = $this->db->prepare("UPDATE dbo.Direccion_Alumno SET id_direccion=? WHERE id_alumno=?");
                $upd->execute([$id_direccion, $id_alumno]);
            } else {
                $ins = $this->db->prepare("INSERT INTO dbo.Direccion_Alumno(id_alumno, id_direccion) VALUES(?,?)");
                $ins->execute([$id_alumno, $id_direccion]);
            }
            $this->db->commit();
        } catch(Throwable $e){
            $this->db->rollBack();
            throw $e;
        }
    }
}
