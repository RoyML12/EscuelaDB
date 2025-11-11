<?php
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Estado.php';
require_once __DIR__ . '/../models/Ciudad.php';
require_once __DIR__ . '/../models/Direccion.php';

class EstudianteController {

  private function url(string $c, string $a, array $p=[]): string {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    $q = http_build_query(array_merge(['controller'=>$c,'action'=>$a], $p));
    return $base.'/index.php?'.$q;
  }

  public function index() {
    $M = new Estudiante();
    $grupo = isset($_GET['grupo']) && $_GET['grupo'] !== '' ? (int)$_GET['grupo'] : null;
    $q     = $_GET['q'] ?? null;

    $estudiantes = $M->listar($grupo, $q);
    $grupos      = $M->grupos();

    // ▼ catálogos
    $E = new Estado();
    $estados = $E->all();

    require __DIR__ . '/../views/home/estudiantes.php';
  }

  public function store() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      header('Location: '.$this->url('home','estudiantes')); return;
    }
  
    // Normaliza entradas
    $nombre     = trim($_POST['nombre_completo'] ?? '');
    $genero     = strtoupper(trim($_POST['genero'] ?? ''));
    $curp       = strtoupper(trim($_POST['curp'] ?? ''));
    $fecha_nac  = $_POST['fecha_nac'] ?? null;
    $telefono   = trim($_POST['telefono'] ?? '');
    $id_grupo   = (int)($_POST['id_grupo'] ?? 0);
    $id_estado  = (int)($_POST['id_estado'] ?? 0);
    $id_ciudad  = (int)($_POST['id_ciudad'] ?? 0);
    $direccion  = trim($_POST['direccion'] ?? '');
  
    // Validación
    $errors = [];
  
    if ($nombre === '' || mb_strlen($nombre) > 200) $errors[] = 'Nombre es requerido y máx 200 caracteres.';
    if (!in_array($genero, ['M','F'], true))        $errors[] = 'Género inválido.';
    if (!preg_match('/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$/', $curp)) $errors[] = 'CURP inválida.';
    if (!$fecha_nac)                                $errors[] = 'Fecha de nacimiento requerida.';
    if ($fecha_nac) {
      $hoy = new DateTime('today');
      $fn  = DateTime::createFromFormat('Y-m-d', $fecha_nac);
      if (!$fn) $errors[] = 'Fecha de nacimiento inválida.';
      else {
        if ($fn > $hoy) $errors[] = 'Fecha de nacimiento no puede ser futura.';
        $min = (new DateTime('today'))->modify('-3 years');
        if ($fn > $min) $errors[] = 'Edad mínima: 3 años.';
      }
    }
    if ($id_grupo <= 0)                             $errors[] = 'Grupo es requerido.';
    if ($id_estado <= 0)                            $errors[] = 'Estado es requerido.';
    if ($id_ciudad <= 0)                            $errors[] = 'Ciudad es requerida.';
    if ($direccion === '' || mb_strlen($direccion) > 100) $errors[] = 'Dirección requerida (máx 100).';
    if ($telefono === '' || mb_strlen($telefono) > 20 || !preg_match('/^[0-9+\-\s]{7,20}$/', $telefono))
        $errors[] = 'Teléfono inválido (7–20 dígitos, permite +, -, espacios).';
  
    if ($errors) {
      $msg = implode(' ', $errors);
      header('Location: '.$this->url('home','estudiantes',['error'=>$msg]));
      return;
    }
  
    $data = [
      'nombre_completo' => $nombre,
      'genero'          => $genero,
      'curp'            => $curp,
      'fecha_nac'       => $fecha_nac,
      'telefono'        => $telefono,
      'id_grupo'        => $id_grupo,
      'direccion'       => $direccion,
      'id_estado'       => $id_estado,
      'id_ciudad'       => $id_ciudad,
    ];
  
    try {
      $M  = new Estudiante();
      $id = $M->crear($data);
      // (opcional) Dirección normalizada…
      if ($id>0) {
        $D = new Direccion();
        $idDir = $D->crearConSP($direccion, '', '', '', $id_ciudad, $id_estado);
        if ($idDir>0) $D->vincularAlumno($id, $idDir);
      }
      header('Location: '.$this->url('home','estudiantes',['ok'=>'Estudiante creado']));
    } catch(Throwable $e) {
      header('Location: '.$this->url('home','estudiantes',['error'=>'Error al crear']));
    }
  }
  

  public function edit() {
    $id    = (int)($_GET['id'] ?? 0);
    $model = new Estudiante();
  
    $estudiante = $model->find($id);
    if (!$estudiante) {
      header('Location: '.$this->url('home','estudiantes',['error'=>'Estudiante no encontrado'])); return;
    }
  
    $grupos  = $model->grupos();
    $E       = new Estado();
    $estados = $E->all();
  
    // Dirección actual (si existe)
    $D   = new Direccion();
    $dir = $D->getByAlumno($id); // devuelve d.*, + nombres
  
    // ► Selecciones (prioriza lo que esté en Estudiante; si no, usa Direccion)
    $estadoSel    = (int)($estudiante['id_estado'] ?? 0);
    $ciudadSel    = (int)($estudiante['id_ciudad'] ?? 0);
    $id_direccion = (int)($dir['id_direccion'] ?? 0);
  
    if ($estadoSel === 0 && !empty($dir['id_estado'])) $estadoSel = (int)$dir['id_estado'];
    if ($ciudadSel === 0 && !empty($dir['id_ciudad'])) $ciudadSel = (int)$dir['id_ciudad'];
  
    // ► Ciudades del estado seleccionado (si hay)
    $ciudades = [];
    if ($estadoSel > 0) {
      $C = new Ciudad();
      $ciudades = $C->byEstado($estadoSel); // array id_ciudad => nombre
    }
  
    require __DIR__ . '/../views/home/estudiantes_edit.php';
  }

  public function update() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      header('Location: '.$this->url('home','estudiantes')); return;
    }

    $id = (int)($_POST['id_alumno'] ?? 0);
    if ($id<=0) {
      header('Location: '.$this->url('home','estudiantes',['error'=>'ID inválido'])); return;
    }

    $id_estado    = (int)($_POST['id_estado'] ?? 0);
    $id_ciudad    = (int)($_POST['id_ciudad'] ?? 0);
    $id_direccion = (int)($_POST['id_direccion'] ?? 0);

    $data = [
      'nombre_completo' => trim($_POST['nombre_completo'] ?? ''),
      'genero'          => trim($_POST['genero'] ?? ''),
      'curp'            => trim($_POST['curp'] ?? ''),
      'fecha_nac'       => $_POST['fecha_nac'] ?? null,
      'telefono'        => trim($_POST['telefono'] ?? ''),
      'id_grupo'        => (int)($_POST['id_grupo'] ?? 0),
      'direccion'       => trim($_POST['direccion'] ?? ''),
      // ⬇️ IMPORTANTES: pásalos al modelo
      'id_estado'       => $id_estado ?: null,
      'id_ciudad'       => $id_ciudad ?: null,
    ];

    try {
      // Actualiza datos de Estudiante (incluye direccion/estado/ciudad)
      $M = new Estudiante();
      $M->actualizar($id, $data);

      // (Opcional) Persistir Dirección normalizada y vincular
      if ($id_direccion>0) {
        $D = new Direccion();
        $D->actualizar($id_direccion, $data['direccion'], '', '', '', $id_ciudad ?: 0, $id_estado ?: 0);
        $D->vincularAlumno($id, $id_direccion);
      } else if ($data['direccion']!=='' || $id_estado>0 || $id_ciudad>0) {
        $D = new Direccion();
        $newId = $D->crearConSP($data['direccion'], '', '', '', $id_ciudad ?: 0, $id_estado ?: 0);
        if ($newId>0) $D->vincularAlumno($id, $newId);
      }

      header('Location: '.$this->url('home','estudiantes',['ok'=>'Estudiante actualizado']));
    } catch(Throwable $e) {
      header('Location: '.$this->url('home','estudiantes',['error'=>'No se pudo actualizar']));
    }
  }

  public function destroy() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      header('Location: '.$this->url('home','estudiantes')); return;
    }
    $id = (int)($_POST['id'] ?? 0);
    if ($id<=0) {
      header('Location: '.$this->url('home','estudiantes',['error'=>'ID inválido'])); return;
    }
    try {
      $M = new Estudiante();
      $M->eliminar($id);
      header('Location: '.$this->url('home','estudiantes',['ok'=>'Estudiante eliminado']));
    } catch(Throwable $e) {
      header('Location: '.$this->url('home','estudiantes',['error'=>'No se pudo eliminar']));
    }
  }

  /** AJAX: devuelve ciudades para un id_estado */
  public function ciudades() {
    header('Content-Type: application/json; charset=UTF-8');
    $id_estado = (int)($_GET['estado'] ?? 0);
    if ($id_estado<=0) { echo json_encode([]); return; }
    try {
      $C = new Ciudad();
      $list = $C->byEstado($id_estado);
      echo json_encode($list, JSON_UNESCAPED_UNICODE);
    } catch(Throwable $e) {
      echo json_encode([]);
    }
  }

  public function promedio() {
    $id = (int)($_GET['id'] ?? 0);
    $M = new Estudiante();
    $prom = $M->promedio($id);
    require __DIR__ . '/../views/home/estudiantes_promedio.php';
  }
}
