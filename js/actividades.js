/**
 * actividades.js — Generación dinámica de cards del programa (servicios.php)
 * NEXUS GAMING 2027
 * Seis competencias generadas desde un arreglo de objetos mediante JavaScript nativo.
 */

(function() {
    // Arreglo de objetos con las seis actividades del programa
    const programa = [
        {
            nombre: 'Mario Kart World',
            hora: '9:00 a. m.',
            categoria: 'Carreras',
            modalidad: 'Multijugador',
            descripcion: 'Compite en carreras llenas de velocidad y objetos sorpresa. ¡Llega primero a la meta!',
            imagen: './img/videojuegos/mario-kart.webp'
        },
        {
            nombre: 'EA Sports FC 26',
            hora: '10:30 a. m.',
            categoria: 'Deportes',
            modalidad: '1 vs. 1',
            descripcion: 'Demuestra tu talento en el fútbol virtual enfrentándote a otro jugador en duelo directo.',
            imagen: './img/videojuegos/fc26.webp'
        },
        {
            nombre: 'Tekken 8',
            hora: '12:00 p. m.',
            categoria: 'Combate',
            modalidad: '1 vs. 1',
            descripcion: 'Batallas de artes marciales uno contra uno. El mejor luchador se lleva el triunfo.',
            imagen: './img/videojuegos/tekken8.webp'
        },
        {
            nombre: 'Rocket League',
            hora: '2:00 p. m.',
            categoria: 'Deportes vehiculares',
            modalidad: '2 vs. 2',
            descripcion: 'Fútbol con coches impulsados por cohetes. Trabajo en equipo y goles espectaculares.',
            imagen: './img/videojuegos/rocket-league.webp'
        },
        {
            nombre: 'Fortnite',
            hora: '4:00 p. m.',
            categoria: 'Battle Royale',
            modalidad: 'Individual',
            descripcion: 'Sobrevive hasta el final en un escenario cada vez más reducido. Último en pie gana.',
            imagen: './img/videojuegos/fortnite.webp'
        },
        {
            nombre: 'Valorant',
            hora: '6:00 p. m.',
            categoria: 'Shooter táctico',
            modalidad: '5 vs. 5',
            descripcion: 'Disputa rondas estratégicas en equipos de cinco. Comunicación y precisión son clave.',
            imagen: './img/videojuegos/valorant.webp'
        }
    ];

    /**
     * Genera el HTML de una card a partir de un objeto de actividad
     * @param {object} actividad - Objeto con los datos de la actividad
     * @returns {string} HTML de la card
     */
    function generarCardActividad(actividad) {
        return `
            <article class="tarjeta">
                <div class="tarjeta-imagen">
                    <img src="${actividad.imagen}" alt="Imagen del videojuego ${actividad.nombre}" loading="lazy" onload="this.nextElementSibling.style.display='none'" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                    <span class="placeholder-imagen" style="display:none">${actividad.nombre}</span>
                </div>
                <div class="tarjeta-contenido">
                    <h3>${actividad.nombre}</h3>
                    <p><strong>Hora:</strong> ${actividad.hora}</p>
                    <p><strong>Categoría:</strong> ${actividad.categoria}</p>
                    <p><strong>Modalidad:</strong> ${actividad.modalidad}</p>
                    <p>${actividad.descripcion}</p>
                    <a href="contacto.php" class="btn">Inscribirme</a>
                </div>
            </article>
        `;
    }

    /**
     * Recorre el arreglo de actividades y genera las cards en el contenedor
     */
    function renderizarPrograma() {
        const contenedor = document.getElementById('cards-programa');
        if (!contenedor) {
            return;
        }

        let html = '';
        programa.forEach(function(actividad) {
            html += generarCardActividad(actividad);
        });

        contenedor.innerHTML = html;
    }

    // Ejecutar al cargar el DOM
    document.addEventListener('DOMContentLoaded', function() {
        renderizarPrograma();
    });
})();