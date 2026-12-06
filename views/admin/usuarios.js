fetch("http://localhost:8000/index.php?controller=usuario&action=api")
    .then(respuesta => respuesta.json())
    .then(r => {
        console.log(r);

        this.usuarios = r;

        const tablaUsuarios = document.getElementById("usuarios");
        tablaUsuarios.innerHTML = "";

        this.usuarios.forEach(u => {
            const tr = document.createElement("tr");

            const td1 = document.createElement("td");
            td1.textContent = u.id;
            tr.appendChild(td1);

            const td2 = document.createElement("td");
            td2.textContent = u.nombre;
            tr.appendChild(td2);

            const td3 = document.createElement("td");
            td3.textContent = u.email;
            tr.appendChild(td3);

            const td4 = document.createElement("td");
            td4.textContent = u.telefono || "";
            tr.appendChild(td4);

            const td5 = document.createElement("td");
            td5.textContent = u.direccion || "";
            tr.appendChild(td5);

            const td6 = document.createElement("td");
            td6.textContent = u.fecha_nacimiento && u.fecha_nacimiento !== "0000-00-00" ? u.fecha_nacimiento.substring(0, 10) : "";
            tr.appendChild(td6);

            const td7 = document.createElement("td");
            td7.textContent = u.rol;
            tr.appendChild(td7);

            // Botón modificar
            const botonModificar = document.createElement("button");
            botonModificar.textContent = "Modificar";
            botonModificar.dataset.id = u.id;
            botonModificar.dataset.action = "modificar";

            // Botón eliminar
            const botonEliminar = document.createElement("button");
            botonEliminar.textContent = "Eliminar";
            botonEliminar.dataset.id = u.id;
            botonEliminar.dataset.action = "eliminar";

            const tdAcciones = document.createElement("td");
            tdAcciones.appendChild(botonModificar);
            tdAcciones.appendChild(botonEliminar);

            tr.appendChild(tdAcciones);

            tablaUsuarios.appendChild(tr);
        });
    })
    .catch(error => {
        console.error("Error al obtener los usuarios:", error);
    });

const tablaUsuarios = document.getElementById("usuarios");

tablaUsuarios.addEventListener("click", (e) => {
    const boton = e.target.closest("button");

    if (!boton) return;

    const id = boton.dataset.id;
    const accion = boton.dataset.action;

    if (accion === "modificar") {
        fetch("http://localhost:8000/index.php?controller=usuario&action=api")
            .then(respuesta => respuesta.json())
            .then(usuarios => {
                const usuario = usuarios.find(u => u.id == id);

                if (!usuario) {
                    alert("No se ha encontrado el usuario");
                    return;
                }

                formularioUsuario.nombre.value = usuario.nombre;
                formularioUsuario.email.value = usuario.email;
                formularioUsuario.password.value = "";

                formularioUsuario.telefono.value = usuario.telefono || "";
                formularioUsuario.direccion.value = usuario.direccion || "";
                formularioUsuario.fecha_nacimiento.value = usuario.fecha_nacimiento && usuario.fecha_nacimiento !== "0000-00-00" ? usuario.fecha_nacimiento.substring(0, 10) : "";
                formularioUsuario.rol.value = usuario.rol;

                formularioUsuario.dataset.id = usuario.id;
                formularioUsuario.querySelector("h3").textContent = "Modificar usuario";
                formularioUsuario.hidden = false;
            });
    }
    // AÑADIR ESTE BLOQUE:
    if (accion === "eliminar") {
        const confirmar = confirm("¿Seguro que quieres eliminar este usuario?");

        if (!confirmar) return;

        fetch("http://localhost:8000/index.php?controller=usuario&action=api", {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ id: id })
        })
        .then(respuesta => respuesta.json())
        .then(resultado => {
            if (resultado.error) {
                alert(resultado.error);
                return;
            }

            alert(resultado.mensaje);

            // Eliminar la fila de la tabla sin recargar
            boton.closest("tr").remove();
        })
        .catch(error => {
            console.error("Error al eliminar usuario:", error);
            alert("Error al eliminar el usuario");
        });
    }
});


const botonCrearUsuario = document.getElementById("crearUsuario");
const formularioUsuario = document.getElementById("formularioUsuario");
const botonCancelarUsuario = document.getElementById("cancelarUsuario");

// Mostrar formulario
botonCrearUsuario.addEventListener("click", () => {
    formularioUsuario.reset();
    delete formularioUsuario.dataset.id;

    formularioUsuario.querySelector("h3").textContent = "Nuevo usuario";
    formularioUsuario.hidden = false;
});

// Cancelar creación
botonCancelarUsuario.addEventListener("click", () => {
    formularioUsuario.reset();
    formularioUsuario.hidden = true;
});

// Crear usuario

formularioUsuario.addEventListener("submit", (e) => {
    e.preventDefault();

    const datosUsuario = {
        nombre: formularioUsuario.nombre.value,
        email: formularioUsuario.email.value,
        telefono: formularioUsuario.telefono.value,
        direccion: formularioUsuario.direccion.value,
        fecha_nacimiento: formularioUsuario.fecha_nacimiento.value,
        rol: formularioUsuario.rol.value
    };

    let metodo = "POST";

    if (formularioUsuario.dataset.id) {
        metodo = "PUT";
        datosUsuario.id = formularioUsuario.dataset.id;
        datosUsuario.password = formularioUsuario.password.value;
    } else {
        datosUsuario.password = formularioUsuario.password.value;
    }

    fetch("http://localhost:8000/index.php?controller=usuario&action=api", {
        method: metodo,
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(datosUsuario)
    })
    .then(respuesta => respuesta.json())
    .then(resultado => {
        if (resultado.error) {
            alert(resultado.error);
            return;
        }

        alert(resultado.mensaje);

        formularioUsuario.reset();
        formularioUsuario.hidden = true;
        delete formularioUsuario.dataset.id;

        location.reload();
    })
    .catch(error => {
        console.error("Error al guardar usuario:", error);
        alert("Error al guardar el usuario");
    });
});

