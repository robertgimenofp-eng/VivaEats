
const urlProductosAPI = "http://localhost:8000/index.php?controller=producto&action=api";

let productos = [];

const tablaProductos = document.getElementById("productos");
const botonCrear = document.getElementById("crearProducto");
const formularioProducto = document.getElementById("formularioProducto");
const botonCancelar = document.getElementById("cancelarProducto");

// Elementos de filtrado
const buscarProducto = document.getElementById("buscarProducto");
const filtrarCategoria = document.getElementById("filtrarCategoria");
const precioMinimo = document.getElementById("precioMinimo");
const precioMaximo = document.getElementById("precioMaximo");
const ordenProductos = document.getElementById("ordenProductos");
const limpiarFiltrosProductos = document.getElementById("limpiarFiltrosProductos");

// Creamos el gestor de filtros
const gestorFiltrosProductos = new FilterManager([]);


// Mostrar productos en la tabla
function mostrarProductos(listaProductos) {

    tablaProductos.innerHTML = "";

    listaProductos.forEach(p => {

        const tr = document.createElement("tr");

        const td1 = document.createElement("td");
        td1.textContent = p.id;
        tr.appendChild(td1);

        const td2 = document.createElement("td");
        td2.textContent = p.nombre;
        tr.appendChild(td2);

        const td3 = document.createElement("td");
        td3.textContent = p.precio;
        tr.appendChild(td3);

        const td4 = document.createElement("td");
        td4.textContent = p.descripcion;
        tr.appendChild(td4);

        const td5 = document.createElement("td");
        td5.textContent = p.categoria_nombre;
        tr.appendChild(td5);

        // Botón modificar
        const botonModificar = document.createElement("button");
        botonModificar.textContent = "Modificar";
        botonModificar.dataset.id = p.id;
        botonModificar.dataset.action = "modificar";

        // Botón eliminar
        const botonEliminar = document.createElement("button");
        botonEliminar.textContent = "Eliminar";
        botonEliminar.dataset.id = p.id;
        botonEliminar.dataset.action = "eliminar";

        const tdAcciones = document.createElement("td");
        tdAcciones.appendChild(botonModificar);
        tdAcciones.appendChild(botonEliminar);

        tr.appendChild(tdAcciones);
        tablaProductos.appendChild(tr);
    });
}


// Aplicar filtros y ordenación
function aplicarFiltrosProductos() {

    // Empezamos con todos los productos
    let resultado = gestorFiltrosProductos.datos;

    // Buscar por nombre
    resultado = resultado.filter(p =>
        p.nombre.toLowerCase().includes(buscarProducto.value.toLowerCase().trim())
    );

    // Filtrar por categoría
    if (filtrarCategoria.value !== "") {
        resultado = resultado.filter(p =>
            p.categoria_id == filtrarCategoria.value
        );
    }

    // Filtrar por precio mínimo
    if (precioMinimo.value !== "") {
        resultado = resultado.filter(p =>
            Number(p.precio) >= Number(precioMinimo.value)
        );
    }

    // Filtrar por precio máximo
    if (precioMaximo.value !== "") {
        resultado = resultado.filter(p =>
            Number(p.precio) <= Number(precioMaximo.value)
        );
    }

    // Ordenar resultados
    switch (ordenProductos.value) {

        case "nombreAsc":
            resultado = gestorFiltrosProductos.ordenar(
                (a, b) => a.nombre.localeCompare(b.nombre)
            ).filter(p => resultado.some(r => r.id == p.id));
            break;

        case "nombreDesc":
            resultado.sort((a, b) => b.nombre.localeCompare(a.nombre));
            break;

        case "precioAsc":
            resultado.sort((a, b) => Number(a.precio) - Number(b.precio));
            break;

        case "precioDesc":
            resultado.sort((a, b) => Number(b.precio) - Number(a.precio));
            break;
    }

    mostrarProductos(resultado);
}


// Cargar productos desde la API
function cargarProductos() {

    fetch(urlProductosAPI)
        .then(respuesta => respuesta.json())
        .then(r => {

            console.log(r);

            productos = r;

            // Actualizamos los datos del gestor
            gestorFiltrosProductos.actualizarDatos(productos);

            // Mostramos los productos aplicando los filtros actuales
            aplicarFiltrosProductos();
        })
        .catch(error => {
            console.error("Error al obtener los productos:", error);
        });
}


// Mostrar formulario
botonCrear.addEventListener("click", () => {

    formularioProducto.reset();
    delete formularioProducto.dataset.id;

    formularioProducto.querySelector("h3").textContent = "Nuevo producto";
    formularioProducto.hidden = false;
});


// Ocultar formulario
botonCancelar.addEventListener("click", () => {

    formularioProducto.reset();
    formularioProducto.hidden = true;

    delete formularioProducto.dataset.id;
});


// Crear o modificar producto
formularioProducto.addEventListener("submit", (e) => {

    e.preventDefault();

    const datosProducto = {
        nombre: formularioProducto.nombre.value,
        descripcion: formularioProducto.descripcion.value,
        precio: formularioProducto.precio.value,
        categoria_id: formularioProducto.categoria_id.value,
        imagen: formularioProducto.imagen.value
    };

    let metodo = "POST";

    if (formularioProducto.dataset.id) {
        metodo = "PUT";
        datosProducto.id = formularioProducto.dataset.id;
    }

    fetch(urlProductosAPI, {
        method: metodo,
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(datosProducto)
    })
    .then(respuesta => respuesta.json())
    .then(resultado => {

        if (resultado.error) {
            alert(resultado.error);
            return;
        }

        alert(resultado.mensaje);

        formularioProducto.reset();
        formularioProducto.hidden = true;

        delete formularioProducto.dataset.id;

        // Actualizar los productos sin recargar la página
        cargarProductos();
    })
    .catch(error => {
        console.error("Error al guardar el producto:", error);
        alert("Error al guardar el producto");
    });
});


// Eventos de los filtros
buscarProducto.addEventListener("input", aplicarFiltrosProductos);

filtrarCategoria.addEventListener("change", aplicarFiltrosProductos);

precioMinimo.addEventListener("input", aplicarFiltrosProductos);

precioMaximo.addEventListener("input", aplicarFiltrosProductos);

ordenProductos.addEventListener("change", aplicarFiltrosProductos);


// Limpiar filtros
limpiarFiltrosProductos.addEventListener("click", () => {

    buscarProducto.value = "";
    filtrarCategoria.value = "";
    precioMinimo.value = "";
    precioMaximo.value = "";
    ordenProductos.value = "";

    aplicarFiltrosProductos();
});


// Eventos de los botones de la tabla
tablaProductos.addEventListener("click", (e) => {

    const boton = e.target.closest("button");

    if (!boton) return;

    const id = boton.dataset.id;
    const accion = boton.dataset.action;

    // Eliminar producto
    if (accion === "eliminar") {

        if (confirm("¿Seguro que quieres eliminar este producto?")) {

            fetch(urlProductosAPI, {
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

                // Actualizar el array de productos
                productos = productos.filter(p => p.id != id);

                gestorFiltrosProductos.actualizarDatos(productos);

                // Volver a mostrar los productos con los filtros activos
                aplicarFiltrosProductos();
            })
            .catch(error => {
                console.error("Error al eliminar el producto:", error);
                alert("Error al eliminar el producto");
            });
        }
    }

    // Modificar producto
    if (accion === "modificar") {

        // Buscamos el producto en el array cargado
        const producto = productos.find(p => p.id == id);

        if (!producto) {
            alert("No se ha encontrado el producto");
            return;
        }

        // Rellenamos el formulario
        formularioProducto.nombre.value = producto.nombre;
        formularioProducto.descripcion.value = producto.descripcion;
        formularioProducto.precio.value = producto.precio;
        formularioProducto.categoria_id.value = producto.categoria_id;
        formularioProducto.imagen.value = producto.imagen;

        // Guardamos el ID del producto
        formularioProducto.dataset.id = producto.id;

        formularioProducto.querySelector("h3").textContent = "Modificar producto";
        formularioProducto.hidden = false;
    }
});


// Carga inicial
cargarProductos();
