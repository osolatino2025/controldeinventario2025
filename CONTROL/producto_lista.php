<?php
session_start();
require_once "conexion1.php";
$current_page = basename($_SERVER['PHP_SELF']);
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}
// INSERTAR PRODUCTO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guardar_producto"])) {
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $id_categoria = $_POST["id_categoria"];
    $stock = $_POST["stock"];
    $precio = $_POST["precio"];
    $usuario = $_SESSION["id_usuario"]; // capturamos el usuario actual


  $sql = "INSERT INTO productos (nombre_producto, descripcion, id_categoria, stock_actual, precio_unitario, usuario_responsable)
             VALUES (?, ?, ?, ?, ?, ?)";
     $stmt = $conn->prepare($sql);
     $stmt->bind_param("ssiddi", $nombre, $descripcion, $id_categoria, $stock, $precio, $usuario);
     $stmt->execute();
     $stmt->close();
 
    $mensaje = "Producto guardado correctamente";
 }

// ELIMINAR PRODUCTO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar_id"])) {
    $id = $_POST["eliminar_id"];
    $sql = "DELETE FROM productos WHERE id_producto = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}
// EDITAR PRODUCTO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar_id"])) {
    $id = $_POST["editar_id"];
    $nombre = $_POST["editar_nombre"];
    $descripcion = $_POST["editar_descripcion"];
    $id_categoria = $_POST["editar_categoria"];
    $stock = $_POST["editar_stock"];
    $precio = $_POST["editar_precio"];

    $sql = "UPDATE productos SET nombre_producto=?, descripcion=?, id_categoria=?, stock_actual=?, precio_unitario=? WHERE id_producto=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiddi", $nombre, $descripcion, $id_categoria, $stock, $precio, $id);
    $stmt->execute();
    $stmt->close();
}

// CATEGORÍAS PARA SELECT
$categorias = $conn->query("SELECT id_categoria, nombre_categoria FROM categorias");

 // PRODUCTOS PARA TABLA (con nombre de usuario)
  $sql = "SELECT p.id_producto, p.nombre_producto, p.descripcion, 
                 c.nombre_categoria, p.stock_actual, p.precio_unitario, 
                 u.nombre AS nombre_usuario, p.id_categoria   
          FROM productos p
          JOIN categorias c ON p.id_categoria = c.id_categoria
         JOIN id_usuarios u ON p.usuario_responsable = u.id_usuario";  
            
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Productos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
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

<div class="container mt-5">
     <?php if (isset($mensaje)): ?>
     <div class="alert alert-success alert-dismissible fade show" role="alert">
       <?= $mensaje ?>
       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
     </div>
  <?php endif; ?>

  <h2>Insertar Nuevo Producto</h2>
  <form method="POST" class="row g-3 mb-5">
    <input type="hidden" name="guardar_producto" value="1">
    <div class="col-md-6">
  <label class="form-label">Responsable (ID Usuario)</label>
  <input type="text" name="responsable" class="form-control" 
         value="<?= $_SESSION['id_usuario'] ?>" readonly>
</div>
    <div class="col-md-6">
      <label class="form-label">Nombre</label>
      <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Descripción</label>
      <input type="text" name="descripcion" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Categoría</label>
      <select name="id_categoria" class="form-select" required>
        <option value="">Selecciona una categoría</option>
        <?php foreach ($categorias as $cat): ?>
          <option value="<?= $cat["id_categoria"] ?>"><?= $cat["nombre_categoria"] ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Stock</label>
      <input type="number" name="stock" class="form-control" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Precio</label>
      <input type="number" step="0.01" name="precio" class="form-control" required>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-success">Guardar</button>
    </div>
  </form>
  <!-- Línea roja sólida -->
<div class="linea-roja"></div>
  <h2>Lista de Productos</h2>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th><th>Nombre</th><th>Descripción</th><th>Categoría</th><th>Stock</th><th>Precio</th><th>Responsable</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($resultado as $row): ?>
      <tr>
        <form method="POST" class="align-middle">
          <td><?= $row["id_producto"] ?><input type="hidden" name="editar_id" value="<?= $row["id_producto"] ?>"></td>
          <td><input type="text" name="editar_nombre" value="<?= $row["nombre_producto"] ?>" class="form-control"></td>
          <td><input type="text" name="editar_descripcion" value="<?= $row["descripcion"] ?>" class="form-control"></td>
          <td>
            <select name="editar_categoria" class="form-select">
              <?php foreach ($categorias as $cat): ?>
                <option value="<?= $cat["id_categoria"] ?>" <?= ($cat["id_categoria"] == $row["id_categoria"]) ? "selected" : "" ?>>
                  <?= $cat["nombre_categoria"] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td><input type="number" name="editar_stock" value="<?= $row["stock_actual"] ?>" class="form-control"></td>
          <td><input type="number" step="0.01" name="editar_precio" value="<?= $row["precio_unitario"] ?>" class="form-control"></td>
          <td><?= $row["nombre_usuario"] ?></td>
          <td class="d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
        </form>
        <form method="POST" onsubmit="return confirm('¿Eliminar este producto?');">
          <input type="hidden" name="eliminar_id" value="<?= $row["id_producto"] ?>">
          <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
        </form>
          </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php include 'footer.php'; ?>
</body>
</html>