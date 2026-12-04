
class ViewManager {

    constructor() {
        this.botones = document.querySelectorAll('[data-view]');
        this.vistas = document.querySelectorAll('#contenidoAdmin section');

        this.inicializarEventos();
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

        // Ocultamos todas las vistas
        this.vistas.forEach(vista => {
            vista.hidden = true;
        });

        // Mostramos la vista seleccionada
        const vistaSeleccionada = document.getElementById('vista-' + nombreVista);

        if (vistaSeleccionada) {
            vistaSeleccionada.hidden = false;
        }
    }
}

// Cuando el HTML esté cargado, creamos el gestor
document.addEventListener('DOMContentLoaded', () => {
    const gestorVistas = new ViewManager();
});
