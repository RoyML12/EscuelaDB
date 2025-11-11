<?php include_once __DIR__ . '/../layout/header.php'; ?>
<style>
  :root{
    --bg:#0f1115; --card:#151922; --muted:#9aa4b2; --text:#e8ecf3; --text-dim:#b9c2cf;
    --input:#0e131b; --input-border:#2a3443; --accent:#7aa2ff; --danger:#ff6b6b;
    --line:#1f2633; --shadow:0 10px 24px rgba(0,0,0,.25);
    --ok:#20c997; --warn:#f7b731; --info:#6ea8fe; --del:#ff6b6b;
  }
  html,body{ background:var(--bg); color:var(--text); margin:0; }
  .content{ padding:24px 0; }
  .wrap{ width:100%; max-width:1400px; margin:0 auto; }
  @media (max-width:900px){ .wrap{ width:95%; } }

  .topbar h2{ margin:0 0 12px; color:var(--text); }

  .card{
    background:var(--card);
    border:1px solid var(--line);
    border-radius:14px;
    padding:18px; margin-bottom:16px;
    box-shadow:var(--shadow);
  }

  /* Alerts */
  .alert{ padding:10px 12px; border-radius:10px; margin:0 0 12px; border:1px solid var(--line); background:#12172a; }
  .alert.success{ background:rgba(32,201,151,.08); border-color:rgba(32,201,151,.35); color:#9bf0d1; }
  .alert.error{ background:#2a1619; color:#ffc7cd; border:1px solid #5a1f27; }

  /* Filtros */
  .filters{ display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
  .form-inline{ display:flex; gap:10px; align-items:end; flex-wrap:wrap; width:100%; }
  .form-inline label{ min-width:200px; color:var(--muted); font-size:.92rem; display:grid; gap:6px; }
  .grow{ flex:1; min-width:260px; }
  select, input[type="date"], input[type="search"]{
    background:var(--input); color:var(--text);
    border:1px solid var(--input-border);
    border-radius:10px; padding:10px 12px; outline:none; width:100%;
  }
  select:focus, input:focus{ border-color:var(--accent); box-shadow:0 0 0 3px rgba(122,162,255,.15); }

  .btn{
    background:var(--accent); color:#0b1220; border:none; border-radius:10px; padding:10px 14px; font-weight:600; cursor:pointer;
  }
  .btn.ghost{ background:transparent; color:var(--text); border:1px solid var(--input-border); }
  .btn[aria-disabled="true"]{ opacity:.5; pointer-events:none; }

  /* Tabla */
  .table-wrap{ overflow:auto; border-radius:12px; }
  table.table{ width:100%; border-collapse:separate; border-spacing:0; }
  .table thead th{
    font-size:12px; color:var(--text-dim); font-weight:600; text-align:left;
    border-bottom:1px solid var(--line); padding:10px;
    position:sticky; top:0; background:var(--card); z-index:1; white-space:nowrap;
  }
  .table tbody td{
    padding:12px 10px; border-bottom:1px solid #1a202c; vertical-align:top;
  }
  .table tbody tr:hover{ background:#121726; }

  .mono{ font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
  .desc{ max-width:800px; white-space:pre-wrap; }

  /* Badges de operación */
  .badge{
    display:inline-flex; align-items:center; gap:.4ch;
    padding:.2rem .55rem; border-radius:999px; font-size:.78rem; font-weight:600;
    border:1px solid transparent;
  }
  .op-insert{ color:#0a3; background:rgba(32,201,151,.12); border-color:rgba(32,201,151,.35); }
  .op-update{ color:#ae7d12; background:rgba(247,183,49,.12); border-color:rgba(247,183,49,.35); }
  .op-delete{ color:#ff8a8a; background:rgba(255,107,107,.12); border-color:#5a1f27; }
  .op-select{ color:#8fb3ff; background:rgba(110,168,254,.12); border-color:#27324a; }
  .op-login{ color:#8fb3ff; background:rgba(110,168,254,.12); border-color:#27324a; }

  .pagination{ display:flex; gap:.5rem; justify-content:flex-end; align-items:center; margin-top:12px; flex-wrap:wrap; }
  .muted{ color:var(--text-dim); }
</style>

<main class="content">
  <div class="wrap">
    <header class="topbar">
      <h2>Auditoría</h2>
    </header>

    <!-- Filtros -->
    <section class="card">
      <div class="filters">
        <form class="form-inline" method="get" action="index.php">
          <input type="hidden" name="controller" value="home">
          <input type="hidden" name="action" value="auditoria">

          <label>Tabla
            <select name="tabla">
              <option value="">Todas</option>
              <?php foreach (($tablas??[]) as $t): ?>
                <option value="<?= htmlspecialchars($t) ?>" <?= ($t === ($_GET['tabla'] ?? ''))?'selected':'' ?>>
                  <?= htmlspecialchars($t) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>Operación
            <select name="operacion">
              <option value="">Todas</option>
              <?php foreach (($operaciones??[]) as $op): ?>
                <option value="<?= htmlspecialchars($op) ?>" <?= ($op === ($_GET['operacion'] ?? ''))?'selected':'' ?>>
                  <?= htmlspecialchars($op) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>Usuario
            <select name="usuario">
              <option value="">Todos</option>
              <?php foreach (($usuarios??[]) as $u): ?>
                <option value="<?= htmlspecialchars($u) ?>" <?= ($u === ($_GET['usuario'] ?? ''))?'selected':'' ?>>
                  <?= htmlspecialchars($u) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>Desde
            <input type="date" name="desde" value="<?= htmlspecialchars($_GET['desde'] ?? '') ?>">
          </label>

          <label>Hasta
            <input type="date" name="hasta" value="<?= htmlspecialchars($_GET['hasta'] ?? '') ?>">
          </label>

          <label class="grow">Buscar
            <input type="search" name="q" placeholder="Texto en descripción / usuario / tabla"
                  value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          </label>

          <label>Por página
            <select name="per">
              <?php foreach ([10,20,50,100,200] as $n): ?>
                <option value="<?= $n ?>" <?= ((int)($_GET['per'] ?? 20) === $n)?'selected':'' ?>><?= $n ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <button class="btn ghost" type="submit">Filtrar</button>
        </form>
      </div>
    </section>

    <!-- Registros -->
    <section class="card">
      <h3>Registros</h3>

      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Fecha</th>
              <th>Tabla</th>
              <th>Operación</th>
              <th>Usuario</th>
              <th>Descripción</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($data['items'])): ?>
              <?php foreach ($data['items'] as $r): ?>
                <?php
                  $op = strtoupper((string)($r['Operacion'] ?? ''));
                  $opClass = 'op-select';
                  if ($op === 'INSERT') $opClass = 'op-insert';
                  elseif ($op === 'UPDATE') $opClass = 'op-update';
                  elseif ($op === 'DELETE') $opClass = 'op-delete';
                  elseif (in_array($op, ['LOGIN','LOGOUT','AUTH','ACCESS'])) $opClass = 'op-login';
                ?>
                <tr>
                  <td class="mono"><?= (int)($r['id_autoria'] ?? $r['id_auditoria'] ?? 0) ?></td>
                  <td class="mono"><?= htmlspecialchars(date('Y-m-d H:i:s', strtotime($r['Fecha'] ?? ''))) ?></td>
                  <td><?= htmlspecialchars($r['tabla'] ?? '') ?></td>
                  <td><span class="badge <?= $opClass ?>"><?= htmlspecialchars($op ?: '-') ?></span></td>
                  <td><?= htmlspecialchars($r['usuario'] ?? '') ?></td>
                  <td class="desc"><?= htmlspecialchars($r['Descripcion'] ?? '') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" style="text-align:center;padding:16px;color:var(--text-dim);">Sin resultados</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php
        $total   = $data['total'] ?? 0;
        $page    = $data['page'] ?? 1;
        $per     = $data['per_page'] ?? 20;
        $pages   = max(1, (int)ceil($total / $per));
        // helper para construir url manteniendo filtros
        function qp($arr){
          $base = array_merge($_GET, $arr);
          return 'index.php?'.http_build_query($base);
        }
      ?>

      <div class="pagination">
        <span class="muted">Total: <?= (int)$total ?></span>
        <a class="btn ghost" href="<?= qp(['page'=>1]) ?>" <?= $page<=1?'aria-disabled="true"':'' ?>>« Primero</a>
        <a class="btn ghost" href="<?= qp(['page'=>max(1,$page-1)]) ?>" <?= $page<=1?'aria-disabled="true"':'' ?>>‹ Anterior</a>
        <span>Página <?= (int)$page ?> / <?= (int)$pages ?></span>
        <a class="btn ghost" href="<?= qp(['page'=>min($pages,$page+1)]) ?>" <?= $page>=$pages?'aria-disabled="true"':'' ?>>Siguiente ›</a>
        <a class="btn ghost" href="<?= qp(['page'=>$pages]) ?>" <?= $page>=$pages?'aria-disabled="true"':'' ?>>Último »</a>
      </div>
    </section>
  </div>
</main>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
