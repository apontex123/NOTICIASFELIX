<?php
session_start();
session_destroy();
header("Location: index.html");
exit();
?>
<?php
include './conexion.php';
?>