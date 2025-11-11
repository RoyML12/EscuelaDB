<?php
require_once __DIR__ . '/../config/database.php';

class Auditoria {
    private PDO $conn;

    public function __construct() {
        $this->conn = (new Database())->getConnection();
    }

    /**
     * @return array 
     */
    public function listar(?string $tabla=null, ?string $operacion=null, ?string $usuario=null,
                           ?string $desde=null, ?string $hasta=null, ?string $q=null,
                           int $page=1, int $perPage=20): array {

        $tabla     = trim((string)$tabla);
        $operacion = trim((string)$operacion);
        $usuario   = trim((string)$usuario);
        $q         = trim((string)$q);

        $page    = max(1, $page);
        $perPage = max(1, min(200, $perPage));
        $offset  = ($page - 1) * $perPage;

        $where   = " WHERE 1=1 ";
        $params  = [];

        if ($tabla !== '') {
            $where .= " AND a.tabla = ? ";
            $params[] = $tabla;
        }
        if ($operacion !== '') {
            $where .= " AND a.Operacion = ? ";
            $params[] = $operacion;
        }
        if ($usuario !== '') {
            $where .= " AND a.usuario = ? ";
            $params[] = $usuario;
        }
        if ($desde !== '') {
            $where .= " AND a.Fecha >= ? ";
            $params[] = $desde;
        }
        if ($hasta !== '') {
            // incluir el día completo si viene solo fecha
            if (strlen($hasta) === 10) $hasta .= ' 23:59:59.997';
            $where .= " AND a.Fecha <= ? ";
            $params[] = $hasta;
        }
        if ($q !== '') {
            $where .= " AND (a.Descripcion LIKE ? OR a.tabla LIKE ? OR a.usuario LIKE ?) ";
            $params[] = "%{$q}%";
            $params[] = "%{$q}%";
            $params[] = "%{$q}%";
        }

        $items = [];   

        // total
        $st = $this->conn->prepare("SELECT COUNT(*) FROM dbo.auditoria a {$where}");
        $st->execute($params);
        $total = (int)$st->fetchColumn();

        // Si no hay registros, devolvemos temprano
        if ($total === 0) {
            return [
                'items'    => [],
                'total'    => 0,
                'page'     => max(1, (int)$page),
                'per_page' => max(1, (int)$perPage),
            ];
        }

        $page    = max(1, (int)$page);
        $perPage = max(1, min(200, (int)$perPage));
        $offset  = ($page - 1) * $perPage;

        $sql = "SELECT a.id_autoria, a.tabla, a.Operacion, a.Fecha, a.usuario, a.Descripcion
                FROM dbo.auditoria a
                {$where}
                ORDER BY a.id_autoria DESC
                OFFSET {$offset} ROWS FETCH NEXT {$perPage} ROWS ONLY";

        $st = $this->conn->prepare($sql);
        $st->execute($params);
        $items = $st->fetchAll(PDO::FETCH_ASSOC);

        // Respuesta
        return [
            'items'    => $items,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $perPage,
        ];
    }

    public function tablas(): array {
        $sql = "SELECT DISTINCT tabla FROM dbo.auditoria WHERE tabla IS NOT NULL ORDER BY tabla";
        return array_column($this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC), 'tabla');
    }
    public function usuarios(): array {
        $sql = "SELECT DISTINCT usuario FROM dbo.auditoria WHERE usuario IS NOT NULL ORDER BY usuario";
        return array_column($this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC), 'usuario');
    }
    public function operaciones(): array {
        $sql = "SELECT DISTINCT Operacion FROM dbo.auditoria WHERE Operacion IS NOT NULL ORDER BY Operacion";
        return array_column($this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC), 'Operacion');
    }
}
