<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<aside class="sidebar">
  <h1 class="brand">EscuelaDB</h1>

  <nav class="menu">
    <a class="<?= ($_GET['action'] ?? 'index') === 'index' ? 'active' : '' ?>" href="<?= url_action('index') ?>">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="menu-section">Académico</div>
    <a class="<?= ($_GET['action'] ?? '') === 'estudiantes' ? 'active' : '' ?>" href="<?= url_action('estudiantes') ?>">Estudiantes</a>
    <a class="<?= ($_GET['action'] ?? '') === 'maestros' ? 'active' : '' ?>" href="<?= url_action('maestros') ?>">Maestros</a>
    <a class="<?= ($_GET['action'] ?? '') === 'asignaturas' ? 'active' : '' ?>" href="<?= url_action('asignaturas') ?>">Asignaturas</a>
    <a class="<?= ($_GET['action'] ?? '') === 'semestre' ? 'active' : '' ?>" href="<?= url_action('semestre') ?>">Semestres</a>
    <a class="<?= ($_GET['action'] ?? '') === 'grupos' ? 'active' : '' ?>" href="<?= url_action('grupos') ?>">Grupos</a>
    <a class="<?= ($_GET['action'] ?? '') === 'calificaciones' ? 'active' : '' ?>" href="<?= url_action('calificaciones') ?>">Calificaciones</a>

    <div class="menu-section">Sistema</div>
    <a class="<?= ($_GET['action'] ?? '') === 'auditoria' ? 'active' : '' ?>" href="<?= url_action('auditoria') ?>">Auditoría</a>
    <a class="<?= ($_GET['action'] ?? '') === 'errores' ? 'active' : '' ?>" href="<?= url_action('errores') ?>">Log de Errores</a>

    <div class="menu-section">Acceso</div>
    <?php if (empty($_SESSION['auth'])): ?>
      <!-- Mostrar "Login" solo si NO hay sesión -->
      <a class="<?= ($_GET['controller'] ?? '') === 'auth' ? 'active' : '' ?>" href="<?= url_action('login','auth') ?>">
        <i class="bi bi-box-arrow-in-right"></i> Login
      </a>
    <?php else: ?>
      <!-- Mostrar "Cerrar sesión" solo si hay sesión -->
      <a href="<?= url_action('logout','auth') ?>" style="color:#ff4d4d;font-weight:bold;">
        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
      </a>
    <?php endif; ?>
  </nav>
</aside>
