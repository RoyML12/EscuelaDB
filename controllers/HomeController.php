<?php
require_once __DIR__ . '/../models/Estudiante.php';
require_once __DIR__ . '/../models/Grupo.php';
require_once __DIR__ . '/../models/Maestro.php';
require_once __DIR__ . '/../models/Estado.php';


class HomeController {

  public function index() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    require_once __DIR__ . '/../models/Dashboard.php';

    $dash = new Dashboard();

    $counts      = $dash->getCounts();
    $ultAlumnos  = $dash->ultimosEstudiantes(8);
    $ultCalifs   = $dash->ultimasCalificaciones(8);
    $topProm     = $dash->topPromedios(5);
    $auditRec    = $dash->auditoriaReciente(8);
    $errRec      = $dash->erroresRecientes(8);

    include __DIR__ . '/../views/home/index.php';
}


  // --- Académico ---
  public function estudiantes() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['auth'])) {
      header('Location: ' . url_action('login','auth'));
      exit;
    }

    // Filtros
    $grupoId = isset($_GET['grupo']) ? (int)$_GET['grupo'] : 0; // 0 = Todos
    $q       = isset($_GET['q']) ? trim((string)$_GET['q']) : '';

    // Modelos
    $mEst = new Estudiante();
    $mGrp = new Grupo();

    // Catálogo de grupos para el <select>: [id => nombre]
    // Si no tienes opciones(), deja listar() y convierte con array_column.
    if (method_exists($mGrp, 'opciones')) {
      $grupos = $mGrp->opciones(); // [id => nombre]
      $idsValidos = array_keys($grupos);
    } else {
      $gruposRows = $mGrp->listar();                 // filas completas
      $grupos = array_column($gruposRows, 'nombre', 'id_grupo'); // [id => nombre]
      $idsValidos = array_column($gruposRows, 'id_grupo');
    }

    // Validar grupo seleccionado
    if ($grupoId !== 0 && !in_array($grupoId, $idsValidos, true)) {
      $grupoId = 0;
    }

    // Lista de estudiantes (el modelo hace LEFT JOIN Grupo y expone grupo_nombre)
    $estudiantes = $mEst->listar($grupoId, $q);
    
    $E = new Estado();
    $estados = $E->all();  // array id_estado => nombre

    // Vista
    require __DIR__ . '/../views/home/estudiantes.php';
  }

  public function maestros() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    // if (empty($_SESSION['auth'])) { /* ... */ }

    // Normaliza 'grupo' desde GET
    $grupo = isset($_GET['grupo']) && $_GET['grupo'] !== '' ? (int)$_GET['grupo'] : null;
    $q     = $_GET['q'] ?? '';

    $M = new Maestro();
    $G = new Grupo();

    $grupos   = $G->opciones();
    $maestros = $M->listar($grupo, $q);

    require __DIR__ . '/../views/home/maestros.php';
}


public function asignaturas() {
  if (session_status() === PHP_SESSION_NONE) session_start();
  // if (empty($_SESSION['auth'])) { /* redirige login si aplica */ }

  require_once __DIR__ . '/../models/Asignatura.php';
  $q = $_GET['q'] ?? '';

  $M = new Asignatura();
  $asignaturas = $M->listar($q);

  // Carga la vista que ya hicimos
  include __DIR__ . '/../views/home/asignaturas.php';
}

public function grupos() {
  if (session_status() === PHP_SESSION_NONE) session_start();
  require_once __DIR__ . '/../models/Grupo.php';
  $M = new Grupo();

  $idSem = $_GET['semestre'] ?? null;
  $q     = $_GET['q'] ?? '';

  $semestres = $M->opcionesSemestres();
  $grupos    = $M->listar($idSem, $q);

  include __DIR__ . '/../views/home/grupos.php';
}


public function semestre() {
  if (session_status() === PHP_SESSION_NONE) session_start();
  require_once __DIR__ . '/../models/Semestre.php';
  $q = $_GET['q'] ?? '';
  $M = new Semestre();
  $semestres = $M->listar($q);
  include __DIR__ . '/../views/home/semestre.php';
}
public function calificaciones() {
  if (session_status() === PHP_SESSION_NONE) session_start();
  require_once __DIR__ . '/../models/Calificacion.php';
  $M = new Calificacion();

  $idAlumno     = isset($_GET['alumno']) ? (int)$_GET['alumno'] : null;
  $idAsignatura = isset($_GET['asignatura']) ? (int)$_GET['asignatura'] : null;
  $idSemestre   = isset($_GET['semestre']) ? (int)$_GET['semestre'] : null;
  $q            = $_GET['q'] ?? '';

  $estudiantes = $M->opcionesEstudiantes();
  $asignaturas = $M->opcionesAsignaturas();
  $semestres   = $M->opcionesSemestres();

  $items = $M->listar($idAlumno, $idAsignatura, $idSemestre, $q);

  // Reporte/Promedio por alumno si se filtró
  $reporteSP  = $idAlumno ? $M->consultarPorAlumnoSP($idAlumno) : [];
  $promedioSP = $idAlumno ? $M->promedioAlumnoSP($idAlumno)    : null;

  include __DIR__ . '/../views/home/calificaciones.php';
}

  // --- Catálogos ---
  public function direcciones() { require __DIR__ . '/../views/home/direcciones.php'; }
  public function ciudades()    { require __DIR__ . '/../views/home/ciudades.php'; }
  public function estados()     { require __DIR__ . '/../views/home/estados.php'; }

  // --- Sistema ---
  public function auditoria() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    require_once __DIR__ . '/../models/Auditoria.php';
    $M = new Auditoria();

    $tabla     = $_GET['tabla']     ?? '';
    $operacion = $_GET['operacion'] ?? '';
    $usuario   = $_GET['usuario']   ?? '';
    $desde     = $_GET['desde']     ?? '';
    $hasta     = $_GET['hasta']     ?? '';
    $q         = $_GET['q']         ?? '';
    $page      = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $per       = isset($_GET['per'])  ? (int)$_GET['per']  : 20;

    $data = $M->listar($tabla, $operacion, $usuario, $desde, $hasta, $q, $page, $per);

    $tablas      = $M->tablas();
    $usuarios    = $M->usuarios();
    $operaciones = $M->operaciones();

    include __DIR__ . '/../views/home/auditoria.php';
}
  public function errores()   { require __DIR__ . '/../views/home/errores.php'; }
}
