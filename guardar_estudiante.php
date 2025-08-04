<?php
$servername = "localhost";
$username = "root"; // o tu usuario
$password = "";     // o tu contraseña
$dbname = "educacion";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$edad = $_POST['edad'];

// Insertar datos
$sql = "INSERT INTO estudiantes (nombre, correo, edad) VALUES ('$nombre', '$correo', '$edad')";

if ($conn->query($sql) === TRUE) {
    echo "Registro exitoso.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
