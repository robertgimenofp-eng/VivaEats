// Gestiona la navegación entre las secciones del panel de administración
// sin necesidad de recargar la página.
class ViewManager {

    constructor() {
        // Obtenemos los botones de navegación y las secciones del panel.
        this.botones = document.querySelectorAll('[data-view]');
        this.vistas = document.querySelectorAll('#contenidoAdmin section');

        this.inicializarEventos();

        // Recuperamos la última vista utilizada o mostramos productos por defecto.
        const vistaGuardada = sessionStorage.getItem("vistaAdmin");
        this.cambiarVista(vistaGuardada || "productos");
    }

    inicializarEventos() {
        // Asignamos un evento click a cada botón y obtenemos
        // la sección que debe mostrar mediante su atributo data-view.
        this.botones.forEach(boton => {
            boton.addEventListener('click', () => {
                const nombreVista = boton.dataset.view;
                this.cambiarVista(nombreVista);
            });
        });
    }

    cambiarVista(nombreVista) {
        // Buscamos la sección correspondiente al botón pulsado.
        const vistaSeleccionada = document.getElementById('vista-' + nombreVista);

        if (!vistaSeleccionada) return;

        // Ocultamos todas las secciones y mostramos únicamente la seleccionada.
        this.vistas.forEach(vista => {
            vista.hidden = true;
        });

        vistaSeleccionada.hidden = false;

        // Guardamos la vista para mantenerla al recargar la página.
        sessionStorage.setItem("vistaAdmin", nombreVista);
    }
}


// Clase reutilizable para filtrar, ordenar y gestionar arrays de datos
// desde JavaScript sin volver a consultar la base de datos.
class FilterManager {

    constructor(datos) {
        this.datos = datos;
    }

    // Devuelve los elementos que cumplen la condición recibida.
    filtrar(funcion) {
        return this.datos.filter(funcion);
    }

    // Ordena una copia del array para no modificar el original.
    ordenar(funcion) {
        return [...this.datos].sort(funcion);
    }

    // Recorre el array acumulando un resultado desde cero.
    calcularTotal(funcion) {
        return this.datos.reduce(funcion, 0);
    }

    // Sustituye el array almacenado por los nuevos datos.
    actualizarDatos(datos) {
        this.datos = datos;
    }
}


// Instanciamos ViewManager cuando el HTML está cargado,
// ejecutando su constructor para inicializar la navegación.
document.addEventListener('DOMContentLoaded', () => {
    const gestorVistas = new ViewManager();
});