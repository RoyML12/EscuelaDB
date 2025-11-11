<?php require __DIR__ . '/../layout/header.php'; ?>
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

  .topbar{
    display:flex; align-items:center; justify-content:space-between;
    gap:10px; margin-bottom:12px;
  }
  .topbar h2{ margin:0; color:var(--text); }

  .card{
    background:var(--card);
    border:1px solid var(--line);
    border-radius:14px;
    padding:18px; margin-bottom:16px;
    box-shadow:var(--shadow);
  }

  /* Botones */
  .btn{ background:var(--accent); color:#0b1220; border:none; border-radius:10px; padding:10px 14px; font-weight:600; cursor:pointer; text-decoration:none; display:inline-block; }
  .btn.ghost{ background:transparent; color:var(--text); border:1px solid var(--input-border); }
  .btn.small{ padding:8px 10px; font-size:.9rem; }
  .btn.danger{ background:var(--danger); color:#300; }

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

  /* Etiquetas */
  .mono{ font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; }
  .badge{
    display:inline-flex; align-items:center; gap:.4ch;
    padding:.18rem .55rem; border-radius:999px; font-size:.78rem; font-weight:600;
    border:1px solid #27324a; background:#131a28; color:#8fb3ff;
  }

  /* Celda mensaje truncable en una línea (en móvil) y multiparárafo en desktop */
  .msg{
    max-width:700px; white-space:pre-wrap;
  }
  @media (max-width:700px){
    .msg{ white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:260px; }
  }
</style>

<main class="content">
  <div class="wrap">
    <header class="topbar">
      <h2>Log de Errores</h2>
      <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
        <a class="btn ghost" href="index.html">Volver</a>
        <!-- (Opcional) export -->
        <!-- <a class="btn small ghost" href="index.php?controller=logs&action=export">Exportar CSV</a> -->
      </div>
    </header>

    <section class="card">
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>ID Error</th>
              <th>Fecha</th>
              <th>Servicio / Módulo</th>
              <th>Mensaje</th>
              <th class="right">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <!-- Ejemplo / iterar tus registros reales -->
            <tr>
              <td class="mono">3201</td>
              <td class="mono">2025-10-18 09:14</td>
              <td><span class="badge">Importador</span></td>
              <td class="msg">Violación de FK id_asignatura</td>
              <td class="right">
                <a class="btn small ghost" href="#">Ver</a>
                <!-- <a class="btn small danger" href="#">Eliminar</a> -->
              </td>
            </tr>

            <?php /* 
            <?php if (!empty($errores)): ?>
              <?php foreach ($errores as $e): ?>
                <tr>
                  <td class="mono"><?= (int)$e['id_error'] ?></td>
                  <td class="mono"><?= htmlspecialchars($e['fecha']) ?></td>
                  <td><span class="badge"><?= htmlspecialchars($e['servicio'] ?? $e['modulo'] ?? '-') ?></span></td>
                  <td class="msg"><?= htmlspecialchars($e['mensaje'] ?? '') ?></td>
                  <td class="right">
                    <a class="btn small ghost" href="index.php?controller=logs&action=show&id=<?= (int)$e['id_error'] ?>">Ver</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" style="text-align:center;padding:16px;color:var(--text-dim);">Sin resultados</td></tr>
            <?php endif; ?>
            */ ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</main>

<?php require __DIR__ . '/../layout/footer.php'; ?>
