<?php
session_start();
require_once "conexion1.php";
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT p.id_producto, p.nombre_producto, c.nombre_categoria, 
               p.stock_actual, p.precio_unitario,
               (p.stock_actual * p.precio_unitario) AS valor_total
        FROM productos p
        JOIN categorias c ON p.id_categoria = c.id_categoria";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de Stock</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="carrusel.css" rel="stylesheet">

</head>
<body>
       <?php include 'bluenavbar.php'; ?>   <!-- Aquí se carga el menú -->
<div class="container mt-5">
  <h2>Reporte de Stock</h2>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr><th>ID</th><th>Producto</th><th>Categoría</th><th>Stock</th><th>Precio</th><th>Valor Total</th></tr>
    </thead>
    <tbody>
      <?php while ($row = $resultado->fetch_assoc()): ?>
      <tr>
        <td><?= $row["id_producto"] ?></td>
        <td><?= $row["nombre_producto"] ?></td>
        <td><?= $row["nombre_categoria"] ?></td>
        <td><?= $row["stock_actual"] ?></td>
        <td><?= $row["precio_unitario"] ?></td>
        <td><?= $row["valor_total"] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
 <?php include 'carruselportatil.php'; ?>
<?php include 'footer.php'; ?>
</body>
</html>