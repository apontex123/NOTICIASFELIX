<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    http_response_code(403);
    exit;
}

$conexion = new mysqli("localhost", "root", "", "publicar_felix");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$id_publicacion = intval($_POST["id"]);
$tipo = $_POST["tipo"]; // 'like' o 'dislike'
$usuario = $_SESSION["usuario"];

// Obtener ID del usuario
$buscarUsuario = new mysqli("localhost", "root", "", "usuarios_felix");
$stmt = $buscarUsuario->prepare("SELECT id FROM usuarios WHERE nombre = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$id_usuario = $resultado->fetch_assoc()["id"];
$stmt->close();

// Verificar si ya reaccionó
$verificar = $conexion->prepare("SELECT tipo FROM reacciones WHERE id_usuario = ? AND id_publicacion = ?");
$verificar->bind_param("ii", $id_usuario, $id_publicacion);
$verificar->execute();
$existe = $verificar->get_result();

if ($existe->num_rows > 0) {
    $reaccion_actual = $existe->fetch_assoc()["tipo"];

    if ($reaccion_actual === $tipo) {
        // Eliminar reacción
        $conexion->query("DELETE FROM reacciones WHERE id_usuario = $id_usuario AND id_publicacion = $id_publicacion");
        $conexion->query("UPDATE publicaciones SET {$tipo}s = {$tipo}s - 1 WHERE id = $id_publicacion");
    } else {
        // Cambiar reacción
        $conexion->query("UPDATE reacciones SET tipo = '$tipo' WHERE id_usuario = $id_usuario AND id_publicacion = $id_publicacion");
        $conexion->query("UPDATE publicaciones SET {$reaccion_actual}s = {$reaccion_actual}s - 1, {$tipo}s = {$tipo}s + 1 WHERE id = $id_publicacion");
    }
} else {
    // Nueva reacción
    $insertar = $conexion->prepare("INSERT INTO reacciones (id_usuario, id_publicacion, tipo) VALUES (?, ?, ?)");
    $insertar->bind_param("iis", $id_usuario, $id_publicacion, $tipo);
    $insertar->execute();
    $conexion->query("UPDATE publicaciones SET {$tipo}s = {$tipo}s + 1 WHERE id = $id_publicacion");
}

$conexion->close();
http_response_code(200);
exit;
?>