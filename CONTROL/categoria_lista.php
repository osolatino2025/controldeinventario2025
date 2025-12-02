<?php
session_start();
require_once "conexion1.php";
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT id_categoria, nombre_categoria FROM categorias";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Categorías</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="carrusel.css" rel="stylesheet">
</head>

<body>
    <?php include 'bluenavbar.php'; ?>   <!-- Aquí se carga el menú -->

<div class="container mt-5">
  <h2>Categorías</h2>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr><th>ID</th><th>Nombre</th></tr>
    </thead>
     
    <tbody>
      <?php while ($row = $resultado->fetch_assoc()): ?>
      <tr>
        <td><?= $row["id_categoria"] ?></td>
        <td><?= $row["nombre_categoria"] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
 <?php include 'carruselportatil.php'; ?>

<?php include 'footer.php'; ?>
</body>
</html>