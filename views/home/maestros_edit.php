<?php include_once __DIR__ . '/../layout/header.php'; ?>
<style>
  :root {
    --bg: #0f1115;
    --card: #151922;
    --muted: #9aa4b2;
    --text: #e8ecf3;
    --input: #0e131b;
    --input-border: #2a3443;
    --accent: #7aa2ff;
    --danger: #ff6b6b;
    --chip-bg: #1b2230;
  }
  body { background:#0f1115; color:var(--text); }
  .content { padding: 20px; }
  .topbar h2 { margin: 0 0 12px; color: var(--text); }
  .card {
    background: var(--card);
    border: 1px solid #1f2633;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 16px;
    box-shadow: 0 10px 24px rgba(0,0,0,.25);
  }
  .alert { padding:10px 12px; border-radius:10px; margin: 0 0 12px; }
  .alert.success { background:#132618; color:#b8f7c2; border:1px solid #224a2c; }
  .alert.error   { background:#2a1619; color:#ffc7cd; border:1px solid #5a1f27; }

  .grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(220px, 1fr));
    gap: 14px;
  }
  label { font-size: .92rem; color: var(--muted); display: grid; gap: 6px; }
  input, select {
    background: var(--input);
    color: var(--text);
    border: 1px solid var(--input-border);
    border-radius: 10px;
    padding: 10px 12px;
    outline: none;
  }
  input:focus, select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(122,162,255,.15); }

  .btn {
    background: var(--accent);
    color: #0b1220;
    border: none;
    border-radius: 10px;
    padding: 10px 14px;
    font-weight: 600;
    cursor: pointer;
  }
  .btn.ghost {
    background: transparent;
    color: var(--text);
    border: 1px solid var(--input-border);
  }
  .link.danger { color: var(--danger); }

  /* chips */
  .chips { display:flex; flex-wrap:wrap; gap:.6rem; list-style:none; padding:0; margin:0 0 1rem; }
  .chip {
    display:flex; align-items:center; gap:.5rem;
    padding:.42rem .68rem; border-radius:999px;
    border:1px solid transparent;
    font-weight: 600;
  }
  .chip button { color: inherit; }
  .x-btn {
    background:none; border:none; cursor:pointer; padding:0 .2rem; line-height:1;
    font-size: 14px; opacity:.9;
  }
</style>

<main class="content">
  <header class="topbar">
    <h2>Editar maestro #<?= (int)$maestro['id_maestro'] ?></h2>
  </header>

  <?php if (!empty($_GET['ok'])): ?>
    <div class="alert success">✅ <?= htmlspecialchars($_GET['ok']) ?></div>
  <?php endif; ?>
  <?php if (!empty($_GET['error'])): ?>
    <div class="alert error">❌ <?= htmlspecialchars($_GET['error']) ?></div>
  <?php endif; ?>

  <section class="card">
    <form method="post" action="index.php?controller=maestro&action=update" class="grid-2" id="form-edit-maestro">
      <input type="hidden" name="id" value="<?= (int)$maestro['id_maestro'] ?>">

      <label>Nombre
        <input name="nombre" required minlength="3" maxlength="150"
               value="<?= htmlspecialchars($maestro['nombre'] ?? $maestro['Nombre'] ?? '') ?>">
      </label>

      <label>Teléfono
        <input name="telefono" required minlength="10" maxlength="10"
               pattern="^[0-9]{10}$"
               title="Debe contener exactamente 10 dígitos numéricos"
               oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
               value="<?= htmlspecialchars($maestro['telefono'] ?? $maestro['Telefono'] ?? '') ?>">
      </label>

      <label>Correo
        <input name="correo" type="email" maxlength="100"
               value="<?= htmlspecialchars($maestro['correo'] ?? $maestro['Correo'] ?? '') ?>">
      </label>

      <label>CURP
        <input name="curp" maxlength="18"
               pattern="^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$"
               title="CURP de 18 caracteres (formato oficial)"
               oninput="this.value=this.value.toUpperCase()"
               value="<?= htmlspecialchars($maestro['curp'] ?? $maestro['Curp'] ?? '') ?>">
      </label>

      <label>Especialidad
        <input name="especialidad" maxlength="20" placeholder="Máx. 20"
               value="<?= htmlspecialchars($maestro['especialidad'] ?? $maestro['Especialidad'] ?? '') ?>">
      </label>

      <label style="grid-column:1/-1">Dirección
        <input name="direccion" required minlength="5" maxlength="150"
               value="<?= htmlspecialchars($maestro['direccion'] ?? '') ?>">
      </label>

      <label>Estado
        <select name="id_estado" id="estado_edit" required>
          <option value="">—</option>
          <?php foreach (($estados ?? []) as $id => $nom): ?>
            <option value="<?= (int)$id ?>"
              <?= ((string)$id === (string)($maestro['id_estado'] ?? '')) ? 'selected' : '' ?>>
              <?= htmlspecialchars($nom) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>Ciudad
        <select name="id_ciudad" id="ciudad_edit" required>
          <?php if (!empty($ciudades)): ?>
            <?php foreach ($ciudades as $cid => $cname): ?>
              <option value="<?= (int)$cid ?>"
                <?= ((string)$cid === (string)($maestro['id_ciudad'] ?? '')) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cname) ?>
              </option>
            <?php endforeach; ?>
          <?php else: ?>
            <option value="">Seleccione un estado…</option>
          <?php endif; ?>
        </select>
      </label>

      <div style="grid-column:1/-1; display:flex; gap:10px;">
        <button class="btn">Guardar cambios</button>
        <a class="btn ghost" href="index.php?controller=maestro&action=index">Volver</a>
      </div>
    </form>
  </section>

  <?php
  $palette = [
    ['#0f2742', '#1f4c86', '#9ec5ff'],
    ['#102c22', '#1f5a45', '#9ff2cf'],
    ['#3a1421', '#7a2741', '#ffb3c2'],
    ['#2b1a0a', '#6b3b13', '#ffd7a6'],
    ['#1c1733', '#43308a', '#cbbdff'],
    ['#16252b', '#285b66', '#a7efff'],
  ];
  ?>

  <section class="card">
    <h3 style="margin-top:0;margin-bottom:12px;">Grupos asignados</h3>

    <?php if (!empty($asignados)): ?>
      <ul class="chips">
        <?php foreach ($asignados as $i => $g):
          $c = $palette[$i % count($palette)];
          $bg = $c[0]; $bd = $c[1]; $tx = $c[2];
        ?>
          <li class="chip" style="background:<?= $bg ?>; border-color:<?= $bd ?>; color:<?= $tx ?>;">
            <span><?= htmlspecialchars($g['NOMBRE']) ?></span>
            <form method="post" action="index.php?controller=maestro&action=unassign"
                  onsubmit="return confirm('¿Quitar del grupo?')" style="display:inline;">
              <input type="hidden" name="id" value="<?= (int)$maestro['id_maestro'] ?>">
              <input type="hidden" name="id_grupo" value="<?= (int)$g['id_grupo'] ?>">
              <button class="x-btn" title="Quitar">✕</button>
            </form>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p style="color:var(--muted);margin:0 0 1rem;">No está asignado a ningún grupo.</p>
    <?php endif; ?>

    <h3 style="margin:8px 0 12px;">Asignar a grupo</h3>
    <form method="post" action="index.php?controller=maestro&action=assign" class="form-inline" style="display:flex; gap:10px; align-items:center;">
      <input type="hidden" name="id" value="<?= (int)$maestro['id_maestro'] ?>">
      <select name="id_grupo" required>
        <option value="">Selecciona...</option>
        <?php foreach (($grupos ?? []) as $gid => $gn): ?>
          <option value="<?= (int)$gid ?>"><?= htmlspecialchars($gn) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn">Asignar</button>
    </form>
  </section>
</main>

<script>
(function(){
  // Estado -> Ciudad (AJAX)
  const estado = document.getElementById('estado_edit');
  const ciudad = document.getElementById('ciudad_edit');

  async function cargarCiudades(idEstado, selected = '') {
    ciudad.innerHTML = '<option value="">Cargando…</option>';
    try {
      const url = 'index.php?controller=maestro&action=ciudades&estado=' + encodeURIComponent(idEstado);
      const res = await fetch(url, { headers: { 'Accept':'application/json' }});
      const data = await res.json();
      ciudad.innerHTML = '<option value="">—</option>';
      Object.entries(data).forEach(([id, nombre])=>{
        const opt = document.createElement('option');
        opt.value = id; opt.textContent = nombre;
        if (String(id) === String(selected)) opt.selected = true;
        ciudad.appendChild(opt);
      });
    } catch (e) {
      ciudad.innerHTML = '<option value="">Error al cargar</option>';
    }
  }

  if (estado && ciudad) {
    estado.addEventListener('change', () => {
      const val = estado.value;
      if (!val) { ciudad.innerHTML = '<option value="">Seleccione un estado…</option>'; return; }
      cargarCiudades(val);
    });
  }

  // Validaciones extra
  const form = document.getElementById('form-edit-maestro');
  form.addEventListener('submit', (ev)=>{
    const tel = form.querySelector('input[name="telefono"]');
    if (tel && !/^[0-9]{10}$/.test(tel.value)) {
      ev.preventDefault(); alert('El teléfono debe tener exactamente 10 dígitos.'); tel.focus(); return;
    }
    const curp = form.querySelector('input[name="curp"]');
    if (curp && curp.value && !/^[A-Z]{4}\d{6}[HM][A-Z]{5}[A-Z0-9]\d$/.test(curp.value)) {
      ev.preventDefault(); alert('La CURP no cumple el formato oficial.'); curp.focus(); return;
    }
    const esp = form.querySelector('input[name="especialidad"]');
    if (esp && esp.value.length > 20) {
      ev.preventDefault(); alert('Especialidad máximo 20 caracteres.'); esp.focus(); return;
    }
  });
})();
</script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
