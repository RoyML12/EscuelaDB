<?php include_once __DIR__ . '/../layout/header.php'; ?>
<style>
  :root {
    --bg:#0f1115; --card:#151922; --muted:#9aa4b2; --text:#e8ecf3; --text-dim:#b9c2cf;
    --input:#0e131b; --input-border:#2a3443; --accent:#7aa2ff; --danger:#ff6b6b;
    --line:#1f2633; --chip:#1b2230; --shadow:0 10px 24px rgba(0,0,0,.25);
  }
  html, body { background:var(--bg); color:var(--text); margin:0; }
  .content { padding:24px 0; }

  .wrap {
    width:100%;
    max-width:1400px;
    margin:0 auto;
  }
  @media (max-width:900px){
    .wrap { width:95%; }
  }

  .topbar h2 { margin:0 0 12px; color:var(--text); }

  .card {
    background:var(--card);
    border:1px solid var(--line);
    border-radius:14px;
    padding:18px; margin-bottom:16px;
    box-shadow:var(--shadow);
  }

  /* Alerts */
  .alert {
    padding:10px 12px; border-radius:10px; margin:0 0 12px;
    border:1px solid var(--line); background:#12172a;
  }
  .alert.success { background:rgba(32,201,151,.08); border-color:rgba(32,201,151,.35); color:#9bf0d1; }
  .alert.error   { background:#2a1619; color:#ffc7cd; border:1px solid #5a1f27; }

  /* Grid formulario */
  .grid-2 { display:grid; grid-template-columns:repeat(2, minmax(220px,1fr)); gap:14px; }
  @media (max-width:900px){ .grid-2{ grid-template-columns:1fr; } }

  label { font-size:.92rem; color:var(--muted); display:grid; gap:6px; }
  input, select {
    background:var(--input); color:var(--text);
    border:1px solid var(--input-border);
    border-radius:10px; padding:10px 12px; outline:none;
    width:100%;
  }
  input:focus, select:focus {
    border-color:var(--accent);
    box-shadow:0 0 0 3px rgba(122,162,255,.15);
  }

  /* Botones */
  .btn {
    background:var(--accent); color:#0b1220; border:none;
    border-radius:10px; padding:10px 14px; font-weight:600; cursor:pointer;
  }
  .btn.ghost {
    background:transparent; color:var(--text); border:1px solid var(--input-border);
  }

  /* Filtros */
  .filters { display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
  .form-inline { display:flex; gap:10px; align-items:end; flex-wrap:wrap; width:100%; }
  .form-inline label { min-width:220px; }
  .grow { flex:1; min-width:260px; }

  /* Tabla */
  .table-wrap { overflow:auto; border-radius:12px; }
  table.table { width:100%; border-collapse:separate; border-spacing:0; }
  .table thead th{
    font-size:12px; color:var(--text-dim); font-weight:600; text-align:left;
    border-bottom:1px solid var(--line); padding:10px;
    position:sticky; top:0; background:var(--card); z-index:1;
    white-space:nowrap;
  }
  .table tbody td{
    padding:12px 10px; border-bottom:1px solid #1a202c; vertical-align:top;
  }
  .table tbody tr:hover{ background:#121726; }
  .right { text-align:right; }

  /* Links de acción */
  .link { color:#8fb3ff; text-decoration:none; padding:6px 8px; border-radius:8px; border:1px solid transparent; }
  .link:hover { background:#131a28; border-color:#27324a; }
  .link.danger { color:#ff9393; }
  .link.danger:hover { background:#2a1619; border-color:#5a1f27; }

  /* Espaciados */
  h3 { margin:0 0 12px; }
</style>

<main class="content">
  <div class="wrap">
    <header class="topbar">
      <h2>Estudiantes</h2>
    </header>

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
          <input type="hidden" name="controller" value="estudiante">
          <input type="hidden" name="action" value="index">

          <label>Grupo
            <select name="grupo">
              <option value="">Todos</option>
              <?php foreach (($grupos ?? []) as $id => $nombre): ?>
                <option value="<?= (int)$id ?>" <?= ((string)$id === (string)($_GET['grupo'] ?? '')) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($nombre) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="grow">Buscar
            <input type="search" name="q" placeholder="Nombre, CURP, teléfono, dirección…"
                   value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
          </label>

          <button class="btn ghost" type="submit">Filtrar</button>
        </form>
      </div>
    </section>

    <!-- Alta -->
    <section class="card" style="margin-bottom:1rem;">
      <h3>Agregar estudiante</h3>

      <form method="post" action="index.php?controller=estudiante&action=store" class="grid-2" id="form-add-est">
        <label>Nombre completo
          <input name="nombre_completo"
                 required minlength="3" maxlength="200"
                 placeholder="Nombre(s) y apellidos">
        </label>

        <label>Género
          <select name="genero" required>
            <option value="">—</option>
            <option value="M">Masculino</option>
            <option value="F">Femenino</option>
          </select>
        </label>

        <label>CURP
          <input name="curp"
                 required maxlength="18"
                 pattern="^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$"
                 title="CURP de 18 caracteres (formato oficial)"
                 oninput="this.value=this.value.toUpperCase()">
        </label>

        <label>Fecha nac.
          <input type="date" name="fecha_nac" required id="fnac_add">
        </label>

        <label>Teléfono
          <input name="telefono"
                 required minlength="10" maxlength="10"
                 pattern="^[0-9]{10}$"
                 title="Debe contener exactamente 10 dígitos numéricos"
                 oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,10)">
        </label>

        <label>Dirección
          <input name="direccion"
                 required minlength="5" maxlength="100"
                 placeholder="Calle, número, colonia… (máx 100)">
        </label>

        <label>Estado
          <select name="id_estado" id="estado_add" required>
            <option value="">—</option>
            <?php foreach (($estados ?? []) as $id => $nom): ?>
              <option value="<?= (int)$id ?>"><?= htmlspecialchars($nom) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Ciudad
          <select name="id_ciudad" id="ciudad_add" required>
            <option value="">Seleccione un estado…</option>
          </select>
        </label>

        <label style="grid-column:1/-1">Grupo
          <select name="id_grupo" required>
            <option value="">Selecciona...</option>
            <?php foreach (($grupos ?? []) as $id => $nombre): ?>
              <option value="<?= (int)$id ?>"><?= htmlspecialchars($nombre) ?></option>
            <?php endforeach; ?>
          </select>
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
              <th>ID</th><th>Nombre</th><th>Género</th><th>CURP</th>
              <th>Fecha nac.</th><th>Teléfono</th><th>Grupo</th><th>Dirección</th><th>Estado</th><th>Ciudad</th>
              <th class="right">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($estudiantes)): ?>
              <?php foreach ($estudiantes as $e): ?>
                <tr>
                  <td><?= (int)$e['id_alumno'] ?></td>
                  <td><?= htmlspecialchars($e['nombre_completo']) ?></td>
                  <td><?= htmlspecialchars($e['genero']) ?></td>
                  <td><?= htmlspecialchars($e['curp']) ?></td>
                  <td><?= htmlspecialchars($e['fecha_nac'] ? substr((string)$e['fecha_nac'],0,10) : '') ?></td>
                  <td><?= htmlspecialchars($e['telefono']) ?></td>
                  <td><?= htmlspecialchars($e['grupo_nombre'] ?? '') ?></td>
                  <td><?= htmlspecialchars($e['direccion'] ?? '') ?></td>
                  <td><?= htmlspecialchars($e['estado_nombre'] ?? '') ?></td>
                  <td><?= htmlspecialchars($e['ciudad_nombre'] ?? '') ?></td>
                  <td class="right">
                    <a class="link" href="index.php?controller=estudiante&action=edit&id=<?= (int)$e['id_alumno'] ?>">Editar</a>
                    <form style="display:inline" method="post" action="index.php?controller=estudiante&action=destroy" onsubmit="return confirm('¿Eliminar?')">
                      <input type="hidden" name="id" value="<?= (int)$e['id_alumno'] ?>">
                      <button class="link danger" style="background:none;border:none;cursor:pointer;">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="11" style="text-align:center;padding:16px;color:var(--text-dim);">Sin resultados</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>
</main>

<script>
  (function(){
    // Fecha nac: no futuro y hasta 100 años atrás; validación de edad mínima 3 años.
    const fnac = document.getElementById('fnac_add');
    if (fnac){
      const today = new Date();
      const max = today.toISOString().slice(0,10);
      const minDate = new Date(today.getFullYear()-100, today.getMonth(), today.getDate());
      const min = minDate.toISOString().slice(0,10);
      fnac.max = max;
      fnac.min = min;
    }

    // Carga de ciudades dependiente del estado
    const estado = document.getElementById('estado_add');
    const ciudad = document.getElementById('ciudad_add');
    if (estado && ciudad) {
      estado.addEventListener('change', async ()=>{
        const val = estado.value;
        ciudad.innerHTML = '<option value="">Cargando…</option>';
        if (!val) { ciudad.innerHTML = '<option value="">Seleccione un estado…</option>'; return; }
        try {
          const url = 'index.php?controller=estudiante&action=ciudades&estado=' + encodeURIComponent(val);
          const res = await fetch(url, {headers:{'Accept':'application/json'}});
          const data = await res.json();
          ciudad.innerHTML = '<option value="">Seleccione…</option>';
          Object.entries(data).forEach(([id, nombre])=>{
            const opt = document.createElement('option');
            opt.value = id; opt.textContent = nombre;
            ciudad.appendChild(opt);
          });
        } catch(e) {
          ciudad.innerHTML = '<option value="">Error al cargar</option>';
        }
      });
    }

    // Validación mínima de 3 años
    const form = document.getElementById('form-add-est');
    form.addEventListener('submit', (ev)=>{
      const d = fnac && fnac.value ? new Date(fnac.value) : null;
      if (d) {
        const today = new Date();
        const minAge = new Date(today.getFullYear()-3, today.getMonth(), today.getDate());
        if (d > today) { ev.preventDefault(); alert('La fecha de nacimiento no puede ser futura.'); return; }
        if (d > minAge) { ev.preventDefault(); alert('La edad mínima es 3 años.'); return; }
      }
    });
  })();
</script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
