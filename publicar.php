<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

$conexion = new mysqli("localhost", "root", "", "publicar_felix");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = isset($_POST["titulo"]) ? $conexion->real_escape_string($_POST["titulo"]) : "";
    $contenido = isset($_POST["contenido"]) ? $conexion->real_escape_string($_POST["contenido"]) : "";
    $categoria = isset($_POST["categoria"]) ? $conexion->real_escape_string($_POST["categoria"]) : "sin_categoria";
    $usuario = $_SESSION["usuario"];

    // Obtener el ID del usuario desde usuarios_felix
    $buscarUsuario = new mysqli("localhost", "root", "", "usuarios_felix");
    $stmt = $buscarUsuario->prepare("SELECT id FROM usuarios WHERE nombre = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $id_usuario = $resultado->fetch_assoc()["id"];
    $stmt->close();

    $carpeta = "uploads/";
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $imagen = $carpeta . basename($_FILES["imagen"]["name"]);
    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $imagen)) {
        $sql = "INSERT INTO publicaciones (id_usuario, categoria, titulo, imagen, contenido)
                VALUES ('$id_usuario', '$categoria', '$titulo', '$imagen', '$contenido')";
        if ($conexion->query($sql) === TRUE) {
            // Redirige automáticamente a la página que envió el formulario
            header("Location: " . $_SERVER["HTTP_REFERER"]);
            exit;
        } else {
            echo "<p style='color:red; text-align:center;'>Error: " . $conexion->error . "</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Error al subir la imagen.</p>";
    }

    $conexion->close();
}
?>