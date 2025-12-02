<?php
// Datos de conexión a la base de datos
$servername = "localhost";   // Servidor local de XAMPP
$username   = "root";        // Usuario por defecto en XAMPP
$password   = "";            // Contraseña vacía por defecto en XAMPP
$database   = "control_inventario";     // Nombre de tu base de datos (ajústalo si es diferente)

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>