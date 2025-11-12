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
  <link rel="stylesheet" href="style/style_2_publicaciones.css">
  <title>Psicología</title>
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
    <h2 class="contenido-titulo">Publicar contenido de psicologia</h2>
    <form action="publicar.php" method="post" enctype="multipart/form-data">
      <input type="text" name="titulo" placeholder="Título" required>
      <input type="file" name="imagen" accept="image/*" required>
      <textarea name="contenido" placeholder="Contenido de la publicación" required></textarea>
      <input type="hidden" name="categoria" value="psicologia">
      <button type="submit">Publicar</button>
    </form>
  </div>

  <div class="container">
    <h2 class="contenido-titulo">Publicaciones de psicologia</h2>
    <?php include 'mostrar_psicologia.php'; ?>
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

  <footer>
    <p>&copy; 2024 FELIX DE BEDOUT MORENO. Todos los derechos reservados.</p>
  </footer>
</body>
</html>