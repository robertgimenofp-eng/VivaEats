//Esperamos a que el HTML esté cargado
document.addEventListener("DOMContentLoaded", function () {
    //Obtenemos las listas de ingredientes
    const listaDisponibles = document.getElementById("ingredientes-disponibles");
    const listaActuales = document.getElementById("ingredientes-actuales");
    console.log("¿Son la misma lista?", listaDisponibles === listaActuales);

    //Obtenemos los elementos del resumen
    const precioBaseElement = document.getElementById("precio-base");
    const precioExtrasElement = document.getElementById("precio-extras");
    const precioTotalElement = document.getElementById("precio-total");
    const personalizacionForm = document.getElementById("personalizacion-form");
    const personalizacionIngredientes = document.getElementById("personalizacion-ingredientes");

    //Guardamos precio base del producto
    const precioBase = parseFloat(precioBaseElement.dataset.precio);

    // Función para calcular el precio de los ingredientes adicionales
    function calcularPrecioExtras() {
        //Guardamos el precio de los ingredientes adicionales
        let precioExtras = 0;

        //Recorremos los ingredientes que se han añadido
        listaActuales.querySelectorAll(".ingrediente-item").forEach(function (ingrediente) {
            //Sumamos el precio de cada ingrediente al precio total
            precioExtras += parseFloat(ingrediente.dataset.precio) || 0;
        })
        return precioExtras;
    }
    

    //Funcion para actualizar los precios de la pagina
    function actualizarPrecio(){

        const precioExtras = calcularPrecioExtras();
        const total = precioBase + precioExtras;

        precioExtrasElement.textContent = precioExtras.toFixed(2).replace('.', ',') + ' €';
        precioTotalElement.textContent = total.toFixed(2).replace('.', ',') + ' €';
    }

    function guardarPersonalizacion() {
        personalizacionIngredientes.innerHTML = "";

        listaActuales.querySelectorAll(".ingrediente-item[data-precio]:not([data-precio=\"0\"])")
            .forEach(function (ingrediente) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "ingredientes_extra[]";
                input.value = ingrediente.dataset.id;
                personalizacionIngredientes.appendChild(input);
            });

        listaActuales.querySelectorAll(".ingrediente-item[data-precio=\"0\"]")
            .forEach(function () {});

        listaDisponibles.querySelectorAll(".ingrediente-item[data-precio=\"0\"]")
            .forEach(function (ingrediente) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "ingredientes_quitados[]";
                input.value = ingrediente.dataset.id;
                personalizacionIngredientes.appendChild(input);
            });
    }

    personalizacionForm.addEventListener("submit", guardarPersonalizacion);

    //Añadir o quitar ingredientes mediante los botones
    document.addEventListener("click", function (event) {
        //Si el boton es de añadir ingrediente
        if (event.target.classList.contains("btn-ingrediente-anadir")){
            const ingrediente = event.target.closest(".ingrediente-item");

            //Evitamos añadir el mismo ingrediente dos veces
            if(listaActuales.querySelector(`[data-id="${ingrediente.dataset.id}"]`)){
                return;
            }
            // Contamos los ingredientes extra que ya se han añadido.
            const ingredientesExtras = listaActuales.querySelectorAll(
                '.ingrediente-item[data-precio]:not([data-precio="0"])'
            );

            // Comprobamos si hemos llegado al límite de 3.
            if (ingredientesExtras.length >= 3) {
                alert("Solo puedes añadir un máximo de 3 ingredientes extra.");
                return;
            }
            //Movemos el ingrediente a la lista de actuales.
            const boton = ingrediente.querySelector("button");

            boton.textContent = "Quitar";
            boton.classList.remove("btn-ingrediente-anadir");
            boton.classList.add("btn-ingrediente-quitar");

            //Movemos el ingrediente a la lista de actuales.
            listaActuales.appendChild(ingrediente);

            actualizarPrecio();
        }else if(event.target.classList.contains("btn-ingrediente-quitar")){  
            //Si pulsamos el boton de quitar
            const ingrediente = event.target.closest(".ingrediente-item");
            //Movemos el ingrediente a la lista de disponibles.
            const boton = ingrediente.querySelector("button");

            boton.textContent = "Añadir";  
            boton.classList.remove("btn-ingrediente-quitar");
            boton.classList.add("btn-ingrediente-anadir");

            listaDisponibles.appendChild(ingrediente);

            actualizarPrecio();
        }
    });
    //Calculamos el precio inicial.
    actualizarPrecio();
});