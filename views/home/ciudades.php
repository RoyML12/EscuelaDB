<?php include_once __DIR__ . '/../layout/header.php'; ?>

<main class="content">
  <header class="topbar"><h2>Ciudades</h2></header>

  <?php if (!empty($_GET['ok'])): ?>
    <div class="alert success">✅ <?= htmlspecialchars($_GET['ok']) ?></div>
  <?php endif; ?>
  <?php if (!empty($_GET['error'])): ?>
    <div class="alert error">❌ <?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <section class="card">
    <div class="filters">
      <form class="form-inline" method="get" action="index.php">
        <input type="hidden" name="controller" value="ciudad">
        <input type="hidden" name="action" value="index">

        <label>Estado
          <select name="estado">
            <option value="">Todos</option>
            <?php foreach (($estados ?? []) as $id => $nombre): ?>
              <option value="<?= (int)$id ?>"
                <?= ((string)$id === (string)($_GET['estado'] ?? '')) ? 'selected' : '' ?>>
                <?= htmlspecialchars($nombre) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label class="grow">Buscar
          <input type="search" name="q" placeholder="Ciudad o estado…"
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        </label>

        <button class="btn ghost" type="submit">Filtrar</button>
      </form>
    </div>
  </section>

  <section class="card">
    <h3>Listado de ciudades</h3>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th><th>Ciudad</th><th>Estado</th>
          </tr>
        </thead>
        <tbody>
        <?php if (!empty($ciudades)): ?>
          <?php foreach ($ciudades as $c): ?>
            <tr>
              <td><?= (int)$c['id_ciudad'] ?></td>
              <td><?= htmlspecialchars($c['ciudad']) ?></td>
              <td><?= htmlspecialchars($c['estado']) ?></td>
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
