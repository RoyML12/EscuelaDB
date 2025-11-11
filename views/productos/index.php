<h1>productos</h1>
<a href="index.php?controller=producto&action=create">Nuevo Producto</a>
<table border="1" cellpadding="5">
    <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
    <?php while($row = $result->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $row['Id'] ?></td>
            <td><?= $row['Nombre'] ?></td>
            <td><?= $row['Precio'] ?></td>
            <td><?= $row['Existencia'] ?></td>
            <td>
                <a href="index.php?controller=producto&action=edit&id=<?= $row['Id'] ?>">Editar</a> | 
                <a href="index.php?controller=producto&action=delete&id=<?= $row['Id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table> 