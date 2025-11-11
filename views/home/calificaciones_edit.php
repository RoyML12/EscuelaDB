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
    <header class="topbar"><h2>Editar calificación #<?= (int)$row['id_calif'] ?></h2></header>

    <section class="card">
      <form method="post" action="index.php?controller=calificacion&action=update" class="grid-2" id="form-edit-calif">
        <input type="hidden" name="id" value="<?= (int)$row['id_calif'] ?>">

        <label>Alumno
          <select name="id_alumno" required>
            <?php foreach (($estudiantes ?? []) as $id => $nom): ?>
              <option value="<?= (int)$id ?>" <?= ((int)$id === (int)$row['id_alumno']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($nom) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Asignatura
          <select name="id_asignatura" required>
            <?php foreach (($asignaturas ?? []) as $id => $nom): ?>
              <option value="<?= (int)$id ?>" <?= ((int)$id === (int)$row['id_asignatura']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($nom) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Semestre
          <select name="id_semestre" required>
            <?php foreach (($semestres ?? []) as $id => $nom): ?>
              <option value="<?= (int)$id ?>" <?= ((int)$id === (int)$row['id_semestre']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($nom) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>

        <label>Calif
          <input type="number" step="0.01" min="0" max="100" name="calif" required value="<?= htmlspecialchars($row['calif']) ?>">
        </label>

        <div style="grid-column:1/-1; display:flex; gap:.5rem;">
          <button class="btn">Guardar cambios</button>
          <a class="btn ghost" href="index.php?controller=home&action=calificaciones">Volver</a>
        </div>
      </form>
    </section>
  </div>
</main>

<script>
  // Validación 0–100 con hasta 2 decimales en edición
  (function(){
    const form = document.getElementById('form-edit-calif');
    if (!form) return;
    form.addEventListener('submit', (ev)=>{
      const calif = form.querySelector('input[name="calif"]');
      if (!calif) return;

      const v = Number(calif.value);
      if (Number.isNaN(v) || v < 0 || v > 100){
        ev.preventDefault();
        alert('La calificación debe estar entre 0 y 100.');
        calif.focus();
        return;
      }
      const parts = calif.value.split('.');
      if (parts[1] && parts[1].length > 2){
        ev.preventDefault();
        alert('La calificación solo debe tener hasta 2 decimales.');
        calif.focus();
        return;
      }
      calif.value = v.toFixed(parts[1] ? Math.min(2, parts[1].length) : 0);
    });
  })();
</script>

<?php include_once __DIR__ . '/../layout/footer.php'; ?>
