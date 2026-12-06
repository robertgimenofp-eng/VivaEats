
const urlUsuariosAPI = "http://localhost:8000/index.php?controller=usuario&action=api";
const urlPedidosAPI = "http://localhost:8000/index.php?controller=pedido&action=api";

let usuarios = [];

const tablaUsuarios = document.getElementById("usuarios");
const formularioUsuario = document.getElementById("formularioUsuario");
const botonCrearUsuario = document.getElementById("crearUsuario");
const botonCancelarUsuario = document.getElementById("cancelarUsuario");

// Elementos del historial
const historialPedidosUsuario = document.getElementById("historialPedidosUsuario");
const tituloHistorialPedidos = document.getElementById("tituloHistorialPedidos");
const listaHistorialPedidos = document.getElementById("listaHistorialPedidos");
const cerrarHistorialPedidos = document.getElementById("cerrarHistorialPedidos");


// Mostrar usuarios
function cargarUsuarios() {
    fetch(urlUsuariosAPI)
        .then(respuesta => respuesta.json())
        .then(r => {
            console.log(r);

            usuarios = r;
            tablaUsuarios.innerHTML = "";

            usuarios.forEach(u => {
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
                td6.textContent = u.fecha_nacimiento && u.fecha_nacimiento !== "0000-00-00"
                    ? u.fecha_nacimiento.substring(0, 10)
                    : "";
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

                // Botón historial
                const botonHistorial = document.createElement("button");
                botonHistorial.textContent = "Ver pedidos";
                botonHistorial.dataset.id = u.id;
                botonHistorial.dataset.action = "historial";

                const tdAcciones = document.createElement("td");
                tdAcciones.appendChild(botonModificar);
                tdAcciones.appendChild(botonEliminar);
                tdAcciones.appendChild(botonHistorial);

                tr.appendChild(tdAcciones);
                tablaUsuarios.appendChild(tr);
            });
        })
        .catch(error => {
            console.error("Error al obtener los usuarios:", error);
        });
}


// Cargar historial de pedidos
function mostrarHistorialPedidos(usuario) {

    fetch(urlPedidosAPI + "&usuario_id=" + usuario.id)
        .then(respuesta => {
            if (!respuesta.ok) {
                throw new Error("No se pudo obtener el historial");
            }

            return respuesta.json();
        })
        .then(pedidos => {

            tituloHistorialPedidos.textContent = "Pedidos de " + usuario.nombre;
            listaHistorialPedidos.innerHTML = "";

            if (pedidos.length === 0) {
                const fila = document.createElement("tr");
                const celda = document.createElement("td");

                celda.colSpan = 7;
                celda.textContent = "Este usuario todavía no tiene pedidos.";

                fila.appendChild(celda);
                listaHistorialPedidos.appendChild(fila);

            } else {

                pedidos.forEach(pedido => {
                    const fila = document.createElement("tr");

                    fila.innerHTML = `
                        <td>${pedido.id}</td>
                        <td>${pedido.fecha_pedido}</td>
                        <td>${pedido.estado}</td>
                        <td>${Number(pedido.subtotal).toFixed(2)} €</td>
                        <td>${Number(pedido.descuento).toFixed(2)} €</td>
                        <td>${Number(pedido.total).toFixed(2)} €</td>
                        <td>${pedido.estado_pago}</td>
                    `;

                    listaHistorialPedidos.appendChild(fila);
                });
            }

            historialPedidosUsuario.hidden = false;
        })
        .catch(error => {
            console.error("Error al obtener el historial:", error);
            alert("No se ha podido cargar el historial de pedidos");
        });
}


// Eventos de los botones de la tabla
tablaUsuarios.addEventListener("click", (e) => {
    const boton = e.target.closest("button");

    if (!boton) return;

    const id = boton.dataset.id;
    const accion = boton.dataset.action;

    if (accion === "modificar") {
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
        formularioUsuario.fecha_nacimiento.value =
            usuario.fecha_nacimiento && usuario.fecha_nacimiento !== "0000-00-00"
                ? usuario.fecha_nacimiento.substring(0, 10)
                : "";
        formularioUsuario.rol.value = usuario.rol;

        formularioUsuario.dataset.id = usuario.id;
        formularioUsuario.querySelector("h3").textContent = "Modificar usuario";
        formularioUsuario.hidden = false;
    }

    if (accion === "eliminar") {
        const confirmar = confirm("¿Seguro que quieres eliminar este usuario?");

        if (!confirmar) return;

        fetch(urlUsuariosAPI, {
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

            usuarios = usuarios.filter(u => u.id != id);
            boton.closest("tr").remove();
        })
        .catch(error => {
            console.error("Error al eliminar usuario:", error);
            alert("Error al eliminar el usuario");
        });
    }

    if (accion === "historial") {
        const usuario = usuarios.find(u => u.id == id);

        if (usuario) {
            mostrarHistorialPedidos(usuario);
        }
    }
});


// Cerrar historial
cerrarHistorialPedidos.addEventListener("click", () => {
    historialPedidosUsuario.hidden = true;
});


// Mostrar formulario de creación
botonCrearUsuario.addEventListener("click", () => {
    formularioUsuario.reset();
    delete formularioUsuario.dataset.id;

    formularioUsuario.querySelector("h3").textContent = "Nuevo usuario";
    formularioUsuario.hidden = false;
});


// Cancelar formulario
botonCancelarUsuario.addEventListener("click", () => {
    formularioUsuario.reset();
    formularioUsuario.hidden = true;
    delete formularioUsuario.dataset.id;
});


// Crear o modificar usuario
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

    fetch(urlUsuariosAPI, {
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

        // Actualizar la tabla sin recargar la página
        cargarUsuarios();
    })
    .catch(error => {
        console.error("Error al guardar usuario:", error);
        alert("Error al guardar el usuario");
    });
});


// Carga inicial
cargarUsuarios();
