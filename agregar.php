<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Agregar producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Agregar nuevo producto</h1>
    <form method="POST">
        Nombre: <input type="text" name="nombre" required><br>
        Marca: <input type="text" name="marca" required><br>
        Precio: <input type="number" name="precio" step="0.01" required><br>
        Tipo: <input type="text" name="tipo" required><br>
        <input type="submit" value="Guardar">
    </form>
    <a href="index.php">Volver a la lista</a>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = $_POST["nombre"];
        $marca = $_POST["marca"];
        $precio = $_POST["precio"];
        $tipo = $_POST["tipo"];

        $sql = "INSERT INTO productos (nombre, marca, precio, tipo)
                VALUES ('$nombre', '$marca', '$precio', '$tipo')";

        if ($conn->query($sql) === TRUE) {
            echo "<p>Producto agregado correctamente.</p>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
    ?>
</body>
</html>
