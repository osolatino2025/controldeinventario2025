<?php
// 1. Conexión a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "control_inventario");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// 2. Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $categoria = $_POST['categoria'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];
    $responsable = $_POST['responsable'];

    // 3. Insertar en la tabla 
    $sql = "INSERT INTO productos (NOMBRE, DESCRIPCION, ID_CATEGORIA, STOCK, PRECIO, RESPONSABLE)
            VALUES ('$nombre', '$descripcion', '$categoria', '$stock', '$precio', '$responsable')";

    // 4. Ejecutar consulta
    if (mysqli_query($conexion, $sql)) {
        // 5. Obtener el ID autogenerado
        $nuevo_id = mysqli_insert_id($conexion);

        // 6. Mostrar mensaje con el ID
        echo "<p style='color:green;'>Producto agregado correctamente (ID: $nuevo_id)</p>";
    } else {
        // 7. Mostrar error si falla
        echo "<p style='color:red;'>Error: " . mysqli_error($conexion) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <h2>Insertar Nuevo Producto</h2>
    <form method="POST" action="producto_insertar.php">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Descripción:</label>
        <textarea name="descripcion" required></textarea><br><br>

        <label>Categoría:</label>
        <select name="categoria" required>
            <?php
            // Cargar categorías desde la tabla categorias
            $resultado = mysqli_query($conexion, "SELECT ID_CATEGORIA, NOMBRE_CATEGORIA FROM categorias");
            while ($row = mysqli_fetch_assoc($resultado)) {
                echo "<option value='{$row['ID_CATEGORIA']}'>{$row['NOMBRE_CATEGORIA']}</option>";
            }
            ?>
        </select><br><br>

        <label>Stock:</label>
        <input type="number" name="stock" required><br><br>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" required><br><br>

<label>Responsable (ID):</label>
<input type="number" name="responsable" required><br><br>


        <button type="submit">Guardar</button>
    </form>
    <footer class="footer bg-dark text-white text-center p-3 mt-4">
    <p>&copy; 2025 Manny Ortiz | Todos los derechos reservados<br>BATOS LOCOS FOREVER</p>
</footer>
</body>
</html>