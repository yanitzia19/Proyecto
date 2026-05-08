if ($tipo == 1) { // Docente
    if (strtolower($motivo) != "clase")
{
    die("Un docente solo puede 
registrar motivo: Clase");
   }
}
if ($tipo ==2) { //Administrativo
    if (strtolower($motivo) !=
    "tramite") {
        die("Un Administrativo solo 
puede registrar motivo: Trámite");
    }
}