<?php
session_start();
if (empty($_SESSION["usuario"])) {
  header("Location: login.php");
  exit;
}

if (isset($_POST["seguidor_id"], $_POST["seguido_id"])) {
  $seguidor = intval($_POST["seguidor_id"]);
  $seguido = intval($_POST["seguido_id"]);

  if ($seguidor !== $seguido) {
    $conexion = new mysqli("localhost", "root", "", "usuarios_felix");
    if ($conexion->connect_error) {
      die("Error de conexión.");
    }

    $stmt = $conexion->prepare("INSERT IGNORE INTO seguimientos (seguidor_id, seguido_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $seguidor, $seguido);
    $stmt->execute();
    $stmt->close();
    $conexion->close();
  }
}

header("Location: ver_usuario.php?id=" . $_POST["seguido_id"]);
exit;
?>