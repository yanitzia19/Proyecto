function login(){
    let usuario =
document.getElementById("usuario").value
;
    let contrasena =
document.getElementById("contrasena").va
lue;

    if(usuario === "admin" && contrasena === "1234"){
        window.location.href = 
"menu.html";
    } else {
        alert("Usuario o contraseña incorrectos");
    }
}
