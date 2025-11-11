<h2>Editar Producto</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?= $data['Id'] ?>">
    Nombre: <input type="text" name="nombre" value="<?= $data['Nombre'] ?>" required><br>
    Precio: <input type="number" step="0.01" name="precio" value="<?= $data['Precio'] ?>" required><br>
    Stock: <input type="number" name="existencia" value="<?= $data['Existencia'] ?>" required><br>
    <button type="submit">Actualizar</button>
</form>
