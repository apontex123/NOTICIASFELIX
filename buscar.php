<?php
session_start();
if (empty($_SESSION["usuario"])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="./img/icono felix.png" type="image/x-icon">
  <link rel="stylesheet" href="style/style_4_buscar.css">
  <title>Buscar</title>
</head>
<body>

  <header class="topbar">
    <h1 class="titulo-barra">Panel del Estudiante</h1>
    <nav>
      <ul class="menu">
        <li class="lista"><a href="cuentausuario.php">Tu cuenta</a></li>
        <li class="lista"><a href="civico.php">Actos cívicos</a></li>
        <li class="lista"><a href="proyectos.php">Proyectos</a></li>
        <li class="lista"><a href="psicologia.php">Psicología</a></li>
        <li class="lista"><a href="tecnologia.php">Tecnología</a></li>
        <li class="lista"><a href="deportes.php">Deportes</a></li>
        <li class="lista"><a href="arte.php">Arte</a></li>
        <li class="lista"><a href="buscar.php">🔎Buscar</a></li>
        <li class="lista lista-r"><a href="logout.php">Cerrar sesión</a></li>
      </ul>
    </nav>
  </header>

  <div class="container">
    <h2 class="contenido-titulo">Buscar contenido o usuarios</h2>
    <form method="GET" action="buscar.php">
      <input type="text" name="q" placeholder="Escribe tu búsqueda..." required>
      <button type="submit">Buscar</button>
    </form>
  </div>

<?php
if (isset($_GET["q"])) {
  $busqueda = trim($_GET["q"]);
  $conexionUsuarios = new mysqli("localhost", "root", "", "usuarios_felix");
  $conexionPublicaciones = new mysqli("localhost", "root", "", "publicar_felix");

  if ($conexionUsuarios->connect_error || $conexionPublicaciones->connect_error) {
    echo "<p style='color:red; text-align:center;'>Error de conexión.</p>";
    exit;
  }

  echo "<div class='container'>";
  echo "<h2 class='contenido-titulo'>Resultados de usuarios</h2>";

  $stmtUsuarios = $conexionUsuarios->prepare("SELECT id, nombre, foto_perfil FROM usuarios WHERE nombre LIKE ?");
  $like = "%$busqueda%";
  $stmtUsuarios->bind_param("s", $like);
  $stmtUsuarios->execute();
  $usuarios = $stmtUsuarios->get_result();

  if ($usuarios->num_rows > 0) {
    while ($usuario = $usuarios->fetch_assoc()) {
      $foto = !empty($usuario["foto_perfil"]) ? $usuario["foto_perfil"] : "./img/imagen perfil.png";
      echo "<div class='publicacion'>";
      echo "<img src='" . htmlspecialchars($foto) . "' class='foto-autor'>";
      echo "<a href='ver_usuario.php?id=" . $usuario["id"] . "' class='nombre-autor'>" . htmlspecialchars($usuario["nombre"]) . "</a>";
      echo "</div>";
    }
  } else {
    echo "<p>No se encontraron usuarios.</p>";
  }

  $stmtUsuarios->close();
  $conexionUsuarios->close();
  echo "</div>";

  echo "<div class='container'>";
  echo "<h2 class='contenido-titulo'>Resultados de publicaciones</h2>";

  $stmtPublicaciones = $conexionPublicaciones->prepare("
    SELECT p.*, u.nombre AS autor, u.foto_perfil
    FROM publicaciones p
    JOIN usuarios_felix.usuarios u ON p.id_usuario = u.id
    WHERE p.titulo LIKE ? OR p.contenido LIKE ?
    ORDER BY p.fecha_publicacion DESC
  ");
  $stmtPublicaciones->bind_param("ss", $like, $like);
  $stmtPublicaciones->execute();
  $publicaciones = $stmtPublicaciones->get_result();

  if ($publicaciones->num_rows > 0) {
    while ($fila = $publicaciones->fetch_assoc()) {
      $foto = !empty($fila["foto_perfil"]) ? $fila["foto_perfil"] : "./img/imagen perfil.png";
      echo "<div class='publicacion'>";
      echo "<div class='autor-publicacion'>";
      echo "<img src='" . htmlspecialchars($foto) . "' class='foto-autor'>";
      echo "<span class='nombre-autor'>" . htmlspecialchars($fila["autor"]) . "</span>";
      echo "</div>";
      echo "<h3>" . htmlspecialchars($fila["titulo"]) . "</h3>";
      echo "<img src='" . htmlspecialchars($fila["imagen"]) . "' alt='Imagen de la publicación'>";
      echo "<p>" . nl2br(htmlspecialchars($fila["contenido"])) . "</p>";
      echo "<small>Publicado el " . $fila["fecha_publicacion"] . "</small>";
      echo "</div>";
    }
  } else {
    echo "<p>No se encontraron publicaciones.</p>";
  }

  $stmtPublicaciones->close();
  $conexionPublicaciones->close();
  echo "</div>";
}
?>

  <footer>
    <p>&copy; 2024 FELIX DE BEDOUT MORENO. Todos los derechos reservados.</p>
  </footer>
</body>
</html>