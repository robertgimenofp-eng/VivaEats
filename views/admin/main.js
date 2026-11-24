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
                tablaProductos.appendChild(tr);
                const td5 = document.createElement("td");
                td5.textContent = p.categoria_nombre;
                tr.appendChild(td5);
                tablaProductos.appendChild(tr);
            });
            
        })
const formularioEliminarProducto = document.getElementById("eliminarProducto");
formularioEliminarProducto.addEventListener("submit", (e) => {
    e.preventDefault();
    const id = e.target[0].value;
    fetch(`http://localhost:8000/daw2mvc/index.php?controller=producto&action=api`, {
        method: "DELETE",
        body: JSON.stringify(id)
    })
})
