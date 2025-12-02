<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Control de Inventario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="carrusel.css" rel="stylesheet">
</head>
<body>
  <?php include 'bluenavbar.php'; ?>   <!-- Aquí se carga el menú -->

  <!-- Banner de bienvenida -->
  <div class="banner-bienvenida text-center">
    <h2>Bienvenido Erick</h2>
    <p>Selecciona una opción del menú superior para gestionar el inventario.</p>
  </div>

  <!-- Carrusel -->
  <div id="carouselDashboard" class="carousel slide carousel-fade container mt-5 mb-5" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselDashboard" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#carouselDashboard" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#carouselDashboard" data-bs-slide-to="2"></button>
      <button type="button" data-bs-target="#carouselDashboard" data-bs-slide-to="3"></button>
      <button type="button" data-bs-target="#carouselDashboard" data-bs-slide-to="4"></button>
      <button type="button" data-bs-target="#carouselDashboard" data-bs-slide-to="5"></button>
      <button type="button" data-bs-target="#carouselDashboard" data-bs-slide-to="6"></button>
    </div>

    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="../img/nice2.jpeg" class="d-block w-100 img-fluid" alt="Imagen 1">
        <div class="carousel-caption d-none d-md-block">
          <h5>Bienvenido al sistema</h5>
          <p>Controla tu inventario con estilo</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="../img/nice3.jpeg" class="d-block w-100 img-fluid" alt="Imagen 2">
        <div class="carousel-caption d-none d-md-block">
          <h5>Organiza tus productos</h5>
          <p>Todo en un solo lugar</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="../img/nice4.jpeg" class="d-block w-100 img-fluid" alt="Imagen 3">
        <div class="carousel-caption d-none d-md-block">
          <h5>Reportes precisos</h5>
          <p>Visualiza tu stock fácilmente</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="../img/control1.jpg" class="d-block w-100 img-fluid" alt="Imagen 4">
        <div class="carousel-caption d-none d-md-block">
          <h5>Control total</h5>
          <p>Gestión eficiente desde el inicio</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="../img/control6.jpg" class="d-block w-100 img-fluid" alt="Imagen 5">
        <div class="carousel-caption d-none d-md-block">
          <h5>Supervisión precisa</h5>
          <p>Tu inventario bajo control</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="../img/nice11.jpg" class="d-block w-100 img-fluid" alt="Imagen 6">
        <div class="carousel-caption d-none d-md-block">
          <h5>Fuerza visual</h5>
          <p>Inspiración para tu sistema</p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="../img/nice6.jpeg" class="d-block w-100 img-fluid" alt="Imagen 7">
        <div class="carousel-caption d-none d-md-block">
          <h5>Gracias por confiar</h5>
          <p>BATOS LOCOS FOREVER</p>
        </div>
      </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselDashboard" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselDashboard" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Footer -->
  <footer class="footer bg-dark text-white text-center p-3 mt-4">
    <p>&copy; 2025 Manny Ortiz | Todos los derechos reservados<br>BATOS LOCOS FOREVER</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



