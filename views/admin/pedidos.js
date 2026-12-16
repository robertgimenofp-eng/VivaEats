
// ==========================================
// VARIABLES GLOBALES
// ==========================================

let pedidoActualId = null;

let productosDisponibles = [];
let ofertasDisponibles = [];

const tablaPedidos = document.getElementById("pedidos");
const contenedorDetalles = document.getElementById("detallesPedido");
const tablaLineasPedido = document.getElementById("lineasPedido");
const botonCerrarDetalles = document.getElementById("cerrarDetalles");

const selectorTipo = document.getElementById("tipoArticulo");
const selectorArticulo = document.getElementById("articuloSeleccionado");
const inputCantidad = document.getElementById("cantidadArticulo");
const botonAgregarArticulo = document.getElementById("agregarArticulo");

const urlAPI = "http://localhost:8000/index.php?controller=pedido&action=api";

//Variables para filtrar pedidos
let pedidosDisponibles = [];

const filtrarEstado = document.getElementById("filtrarEstado");

const gestorFiltrosPedidos = new FilterManager([]);

// ==========================================
// CARGAR PEDIDOS
// ==========================================

function cargarPedidos() {

    fetch(urlAPI)
        .then(respuesta => respuesta.json())
        .then(pedidos => {

            if (pedidos.error) {
                alert(pedidos.error);
                return;
            }

            // Guardamos todos los pedidos recibidos
            pedidosDisponibles = pedidos;

            // Aplicamos el filtro seleccionado
            aplicarFiltroPedidos();

        })
        .catch(error => {
            console.error(error);
            alert("Error al cargar los pedidos");
        });
}


// ==========================================
// FILTRAR PEDIDOS POR ESTADO
// ==========================================

function aplicarFiltroPedidos() {

    // Actualizamos los datos de FilterManager
    gestorFiltrosPedidos.actualizarDatos(pedidosDisponibles);

    let resultado = gestorFiltrosPedidos.datos;

    // Si se ha seleccionado un estado, filtramos
    if (filtrarEstado.value !== "") {

        resultado = gestorFiltrosPedidos.filtrar(
            pedido => pedido.estado === filtrarEstado.value
        );

    }

    mostrarPedidos(resultado);
}


// ==========================================
// MOSTRAR PEDIDOS EN LA TABLA
// ==========================================

function mostrarPedidos(listaPedidos) {

    tablaPedidos.innerHTML = "";

    listaPedidos.forEach(p => {

        const tr = document.createElement("tr");

        tr.dataset.id = p.id;

        // ID
        const tdId = document.createElement("td");
        tdId.textContent = p.id;
        tr.appendChild(tdId);

        // Usuario
        const tdUsuario = document.createElement("td");
        tdUsuario.textContent = p.nombre_usuario;
        tr.appendChild(tdUsuario);

        // Email
        const tdEmail = document.createElement("td");
        tdEmail.textContent = p.email_usuario;
        tr.appendChild(tdEmail);

        // Fecha
        const tdFecha = document.createElement("td");
        tdFecha.textContent = p.fecha_pedido;
        tr.appendChild(tdFecha);

        // Estado
        const tdEstado = document.createElement("td");

        // Creamos un select para cambiar el estado del pedido
        const selectEstado = document.createElement("select");
        selectEstado.classList.add("selectEstadoPedido");
        selectEstado.dataset.id = p.id;
        selectEstado.dataset.estadoAnterior = p.estado;

        const estados = [
            "pendiente",
            "confirmado",
            "preparando",
            "enviado",
            "entregado",
            "cancelado"
        ];
        // por cada estado, creamos una opción en el select
        estados.forEach(estado => {

            const opcion = document.createElement("option");

            opcion.value = estado;
            opcion.textContent =
                estado.charAt(0).toUpperCase() + estado.slice(1); // Mayuscula primera letra

            if (estado === p.estado) {
                opcion.selected = true;
            }

            selectEstado.appendChild(opcion);

        });

        tdEstado.appendChild(selectEstado);
        tr.appendChild(tdEstado);

        // Subtotal
        const tdSubtotal = document.createElement("td");
        tdSubtotal.textContent =
            Number(p.subtotal).toFixed(2) + " €"; // Formateamos a 2 decimales
        tr.appendChild(tdSubtotal);

        // Descuento
        const tdDescuento = document.createElement("td");
        tdDescuento.textContent =
            Number(p.descuento).toFixed(2) + " €"; // Formateamos a 2 decimales
        tr.appendChild(tdDescuento);

        // Total
        const tdTotal = document.createElement("td");
        tdTotal.textContent =
            Number(p.total).toFixed(2) + " €"; // Formateamos a 2 decimales
        tr.appendChild(tdTotal);

        // Estado del pago
        const tdEstadoPago = document.createElement("td");
        tdEstadoPago.textContent = p.estado_pago;
        tr.appendChild(tdEstadoPago);

        // Botón detalles
        const botonDetalles = document.createElement("button");

        botonDetalles.textContent = "Ver detalles";
        botonDetalles.dataset.id = p.id;
        botonDetalles.dataset.action = "detalles";

        const tdAcciones = document.createElement("td");
        tdAcciones.appendChild(botonDetalles);

        tr.appendChild(tdAcciones);

        tablaPedidos.appendChild(tr);

    });

}


// ==========================================
// EVENTO DEL FILTRO
// ==========================================

filtrarEstado.addEventListener("change", () => {
    aplicarFiltroPedidos();
});



// ==========================================
// MOSTRAR DETALLES DE UN PEDIDO
// ==========================================

function cargarDetallesPedido(id) {

    pedidoActualId = id;

    fetch(urlAPI + "&id=" + id)
        .then(respuesta => respuesta.json())
        .then(detalles => {

            if (detalles.error) {
                alert(detalles.error);
                return;
            }

            tablaLineasPedido.innerHTML = "";

            detalles.forEach(detalle => {

                const tr = document.createElement("tr");

                // Nombre
                const tdNombre = document.createElement("td");
                tdNombre.textContent = detalle.nombre_producto;

                // Precio
                const tdPrecio = document.createElement("td");
                tdPrecio.textContent =
                    Number(detalle.precio_unitario).toFixed(2) + " €";

                // Cantidad
                const tdCantidad = document.createElement("td");
                tdCantidad.textContent = detalle.cantidad;

                // Subtotal
                const tdSubtotal = document.createElement("td");
                tdSubtotal.textContent =
                    Number(detalle.subtotal).toFixed(2) + " €";

                // Acciones
                const tdAcciones = document.createElement("td");

                const botonEliminar = document.createElement("button");
                botonEliminar.textContent = "Eliminar";
                botonEliminar.dataset.detalleId = detalle.id;
                botonEliminar.dataset.action = "eliminar";

                tdAcciones.appendChild(botonEliminar);

                tr.appendChild(tdNombre);
                tr.appendChild(tdPrecio);
                tr.appendChild(tdCantidad);
                tr.appendChild(tdSubtotal);
                tr.appendChild(tdAcciones);

                tablaLineasPedido.appendChild(tr);

            });

            contenedorDetalles.hidden = false;

        })
        .catch(error => {
            console.error(error);
            alert("No se pudieron cargar los detalles del pedido");
        });
}


// ==========================================
// CLICS EN LA TABLA DE PEDIDOS
// ==========================================

tablaPedidos.addEventListener("click", e => {

    const boton = e.target.closest("button");

    if (!boton) {
        return;
    }

    if (boton.dataset.action === "detalles") {
        cargarDetallesPedido(boton.dataset.id); // carga el pedido seleccionado
    }

});


// ==========================================
// CERRAR DETALLES
// ==========================================

botonCerrarDetalles.addEventListener("click", () => {

    contenedorDetalles.hidden = true;
    pedidoActualId = null;

});


// ==========================================
// MODIFICAR ESTADO DEL PEDIDO
// ==========================================

tablaPedidos.addEventListener("change", e => { 

    if (!e.target.classList.contains("selectEstadoPedido")) {
        return;
    }

    const select = e.target;

    const id = select.dataset.id;
    const estadoAnterior = select.dataset.estadoAnterior;

    fetch(urlAPI, {
        method: "PUT",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id: id,
            estado: select.value 
        })
    })
    .then(respuesta => respuesta.json())
    .then(datos => {

        if (datos.error) {

            select.value = estadoAnterior;
            alert(datos.error);
            return;
        }

        select.dataset.estadoAnterior = select.value; // Actualizamos el estado anterior al nuevo

        alert("Estado actualizado correctamente");

    })
    .catch(error => {

        console.error(error);

        select.value = estadoAnterior;

        alert("Error al actualizar el estado");

    });

});


// ==========================================
// ELIMINAR ARTÍCULOS DE UN PEDIDO
// ==========================================

tablaLineasPedido.addEventListener("click", e => {

    const boton = e.target.closest("button"); // Botón de eliminar creado en la tabla de detalles

    if (!boton || boton.dataset.action !== "eliminar") {
        return;
    }

    const detalleId = boton.dataset.detalleId; // ID del detalle a eliminar

    if (!confirm("¿Quieres eliminar este artículo del pedido?")) {
        return;
    }

    fetch(urlAPI, {
        method: "DELETE",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            detalle_id: detalleId,
            pedido_id: pedidoActualId
        })
    })
    .then(respuesta => respuesta.json())
    .then(datos => {

        if (datos.error) {
            alert(datos.error);
            return;
        }

        // Actualizar la tabla principal
        cargarPedidos();

        // Actualizar los detalles
        cargarDetallesPedido(pedidoActualId);

    })
    .catch(error => {

        console.error(error);
        alert("Error al eliminar el artículo");

    });

});


// ==========================================
// CARGAR PRODUCTOS Y OFERTAS DISPONIBLES PARA AÑADIR A UN PEDIDO
// ==========================================

// Productos
fetch("http://localhost:8000/index.php?controller=producto&action=api")
    .then(respuesta => respuesta.json())
    .then(productos => {

        if (productos.error) {
            console.error(productos.error);
            return;
        }

        productosDisponibles = productos;

        cargarArticulosDisponibles();

    })
    .catch(error => console.error("Error al cargar productos:", error));


// Ofertas
fetch("http://localhost:8000/index.php?controller=oferta&action=api")
    .then(respuesta => respuesta.json())
    .then(ofertas => {

        if (ofertas.error) {
            console.error(ofertas.error);
            return;
        }

        // Solo permitimos añadir ofertas de tipo combo
        ofertasDisponibles = ofertas.filter(
            oferta => oferta.tipo === "combo"
        );

        cargarArticulosDisponibles();

    })
    .catch(error => console.error("Error al cargar ofertas:", error));


// ==========================================
// RELLENAR SELECTOR DE ARTÍCULOS
// ==========================================

function cargarArticulosDisponibles() {

    const tipo = selectorTipo.value;

    selectorArticulo.innerHTML =
        '<option value="">Selecciona un artículo</option>';

    let articulos = [];

    if (tipo === "producto") {
        articulos = productosDisponibles;
    } else {
        articulos = ofertasDisponibles;
    }

    articulos.forEach(articulo => {

        const opcion = document.createElement("option");

        opcion.value = articulo.id;
        opcion.textContent = articulo.nombre;

        selectorArticulo.appendChild(opcion);

    });

}


// Cambiar entre productos y ofertas
selectorTipo.addEventListener("change", () => {
    cargarArticulosDisponibles();
});


// ==========================================
// AÑADIR ARTÍCULOS A UN PEDIDO
// ==========================================

botonAgregarArticulo.addEventListener("click", () => {

    const tipo = selectorTipo.value;
    const id = selectorArticulo.value;
    const cantidad = Number(inputCantidad.value);

    if (!pedidoActualId) {
        alert("No hay ningún pedido seleccionado");
        return;
    }

    if (!id) {
        alert("Selecciona un artículo");
        return;
    }

    if (!Number.isInteger(cantidad) || cantidad <= 0) {
        alert("Introduce una cantidad válida");
        return;
    }

    fetch(urlAPI, {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            pedido_id: pedidoActualId,
            tipo: tipo,
            id: id,
            cantidad: cantidad
        })
    })
    .then(respuesta => respuesta.json())
    .then(datos => {

        if (datos.error) {
            alert(datos.error);
            return;
        }

        alert(datos.mensaje);

        // Limpiar cantidad
        inputCantidad.value = 1;

        // Actualizar tabla de pedidos
        cargarPedidos();

        // Actualizar detalles del pedido
        cargarDetallesPedido(pedidoActualId);

    })
    .catch(error => {

        console.error(error);
        alert("Error al añadir el artículo");

    });

});


// ==========================================
// CARGA INICIAL
// ==========================================

cargarPedidos();
