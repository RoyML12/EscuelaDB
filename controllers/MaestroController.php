<?php
require_once __DIR__ . '/../models/Maestro.php';
require_once __DIR__ . '/../models/Grupo.php';
require_once __DIR__ . '/../models/Estado.php';
require_once __DIR__ . '/../models/Ciudad.php';

class MaestroController {

    private function url(string $controller, string $action, array $params = []): string {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $q = http_build_query(array_merge(['controller'=>$controller,'action'=>$action], $params));
        return $base . '/index.php?' . $q;
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $grupo = isset($_GET['grupo']) && $_GET['grupo'] !== '' ? (int)$_GET['grupo'] : null;
        $q     = $_GET['q'] ?? '';

        $M   = new Maestro();
        $G   = new Grupo();
        $E   = new Estado();

        $grupos   = $G->opciones();
        $estados  = $E->all();             // para el formulario agregar
        $maestros = $M->listar($grupo, $q);

        include __DIR__ . '/../views/home/maestros.php';
    }

    public function store() {
        $data = [
            'nombre'       => trim($_POST['nombre'] ?? ''),
            'telefono'     => trim($_POST['telefono'] ?? ''),
            'correo'       => trim($_POST['correo'] ?? ''),
            'curp'         => trim($_POST['curp'] ?? ''),
            'especialidad' => trim($_POST['especialidad'] ?? ''),
            'direccion'    => trim($_POST['direccion'] ?? ''),
            'id_estado'    => (int)($_POST['id_estado'] ?? 0),
            'id_ciudad'    => (int)($_POST['id_ciudad'] ?? 0),
        ];
        $idGrupo = (int)($_POST['id_grupo'] ?? 0);

        // Validaciones mínimas
        if ($data['nombre'] === '' || $data['telefono'] === '' || $data['direccion'] === '' ||
            $data['id_estado']===0 || $data['id_ciudad']===0) {
            header('Location: ' . $this->url('maestro','index', ['error'=>'Faltan campos requeridos']));
            return;
        }
        if (!preg_match('/^\d{10}$/', $data['telefono'])) {
            header('Location: ' . $this->url('maestro','index', ['error'=>'El teléfono debe tener 10 dígitos']));
            return;
        }
        if ($data['curp'] !== '' && !preg_match('/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$/', $data['curp'])) {
            header('Location: ' . $this->url('maestro','index', ['error'=>'CURP inválida']));
            return;
        }
        if (mb_strlen($data['especialidad']) > 20) {
            header('Location: ' . $this->url('maestro','index', ['error'=>'Especialidad máximo 20 caracteres']));
            return;
        }

        $id = (new Maestro())->crear($data);
        if ($id > 0 && $idGrupo > 0) {
            (new Maestro())->asignarAGrupo($id, $idGrupo);
        }

        header('Location: ' . $this->url('maestro','index', ['ok'=>'Maestro creado']));
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $M = new Maestro();
        $maestro = $M->find($id);
        if (!$maestro) {
            header('Location: ' . $this->url('maestro','index', ['error'=>'No encontrado']));
            return;
        }
        $grupos      = (new Grupo())->opciones();
        $asignados   = $M->gruposAsignados($id);

        $E = new Estado();
        $estados = $E->all();

        // Ciudades del estado actual (si hay)
        $ciudades = [];
        if (!empty($maestro['id_estado'])) {
            $C = new Ciudad();
            $ciudades = $C->byEstado((int)$maestro['id_estado']);
        }

        include __DIR__ . '/../views/home/maestros_edit.php';
    }

    public function update() {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            header('Location: ' . $this->url('maestro','index', ['error'=>'ID inválido']));
            return;
        }
        $data = [
            'nombre'       => trim($_POST['nombre'] ?? ''),
            'telefono'     => trim($_POST['telefono'] ?? ''),
            'correo'       => trim($_POST['correo'] ?? ''),
            'curp'         => trim($_POST['curp'] ?? ''),
            'especialidad' => trim($_POST['especialidad'] ?? ''),
            'direccion'    => trim($_POST['direccion'] ?? ''),
            'id_estado'    => (int)($_POST['id_estado'] ?? 0),
            'id_ciudad'    => (int)($_POST['id_ciudad'] ?? 0),
        ];

        if ($data['nombre'] === '' || $data['telefono'] === '' || $data['direccion'] === '' ||
            $data['id_estado']===0 || $data['id_ciudad']===0) {
            header('Location: ' . $this->url('maestro','edit', ['id'=>$id, 'error'=>'Campos requeridos']));
            return;
        }
        if (!preg_match('/^\d{10}$/', $data['telefono'])) {
            header('Location: ' . $this->url('maestro','edit', ['id'=>$id, 'error'=>'Teléfono inválido']));
            return;
        }
        if ($data['curp'] !== '' && !preg_match('/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$/', $data['curp'])) {
            header('Location: ' . $this->url('maestro','edit', ['id'=>$id, 'error'=>'CURP inválida']));
            return;
        }
        if (mb_strlen($data['especialidad']) > 20) {
            header('Location: ' . $this->url('maestro','edit', ['id'=>$id, 'error'=>'Especialidad máximo 20 caracteres']));
            return;
        }

        (new Maestro())->actualizar($id, $data);
        header('Location: ' . $this->url('maestro','index', ['ok'=>'Actualizado']));
    }

    public function destroy() {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) (new Maestro())->eliminar($id);
        header('Location: ' . $this->url('maestro','index', ['ok'=>'Eliminado']));
    }

    public function assign() {
        $id = (int)($_POST['id'] ?? 0);
        $idGrupo = (int)($_POST['id_grupo'] ?? 0);
        if ($id > 0 && $idGrupo > 0) {
            (new Maestro())->asignarAGrupo($id, $idGrupo);
            header('Location: ' . $this->url('maestro','edit', ['id'=>$id, 'ok'=>'Asignado a grupo']));
            return;
        }
        header('Location: ' . $this->url('maestro','index', ['error'=>'Datos incompletos']));
    }

    public function unassign() {
        $id = (int)($_POST['id'] ?? 0);
        $idGrupo = (int)($_POST['id_grupo'] ?? 0);
        if ($id > 0 && $idGrupo > 0) {
            (new Maestro())->desasignarDeGrupo($id, $idGrupo);
            header('Location: ' . $this->url('maestro','edit', ['id'=>$id, 'ok'=>'Removido del grupo']));
            return;
        }
        header('Location: ' . $this->url('maestro','index', ['error'=>'Datos incompletos']));
    }

    /** AJAX: ciudades por estado */
    public function ciudades() {
        header('Content-Type: application/json; charset=UTF-8');
        $id_estado = (int)($_GET['estado'] ?? 0);
        if ($id_estado<=0) { echo json_encode([]); return; }
        try {
            $C = new Ciudad();
            echo json_encode($C->byEstado($id_estado), JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            echo json_encode([]);
        }
    }
}
