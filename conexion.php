<?php
// Configura tu zona horaria si lo deseas
date_default_timezone_set("America/Lima");

$host = "localhost";
$user = "root";
$password = "";
$dbname = "sistema_usuarios";

// Crear conexión
$conn = new mysqli($host, $user, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}
?>
