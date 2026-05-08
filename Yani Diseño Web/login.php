<?php
include("conexion.php");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM Usuario WHERE
Username = ? AND Password = ?";
$params = array($username,
$password);

$stmt = sqlsrv_query($conn, $sql,
$params);

if ($row =
sqlsrv_fetch_array($stmt)) {
    header("Location:
    registro.html");
} else {
    echo "Usuario o contraseña
incorrectos";
}
?>