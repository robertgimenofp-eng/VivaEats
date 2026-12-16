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

    //Guardamos precio base del producto como float
    const precioBase = parseFloat(precioBaseElement.dataset.precio);

    // Función para calcular el precio de los ingredientes adicionales
    function calcularPrecioExtras() { 
        //Guardamos el precio de los ingredientes adicionales
        let precioExtras = 0; 

        //Recorremos los ingredientes que se han añadido
        listaActuales.querySelectorAll(".ingrediente-item").forEach(function (ingrediente) { // Recorre los ingredientes actualmente seleccionados.
            //Sumamos el precio de cada ingrediente al precio total
            precioExtras += parseFloat(ingrediente.dataset.precio) || 0;
        }) 
        return precioExtras; 
    } 


    //Funcion para actualizar los precios de la pagina
    function actualizarPrecio(){ 

        const precioExtras = calcularPrecioExtras(); 
        const total = precioBase + precioExtras; 

        precioExtrasElement.textContent = precioExtras.toFixed(2).replace('.', ',') + ' €'; // Muestra el coste extra con dos decimales y coma decimal.
        precioTotalElement.textContent = total.toFixed(2).replace('.', ',') + ' €'; 
    } 
    //funcion del boton para luego enviar a carrito
    function guardarPersonalizacion() { 
        personalizacionIngredientes.innerHTML = ""; // Elimina campos ocultos anteriores para no enviar selecciones duplicadas.

        listaActuales.querySelectorAll(".ingrediente-item[data-precio]:not([data-precio=\"0\"])") // Selecciona los ingredientes con precio distinto de cero que están en la lista actual.
            .forEach(function (ingrediente) { 
                const input = document.createElement("input"); // Crea un campo de formulario que no se verá en pantalla.
                input.type = "hidden"; 
                input.name = "ingredientes_extra[]"; // Usa un nombre de array para que PHP reciba todos los extras.
                input.value = ingrediente.dataset.id; 
                personalizacionIngredientes.appendChild(input); 
            }); // Termina de preparar los campos de los extras.

        listaActuales.querySelectorAll(".ingrediente-item[data-precio=\"0\"]") // Localiza los ingredientes base todavía presentes en la lista actual.
            .forEach(function () {}); //no hace nada

        listaDisponibles.querySelectorAll(".ingrediente-item[data-precio=\"0\"]") // Selecciona ingredientes base que se movieron a la lista de disponibles, es decir, se quitaron.
            .forEach(function (ingrediente) { // Procesa cada ingrediente base eliminado del producto.
                const input = document.createElement("input"); // Crea un campo oculto para enviar la selección al servidor.
                input.type = "hidden"; 
                input.name = "ingredientes_quitados[]"; // Indica que el campo contiene un ingrediente que se ha quitado.
                input.value = ingrediente.dataset.id; // Guarda el identificador del ingrediente quitado.
                personalizacionIngredientes.appendChild(input); 
            }); 
    }

    personalizacionForm.addEventListener("submit", guardarPersonalizacion); // Genera los campos ocultos justo antes de enviar el formulario.

    //Añadir o quitar ingredientes mediante los botones
    document.addEventListener("click", function (event) { 
        //Si el boton es de añadir ingrediente
        if (event.target.classList.contains("btn-ingrediente-anadir")){ 
            const ingrediente = event.target.closest(".ingrediente-item"); // Busca el bloque completo del ingrediente asociado al botón.

            //Evitamos añadir el mismo ingrediente dos veces
            if(listaActuales.querySelector(`[data-id="${ingrediente.dataset.id}"]`)){ // Comprueba si ese identificador ya aparece en la lista seleccionada.
                return; // Sale del callback para no duplicar el ingrediente.
            }
            // Contamos los ingredientes extra que ya se han añadido.
            const ingredientesExtras = listaActuales.querySelectorAll( // Busca los extras seleccionados para comprobar el límite permitido.
                '.ingrediente-item[data-precio]:not([data-precio="0"])' // Excluye los ingredientes base de precio cero.
            ); 

            // Comprobamos si hemos llegado al límite de 3.
            if (ingredientesExtras.length >= 3) { // Impide añadir un cuarto ingrediente extra.
                alert("Solo puedes añadir un máximo de 3 ingredientes extra.");
                return;
            } 
            //Movemos el ingrediente a la lista de actuales.
            const boton = ingrediente.querySelector("button"); // Obtiene el botón del ingrediente para cambiar su acción y etiqueta.

            boton.textContent = "Quitar"; 
            boton.classList.remove("btn-ingrediente-anadir"); 
            boton.classList.add("btn-ingrediente-quitar"); 

            //Movemos el ingrediente a la lista de actuales.
            listaActuales.appendChild(ingrediente);
            actualizarPrecio(); 
        }else if(event.target.classList.contains("btn-ingrediente-quitar")){
            //Si pulsamos el boton de quitar
            const ingrediente = event.target.closest(".ingrediente-item"); // Busca el bloque del ingrediente que se va a retirar.
            //Movemos el ingrediente a la lista de disponibles.
            const boton = ingrediente.querySelector("button"); // Obtiene el botón de ese bloque para devolverlo a su estado inicial.

            boton.textContent = "Añadir"; // Cambia el texto para permitir volver a seleccionar el ingrediente.
            boton.classList.remove("btn-ingrediente-quitar"); 
            boton.classList.add("btn-ingrediente-anadir"); 

            listaDisponibles.appendChild(ingrediente); // Mueve el ingrediente a la lista de disponibles.

            actualizarPrecio(); 
        } 
    });
    //Calculamos el precio inicial.
    actualizarPrecio(); // Presenta el total correcto al abrir la página, antes de cualquier interacción.
}); 
