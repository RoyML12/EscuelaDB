<?php include_once __DIR__ . '/../layout/header.php'; ?>
<style>
  :root{
    --bg:#0f1115; --card:#151922; --muted:#9aa4b2; --text:#e8ecf3; --text-dim:#b9c2cf;
    --input:#0e131b; --input-border:#2a3443; --accent:#7aa2ff; --danger:#ff6b6b;
    --line:#1f2633; --shadow:0 10px 24px rgba(0,0,0,.25);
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
  .alert{
    padding:10px 12px; border-radius:10px; margin:0 0 12px;
    border:1px solid var(--line); background:#12172a;
  }
  .alert.success{ background:rgba(32,201,151,.08); border-color:rgba(32,201,151,.35); color:#9bf0d1; }
  .alert.error{ background:#2a1619; color:#ffc7cd; border:1px solid #5a1f27; }

  /* Filtros */
  .filters{ display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
  .form-inline{ display:flex; gap:10px; align-items:end; flex-wrap:wrap; width:100%; }
  .form-inline label{ min-width:220px; }
  .grow{ flex:1; min-width:260px; }

  /* Form grid */
  .grid-2{ display:grid; grid-template-columns:repeat(2, minmax(220px,1fr)); gap:14px; }
  @media (max-width:900px){ .grid-2{ grid-template-columns:1fr; } }

  label{ font-size:.92rem; color:var(--muted); display:grid; gap:6px; }
  input, select{
    background:var(--input); color:var(--text);
    border:1px solid var(--input-border);
    border-radius:10px; padding:10px 12px; outline:none; width:100%;
  }
  input:focus, select:focus{ border-color:var(--accent); box-shadow:0 0 0 3px rgba(122,162,255,.15); }

  /* Botones */
  .btn{ background:var(--accent); color:#0b1220; border:none; border-radius:10px; padding:10px 14px; font-weight:600; cursor:pointer; }
  .btn.ghost{ background:transparent; color:var(--text); border:1px solid var(--input-border); }

  /* Tabla */
  .table-wrap{ overflow:auto; border-radius:12px; }
  table.table{ width:100%; border-collapse:separate; border-spacing:0; }
  .table thead th{
    font-size:12px; color:var(--text-dim); font-weight:600; text-align:left;
    border-bottom:1px solid var(--line); padding:10px;
    position:sticky; top:0; background:var(--card); z-index:1; white-space:nowrap;
  }
  .table tbody td{ padding:12px 10px; border-bottom:1px solid #1a202c; vertical-align:top; }
  .table tbody tr:hover{ background:#121726; }
  .right{ text-align:right; }

  /* Links acción */
  .link{ color:#8fb3ff; text-decoration:none; padding:6px 8px; border-radius:8px; border:1px solid transparent; }
  .link:hover{ background:#131a28; border-color:#27324a; }
  .link.danger{ color:#ff9393; }
  .link.danger:hover{ background:#2a1619; border-color:#5a1f27; }

  h3{ margin:0 0 12px; }
</style>

<main class="content">
  <div class="wrap">
    <header class="topbar"><h2>Semestres</h2></header>

    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert success">✅ <?= htmlspecialchars($_GET['ok']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['error'])): ?>
      <div class="alert error">❌ <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <!-- Filtros -->
    <section class="card">
      <div class="filters">
        <form class="form-inline" method="get" action="index.php">
          <input type="hidden" name="controller" value="home">
          <input type="hidden" name="action" value="semestre">

          <label class="grow">Buscar
            <input type="search" name="q" placeholder="Nombre del semestre…"
                   value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          </label>

          <button class="btn ghost" type="submit">Filtrar</button>
        </form>
      </div>
    </section>

    <!-- Alta -->
    <section class="card" style="margin-bottom:1rem;">
      <h3>Agregar semestre</h3>
      <form method="post" action="index.php?controller=semestre&action=store" class="grid-2" id="form-add-sem">
        <label style="grid-column:1/-1">Nombre (ej. “1”, “2”, “2025-1”)
          <input name="semestre" required maxlength="50" placeholder="p. ej. 1, 2, 2025-1">
        </label>
        <div style="grid-column:1/-1; display:flex; gap:.5rem;">
          <button class="btn">Guardar</button>
        </div>
      </form>
    </section>

    <!-- Listado -->
    <section class="card">
      <h3>Listado</h3>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Semestre</th>
              <th>Grupos</th>
              <th>Calificaciones</th>
              <th class="right">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($semestres)): ?>
              <?php foreach ($semestres as $s): ?>
                <tr>
                  <td><?= (int)$s['id_semestre'] ?></td>
                  <td><?= htmlspecialchars($s['semestre']) ?></td>
                  <td><?= (int)$s['grupos'] ?></td>
                  <td><?= (int)$s['calificaciones'] ?></td>
                  <td class="right">
                    <a class="link" href="index.php?controller=semestre&action=edit&id=<?= (int)$s['id_semestre'] ?>">Editar</a>
                    <form style="display:inline" method="post"
                          action="index.php?controller=semestre&action=destroy"
                          onsubmit="return confirm('¿Eliminar semestre? (Debe no estar en uso)')">
                      <input type="hidden" name="id" value="<?= (int)$s['id_semestre'] ?>">
                      <button class="link danger" style="background:none;border:none;cursor:pointer;">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" style="text-align:center;padding:16px;color:var(--text-dim);">Sin resultados</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</main>

<script>
  // Validación básica: mínimo 1 caracter útil
  (function(){
    const form = document.getElementById('form-add-sem');
    if (!form) return;
    form.addEventListener('submit', (ev)=>{
      const campo = form.querySelector('input[name="semestre"]');
      if (campo && campo.value.trim().length < 1){
        ev.preventDefault();
        alert('El nombre del semestre no puede estar vacío.');
        campo.focus();
      }
    });
  })();
</script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
