<?php
$conexion = new mysqli("localhost", "root", "", "publicar_felix");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$categoria = "arte";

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

        echo "<div class='publicacion'>";

        // Autor y foto de perfil
        echo "<div class='autor-publicacion'>";
        echo "<img src='" . htmlspecialchars($foto) . "' class='foto-autor'>";
        echo "<span class='nombre-autor'>" . htmlspecialchars($fila["autor"]) . "</span>";
        echo "</div>";

        // Contenido de la publicación
        echo "<h3>" . htmlspecialchars($fila["titulo"]) . "</h3>";
        echo "<img src='" . htmlspecialchars($fila["imagen"]) . "' alt='Imagen de la publicación'>";
        echo "<p>" . nl2br(htmlspecialchars($fila["contenido"])) . "</p>";
        echo "<small>Publicado el " . $fila["fecha_publicacion"] . "</small>";

        // Botones de reacción
        echo "<div style='margin-top:15px;'>";
        echo "<button onclick=\"reaccionar('like', {$fila['id']})\">
                👍 Me gusta ({$fila['likes']})
              </button>";
        echo "<button onclick=\"reaccionar('dislike', {$fila['id']})\">
                👎 No me gusta ({$fila['dislikes']})
              </button>";
        echo "</div>";

        echo "</div>";
    }
} else {
    echo "<p>No hay publicaciones aún.</p>";
}

$conexion->close();
?>