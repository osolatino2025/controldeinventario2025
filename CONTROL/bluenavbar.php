<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand <?= ($current_page == 'dashboard.php') ? 'fw-bold text-warning' : '' ?>" href="dashboard.php">Inicio</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
      <ul class="navbar-nav me-auto"> 
        <li class="nav-item">
          <a class="nav-link <?= ($current_page == 'producto_lista.php') ? 'fw-bold text-warning' : '' ?>" href="producto_lista.php">Productos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current_page == 'categoria_lista.php') ? 'fw-bold text-warning' : '' ?>" href="categoria_lista.php">Categorías</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current_page == 'movimiento_lista.php') ? 'fw-bold text-warning' : '' ?>" href="movimiento_lista.php">Movimientos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current_page == 'reporte_stock.php') ? 'fw-bold text-warning' : '' ?>" href="reporte_stock.php">Reportes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current_page == 'ayuda.php') ? 'fw-bold text-warning' : '' ?>" href="ayuda.php">Ayuda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($current_page == 'producto_insertar.php') ? 'fw-bold text-warning' : '' ?>" href="producto_insertar.php">Agregar Producto</a>
        </li>
      </ul>
      <span class="navbar-text">
        Usuario: <?= htmlspecialchars($_SESSION['usuario']) ?>
        (<?= isset($_SESSION['rol']) ? htmlspecialchars($_SESSION['rol']) : '' ?>)
      </span>
    </div> 
  </div> 
</nav>