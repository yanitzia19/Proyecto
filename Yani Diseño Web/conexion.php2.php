<?php
$conexion = new mysqli("localhost",
"root", "", "FincaDB");

if ($conexion->connect_error) {
    die("Error de conexión: " .
$conexion->connect_error);
}
?>

