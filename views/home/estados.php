<?php include_once __DIR__ . '/../layout/header.php'; ?>

<main class="content">
  <header class="topbar"><h2>Estados</h2></header>

  <?php if (!empty($_GET['ok'])): ?>
    <div class="alert success">✅ <?= htmlspecialchars($_GET['ok']) ?></div>
  <?php endif; ?>
  <?php if (!empty($_GET['error'])): ?>
    <div class="alert error">❌ <?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <section class="card">
    <div class="filters">
      <form class="form-inline" method="get" action="index.php">
        <input type="hidden" name="controller" value="estado">
        <input type="hidden" name="action" value="index">

        <label class="grow">Buscar estado
          <input type="search" name="q" placeholder="Nombre del estado…"
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        </label>

        <button class="btn ghost" type="submit">Filtrar</button>
      </form>
    </div>
  </section>

  <section class="card">
    <h3>Listado de estados</h3>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th><th>Estado</th><th># Ciudades</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!empty($estados)): ?>
          <?php foreach ($estados as $e): ?>
            <tr>
              <td><?= (int)$e['id_estado'] ?></td>
              <td><?= htmlspecialchars($e['nombre']) ?></td>
              <td><?= (int)$e['total_ciudades'] ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="3" style="text-align:center;padding:16px;">Sin resultados</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
