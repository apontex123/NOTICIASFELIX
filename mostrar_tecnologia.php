<?php
$conexion = new mysqli("localhost", "root", "", "publicar_felix");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$categoria = "tecnologia";

// Consulta con JOIN para obtener nombre y foto del autor
$sql = "SELECT p.*, u.nombre AS autor, u.foto_perfil 
        FROM publicaciones p 
        JOIN usuarios_felix.usuarios u ON p.id_usuario = u.id 
        WHERE p.categoria = '$categoria' 
        ORDER BY p.fecha_publicacion DESC";

$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $foto = !empty($fila["foto_perfil"]) ? $fila["foto_perfil"] : "./img/imagen perfil.png";

        echo "<div style='margin-bottom:20px;'>";

        // Autor y foto de perfil
        echo "<div style='display:flex; align-items:center; margin-bottom:10px;'>";
        echo "<img src='" . htmlspecialchars($foto) . "' style='width:40px; height:40px; border-radius:50%; object-fit:cover; margin-right:10px; border:2px solid #ccc;'>";
        echo "<span style='font-weight:bold; color:#333;'>" . htmlspecialchars($fila["autor"]) . "</span>";
        echo "</div>";

        // Contenido de la publicación
        echo "<h3>" . htmlspecialchars($fila["titulo"]) . "</h3>";
        echo "<img src='" . htmlspecialchars($fila["imagen"]) . "' style='max-width:100%; height:auto;'><br>";
        echo "<p>" . nl2br(htmlspecialchars($fila["contenido"])) . "</p>";
        echo "<small>Publicado el " . $fila["fecha_publicacion"] . "</small><br><br>";

        // Botones de reacción
        echo "<button onclick=\"reaccionar('like', {$fila['id']})\" style='margin-right:10px;'>
                👍 Me gusta ({$fila['likes']})
              </button>";

        echo "<button onclick=\"reaccionar('dislike', {$fila['id']})\">
                👎 No me gusta ({$fila['dislikes']})
              </button>";

        echo "</div><hr>";
    }
} else {
    echo "<p>No hay publicaciones aún.</p>";
}

$conexion->close();
?>