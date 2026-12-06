fetch("http://localhost:8000/index.php?controller=producto&action=api")
        .then(respuesta => respuesta.json())
        .then(r =>{
            console.log(r);
            this.productos = r;
            const tablaProductos = document.getElementById("productos");
            this.productos.forEach(p => {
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
            
        })

const botonCrear = document.getElementById("crearProducto");
const formularioProducto = document.getElementById("formularioProducto");
const botonCancelar = document.getElementById("cancelarProducto");

// Mostrar formulario
botonCrear.addEventListener("click", () => {
    formularioProducto.reset();
    delete formularioProducto.dataset.id;
    formularioProducto.hidden = false;
});

// Ocultar formulario
botonCancelar.addEventListener("click", () => {
    formularioProducto.reset();
    formularioProducto.hidden = true;
});

// Enviar nuevo producto

formularioProducto.addEventListener("submit", (e) => {
    e.preventDefault();

    const datosProducto = {
        nombre: formularioProducto.nombre.value,
        descripcion: formularioProducto.descripcion.value,
        precio: formularioProducto.precio.value,
        categoria_id: formularioProducto.categoria_id.value,
        imagen: formularioProducto.imagen.value
    };

    // Comprobamos si estamos creando o modificando
    let metodo = "POST";

    if (formularioProducto.dataset.id) {
        metodo = "PUT";
        datosProducto.id = formularioProducto.dataset.id;
    }

    fetch("http://localhost:8000/index.php?controller=producto&action=api", {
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

        // Quitamos el ID para que el siguiente envío sea una creación
        delete formularioProducto.dataset.id;

        location.reload();
    })
    .catch(error => {
        console.error(error);
        alert("Error al guardar el producto");
    });
});



const tablaProductos = document.getElementById("productos");

tablaProductos.addEventListener("click", (e) => {

    const boton = e.target.closest("button");

    if (!boton) return;

    const id = boton.dataset.id;
    const accion = boton.dataset.action;

    if (accion === "eliminar") {

        if (confirm("¿Seguro que quieres eliminar este producto?")) {

            fetch("http://localhost:8000/index.php?controller=producto&action=api", {
                method: "DELETE",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ id: id })
            })
            .then(respuesta => respuesta.json())
            .then(resultado => {
                alert(resultado.mensaje);

                // Volvemos a cargar los productos
                location.reload();
            });
        }
    }

    if (accion === "modificar") {

        // Buscamos el producto seleccionado
        fetch("http://localhost:8000/index.php?controller=producto&action=api")
            .then(respuesta => respuesta.json())
            .then(productos => {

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

                // Guardamos el ID del producto que estamos modificando
                formularioProducto.dataset.id = producto.id;

                // Mostramos el formulario
                formularioProducto.hidden = false;
            });
    }
});

// const formularioEliminarProducto = document.getElementById("eliminarProducto");
// formularioEliminarProducto.addEventListener("submit", (e) => {
//     e.preventDefault();
//     const id = e.target[0].value;
//     fetch(`http://localhost:8000/VivaEats/index.php?controller=producto&action=api`, {
//         method: "DELETE",
//         body: JSON.stringify(id)
//     })
// })
