<?php
// Configurar zona horaria de Perú
date_default_timezone_set("America/Lima");

require_once '../conexion.php';

// Capturar datos del formulario
$nombre = $_POST['nombre'] ?? '';
$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

// Validar que no estén vacíos
if (empty($nombre) || empty($login) || empty($password)) {
    echo "<p style='color: red;'>❌ Todos los campos son obligatorios.</p>";
    exit;
}

// Verificar si el usuario ya existe
$sql_check = "SELECT UsrLogin FROM Usuarios WHERE UsrLogin = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $login);
$stmt_check->execute();
$stmt_check->store_result();

if ($stmt_check->num_rows > 0) {
    echo "<p style='color: red;'>❌ El nombre de usuario ya existe.</p>";
    $stmt_check->close();
    $conn->close();
    exit;
}
$stmt_check->close();

// Preparar datos de registro
$fechaInicio = date("Y-m-d");
$horaInicio = date("H:i:s");

$fechaFin = date("Y-m-d", strtotime("+1 year")); // Un año después
$horaFin = date("H:i:s", strtotime("+1 hour"));   // Una hora después

// Cifrar contraseña (recomendado)
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// Insertar nuevo usuario
$sql_insert = "INSERT INTO Usuarios (UsrName, UsrLogin, UsrPassword, UsrDateBegin, UsrTimeBegin, UsrDateEnd, UsrTimeEnd, UsrStatus, UsrIntentos)
               VALUES (?, ?, ?, ?, ?, ?, ?, 1, 0)";
$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("sssssss", $nombre, $login, $hashedPassword, $fechaInicio, $horaInicio, $fechaFin, $horaFin);
registrarLog($conn, $login, "REGISTRO", "Nuevo usuario registrado exitosamente.");

if ($stmt_insert->execute()) {
    echo "<p style='color: green;'>✅ Usuario registrado exitosamente. ¡Bienvenido, $login!</p>";
    echo "<script>setTimeout(() => window.location.href = '../login/prueba.html', 3000);</script>";
} else {
    echo "<p style='color: red;'>❌ Error al registrar el usuario.</p>";
}
// Cerrar conexión
$stmt_insert->close();
$conn->close();

function registrarLog($conn, $usuario, $accion, $detalle) {
    $sql = "INSERT INTO LogEventos (Usuario, Accion, Detalle) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $usuario, $accion, $detalle);
    $stmt->execute();
    $stmt->close();
}
?>
