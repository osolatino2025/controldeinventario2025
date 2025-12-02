<?php
session_start();
require_once "conexion1.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre_producto"];
    $descripcion = $_POST["descripcion"];
    $id_categoria = $_POST["id_categoria"];
    $stock = $_POST["stock_actual"];
    $precio = $_POST["precio_unitario"];

    $sql = "INSERT INTO productos (nombre_producto, descripcion, id_categoria, stock_actual, precio_unitario)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssidd", $nombre, $descripcion, $id_categoria, $stock, $precio);

    if ($stmt->execute()) {
        $mensaje = "Producto ingresado correctamente.";
    } else {
        $mensaje = "Error al ingresar el producto.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingresar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
    <h2>Ingresar Nuevo Producto</h2>
    <?php if (isset($mensaje)): ?>
        <div class="alert alert-info"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST" action="producto_ingresar.php">
        <div class="mb-3">
            <label for="nombre_producto" class="form-label">Nombre del Producto</label>
            <input type="text" name="nombre_producto" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="id_categoria" class="form-label">Categoría</label>
            <select name="id_categoria" class="form-select" required>
                <option value="">Seleccione una categoría</option>
                <?php
                $categorias = $conn->query("SELECT id_categoria, nombre_categoria FROM categorias");
                while ($cat = $categorias->fetch_assoc()) {
                    echo "<option value='{$cat['id_categoria']}'>{$cat['nombre_categoria']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="stock_actual" class="form-label">Stock Actual</label>
            <input type="number" name="stock_actual" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="precio_unitario" class="form-label">Precio Unitario</label>
            <input type="number" step="0.01" name="precio_unitario" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Ingresar Producto</button>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>

</body>
</html>