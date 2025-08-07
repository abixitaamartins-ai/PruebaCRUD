<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
$id = $_GET["id"];
$resultado = $conn->query("SELECT * FROM productos WHERE id=$id");
$producto = $resultado->fetch_assoc();
?>

<h1>Editar producto</h1>
<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>" required><br>
    Marca: <input type="text" name="marca" value="<?php echo $producto['marca']; ?>" required><br>
    Precio: <input type="number" name="precio" step="0.01" value="<?php echo $producto['precio']; ?>" required><br>
    Tipo: <input type="text" name="tipo" value="<?php echo $producto['tipo']; ?>" required><br>
    <input type="submit" value="Actualizar">
</form>
<a href="index.php">Volver a la lista</a>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $marca = $_POST["marca"];
    $precio = $_POST["precio"];
    $tipo = $_POST["tipo"];

    $sql = "UPDATE productos SET nombre='$nombre', marca='$marca', precio='$precio', tipo='$tipo' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Producto actualizado correctamente.</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
</body>
</html>
