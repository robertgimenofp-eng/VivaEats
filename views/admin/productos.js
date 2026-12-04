fetch("http://localhost:8000/daw2mvc/index.php?controller=producto&action=api")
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

    fetch("http://localhost:8000/daw2mvc/index.php?controller=producto&action=api", {
        method: "POST",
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

        // Actualizar los productos
        location.reload();
    })
    .catch(error => {
        console.error(error);
        alert("Error al crear el producto");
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

            fetch("http://localhost:8000/daw2mvc/index.php?controller=producto&action=api", {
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
        console.log("Modificar producto:", id);
    }
});

// const formularioEliminarProducto = document.getElementById("eliminarProducto");
// formularioEliminarProducto.addEventListener("submit", (e) => {
//     e.preventDefault();
//     const id = e.target[0].value;
//     fetch(`http://localhost:8000/daw2mvc/index.php?controller=producto&action=api`, {
//         method: "DELETE",
//         body: JSON.stringify(id)
//     })
// })
