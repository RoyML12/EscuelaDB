<?php require __DIR__ . '/../layout/header.php'; ?>

<main class="content">
    
    <header class="topbar">
      <h2>Direcciones</h2>
      <a class="btn" href="#">Nueva dirección</a>
    </header>
    
    <section class="card">
      <div class="card-head"><h3>dbo.Direccion</h3></div>
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr><th>ID Direccion</th><th>calle</th><th>numero</th><th>CP</th><th>Colonia</th><th>ID Ciudad </th><th>ID Estado </th><th class="right">Acciones</th></tr>
          </thead>
          <tbody>
            <tr><td>234</td><td>Av. Central</td><td>120</td><td>29000</td><td>Centro</td><td>1</td><td>7</td><td class="right"><a class="link" href="#">Editar</a><a class="link danger" href="#">Eliminar</a></td></tr>
          </tbody>
        </table>
      </div>
    </section>
    
    <section class="grid cards-2">
      <article class="card">
        <div class="card-head"><h3>Direccion Alumno</h3></div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>ID Alumno </th><th>ID Direccion </th></tr></thead>
            <tbody><tr><td>1001</td><td>234</td></tr></tbody>
          </table>
        </div>
      </article>
      <article class="card">
        <div class="card-head"><h3>Direccion Maestro</h3></div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>ID Maestro </th><th>ID Direccion </th></tr></thead>
            <tbody><tr><td>501</td><td>105</td></tr></tbody>
          </table>
        </div>
      </article>
    </section>
    
      </main>
    