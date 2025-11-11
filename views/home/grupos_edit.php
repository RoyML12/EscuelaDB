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

  /* Grid */
  .grid-2{ display:grid; grid-template-columns:repeat(2, minmax(220px,1fr)); gap:14px; }
  @media (max-width:900px){ .grid-2{ grid-template-columns:1fr; } }

  /* Controles */
  label{ font-size:.92rem; color:var(--muted); display:grid; gap:6px; }
  input, select{
    background:var(--input); color:var(--text);
    border:1px solid var(--input-border);
    border-radius:10px; padding:10px 12px; outline:none; width:100%;
  }
  input:focus, select:focus{
    border-color:var(--accent);
    box-shadow:0 0 0 3px rgba(122,162,255,.15);
  }

  /* Botones */
  .btn{
    background:var(--accent); color:#0b1220;
    border:none; border-radius:10px;
    padding:10px 14px; font-weight:600; cursor:pointer;
  }
  .btn.ghost{
    background:transparent; color:var(--text);
    border:1px solid var(--input-border);
  }
</style>

<main class="content">
  <div class="wrap">
    <header class="topbar">
      <h2>Editar grupo #<?= (int)$grupo['id_grupo'] ?></h2>
    </header>

    <section class="card">
      <form method="post" action="index.php?controller=grupo&action=update" class="grid-2" id="form-edit-grupo">
        <input type="hidden" name="id" value="<?= (int)$grupo['id_grupo'] ?>">

        <label>Nombre
          <input name="nombre" required maxlength="100"
                 placeholder="Ej. 1A, 2B, 3C…"
                 oninput="this.value=this.value.toUpperCase()"
                 value="<?= htmlspecialchars($grupo['NOMBRE'] ?? '') ?>">
        </label>

        <label>Semestre
          <select name="id_semestre" required>
            <?php foreach (($semestres ?? []) as $id => $nombre): ?>
              <option value="<?= (int)$id ?>" <?= ((int)$id === (int)$grupo['id_semestre']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($nombre) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <div style="grid-column:1/-1; display:flex; gap:.5rem;">
          <button class="btn">Guardar cambios</button>
          <a class="btn ghost" href="index.php?controller=home&action=grupos">Volver</a>
        </div>
      </form>
    </section>
  </div>
</main>

<script>
  // Validación mínima: nombre no vacío y semestre seleccionado
  (function(){
    const form = document.getElementById('form-edit-grupo');
    if (!form) return;
    form.addEventListener('submit', (ev)=>{
      const nombre = form.querySelector('input[name="nombre"]');
      const semestre = form.querySelector('select[name="id_semestre"]');
      if (nombre && nombre.value.trim().length < 1){
        ev.preventDefault(); alert('El nombre del grupo no puede estar vacío.'); nombre.focus(); return;
      }
      if (semestre && !semestre.value){
        ev.preventDefault(); alert('Selecciona un semestre.'); semestre.focus(); return;
      }
    });
  })();
</script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
