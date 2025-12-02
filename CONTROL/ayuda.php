<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ayuda</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="carrusel.css" rel="stylesheet">
</head>
<body>
     <?php include 'bluenavbar.php'; ?>   <!-- Aquí se carga el menú -->
<div class="container mt-5">
  <h2>Ayuda del Sistema</h2>
  <p>Este sistema permite gestionar productos, categorías, movimientos de inventario y generar reportes.</p>
  <ul>
    <li><strong>Productos:</strong> Lista y administra los productos registrados.</li>
    <li><strong>Categorías:</strong> Clasifica los productos en diferentes grupos.</li>
    <li><strong>Movimientos:</strong> Registra entradas y salidas de inventario.</li>
    <li><strong>Reportes:</strong> Genera reportes de stock y valor total.</li>
  </ul>
</div>

 <?php include 'carruselportatil.php'; ?>


<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>