/*Valida todos los campos antes del envío. */


(function() {
    const formulario = document.querySelector('.formulario-inscripcion'); // Localiza el formulario de inscripción mediante su clase.
    const contenedorMensajes = document.getElementById('mensajes-formulario'); // Localiza el contenedor donde se mostrarán los errores mediante su ID.

    // Rango de edad permitido para el evento
    const EDAD_MINIMA = 18;
    const EDAD_MAXIMA = 65;

    // Categorías de videojuegos autorizadas, arreglo
    const CATEGORIAS_AUTORIZADAS = [
        'Mario Kart World',
        'EA Sports FC 26',
        'Tekken 8',
        'Rocket League',
        'Fortnite',
        'Valorant'
    ];

    // Expresión regular para validar correo electrónico
    const REGEX_CORREO = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Expresión regular para teléfono: exactamente 8 dígitos númericos
    const REGEX_TELEFONO = /^\d{8}$/;

    /**
     * Muestra mensajes de error en el formulario
     * @param {string[]} errores - Arreglo de mensajes de error
     */
    function mostrarErrores(errores) {
        if (!contenedorMensajes) { // Si el contenedor de mensajes no existe, finaliza
            return;
        }
        contenedorMensajes.innerHTML = ''; /*innerHTML, permite consultar o modificar el contenido HTML de un elemento.*/
        errores.forEach(function(mensaje) {
            const parrafo = document.createElement('p');
            parrafo.textContent = mensaje;
            parrafo.style.color = '#e94560';
            parrafo.style.fontWeight = 'bold';
            parrafo.style.marginBottom = '0.5rem';
            contenedorMensajes.appendChild(parrafo); // Agrega el párrafo al contenedor para mostrar el mensaje de error.
        });
    }

    /**
     * Limpia los mensajes de error previos
     */
    function limpiarErrores() {
        if (contenedorMensajes) {
            contenedorMensajes.innerHTML = '';
        }
    }

    /**
     * Valida todos los campos del formulario
     * @returns {boolean} true si todos los campos son válidos
     */
    function validarFormulario() {
        limpiarErrores();
        const errores = [];

        // Obtener valores de los campos
        const nombre = document.getElementById('nombre').value.trim();
        const correo = document.getElementById('correo').value.trim();
        const telefono = document.getElementById('telefono').value.trim();
        const edadInput = document.getElementById('edad').value.trim();
        const categoria = document.getElementById('categoria').value;
        const terminos = document.getElementById('terminos').checked;

        // 1. Nombre completo no vacío
        if (nombre === '') {
            errores.push('El nombre completo es obligatorio.');
        }

        // 2. Correo electrónico válido
        if (correo === '') {
            errores.push('El correo electrónico es obligatorio.');
        } else if (!REGEX_CORREO.test(correo)) {
            errores.push('El correo electrónico no es válido.');
        }

        // 3. Teléfono exactamente 8 dígitos
        if (telefono === '') {
            errores.push('El teléfono es obligatorio.');
        } else if (!REGEX_TELEFONO.test(telefono)) {
            errores.push('El teléfono debe contener exactamente 8 dígitos.');
        }

        // 4. Edad entera entre 18 y 65 años (usar Number y Number.isInteger)
        if (edadInput === '') {
            errores.push('La edad es obligatoria.');
        } else {
            const edadNumero = Number(edadInput);
            if (!Number.isInteger(edadNumero)) {
                errores.push('La edad debe ser un número entero.');
            } else if (edadNumero < EDAD_MINIMA || edadNumero > EDAD_MAXIMA) {
                errores.push('La edad debe estar entre 18 y 65 años.');
            }
        }

        // 5. Categoría seleccionada y válida (pertenecer a los seis videojuegos autorizados)
        if (!categoria) {
            errores.push('Debes seleccionar una categoría o actividad.');
        } else if (!CATEGORIAS_AUTORIZADAS.includes(categoria)) {
            errores.push('La categoría seleccionada no es válida.');
        }

        // 6. Reglamento aceptado
        if (!terminos) {
            errores.push('Debes aceptar el reglamento para inscribirte.');
        }

        // Mostrar errores si los hay
        if (errores.length > 0) {
            mostrarErrores(errores);
            return false;
        }

        return true;
    }

    // Control de envío
    if (formulario) {
        formulario.addEventListener('submit', function(evento) {
            if (!validarFormulario()) {  /*Si validación es false*/
                evento.preventDefault(); /*cancela*/
            }
        });
    }
})();