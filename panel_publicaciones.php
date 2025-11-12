<?php
session_start();

// 🔒 Solo administradores pueden acceder
if (empty($_SESSION["usuario"]) || $_SESSION["rol"] !== "administrador") {
  header("Location: login.php");
  exit;
}

// 🐞 Mostrar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔗 Conexión a la base de datos de publicaciones (localhost)
$conexionPublicaciones = new mysqli("localhost", "root", "", "publicar_felix");

// Verificar conexión
if ($conexionPublicaciones->connect_error) {
    die("❌ Error de conexión a publicaciones: " . $conexionPublicaciones->connect_error);
}

// 🔗 Conexión a la base de datos de usuarios (localhost)
$conexionUsuarios = new mysqli("localhost", "root", "", "usuarios_felix");

// Verificar conexión
if ($conexionUsuarios->connect_error) {
    die("❌ Error de conexión a usuarios: " . $conexionUsuarios->connect_error);
}

// 🗑️ Eliminar publicación
if (isset($_GET["eliminar"])) {
  $idEliminar = intval($_GET["eliminar"]);
  $stmt = $conexionPublicaciones->prepare("DELETE FROM publicaciones WHERE id = ?");
  $stmt->bind_param("i", $idEliminar);
  $stmt->execute();
  $stmt->close();
  header("Location: panel_publicaciones.php");
  exit;
}

// 📋 Obtener todas las publicaciones
$resultado = $conexionPublicaciones->query("SELECT * FROM publicaciones ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ver Publicaciones</title>
  <link rel="stylesheet" href="./style/style_8_ver_publicaciones.css">
</head>
<body>
  <header class="topbar">
    <h1>Publicaciones</h1>
    <nav>
      <ul class="menu">
        <li class="lista"><a href="panel_admin.php">Tu cuenta</a></li>
        <li class="lista"><a href="panel_usuarios.php">Usuarios</a></li>
        <li class="lista"><a href="panel_publicaciones.php">Ver publicaciones</a></li>
        <li class="lista lista-r"><a href="logout.php">Cerrar sesión</a></li>
      </ul>
    </nav>
  </header>

  <div class="container">
    <h2>Listado de publicaciones</h2>
    <?php while ($pub = $resultado->fetch_assoc()): ?>
      <?php
        // Obtener nombre del autor desde la base de datos de usuarios
        $idUsuario = $pub["id_usuario"];
        $stmtAutor = $conexionUsuarios->prepare("SELECT nombre FROM usuarios WHERE id = ?");
        $stmtAutor->bind_param("i", $idUsuario);
        $stmtAutor->execute();
        $resAutor = $stmtAutor->get_result();
        $autorNombre = $resAutor->fetch_assoc()["nombre"] ?? "Desconocido";
        $stmtAutor->close();
      ?>
      <div class="publicacion">
        <h3><?php echo htmlspecialchars($pub["titulo"]); ?></h3>
        <img src="<?php echo htmlspecialchars($pub["imagen"]); ?>" alt="Imagen" class="imagen">
        <p><?php echo nl2br(htmlspecialchars($pub["contenido"])); ?></p>
        <p><strong>Categoría:</strong> <?php echo htmlspecialchars($pub["categoria"]); ?></p>
        <p><strong>Publicado por:</strong> <?php echo htmlspecialchars($autorNombre); ?></p>
        <div class="acciones">
          <button class="btn like" onclick="reaccionar(<?php echo $pub['id']; ?>, 'like')">
            👍 <?php echo $pub["likes"]; ?>
          </button>
          <button class="btn dislike" onclick="reaccionar(<?php echo $pub['id']; ?>, 'dislike')">
            👎 <?php echo $pub["dislikes"]; ?>
          </button>
          <a href="panel_publicaciones.php?eliminar=<?php echo $pub['id']; ?>" class="btn eliminar">🗑️</a>
          <!-- 🔗 Enlace corregido para editar -->
          <a href="editar.php?id=<?php echo $pub['id']; ?>" class="btn editar">✏️ Editar</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <script>
    // 👍👎 Sistema de reacciones
    function reaccionar(id, tipo) {
      fetch('reaccionar.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&tipo=${tipo}`
      })
      .then(response => {
        if (response.ok) {
          location.reload();
        } else {
          alert("No se pudo registrar la reacción.");
        }
      });
    }
  </script>
</body>
</html>
