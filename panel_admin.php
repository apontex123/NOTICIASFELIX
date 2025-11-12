<?php
session_start();
if (empty($_SESSION["usuario"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: login.php");
  exit;
}

$usuario = $_SESSION["usuario"];

// Conexión a usuarios
$conexion = new mysqli("localhost", "root", "", "usuarios_felix");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Obtener datos del administrador
$stmt = $conexion->prepare("SELECT id, foto_perfil, imagen_portada FROM usuarios WHERE nombre = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$datos = $resultado->fetch_assoc();
$stmt->close();

$id_usuario = $datos["id"];
$fotoPerfil = $datos["foto_perfil"] ?? "./img/imagen perfil.png";
$imagenPortada = $datos["imagen_portada"] ?? "./img/imagen portada.jpg";

// Conexión a publicaciones
$conexionPublicaciones = new mysqli("localhost", "root", "", "publicar_felix");
if ($conexionPublicaciones->connect_error) {
  die("Error de conexión a publicaciones: " . $conexionPublicaciones->connect_error);
}

// Obtener categorías únicas
$categorias = [];
$resultCat = $conexionPublicaciones->query("SELECT DISTINCT categoria FROM publicaciones");
while ($cat = $resultCat->fetch_assoc()) {
  $categorias[] = $cat["categoria"];
}

// Crear nueva publicación
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nueva_publicacion"])) {
  $titulo = $_POST["titulo"];
  $contenido = $_POST["contenido"];
  $categoria = $_POST["categoria"];

  // Procesar imagen
  $imagen = "./img/imagen default.jpg";
  if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
    $nombreArchivo = basename($_FILES["imagen"]["name"]);
    $rutaDestino = "./img/publicaciones/" . $nombreArchivo;
    move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino);
    $imagen = $rutaDestino;
  }

  $stmt = $conexionPublicaciones->prepare("INSERT INTO publicaciones (titulo, contenido, imagen, categoria, id_usuario) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssi", $titulo, $contenido, $imagen, $categoria, $id_usuario);
  $stmt->execute();
  $stmt->close();
}

// Obtener publicaciones del administrador
$stmtPub = $conexionPublicaciones->prepare("
  SELECT id, titulo, contenido, imagen, fecha_publicacion, categoria, likes, dislikes
  FROM publicaciones
  WHERE id_usuario = ?
  ORDER BY fecha_publicacion DESC
");
$stmtPub->bind_param("i", $id_usuario);
$stmtPub->execute();
$resultadoPub = $stmtPub->get_result();
$stmtPub->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="./img/icono felix.png" type="image/x-icon">
  <link rel="stylesheet" href="./style/style_6_admin.css">
  <title>Panel del Administrador</title>
</head>
<body>

<header class="topbar">
  <h1>Panel del Administrador</h1>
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
  <div class="cover-wrapper">
    <div class="cover-image">
      <img id="coverImage" src="<?php echo htmlspecialchars($imagenPortada); ?>" alt="Imagen de portada">
    </div>
    <form id="portadaForm" action="actualizar_imagen.php" method="post" enctype="multipart/form-data">
      <input type="file" name="imagen_portada" id="coverInput" style="display:none;" accept="image/*">
      <button class="change-cover-btn" type="button" onclick="document.getElementById('coverInput').click()">Cambiar portada</button>
    </form>
  </div>

  <div class="profile-info">
    <img class="profile-pic" id="userImage" src="<?php echo htmlspecialchars($fotoPerfil); ?>" alt="Foto de perfil">
    <div class="user-name">
      <h2><?php echo htmlspecialchars($usuario); ?></h2>
      <form id="perfilForm" action="actualizar_imagen.php" method="post" enctype="multipart/form-data">
        <input type="file" name="foto_perfil" id="fileInput" style="display:none;" accept="image/*">
        <button class="change-btn" type="button" onclick="document.getElementById('fileInput').click()">Cambiar foto</button>
      </form>
    </div>
  </div>

  <h2 style="margin-top: 40px;">Crear nueva publicación</h2>
  <form method="POST" enctype="multipart/form-data">
    <input type="hidden" name="nueva_publicacion" value="1">
    <input type="text" name="titulo" placeholder="Título" required>
    <textarea name="contenido" placeholder="Contenido" rows="5" required></textarea>
    <select name="categoria" required>
      <option value="">Selecciona categoría</option>
      <?php foreach ($categorias as $cat): ?>
        <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
      <?php endforeach; ?>
    </select>
    <input type="file" name="imagen" accept="image/*" required>
    <input type="submit" value="Publicar">
  </form>

  <h2 style="margin-top: 40px;">Tus publicaciones</h2>
  <?php while ($pub = $resultadoPub->fetch_assoc()): ?>
    <div class="publicacion">
      <h3><?php echo htmlspecialchars($pub["titulo"]); ?></h3>
      <img src="<?php echo htmlspecialchars($pub["imagen"]); ?>" alt="Imagen" class="imagen">
      <p><?php echo nl2br(htmlspecialchars($pub["contenido"])); ?></p>
      <p><strong>Categoría:</strong> <?php echo htmlspecialchars($pub["categoria"]); ?></p>
      <p><strong>Fecha:</strong> <?php echo htmlspecialchars($pub["fecha_publicacion"]); ?></p>
      <p><strong>Reacciones:</strong> 👍 <?php echo $pub["likes"]; ?> | 👎 <?php echo $pub["dislikes"]; ?></p>
    </div>
  <?php endwhile; ?>
</div>

<script>
  document.getElementById("fileInput").addEventListener("change", function () {
    document.getElementById("perfilForm").submit();
  });

  document.getElementById("coverInput").addEventListener("change", function () {
    document.getElementById("portadaForm").submit();
  });
</script>

</body>
</html>