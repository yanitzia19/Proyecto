<?php
include("conexion.php");

$sql = "SELECT
            p.Nombre,
            p.Cedula_Carnet,
            p.NombreTipo,
            r.Fecha,
            r.Hora,
            r.Motivo
        FROM RegistroAcceso r
        INNER JOIN Persona p ON
r.IdPersona = p.IdPersona
        INNER JOIN TipoPersona t ON
p.IdTipo = t.IdTipo
         ORDER BY r.Fecha DESC, r.Hora
DESC";

$stmt = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes</title>
    <link rel="stylesheet"
href="estilos.css">
</head>
<body>

<div class="container" style="width:
90%;">
    <h2>Reporte de Accesos</h2>

    <table border="1" width"100%"
cellpadding="10">
        <tr>
            <th>Nombre</th>
            <th>Cédula</th>
            <th>Tipo</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Motivo</th>
        </tr>

        <?php while($row =
sqlsrv_fetch_array($stmt)) { ?>
        <tr>
            <td><?php echo
$row['Nombre']; ?></td>
             <td><?php echo
$row['Cedula_Carnet']; ?></td>
            <td><?php echo
$row['NombreTipo']; ?></td>
            <td><?php echo
$row['Fecha']->format('Y-m-d'); ?></td>
            <td><?php echo
$row['Hora']->format('H:i:s'); ?></td>
            <td><?php echo
$row['Motivo']; ?></td>
        </tr>
        <?php } ?>

</table>

</div>

</body>
</html>

