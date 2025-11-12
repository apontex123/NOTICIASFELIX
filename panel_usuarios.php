<?php
session_start();
if (empty($_SESSION["usuario"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: login.php");
  exit;
}

$conexion = new mysqli("localhost", "root", "", "usuarios_felix");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Crear nuevo usuario
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nuevo_usuario"])) {
  $nombre = $_POST["nombre"];
  $password = $_POST["password"];
  $email = $_POST["email"];
  $rol = $_POST["rol"];
  $foto = "./img/imagen perfil.png"; // Puedes permitir subir foto más adelante

  $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, password, email, rol, foto_perfil) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("sssss", $nombre, $password, $email, $rol, $foto);
  $stmt->execute();
  $stmt->close();
}

// Eliminar usuario
if (isset($_GET["eliminar"])) {
  $idEliminar = $_GET["eliminar"];
  $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
  $stmt->bind_param("i", $idEliminar);
  $stmt->execute();
  $stmt->close();
}

// Obtener lista de usuarios excluyendo al administrador actual
$usuarioActual = $_SESSION["usuario"];
$stmt = $conexion->prepare("SELECT id, nombre, email, foto_perfil FROM usuarios WHERE nombre != ?");
$stmt->bind_param("s", $usuarioActual);
$stmt->execute();
$resultado = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel de Usuarios</title>
  <link rel="stylesheet" href="./style/style_7_regist_user.css">
</head>
<body>
  <header class="topbar">
    <h1>Panel de Usuarios</h1>
    <nav>
      <ul class="menu">
        <li class="lista"><a href="panel_admin.php">Tu cuenta</a></li>
        <li class="lista"><a href="panel_usuarios.php">Crear usuarios</a></li>
        <li class="lista"><a href="panel_publicaciones.php">Publicaciones</a></li>
        <li class="lista lista-r"><a href="logout.php">Cerrar sesión</a></li>
      </ul>
    </nav>
  </header>

  <div class="container">
    <h2>Registrar nuevo usuario</h2>
    <form method="POST">
      <input type="hidden" name="nuevo_usuario" value="1">
      <input type="text" name="nombre" placeholder="Nombre de usuario" required>
      <input type="password" name="password" placeholder="Contraseña" required>
      <input type="email" name="email" placeholder="Correo electrónico" required>
      <select name="rol" required>
        <option value="">Selecciona rol</option>
        <option value="estudiante">Estudiante</option>
        <option value="administrador">Administrador</option>
      </select>
      <input type="submit" value="Crear usuario">
    </form>

    <h2 style="margin-top: 40px;">Usuarios registrados</h2>
    <div class="user-list">
      <?php while ($usuario = $resultado->fetch_assoc()): ?>
        <div class="user-card">
          <img src="<?php echo htmlspecialchars($usuario["foto_perfil"]); ?>" alt="Foto">
          <p><strong><?php echo htmlspecialchars($usuario["nombre"]); ?></strong></p>
          <p class="email"><?php echo htmlspecialchars($usuario["email"]); ?></p>
          <a href="panel_usuarios.php?eliminar=<?php echo $usuario["id"]; ?>">Eliminar cuenta</a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</body>
</html>