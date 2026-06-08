function registrar() {

    let nombre = document.getElementById("nombre");
    let correo = document.getElementById("correo");
    let edad = document.getElementById("edad");

    let valido = true;

    limpiarErrores();

    // VALIDAR NOMBRE
    if (nombre.value.trim() === "") {
        mostrarError(nombre, "errorNombre", "El nombre es obligatorio");
        valido = false;
    }

    // VALIDAR CORREO
    let regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (correo.value.trim() === "") {
        mostrarError(correo, "errorCorreo", "El correo es obligatorio");
        valido = false;
    } else if (!regexCorreo.test(correo.value)) {
        mostrarError(correo, "errorCorreo", "Correo inválido");
        valido = false;
    }

    // VALIDAR EDAD
    if (edad.value.trim() === "") {
        mostrarError(edad, "errorEdad", "La edad es obligatoria");
        valido = false;
    } else if (isNaN(edad.value)) {
        mostrarError(edad, "errorEdad", "Solo números en la edad");
        valido = false;
    }

    // SI HAY ERRORES
    if (!valido) {
        mostrarMensaje("⚠️ Corrige los errores del formulario", "error");
        return;
    }

    // CREAR USUARIO
    let usuario = {
        nombre: nombre.value,
        correo: correo.value,
        edad: edad.value
    };

    let usuarios = JSON.parse(localStorage.getItem("usuarios")) || [];
    usuarios.push(usuario);

    localStorage.setItem("usuarios", JSON.stringify(usuarios));

    mostrarMensaje("✅ Usuario registrado correctamente", "exito");

    limpiar();
}


// 🔥 TOAST
function mostrarMensaje(texto, tipo) {

    let mensaje = document.getElementById("mensaje");

    if (!mensaje) {
        console.error("No existe #mensaje");
        return;
    }

    mensaje.innerHTML = texto;
    mensaje.className = "mensaje " + tipo;

    mensaje.classList.remove("show");

    setTimeout(() => {
        mensaje.classList.add("show");
    }, 50);

    setTimeout(() => {
        mensaje.classList.remove("show");
    }, 3000);
}


// ERRORES
function mostrarError(input, idError, texto) {
    let error = document.getElementById(idError);
    error.style.display = "block";
    error.innerHTML = texto;
    input.classList.add("input-error");
}


// LIMPIAR ERRORES
function limpiarErrores() {
    document.querySelectorAll(".error-text").forEach(e => e.style.display = "none");
    document.querySelectorAll("input").forEach(i => i.classList.remove("input-error"));
}


// LIMPIAR CAMPOS
function limpiar() {
    document.getElementById("nombre").value = "";
    document.getElementById("correo").value = "";
    document.getElementById("edad").value = "";
    limpiarErrores();
}


// IR A USUARIOS
function verUsuarios() {
    window.location.href = "usuarios.html";
}