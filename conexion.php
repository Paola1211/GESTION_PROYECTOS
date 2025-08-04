<?php
// Parámetros de conexión
$servidor = "localhost";
$usuario = "root";         // cambia si tienes otro usuario
$contrasena = "";          // cambia si tu MySQL tiene contraseña
$basededatos = "educacion"; // asegúrate de que esta base exista

// Crear conexión
$conn = new mysqli($servidor, $usuario, $contrasena, $basededatos);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Si todo está bien
// echo "Conexión exitosa.";
?>
