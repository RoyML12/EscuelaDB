<?php include_once __DIR__ . '/../layout/header.php'; ?>
<style>
  :root {
    --bg: #0f1115; --card: #151922; --muted: #9aa4b2; --text: #e8ecf3;
    --input: #0e131b; --input-border: #2a3443; --accent: #7aa2ff; --danger: #ff6b6b;
  }
  body { background:#0f1115; color:var(--text); }
  .content { padding: 20px; }
  .topbar h2 { margin: 0 0 12px; color: var(--text); }
  .card {
    background: var(--card);
    border: 1px solid #1f2633;
    border-radius: 14px;
    padding: 18px; margin-bottom: 16px;
    box-shadow: 0 10px 24px rgba(0,0,0,.25);
  }
  .alert { padding:10px 12px; border-radius:10px; margin: 0 0 12px; }
  .alert.error { background:#2a1619; color:#ffc7cd; border:1px solid #5a1f27; }

  .grid-2 { display:grid; grid-template-columns:repeat(2, minmax(220px,1fr)); gap:14px; }
  label { font-size:.92rem; color:var(--muted); display:grid; gap:6px; }
  input, select {
    background:var(--input); color:var(--text); border:1px solid var(--input-border);
    border-radius:10px; padding:10px 12px; outline:none;
  }
  input:focus, select:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(122,162,255,.15); }
  .btn { background:var(--accent); color:#0b1220; border:none; border-radius:10px; padding:10px 14px; font-weight:600; cursor:pointer; }
  .btn.ghost { background:transparent; color:var(--text); border:1px solid var(--input-border); }
</style>

<main class="content">
  <header class="topbar"><h2>Editar estudiante</h2></header>

  <?php if (!empty($_GET['error'])): ?>
    <div class="alert error">❌ <?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <section class="card">
    <form class="grid-2" method="post" action="index.php?controller=estudiante&action=update" id="form-edit-est">
      <!-- IDs ocultos -->
      <input type="hidden" name="id_alumno" value="<?= (int)($estudiante['id_alumno'] ?? 0) ?>">
      <input type="hidden" name="id_direccion" value="<?= (int)($id_direccion ?? 0) ?>">

      <label>Nombre completo
        <input type="text" name="nombre_completo"
               required minlength="3" maxlength="200"
               placeholder="Nombre(s) y apellidos"
               value="<?= htmlspecialchars($estudiante['nombre_completo'] ?? '') ?>">
      </label>

      <label>Género
        <select name="genero" required>
          <option value="">—</option>
          <option value="M" <?= (($estudiante['genero'] ?? '')==='M')?'selected':'' ?>>Masculino</option>
          <option value="F" <?= (($estudiante['genero'] ?? '')==='F')?'selected':'' ?>>Femenino</option>
        </select>
      </label>

      <label>CURP
        <input type="text" name="curp"
               required maxlength="18"
               pattern="^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$"
               title="CURP de 18 caracteres (formato oficial)"
               oninput="this.value=this.value.toUpperCase()"
               value="<?= htmlspecialchars($estudiante['curp'] ?? '') ?>">
      </label>

      <label>Fecha de nacimiento
        <input type="date" name="fecha_nac" id="fnac_edit"
               value="<?= htmlspecialchars(substr((string)($estudiante['fecha_nac'] ?? ''),0,10)) ?>"
               required>
      </label>

      <label>Teléfono
        <input type="text" name="telefono"
               required minlength="10" maxlength="10"
               pattern="^[0-9]{10}$"
               title="Debe contener exactamente 10 dígitos numéricos"
               oninput="this.value = this.value.replace(/[^0-9]/g,'').slice(0,10)"
               value="<?= htmlspecialchars($estudiante['telefono'] ?? '') ?>">
      </label>

      <label>Dirección
        <input type="text" name="direccion"
               required minlength="5" maxlength="100"
               placeholder="Calle, número, colonia… (máx 100)"
               value="<?= htmlspecialchars($estudiante['direccion'] ?? '') ?>">
      </label>

      <label>Estado
        <select name="id_estado" id="estado_edit" required>
          <option value="">—</option>
          <?php foreach (($estados ?? []) as $id => $nom): ?>
            <option value="<?= (int)$id ?>" <?= ((string)$id === (string)($estadoSel ?? '')) ? 'selected' : '' ?>>
              <?= htmlspecialchars($nom) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>Ciudad
        <select name="id_ciudad" id="ciudad_edit" required>
          <?php if (!empty($ciudades)): ?>
            <option value="">—</option>
            <?php foreach ($ciudades as $id => $nom): ?>
              <option value="<?= (int)$id ?>" <?= ((string)$id === (string)($ciudadSel ?? '')) ? 'selected' : '' ?>>
                <?= htmlspecialchars($nom) ?>
              </option>
            <?php endforeach; ?>
          <?php else: ?>
            <option value="">Seleccione un estado…</option>
          <?php endif; ?>
        </select>
      </label>

      <label style="grid-column:1/-1">Grupo
        <select name="id_grupo" required>
          <option value="">Sin grupo</option>
          <?php foreach (($grupos ?? []) as $gid => $gnom): ?>
            <option value="<?= (int)$gid ?>"
              <?= ((string)$gid === (string)($estudiante['id_grupo'] ?? '')) ? 'selected' : '' ?>>
              <?= htmlspecialchars($gnom) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <div style="grid-column:1/-1;display:flex;gap:.5rem;">
        <button class="btn">Guardar</button>
        <a class="btn ghost" href="index.php?controller=home&action=estudiantes">Cancelar</a>
      </div>
    </form>
  </section>
</main>

<script>
(function(){
  // Limitar fecha: no futuro, máx 100 años atrás; edad mínima 3 años
  const fnac = document.getElementById('fnac_edit');
  if (fnac){
    const today = new Date();
    const max = today.toISOString().slice(0,10);
    const minDate = new Date(today.getFullYear()-100, today.getMonth(), today.getDate());
    const min = minDate.toISOString().slice(0,10);
    fnac.max = max;
    fnac.min = min;
  }

  // Cargar ciudades por estado y respetar selección previa
  const estado = document.getElementById('estado_edit');
  const ciudad = document.getElementById('ciudad_edit');
  const prevCiudad = '<?= isset($ciudadSel) ? htmlspecialchars((string)$ciudadSel, ENT_QUOTES, 'UTF-8') : '' ?>';

  if (estado && ciudad) {
    estado.addEventListener('change', async ()=>{
      const val = estado.value;
      ciudad.innerHTML = '<option value="">Cargando…</option>';
      if (!val) { ciudad.innerHTML = '<option value="">Seleccione un estado…</option>'; return; }
      try {
        const url = 'index.php?controller=estudiante&action=ciudades&estado=' + encodeURIComponent(val);
        const res = await fetch(url, {headers:{'Accept':'application/json'}});
        const data = await res.json();
        ciudad.innerHTML = '<option value="">—</option>';
        Object.entries(data).forEach(([id, nombre])=>{
          const opt = document.createElement('option');
          opt.value = id; opt.textContent = nombre;
          ciudad.appendChild(opt);
        });
        if (prevCiudad) ciudad.value = prevCiudad;
      } catch(e) {
        ciudad.innerHTML = '<option value="">Error al cargar</option>';
      }
    });
  }

  // Validación extra antes de enviar (edad mínima 3 años)
  const form = document.getElementById('form-edit-est');
  form.addEventListener('submit', (ev)=>{
    if (fnac && fnac.value) {
      const d = new Date(fnac.value);
      const today = new Date();
      const minAge = new Date(today.getFullYear()-3, today.getMonth(), today.getDate());
      if (d > today) { ev.preventDefault(); alert('La fecha de nacimiento no puede ser futura.'); return; }
      if (d > minAge) { ev.preventDefault(); alert('La edad mínima es 3 años.'); return; }
    }
  });
})();
</script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
