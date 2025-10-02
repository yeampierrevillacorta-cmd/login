<?php
date_default_timezone_set("America/Lima");

// Conexión a la base de datos
require_once '../conexion.php';

// Capturar datos del formulario
$login = $_POST['login'] ?? '';
$nueva = $_POST['nueva_password'] ?? '';
$confirmar = $_POST['confirmar_password'] ?? '';

// Validaciones
if (empty($login) || empty($nueva) || empty($confirmar)) {
    echo "<p style='color: red;'>❌ Todos los campos son obligatorios.</p>";
    exit;
}

if ($nueva !== $confirmar) {
    echo "<p style='color: red;'>❌ Las contraseñas no coinciden.</p>";
    exit;
}

// Verificar si el usuario existe
$stmt = $conn->prepare("SELECT UsrId FROM Usuarios WHERE UsrLogin = ?");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Actualizar la contraseña con hash
    $nueva_hash = password_hash($nueva, PASSWORD_BCRYPT);
    $update = $conn->prepare("UPDATE Usuarios SET UsrPassword = ?, UsrIntentos = 0, UsrStatus = 1 WHERE UsrId = ?");
    $update->bind_param("si", $nueva_hash, $row['UsrId']);
    $update->execute();
    $update->close();

    echo "<script>setTimeout(() => window.location.href = '../login/prueba.html');</script>";
    echo "<p style='color: green;'>✅ Contraseña actualizada exitosamente, redireccionando...</p>";
    registrarLog($conn, $login, "RECUPERACIÓN", "Contraseña actualizada");
} else {
    echo "<p style='color: red;'>❌ Usuario no encontrado.</p>";
}

$stmt->close();
$conn->close();


// Registrar actividad en log
function registrarLog($conn, $usuario, $accion, $detalle) {
    $sql = "INSERT INTO LogEventos (Usuario, Accion, Detalle) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $usuario, $accion, $detalle);
    $stmt->execute();
    $stmt->close();
}
?>
