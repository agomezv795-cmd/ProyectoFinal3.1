/**
 * Permite abrir y cerrar las respuestas mediante interacción del usuario.
 * Mantiene una sola pregunta abierta a la vez y actualiza aria-expanded para accesibilidad.
 */

(function() {
    const titulos = document.querySelectorAll('.accordion .titulo');

    titulos.forEach(function(titulo) {
        titulo.addEventListener('click', function() {
            const item = this.parentElement;
            const estaActivo = item.classList.contains('activo');

            // Cerrar todos los demás ítems (solo uno abierto a la vez)
            document.querySelectorAll('.accordion .item').forEach(function(otroItem) {
                if (otroItem !== item) {
                    otroItem.classList.remove('activo');
                    const otroTitulo = otroItem.querySelector('.titulo');
                    if (otroTitulo) {
                        otroTitulo.setAttribute('aria-expanded', 'false');
                    }
                }
            });

            // Alternar el ítem actual y actualizar aria-expanded
            if (estaActivo) {
                item.classList.remove('activo');
                this.setAttribute('aria-expanded', 'false');
            } else {
                item.classList.add('activo');
                this.setAttribute('aria-expanded', 'true');
            }
        });
    });
})();