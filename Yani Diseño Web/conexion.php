<?php
$serverName = "localhost"; // o tu
servidor
$connectionOptions = array(
    "Database" => "TuBaseDeDatos",
    "Uid" => "sa",
    "PWD" => "123456"
);

$conn = sqlsrv_connect($serverName,
$connectionOptions);

if (!$conn) {
    die("Error de conexión");
}
?>