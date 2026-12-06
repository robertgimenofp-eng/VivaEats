
class ViewManager {

    constructor() {
        this.botones = document.querySelectorAll('[data-view]');
        this.vistas = document.querySelectorAll('#contenidoAdmin section');

        this.inicializarEventos();

        // Recuperamos la última vista guardada
        const vistaGuardada = sessionStorage.getItem("vistaAdmin");

        this.cambiarVista(vistaGuardada || "productos");
    }

    inicializarEventos() {
        this.botones.forEach(boton => {
            boton.addEventListener('click', () => {
                const nombreVista = boton.dataset.view;
                this.cambiarVista(nombreVista);
            });
        });
    }

    cambiarVista(nombreVista) {

        const vistaSeleccionada = document.getElementById('vista-' + nombreVista);

        if (!vistaSeleccionada) return;

        // Ocultamos todas las vistas
        this.vistas.forEach(vista => {
            vista.hidden = true;
        });

        // Mostramos la vista seleccionada
        vistaSeleccionada.hidden = false;

        // Guardamos la vista seleccionada
        sessionStorage.setItem("vistaAdmin", nombreVista);
    }
}

class FilterManager {

    constructor(datos) {
        this.datos = datos;
    }

    // Filtrar datos según una condición
    filtrar(funcion) {
        return this.datos.filter(funcion);
    }

    // Ordenar datos sin modificar el array original
    ordenar(funcion) {
        return [...this.datos].sort(funcion);
    }

    // Calcular un valor acumulado
    calcularTotal(funcion) {
        return this.datos.reduce(funcion, 0);
    }

    // Actualizar los datos que queremos gestionar
    actualizarDatos(datos) {
        this.datos = datos;
    }
}


// Cuando el HTML esté cargado, creamos el gestor
document.addEventListener('DOMContentLoaded', () => {
    const gestorVistas = new ViewManager();
});
