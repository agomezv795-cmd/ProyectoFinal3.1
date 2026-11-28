/**
 * Funcionalidad: cambio automático, flechas anterior/siguiente,
 * indicadores de posición, navegación manual y diseño responsive.
 * Respeta la preferencia de movimiento reducido (prefers-reduced-motion).
 */

(function() {
    // Detectar preferencia de movimiento reducido
    const prefiereMovimientoReducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Elementos del DOM
    const carrusel = document.querySelector('.carrusel-principal');
    const track = document.getElementById('carruselTrack');
    const btnPrev = document.getElementById('btnCarruselPrev');
    const btnNext = document.getElementById('btnCarruselNext');
    const indicadores = document.querySelectorAll('.indicador');

    // Estado del carrusel
    let indiceActual = 0; //let, variables cambiante
    const totalDiapositivas = 3;
    let intervaloAuto;
    let mouseEncima = false;

    /**
     * Mueve el carrusel a la diapositiva indicada
     * @param {number} indice - Índice de la diapositiva a mostrar
     */
    function irADiapositiva(indice) {
        // Asegurar que el índice esté dentro del rango válido
        if (indice < 0) {
            indiceActual = totalDiapositivas - 1;
        } else if (indice >= totalDiapositivas) {
            indiceActual = 0;
        } else {
            indiceActual = indice;
        }

        // Mover el track mediante transform translateX
        const desplazamiento = -indiceActual * 100;  // - desplazamiento a la izq 100%
        track.style.transform = 'translateX(' + desplazamiento + '%)';

        // Actualizar indicadores visuales
        actualizarIndicadores();
    }

    /**
     * Actualiza la clase "activo" en los indicadores de posición
     */
    function actualizarIndicadores() {
        indicadores.forEach(function(indicador, i) {
            if (i === indiceActual) {
                indicador.classList.add('activo');
            } else {
                indicador.classList.remove('activo');
            }
        });
    }

    /**
     * Avanza a la siguiente diapositiva
     */
    function diapositivaSiguiente() {
        irADiapositiva(indiceActual + 1);
    }

    /**
     * Retrocede a la diapositiva anterior
     */
    function diapositivaAnterior() {
        irADiapositiva(indiceActual - 1);
    }

    /**
     * Inicia el cambio automático de imágenes cada 5 segundos
     * Solo se activa si el usuario no tiene activada la preferencia de movimiento reducido
     */
    function iniciarAutoAvance() {
    // No iniciar si el usuario prefiere movimiento reducido
    // o si el cursor está encima del carrusel.
    if (prefiereMovimientoReducido || mouseEncima) {
        return;
    }

    // Evitar que existan varios temporizadores simultáneos.
    detenerAutoAvance();

    intervaloAuto = setInterval(diapositivaSiguiente, 5000);
}

    /**
     * Detiene el cambio automático
     */
    function detenerAutoAvance() {
        clearInterval(intervaloAuto);
    }

    // Evento permite acanzar con las flechas
    if (btnPrev) {
        btnPrev.addEventListener('click', function() {
            detenerAutoAvance();
            diapositivaAnterior();
            iniciarAutoAvance();
        });
    }

    if (btnNext) {
        btnNext.addEventListener('click', function() {
            detenerAutoAvance();
            diapositivaSiguiente();
            iniciarAutoAvance();
        });
    }

    // Evento permite avanzar al dar click a los botones de indicador de carrusel
    indicadores.forEach(function(indicador) {
        indicador.addEventListener('click', function() {
            const indice = parseInt(indicador.getAttribute('data-indice'), 10);
            detenerAutoAvance();
            irADiapositiva(indice);
            iniciarAutoAvance();
        });
    });

   // Pausar auto-avance al pasar el mouse sobre el carrusel
    if (carrusel) {

    carrusel.addEventListener('mouseenter', function() {
        mouseEncima = true;
        detenerAutoAvance();
    });

    carrusel.addEventListener('mouseleave', function() {
        mouseEncima = false;
        iniciarAutoAvance();
    });
}

    // Inicializar carrusel al cargar la página
    if (track) {
        irADiapositiva(0);
        iniciarAutoAvance();
    }
})();