/*==========================
  LOGIN DEL SISTEMA
========================== */
function login() {
    let usuario =
document.getElementById("usuario").value
.trim();
    let contrasena =
document.getElementById("contrasena").va
lue .trim();

     if (usuario === "" || contrasena === 
"") {
         alert("Debe ingresar usuario y contraseña");
                    return;

          }
          
          if (usuario === "admin" && 
contrasena === "1234") {
        alert("Bienvenido al sistema");
        window.location.href =
"menu.html";
    } else {
        alert("Usuario o contraseña incorrectos");
    }
          

}
/*==========================
  VALIDAR SOLO LETRAS
========================== */
function validarNombre(nombre) {
    let expresion = /
^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
    return expresion = /
}

/*==========================
  VALIDAR CÉDULA
==========================*/
function validarCedula(cedula) {
    if (cedula.length <10) {
        return false;
    }
    return true;
}

/*==========================
  FECHA ACTUAL AUTOMÁTICA
==========================*/
function colocarFechaActual(idCampo) {
    let hoy = new Date();
    let fecha =
hoy.toISOString().split("T")[0];

document.getElementById(idCampo).value =
fecha;
}

/*==========================
  HORA ACTUAL AUTOMÁTICA
==========================*/
function colocarHoraActual(idCampo) {
    let hoy = new Date();
    let hora =
hoy.toTimeString().slice(0,5);

document.getElementById(idCampo).value =
hora;
}

/*==========================
  VALIDACIÓN GENERAL
==========================*/
function validarFormulario(nombre,
cedula) {
    if(nombre === "" || cedula === ""){
        alert("Todos los campos son obligatorios");
                 return false;
    }

    if(!validarNombre(nombre)){
        alert("El nombre solo debe contener letras");
                return false;
    }

    if(!validarCedula(cedula)){
        alert("Número de cédula inválido");
              return false;
    }
    return true;
}

/*==========================
  CARGA AUTOMÁTICA
==========================*/
window.onload = function() {

    let fecha =
document.getElementById("fecha");
    let hora =
document.getElementById("hora");

    if(fecha){
        colocarFechaActual("fecha");
    }

    if(hora){
        colocarHoraActual("hora");
    }
};