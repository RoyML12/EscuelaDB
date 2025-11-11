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

  .topbar{ display:flex; align-items:center; justify-content:space-between; gap:10px; }
  .topbar h2{ margin:0 0 12px; color:var(--text); }

  /* Alerts */
  .alert{ padding:10px 12px; border-radius:10px; margin:0 0 12px; border:1px solid var(--line); background:#12172a; }
  .alert.success{ background:rgba(32,201,151,.08); border-color:rgba(32,201,151,.35); color:#9bf0d1; }
  .alert.error{ background:#2a1619; color:#ffc7cd; border:1px solid #5a1f27; }

  /* Cards & buttons */
  .card{
    background:var(--card);
    border:1px solid var(--line);
    border-radius:14px;
    padding:18px; margin-bottom:16px;
    box-shadow:var(--shadow);
  }
  .btn{ background:var(--accent); color:#0b1220; border:none; border-radius:10px; padding:10px 14px; font-weight:600; cursor:pointer; text-decoration:none; display:inline-block; }
  .btn.ghost{ background:transparent; color:var(--text); border:1px solid var(--input-border); }

  /* Links */
  .link{ color:#8fb3ff; text-decoration:none; padding:6px 8px; border-radius:8px; border:1px solid transparent; }
  .link:hover{ background:#131a28; border-color:#27324a; }

  /* Stat cards */
  .cards-row{
    display:grid; grid-template-columns:repeat(5, minmax(0,1fr)); gap:12px;
  }
  @media (max-width:1200px){ .cards-row{ grid-template-columns:repeat(3, minmax(0,1fr)); } }
  @media (max-width:800px){ .cards-row{ grid-template-columns:repeat(2, minmax(0,1fr)); } }
  @media (max-width:520px){ .cards-row{ grid-template-columns:1fr; } }

  .card.stat{ display:flex; flex-direction:column; gap:6px; }
  .stat-label{ opacity:.8; font-size:.9rem; }
  .stat-value{ font-size:2rem; font-weight:800; line-height:1; }

  /* Grid secciones */
  .grid-main{ display:grid; grid-template-columns:2fr 1fr; gap:16px; margin-top:16px; }
  .grid-secondary{ display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px; }
  @media (max-width:900px){
    .grid-main, .grid-secondary{ grid-template-columns:1fr; }
  }

  /* Tablas */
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
</style>

<main class="content">
  <div class="wrap">
    <header class="topbar">
      <h2>Panel</h2>
    </header>

    <?php if (!empty($_GET['ok'])): ?>
      <div class="alert success">✅ <?= htmlspecialchars($_GET['ok']) ?></div>
    <?php endif; ?>
    <?php if (!empty($_GET['error'])): ?>
      <div class="alert error">❌ <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <!-- Tarjetas de totales -->
    <section class="cards-row">
      <div class="card stat">
        <div class="stat-label">Estudiantes</div>
        <div class="stat-value"><?= (int)($counts['total_estudiantes'] ?? 0) ?></div>
        <a class="link" href="index.php?controller=home&action=estudiantes">Ver</a>
      </div>
      <div class="card stat">
        <div class="stat-label">Maestros</div>
        <div class="stat-value"><?= (int)($counts['total_maestros'] ?? 0) ?></div>
        <a class="link" href="index.php?controller=home&action=maestros">Ver</a>
      </div>
      <div class="card stat">
        <div class="stat-label">Grupos</div>
        <div class="stat-value"><?= (int)($counts['total_grupos'] ?? 0) ?></div>
        <a class="link" href="index.php?controller=home&action=grupos">Ver</a>
      </div>
      <div class="card stat">
        <div class="stat-label">Asignaturas</div>
        <div class="stat-value"><?= (int)($counts['total_asignaturas'] ?? 0) ?></div>
        <a class="link" href="index.php?controller=home&action=asignaturas">Ver</a>
      </div>
      <div class="card stat">
        <div class="stat-label">Calificaciones</div>
        <div class="stat-value"><?= (int)($counts['total_calificaciones'] ?? 0) ?></div>
        <a class="link" href="index.php?controller=home&action=calificaciones">Ver</a>
      </div>
    </section>

    <!-- Dos columnas principales -->
    <section class="grid-main">
      <div class="card">
        <h3>Últimos estudiantes</h3>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr><th>ID</th><th>Nombre</th><th>Grupo</th><th class="right">Acciones</th></tr>
            </thead>
            <tbody>
              <?php if (!empty($ultAlumnos)): ?>
                <?php foreach ($ultAlumnos as $r): ?>
                  <tr>
                    <td><?= (int)$r['id_alumno'] ?></td>
                    <td><?= htmlspecialchars($r['nombre_completo'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['grupo'] ?? '—') ?></td>
                    <td class="right">
                      <a class="link" href="index.php?controller=estudiante&action=edit&id=<?= (int)$r['id_alumno'] ?>">Editar</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="4" style="text-align:center;padding:12px;color:var(--text-dim);">Sin datos</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3>Top promedios</h3>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Alumno</th><th class="right">Prom.</th></tr></thead>
            <tbody>
              <?php if (!empty($topProm)): ?>
                <?php foreach ($topProm as $r): ?>
                  <tr>
                    <td><?= htmlspecialchars($r['nombre_completo'] ?? '') ?></td>
                    <td class="right"><?= htmlspecialchars(number_format((float)$r['promedio'],2)) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="2" style="text-align:center;padding:12px;color:var(--text-dim);">Sin datos</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- Dos columnas secundarias -->
    <section class="grid-secondary">
      <div class="card">
        <h3>Últimas calificaciones</h3>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr><th>Alumno</th><th>Materia</th><th>Semestre</th><th class="right">Calif.</th></tr>
            </thead>
            <tbody>
              <?php if (!empty($ultCalifs)): ?>
                <?php foreach ($ultCalifs as $r): ?>
                  <tr>
                    <td><?= htmlspecialchars($r['alumno'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['materia'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['semestre'] ?? '') ?></td>
                    <td class="right"><?= htmlspecialchars($r['calificacion'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="4" style="text-align:center;padding:12px;color:var(--text-dim);">Sin datos</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h3>Actividad reciente</h3>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Fecha</th><th>Tabla</th><th>Op.</th><th>Usuario</th></tr></thead>
            <tbody>
              <?php if (!empty($auditRec)): ?>
                <?php foreach ($auditRec as $r): ?>
                  <tr>
                    <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($r['Fecha'] ?? ''))) ?></td>
                    <td><?= htmlspecialchars($r['tabla'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['Operacion'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['usuario'] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="4" style="text-align:center;padding:12px;color:var(--text-dim);">Sin datos</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div style="text-align:right;margin-top:6px;">
          <a class="link" href="index.php?controller=home&action=auditoria">Ver auditoría</a>
        </div>
      </div>
    </section>

    <!-- Errores -->
    <section class="card" style="margin-top:16px;">
      <h3>Errores recientes</h3>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Fecha</th><th>Procedimiento</th><th>Mensaje</th></tr></thead>
          <tbody>
            <?php if (!empty($errRec)): ?>
              <?php foreach ($errRec as $r): ?>
                <tr>
                  <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($r['fecha'] ?? ''))) ?></td>
                  <td><?= htmlspecialchars($r['Procedimiento'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['mensaje'] ?? '') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="3" style="text-align:center;padding:12px;color:var(--text-dim);">Sin errores</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div style="text-align:right;margin-top:6px;">
        <a class="link" href="index.php?controller=home&action=errores">Ver log de errores</a>
      </div>
    </section>
  </div>
</main>
<?php include_once __DIR__ . '/../layout/footer.php'; ?>
