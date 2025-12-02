<?php
session_start();
require_once "conexion1.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST["correo"];
    $contrasena = $_POST["contrasena"];

    $sql = "SELECT * FROM ID_usuarios WHERE correo = ? AND contrasena = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $correo, $contrasena);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        $_SESSION["usuario"] = $usuario["nombre"];
        $_SESSION["rol"] = $usuario["rol"];
        $_SESSION["id_usuario"] = $usuario["id_usuario"]; 
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Correo o Contraseña son incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/controllogin.css" rel="stylesheet">
</head>
<body>
<div class="page-wrapper">
    <header class="bg-dark text-white text-center p-3">
        <h1>Sistema de Control de Inventario</h1>
    </header>

    <div class="form-box container mt-4">
        <h2>Inicio de Sesión</h2>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <form action="index.php" method="POST" autocomplete="off">
            <input type="email" name="correo" class="form-control mb-3" placeholder="Correo electrónico" required>
            <input type="password" name="contrasena" class="form-control mb-3" placeholder="Contraseña" required>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>
        <div class="mt-3">
            <a href="recuperar.php">¿Olvidaste tu contraseña?</a>
        </div>
    </div>

    <footer class="footer bg-dark text-white text-center p-3 mt-4">
        <p>&copy; 2025 Manny Ortiz | Todos los derechos reservados<br>BATOS LOCOS FOREVER</p>
    </footer>
    <div class="text-center mt-4">
        <img src="../img/nice6.jpeg" alt="Icono1" class="card-img-top p-4 img-fluid" style="max-width: 200px;">
    </div>
</div>
</body>
</html>