<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Lista de productos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Productos de Maquillaje</h1>
    <a href="agregar.php">Agregar nuevo producto</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Precio</th>
            <th>Tipo</th>
            <th>Acciones</th>
        </tr>
        <?php
        $resultado = $conn->query("SELECT * FROM productos");
        while($fila = $resultado->fetch_assoc()) {
            echo "<tr>
                    <td>{$fila['id']}</td>
                    <td>{$fila['nombre']}</td>
                    <td>{$fila['marca']}</td>
                    <td>L.{$fila['precio']}</td>
                    <td>{$fila['tipo']}</td>
                    <td>
                        <a href='editar.php?id={$fila['id']}'>Editar</a> |
                        <a href='eliminar.php?id={$fila['id']}'>Eliminar</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
