<?php
session_start();

// 🔒 Verificar sesión de administrador
if (empty($_SESSION["usuario"]) || $_SESSION["rol"] !== "administrador") {
    header("Location: login.php");
    exit;
}

// 🐞 Mostrar errores para depurar
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔗 Conexión a la base de datos local (XAMPP)
$conexion = new mysqli("localhost", "root", "", "publicar_felix");

// Verificar conexión
if ($conexion->connect_error) {
    die("❌ Error en la conexión: " . $conexion->connect_error);
}

// 📌 Obtener ID de la publicación
if (!isset($_GET["id"])) {
    die("❌ No se especificó una publicación para editar.");
}

$id = intval($_GET["id"]);

// 📋 Obtener datos actuales
$stmt = $conexion->prepare("SELECT * FROM publicaciones WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("❌ No se encontró la publicación.");
}

$publicacion = $resultado->fetch_assoc();
$stmt->close();

// 💾 Si se envió el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST["titulo"];
    $contenido = $_POST["contenido"];
    $imagenActual = $publicacion["imagen"];
    $nuevaImagen = $imagenActual;

    // 📸 Manejar nueva imagen (si se subió)
    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
        $directorio = "uploads/";
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $nombreArchivo = time() . "_" . basename($_FILES["imagen"]["name"]);
        $rutaDestino = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
            $nuevaImagen = $rutaDestino;
        } else {
            echo "<p style='color:red;'>❌ Error al subir la imagen.</p>";
        }
    }

    // Actualizar publicación
    $stmt = $conexion->prepare("UPDATE publicaciones SET titulo = ?, contenido = ?, imagen = ? WHERE id = ?");
    $stmt->bind_param("sssi", $titulo, $contenido, $nuevaImagen, $id);

    if ($stmt->execute()) {
        header("Location: panel_publicaciones.php");
        exit;
    } else {
        echo "❌ Error al actualizar: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar publicación</title>
    <link rel="stylesheet" href="./style/style_9_editar.css">
</head>
<body>
    <div class="editar-container">
        <h2>Editar publicación</h2>

        <form method="POST" enctype="multipart/form-data" class="editar-form">
            <label for="titulo">Título:</label>
            <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($publicacion['titulo']); ?>" required>

            <label>Imagen actual:</label>
            <?php if (!empty($publicacion['imagen']) && file_exists($publicacion['imagen'])): ?>
                <img src="<?php echo htmlspecialchars($publicacion['imagen']); ?>" alt="Imagen actual" class="imagen-actual">
            <?php else: ?>
                <p>No hay imagen disponible.</p>
            <?php endif; ?>

            <label for="imagen">Cambiar imagen:</label>
            <input type="file" name="imagen" id="imagen" accept="image/*">

            <label for="contenido">Contenido:</label>
            <textarea name="contenido" id="contenido" rows="6" required><?php echo htmlspecialchars($publicacion['contenido']); ?></textarea>

            <button type="submit" class="btn-guardar">💾 Guardar cambios</button>
            <a href="panel_publicaciones.php" class="btn-cancelar">↩️ Cancelar</a>
        </form>
    </div>
</body>
</html>
