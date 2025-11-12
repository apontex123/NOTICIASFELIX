<?php
session_start();
if (empty($_SESSION["usuario"])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET["id"])) {
  echo "<p style='text-align:center; color:red;'>No se especificó ningún usuario.</p>";
  exit;
}

$id_usuario = intval($_GET["id"]);

$conexionUsuarios = new mysqli("localhost", "root", "", "usuarios_felix");
if ($conexionUsuarios->connect_error) {
  die("Error de conexión a usuarios.");
}

$stmt = $conexionUsuarios->prepare("SELECT nombre, foto_perfil, imagen_portada FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$datos = $resultado->fetch_assoc();
$stmt->close();
$conexionUsuarios->close();

if (!$datos) {
  echo "<p style='text-align:center; color:red;'>Usuario no encontrado.</p>";
  exit;
}

$nombreUsuario = $datos["nombre"];
$fotoPerfil = $datos["foto_perfil"] ?? "./img/imagen perfil.png";
$imagenPortada = $datos["imagen_portada"] ?? "./img/imagen portada.jpg";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <link rel="shortcut icon" href="./img/icono felix.png" type="image/x-icon">
  <link rel="stylesheet" href="./style/style_5_ver_usuario.css">
  <title>Perfil de <?php echo htmlspecialchars($nombreUsuario); ?></title>
</head>
<body>

<header class="topbar">
  <h1>Perfil del estudiante</h1>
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
  <div class="cover-wrapper">
    <div class="cover-image">
      <img id="coverImage" src="<?php echo htmlspecialchars($imagenPortada); ?>" alt="Imagen de portada">
    </div>
  </div>

  <div class="profile-info">
    <img class="profile-pic" src="<?php echo htmlspecialchars($fotoPerfil); ?>" alt="Foto de perfil">
    <div class="user-name">
      <h2><?php echo htmlspecialchars($nombreUsuario); ?></h2>

      <?php
      $conexionSeguir = new mysqli("localhost", "root", "", "usuarios_felix");
      $usuarioActual = $_SESSION["usuario"];

      $stmtActual = $conexionSeguir->prepare("SELECT id FROM usuarios WHERE nombre = ?");
      $stmtActual->bind_param("s", $usuarioActual);
      $stmtActual->execute();
      $resultadoActual = $stmtActual->get_result();
      $id_actual = $resultadoActual->fetch_assoc()["id"];
      $stmtActual->close();

      $stmtSeguido = $conexionSeguir->prepare("SELECT * FROM seguimientos WHERE seguidor_id = ? AND seguido_id = ?");
      $stmtSeguido->bind_param("ii", $id_actual, $id_usuario);
      $stmtSeguido->execute();
      $yaSigue = $stmtSeguido->get_result()->num_rows > 0;
      $stmtSeguido->close();
      $conexionSeguir->close();

      if ($id_actual !== $id_usuario) {
        echo "<form method='post' action='seguir_usuario.php'>";
        echo "<input type='hidden' name='seguidor_id' value='$id_actual'>";
        echo "<input type='hidden' name='seguido_id' value='$id_usuario'>";
        if ($yaSigue) {
          echo "<button class='seguir-btn' disabled>✅ Siguiendo</button>";
        } else {
          echo "<button class='seguir-btn'>➕ Seguir</button>";
        }
        echo "</form>";
      }
      ?>
    </div>
  </div>

  <div class="schedule">
    <h2>Horario</h2>
    <table>
      <tr>
        <th>Día</th><th>Hora 1</th><th>Hora 2</th><th>Hora 3</th><th>Descanso</th><th>Hora 4</th><th>Hora 5</th><th>Hora 6</th>
      </tr>
      <tr><td>Lunes</td><td>Artistica</td><td>Plan Lector</td><td>Matemáticas</td><td>Descanso</td><td>Inglés</td><td>Biología</td><td>Ética</td></tr>
      <tr><td>Martes</td><td>Matemáticas</td><td>Matemáticas</td><td>Sociales</td><td>Descanso</td><td>Religión</td><td>Economía</td><td>Economía</td></tr>
      <tr><td>Miércoles</td><td>Química</td><td>Química</td><td>Inglés</td><td>Descanso</td><td>Inglés</td><td>Matemáticas</td><td>Matemáticas</td></tr>
      <tr><td>Jueves</td><td>Educación Física</td><td>Filosofía</td><td>Filosofía</td><td>Descanso</td><td>Física</td><td>Español</td><td>Español</td></tr>
      <tr><td>Viernes</td><td>Tecnología</td><td>Tecnología</td><td>Física</td><td>Descanso</td><td>Física</td><td>Español</td><td>Español</td></tr>
    </table>
  </div>

  <div class="container">
    <h2 class="contenido-titulo">Publicaciones de <?php echo htmlspecialchars($nombreUsuario); ?></h2>

<?php
$conexionPublicaciones = new mysqli("localhost", "root", "", "publicar_felix");
if ($conexionPublicaciones->connect_error) {
  echo "<p style='color:red;'>Error al conectar con publicaciones.</p>";
  exit;
}

$stmtPub = $conexionPublicaciones->prepare("
  SELECT id, titulo, contenido, imagen, fecha_publicacion, categoria, likes, dislikes
  FROM publicaciones
  WHERE id_usuario = ?
  ORDER BY fecha_publicacion DESC
");
$stmtPub->bind_param("i", $id_usuario);
$stmtPub->execute();
$resultadoPub = $stmtPub->get_result();

if ($resultadoPub->num_rows > 0) {
  while ($pub = $resultadoPub->fetch_assoc()) {
    echo "<div class='publicacion'>";
    echo "<h3>" . htmlspecialchars($pub["titulo"]) . "</h3>";
    echo "<img src='" . htmlspecialchars($pub["imagen"]) . "' alt='Imagen de la publicación'>";
    echo "<p>" . nl2br(htmlspecialchars($pub["contenido"])) . "</p>";
    echo "<small>Categoría: " . htmlspecialchars($pub["categoria"]) . " | Publicado el " . $pub["fecha_publicacion"] . "</small><br>";
    echo "<div class='reacciones'>";
    echo "<button onclick=\"reaccionar('like', " . $pub["id"] . ")\">👍 " . $pub["likes"] . "</button>";
    echo "<button onclick=\"reaccionar('dislike', " . $pub["id"] . ")\">👎 " . $pub["dislikes"] . "</button>";
    echo "</div>";
    echo "</div>";
  }
} else {
  echo "<p>No hay publicaciones de este usuario.</p>";
}

$stmtPub->close();
$conexionPublicaciones->close();
?>
  </div>
</div>

<script>
  function reaccionar(tipo, id) {
    fetch('reaccionar.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: `tipo=${tipo}&id=${id}`
    })
    .then(response => {
      if (response.ok) {
        location.reload();
      } else {
        alert("Error al registrar la reacción.");
      }
    });
  }
</script>

</body>
</html>
