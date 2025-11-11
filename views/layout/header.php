<?php
  $ctrl = $_GET['controller'] ?? 'home';
  $act  = $_GET['action'] ?? 'index';
  $isLogin = ($ctrl === 'auth' && $act === 'login');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? htmlspecialchars($title) : 'Sistema MVC' ?></title>

  <!-- Tus hojas de estilo -->
  <link href="<?= asset('css/styles.css') ?>" rel="stylesheet">
  <link href="<?= asset('css/Login.css') ?>" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="<?= $isLogin ? 'no-sidebar' : '' ?>">
  <?php if (!$isLogin) { include_once __DIR__ . '/sidebar.php'; } ?>
