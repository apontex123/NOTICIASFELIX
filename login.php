<?php
// Mostrar errores (solo mientras pruebas)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once("conexion.php");

// Solo procesar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Limpiar entradas
    $nombre = trim($_POST["nombre"] ?? '');
    $password = trim($_POST["password"] ?? '');

    if ($nombre === '' || $password === '') {
        echo "<p style='color:red; text-align:center;'>Por favor, completa todos los campos.</p>";
        exit();
    }

    // Preparar la consulta
    $stmt = $conexion->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE nombre = ?");
    if (!$stmt) {
        die("<p style='color:red;'>Error en la consulta SQL: " . $conexion->error . "</p>");
    }

    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        // Si las contraseñas no están encriptadas, se compara directamente:
        if ($password === $usuario["password"]) {
            $_SESSION["usuario"] = $usuario["nombre"];
            $_SESSION["id_usuario"] = $usuario["id"];
            $_SESSION["rol"] = $usuario["rol"] ?? "estudiante";

            // Redirigir según el rol
            if ($_SESSION["rol"] === "administrador") {
                header("Location: panel_admin.php");
            } else {
                header("Location: cuentausuario.php");
            }
            exit();
        } else {
            echo "<p style='color:red; text-align:center;'>❌ Contraseña incorrecta.</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Usuario no encontrado.</p>";
    }

    $stmt->close();
} else {
    echo "<p style='text-align:center;'>Accede mediante el formulario.</p>";
}
?>
