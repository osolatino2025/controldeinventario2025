<?php
session_start();
require_once "conexion1.php";
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}
// INSERTAR MOVIMIENTO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["guardar_movimiento"])) {
    $id_producto = $_POST["id_producto"];
    $tipo_movimiento = $_POST["tipo_movimiento"];
    $cantidad = $_POST["cantidad"];
    $usuario = $_SESSION["usuario"]; // nombre usuario responsable
    $fecha = date("Y-m-d H:i:s");

    $sql = "INSERT INTO movimientos (id_producto, tipo_movimiento, cantidad, fecha, usuario_responsable)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isiss", $id_producto, $tipo_movimiento, $cantidad, $fecha, $usuario);
    $stmt->execute();
    $stmt->close();

    $mensaje = "Movimiento registrado correctamente";
}

// ELIMINAR MOVIMIENTO
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar_id"])) {
    $id = $_POST["eliminar_id"];
    $sql = "DELETE FROM movimientos WHERE id_movimiento = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// PRODUCTOS PARA SELECT
$productos = $conn->query("SELECT id_producto, nombre_producto FROM productos");

// MOVIMIENTOS PARA TABLA
$sql = "SELECT m.id_movimiento, p.nombre_producto, m.tipo_movimiento, 
               m.cantidad, m.fecha, m.usuario_responsable
        FROM movimientos m
        JOIN productos p ON m.id_producto = p.id_producto
        ORDER BY m.fecha DESC";
$resultado = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Movimientos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
     <?php include 'bluenavbar.php'; ?>   <!-- Aquí se carga el menú -->

<div class="container mt-5">
  <?php if (isset($mensaje)): ?>
     <div class="alert alert-success alert-dismissible fade show" role="alert">
       <?= $mensaje ?>
       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
     </div>
  <?php endif; ?>

  <h2>Registrar Nuevo Movimiento</h2>
  <form method="POST" class="row g-3 mb-5">
    <input type="hidden" name="guardar_movimiento" value="1">
    <div class="col-md-6">
      <label class="form-label">Producto</label>
      <select name="id_producto" class="form-select" required>
        <option value="">Selecciona un producto</option>
        <?php foreach ($productos as $p): ?>
          <option value="<?= $p["id_producto"] ?>"><?= $p["nombre_producto"] ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Tipo Movimiento</label>
      <select name="tipo_movimiento" class="form-select" required>
        <option value="Entrada">Entrada</option>
        <option value="Salida">Salida</option>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Cantidad</label>
      <input type="number" name="cantidad" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Usuario Responsable</label>
      <input type="text" name="usuario" class="form-control" 
             value="<?= $_SESSION['usuario'] ?>" readonly>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-success">Guardar Movimiento</button>
    </div>
  </form>

  <h2>Lista de Movimientos</h2>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Fecha</th><th>Responsable</th><th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $resultado->fetch_assoc()): ?>
      <tr>
        <td><?= $row["id_movimiento"] ?></td>
        <td><?= $row["nombre_producto"] ?></td>
        <td><?= $row["tipo_movimiento"] ?></td>
        <td><?= $row["cantidad"] ?></td>
        <td><?= $row["fecha"] ?></td>
        <td><?= $row["usuario_responsable"] ?></td>
        <td>
          <form method="POST" onsubmit="return confirm('¿Eliminar este movimiento?');">
            <input type="hidden" name="eliminar_id" value="<?= $row["id_movimiento"] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
          </form>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
</body>
</html>