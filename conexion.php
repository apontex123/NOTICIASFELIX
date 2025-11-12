<?php
$servidor = "localhost"; // Servidor local en XAMPP
$usuario = "root"; // Usuario por defecto en XAMPP
$password = ""; // XAMPP no tiene contraseña por defecto
$baseDatos = "usuarios_felix"; // Nombre de la base de datos que creaste

$conexion = new mysqli($servidor, $usuario, $password, $baseDatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}
?>