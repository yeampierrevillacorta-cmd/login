<?php
// Zona horaria de Perú
date_default_timezone_set("America/Lima");

// Datos de conexión
require_once '../conexion.php';

// Capturar datos del formulario
$login = $_POST['login'] ?? '';
$passwordInput = $_POST['password'] ?? '';

if (empty($login) || empty($passwordInput)) {
    echo "<p style='color: red;'>❌ Debes completar ambos campos.</p>";
    exit;
}

// Buscar usuario
$sql = "SELECT UsrId, UsrPassword, UsrStatus, UsrIntentos FROM Usuarios WHERE UsrLogin = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($row['UsrStatus'] == 0) {
        echo "<p style='color: orange;'>⚠️ Tu usuario está bloqueado. Contacta al administrador.</p>";
        registrarLog($conn, $login, "LOGIN-FALLIDO", "Usuario bloqueado");
    } else {
        // Verificar contraseña
        if (password_verify($passwordInput, $row['UsrPassword'])) {
            // Éxito: login correcto
            echo "<p style='color: green;'>✅ Bienvenido, <strong>$login</strong>.</p>";
            registrarLog($conn, $login, "LOGIN-SESION", "Ingreso correcto");
            echo "<a href='prueba.html'>Cerrar sesión</a>";
            registrarLog($conn, $login, "LOGIN-SESION", "Sesion cerrada");
            // Resetear intentos fallidos a 0
            $update = "UPDATE Usuarios SET UsrIntentos = 0 WHERE UsrId = ?";
            $stmtUpdate = $conn->prepare($update);
            $stmtUpdate->bind_param("i", $row['UsrId']);
            $stmtUpdate->execute();
            
            $stmtUpdate->close();
        } else {
            // Contraseña incorrecta
            $intentos = $row['UsrIntentos'] + 1;
            registrarLog($conn, $login, "LOGIN-FALLIDO", "Contraseña incorrecta");
            if ($intentos >= 3) {
                // Bloquear usuario
                $bloquear = "UPDATE Usuarios SET UsrStatus = 0, UsrIntentos = 3 WHERE UsrId = ?";
                $stmtBlock = $conn->prepare($bloquear);
                $stmtBlock->bind_param("i", $row['UsrId']);
                $stmtBlock->execute();
                $stmtBlock->close();
                echo "<p style='color: red;'>🚫 Usuario bloqueado tras 3 intentos fallidos.</p>";
                registrarLog($conn, $login, "BLOQUEO", "Usuario bloqueado por 3 intentos fallidos");
            } else {
                // Actualizar intentos
                $updateIntentos = "UPDATE Usuarios SET UsrIntentos = ? WHERE UsrId = ?";
                $stmtIntentos = $conn->prepare($updateIntentos);
                $stmtIntentos->bind_param("ii", $intentos, $row['UsrId']);
                $stmtIntentos->execute();
                $stmtIntentos->close();
                $restantes = 3 - $intentos;
                echo "<p style='color: red;'>❌ Contraseña incorrecta. Te quedan <strong>$restantes</strong> intento(s).</p>";
            }
        }
    }
} else {
    echo "<p style='color: red;'>❌ Usuario no encontrado.</p>";
}

function registrarLog($conn, $usuario, $accion, $detalle) {
    $sql = "INSERT INTO LogEventos (Usuario, Accion, Detalle) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $usuario, $accion, $detalle);
    $stmt->execute();
    $stmt->close();
}

// Cerrar conexión
$stmt->close();
$conn->close();
?>
