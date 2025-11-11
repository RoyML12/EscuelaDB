<?php include __DIR__ . '/../layout/header.php'; ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<?php
// Iniciamos sesión y preparamos variables de error y usuario previo
if (session_status() === PHP_SESSION_NONE) session_start();
$flashError = $_SESSION['flash_error'] ?? null;
$oldUser    = $_SESSION['old']['username'] ?? '';
unset($_SESSION['flash_error'], $_SESSION['old']); // limpiar después de usar
?>

<main class="content" style="width:100%;padding:0">
  <div class="contenedorGeneral">
    <div class="azular">
      <div class="azul1"></div>

      <div class="contenedorForm">
        <div class="aux">
          <h1 class="texto1">
            Escuela DB <span class="adelgazar">| </span>
            <span class="usuario"><i class="bi bi-mortarboard-fill"></i></span>
          </h1>

          <br />
          <h1>¡Bienvenido de nuevo!</h1>
          <h2 class="bienvenidoAgain">Por favor ingrese sus credenciales</h2>
          <br />

          <?php if ($flashError): ?>
            <div class="alert alert-danger" style="margin:10px 0;text-align:center;">
              <?= htmlspecialchars($flashError) ?>
            </div>
          <?php endif; ?>

          <!-- Acción real del login (sin hash) -->
          <form method="post" action="<?= url_action('authenticate','auth') ?>" id="loginForm" autocomplete="off">
            <div class="inputs">

              <div class="field">
                <span class="icon">
                  <i class="bi bi-person-fill"></i>
                </span>
                <input
                  type="text"
                  name="username"
                  placeholder="Usuario"
                  tabindex="1"
                  value="<?= htmlspecialchars($oldUser) ?>"
                  required
                />
              </div>

              <div class="field">
                <span class="icon">
                  <i class="bi bi-lock-fill"></i>
                </span>
                <input
                  type="password"
                  name="password"
                  placeholder="Contraseña"
                  tabindex="2"
                  id="pwd"
                  required
                />
              </div>
            </div>

            <div class="check">
              <label style="display:inline-flex;align-items:center;gap:.5rem;color:#fff">
                <input type="checkbox" name="remember" style="accent-color:#fff" />
                Recordar password
              </label>
            </div>

            <button class="botonIniciarSesion" type="submit">Ingresar ›</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>

<script>
  // Permitir enviar con Enter en el campo password
  document.getElementById('pwd').addEventListener('keydown', function(e){
    if (e.key === 'Enter') document.getElementById('loginForm').submit();
  });

  // Agitar inputs si hubo error (requiere clase .input-error en tu CSS)
  function marcarError(){
    document.querySelectorAll('.inputs input').forEach(el=>{
      el.classList.remove('input-error'); // reinicia
      void el.offsetWidth;                // fuerza reflujo
      el.classList.add('input-error');
    });
  }

  <?php if ($flashError): ?>marcarError();<?php endif; ?>
</script>
