<?php
session_start();
if (empty($_SESSION["usuario"])) {
  header("Location: login.php");
  exit;
}
$usuario = $_SESSION["usuario"];
$conexion = new mysqli("localhost", "root", "", "usuarios_felix");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}
$stmt = $conexion->prepare("SELECT foto_perfil, imagen_portada FROM usuarios WHERE nombre = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$datos = $resultado->fetch_assoc();
$stmt->close();
$fotoPerfil = $datos["foto_perfil"] ?? "./img/imagen perfil.png";
$imagenPortada = $datos["imagen_portada"] ?? "./img/imagen portada.jpg";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <link rel="shortcut icon" href="./img/icono felix.png" type="image/x-icon">
  <link rel="stylesheet" href="./style/style_3_user.css">
  <title>Panel del Estudiante</title>
</head>
<body>

<header class="topbar">
  <h1>Panel del Estudiante</h1>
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

    <div class="schedule">
      <h2>Horario</h2>
      <table>
        <!-- Tu tabla de horario sin cambios -->
         <tr>
                <th>Día</th>
                <th>Hora 1</th>
                <th>hora 2</th>
                <th>hora 3</th>
                <th>Descanso</th>
                <th>hora 4</th>
                <th>hora 5</th>
                <th>hora 6</th>
            </tr>
            <tr>
                <td>Lunes</td>
                <td>Artistica</td>
                <td>Plan Lector</td>
                <td>Matemáticas</td>
                <td>Descanso</td>
                <td>Ingles</td>
                <td>Biologia</td>
                <td>Etica</td>
            </tr>
            <tr>
                <td>Martes</td>
                <td>Matemáticas</td>
                <td>Matemáticas</td>
                <td>Sociales</td>
                <td>Descanso</td>
                <td>Religion</td>
                <td>Economia</td>
                <td>Economia</td>
            </tr>
            <tr>
                <td>Miercoles</td>
                <td>Quimica</td>
                <td>Quimica</td>
                <td>Ingles</td>
                <td>Descanso</td>
                <td>Ingles</td>
                <td>Matemáticas</td>
                <td>Matemáticas</td>
            </tr>
            <tr>
                <td>Jueves</td>
                <td>Edu Fisica</td>
                <td>Filosofia</td>
                <td>Filosofia</td>
                <td>Descanso</td>
                <td>Fisica</td>
                <td>Español</td>
                <td>Español</td>
            </tr>
            <tr>
                <td>Viernes</td>
                <td>Tecnologia</td>
                <td>Tecnologia</td>
                <td>Fisica</td>
                <td>Descanso</td>
                <td>Fisica</td>
                <td>Español</td>
                <td>Español</td>
            </tr>
            
            <!-- Agrega más filas según sea necesario -->
      </table>
    </div>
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