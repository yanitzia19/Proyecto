<?php
include("conexion.php");

$nombre = trim ($_POST['nombre']);
$cedula = trim ($_POST['cedula']);
$tipo = trim ($_POST['tipo']);
$motivo = trim ($_POST['motivo']);

//Validaciones
if (empty($nombre) || empty($cedula) ||
empty($tipo) || empty($motivo)) {
    die("Todos los campos son 
obligatorios");
}

if (strlen($nombre) <3) {
    die("El nombre es muy corto");
}

//Validar duplicados
$sqlCheck = SELECT * FROM Persona WHERE
Cedula_Carnet = ?";
$paramsCheck = array($cedula);
$stmtCheck = sqlsrv_query($conn,
$sqlCheck, $paramsCheck);

if (sqlsrv_fetch_array($stmtCheck)) {
    die("Esta persona ya existe");
}


//Validar campos vacíos
if (empty($nombre) || empty($cedula) ||
empty($tipo)) {
    die("Error: campos obligatorios
vacíos");
}

//Validar duplicado de Persona
$sqlValidar = "SELECT * FROM Persona
WHERE Cedula_Carnet = ?";
$paramsValidar = array($cedula);
$stmtValidar = sqlsrv_query($conn,
$sqlValidar, $paramsValidar);

if (sqlsrv_fetch_array($stmtValidar)) {
    echo "Esta persona ya existe";
    exit;
}

// Validaciones
if (empty($nombre) || empty($cedula) ||
empty($tipo)) {
    die("Campos obligatorios vacíos");
}

// Validación lógica
if ($tipo == 1 && $motivo != "clase") {
    die("Error: Docente solo puede
ingresar con motivo Clase");
}
if ($tipo == 2 && $motivo != "trámite")
{
    die("Error: Administrativo solo 
puede ingresar con motivo Trámite");
}

if ($tipo == 3 && $motivo != "clase") {
    die("Error: Otros solo pueden
 ingresar con motivo Visita");
}

// Insertar persona
$sqlPersona = "INSERT INTO Persona
(Nombre, Cedula_Carnet, IdTipo)
VALUES (?, ?, ?)";

$paramsPersona = array($nombre,
$cedula, $tipo);
$stmtPersona = sqlsrv_query($conn,
$sqlPersona, $paramsPersona);

// Obtener ID
$sqlId = "SELECT SCOPE_IDENTITY() AS
IdPersona";
$stmtId = sqlsrv_query($conn,
$sqlId);
$row = sqlsrv_fetch_array($stmtId);
$idPersona = $row['IdPersona'];

// Insertar registro
$sqlRegistro = "INSERT INTO
RegistroAcceso (IdPersona, Fecha,
Hora, Motivo)
VALUES (?, GETDATE(),
GETDATE(), ?)";

$paramsRegistro = array($idPersona,
$motivo);
sqlsrv_query($conn, $sqlRegistro,
$paramsRegistro);

echo "Registro guardado
correctamente";
?>