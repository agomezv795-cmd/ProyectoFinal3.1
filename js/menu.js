/**
 * Controla la apertura y cierre del menú hamburguesa en dispositivos móviles.
 */

(function() {
    const btnMenu = document.getElementById('btnMenu');
    const menu = document.getElementById('menuPrincipal');

    if (!btnMenu || !menu) {
        return;
    }
    // Cierra y abre el menú hamburguesa
    btnMenu.addEventListener('click', function() {
        const estaAbierto = menu.classList.contains('abierto');

        if (estaAbierto) {
            menu.classList.remove('abierto');
            btnMenu.setAttribute('aria-expanded', 'false');
            btnMenu.setAttribute('aria-label', 'Abrir menú');
        } else {
            menu.classList.add('abierto');
            btnMenu.setAttribute('aria-expanded', 'true');
            btnMenu.setAttribute('aria-label', 'Cerrar menú');
        }
    });

    // Cerrar el menú al hacer clic en un enlace
    const enlaces = menu.querySelectorAll('a');
    enlaces.forEach(function(enlace) {
        enlace.addEventListener('click', function() {
            menu.classList.remove('abierto');
            btnMenu.setAttribute('aria-expanded', 'false');
            btnMenu.setAttribute('aria-label', 'Abrir menú');
        });
    });
})();