<?php
session_start();
$usuario = $_SESSION["usuario"] ?? null;

if (!$usuario) {
  header("Location: login.php");
  exit;
}

$conexion = new mysqli("localhost", "root", "", "usuarios_felix");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Obtener ID del usuario
$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE nombre = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$id_usuario = $resultado->fetch_assoc()["id"];
$stmt->close();

// Carpeta de destino
$carpeta = "uploads/";
if (!is_dir($carpeta)) {
  mkdir($carpeta, 0777, true);
}

// Imagen de perfil
if (isset($_FILES["foto_perfil"])) {
  $nombreArchivo = basename($_FILES["foto_perfil"]["name"]);
  $ruta = $carpeta . $nombreArchivo;
  if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $ruta)) {
    $conexion->query("UPDATE usuarios SET foto_perfil = '$ruta' WHERE id = $id_usuario");
  }
}

// Imagen de portada
if (isset($_FILES["imagen_portada"])) {
  $nombreArchivo = basename($_FILES["imagen_portada"]["name"]);
  $ruta = $carpeta . $nombreArchivo;
  if (move_uploaded_file($_FILES["imagen_portada"]["tmp_name"], $ruta)) {
    $conexion->query("UPDATE usuarios SET imagen_portada = '$ruta' WHERE id = $id_usuario");
  }
}

$conexion->close();
header("Location: cuentausuario.php");
exit;
?>