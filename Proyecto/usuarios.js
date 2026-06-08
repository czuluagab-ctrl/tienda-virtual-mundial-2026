let usuarios = JSON.parse(localStorage.getItem("usuarios")) || [];
let contenedor = document.getElementById("listaUsuarios");

let indexEditar = null;


// MOSTRAR USUARIOS
function mostrarUsuarios() {
    contenedor.innerHTML = "";

    if (usuarios.length === 0) {
        contenedor.innerHTML = "No hay usuarios registrados";
        return;
    }

    usuarios.forEach((u, i) => {
        contenedor.innerHTML +=
            "<p><strong>Usuario " + (i+1) + "</strong><br>" +
            "Nombre: " + u.nombre + "<br>" +
            "Correo: " + u.correo + "<br>" +
            "Edad: " + u.edad + "<br>" +

            // 🔥 BOTONES
            "<button onclick='editar(" + i + ")'>Editar</button> " +
            "<button onclick='eliminar(" + i + ")'>Eliminar</button>" +

            "</p><hr>";
    });
}


// EDITAR
function editar(index) {
    let usuario = usuarios[index];

    document.getElementById("editNombre").value = usuario.nombre;
    document.getElementById("editCorreo").value = usuario.correo;
    document.getElementById("editEdad").value = usuario.edad;

    indexEditar = index;
}


// 🔥 ELIMINAR USUARIO
function eliminar(index) {

    // Eliminar usuario de la lista
    usuarios.splice(index, 1);

    // Guardar cambios
    localStorage.setItem("usuarios", JSON.stringify(usuarios));

    mostrarMensaje("🗑 Usuario eliminado correctamente", "error");

    mostrarUsuarios();
}


// GUARDAR CAMBIOS
function guardarCambios() {

    let nombre = document.getElementById("editNombre");
    let correo = document.getElementById("editCorreo");
    let edad = document.getElementById("editEdad");

    let valido = true;

    limpiarErrores();

    if (nombre.value.trim() === "") {
        mostrarError(nombre, "errorEditNombre", "El nombre es obligatorio");
        valido = false;
    }

    let regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (correo.value.trim() === "") {
        mostrarError(correo, "errorEditCorreo", "El correo es obligatorio");
        valido = false;
    } else if (!regexCorreo.test(correo.value)) {
        mostrarError(correo, "errorEditCorreo", "Correo inválido");
        valido = false;
    }

    if (edad.value.trim() === "") {
        mostrarError(edad, "errorEditEdad", "La edad es obligatoria");
        valido = false;
    } else if (isNaN(edad.value)) {
        mostrarError(edad, "errorEditEdad", "Solo números en la edad");
        valido = false;
    }

    if (!valido) return;

    if (indexEditar === null) {
        mostrarMensaje("⚠️ Selecciona un usuario para editar", "error");
        return;
    }

    usuarios[indexEditar] = {
        nombre: nombre.value,
        correo: correo.value,
        edad: edad.value
    };

    localStorage.setItem("usuarios", JSON.stringify(usuarios));

    mostrarMensaje("✅ Usuario actualizado correctamente", "exito");

    limpiarInputs();
    mostrarUsuarios();
}


// 🔥 TOAST
function mostrarMensaje(texto, tipo) {

    let mensaje = document.getElementById("mensaje");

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


// LIMPIAR INPUTS
function limpiarInputs() {
    document.getElementById("editNombre").value = "";
    document.getElementById("editCorreo").value = "";
    document.getElementById("editEdad").value = "";
    indexEditar = null;
}


// VOLVER
function volver() {
    window.location.href = "index.html";
}


// INICIAR
mostrarUsuarios();